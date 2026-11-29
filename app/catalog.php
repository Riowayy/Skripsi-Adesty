<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

const MONEY_MAX_CENTS = 99999999999999;

function moneyCents(string $amount): ?int
{
    if (preg_match('/\A([0-9]{1,12})(?:\.([0-9]{1,2}))?\z/', $amount, $parts)) {
        $whole = $parts[1];
        $fraction = $parts[2] ?? '';
    } elseif (preg_match('/\A((?:[0-9]{1,3}(?:\.[0-9]{3})+)|[0-9]{1,12})(?:,([0-9]{1,2}))?\z/', $amount, $parts)) {
        $whole = str_replace('.', '', $parts[1]);
        $fraction = $parts[2] ?? '';
    } else {
        return null;
    }
    if (strlen($whole) > 12) {
        return null;
    }
    return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
}

function decimalMoney(int $cents): string
{
    return intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
}

function stockDateToday(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone('Asia/Makassar')))->format('Y-m-d');
}

function isStockDate(mixed $value): bool
{
    return is_string($value)
        && preg_match('/\A([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})\z/', $value, $parts) === 1
        && checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
}

function productDailyStock(PDO $pdo, int $productId, string $date, bool $lock = false): ?array
{
    $query = $pdo->prepare('SELECT id, quantity_remaining FROM daily_product_stocks WHERE product_id = ? AND stock_date = ?'
        . ($lock ? ' FOR UPDATE' : ''));
    $query->execute([$productId, $date]);
    return $query->fetch() ?: null;
}

function recordStockAdjustment(PDO $pdo, int|string $stockId, int $actor, ?int $previous, int $quantity, string $reason): void
{
    $pdo->prepare('INSERT INTO stock_adjustment_logs (stock_id, actor_user_id, previous_quantity, new_quantity, reason)
                   VALUES (?, ?, ?, ?, ?)')->execute([$stockId, $actor, $previous, $quantity, $reason]);
}

function catalogCategories(bool $orderableOnly = false): array
{
    $filter = $orderableOnly
        ? ' WHERE EXISTS (SELECT 1 FROM products p WHERE p.category_id = c.id AND p.is_active = 1 AND p.is_orderable = 1)'
        : '';
    return database()->query('SELECT c.id, c.name FROM product_categories c' . $filter . ' ORDER BY c.name, c.id')->fetchAll();
}

function rupiah(string $decimal): string
{
    [$whole, $cents] = array_pad(explode('.', $decimal, 2), 2, '00');
    return 'Rp' . preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $whole)
        . ($cents === '00' ? '' : ',' . str_pad($cents, 2, '0'));
}

function ownerCatalog(string $date): array
{
    $stmt = database()->prepare(
        'SELECT p.*, c.name AS category, s.quantity_remaining
         FROM products p JOIN product_categories c ON c.id = p.category_id
         LEFT JOIN daily_product_stocks s ON s.product_id = p.id AND s.stock_date = ?
         ORDER BY p.is_active DESC, p.name, p.id'
    );
    $stmt->execute([$date]);
    return $stmt->fetchAll();
}

function publicCatalog(bool $daily, string $search, ?int $category = null, bool $descending = false, ?int $limit = null): array
{
    $sql = 'SELECT p.id, p.name, p.description, p.unit, p.price, p.image_path, p.is_orderable, c.name AS category';
    $args = [];
    if ($daily) {
        $sql .= ', s.quantity_remaining FROM daily_product_stocks s
                 JOIN products p ON p.id = s.product_id AND p.is_daily_sale = 1
                 JOIN product_categories c ON c.id = p.category_id
                 WHERE s.stock_date = ? AND p.is_active = 1';
        $args[] = stockDateToday();
    } else {
        $sql .= ' FROM products p JOIN product_categories c ON c.id = p.category_id
                 WHERE p.is_orderable = 1 AND p.is_active = 1';
    }
    if ($category !== null) {
        $sql .= ' AND c.id = ?';
        $args[] = $category;
    }
    if ($search !== '') {
        $sql .= " AND p.name LIKE ? ESCAPE '!'";
        $args[] = '%' . strtr($search, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
    }
    $sql .= $descending ? ' ORDER BY p.name DESC, p.id' : ' ORDER BY p.name, p.id';
    if ($limit !== null) {
        $sql .= ' LIMIT ' . $limit;
    }
    $stmt = database()->prepare($sql);
    $stmt->execute($args);
    return $stmt->fetchAll();
}

function publicSearch(): string
{
    return is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 160) : '';
}

function orderCatalog(string $date, string $today): array
{
    $fields = 'SELECT p.id, p.name, p.unit, p.price, p.is_daily_sale, p.is_orderable';
    if ($date === $today) {
        $stmt = database()->prepare($fields . ', s.quantity_remaining
            FROM products p LEFT JOIN daily_product_stocks s
                ON s.product_id = p.id AND s.stock_date = ? AND p.is_daily_sale = 1
            WHERE p.is_active = 1 AND (p.is_orderable = 1 OR s.product_id IS NOT NULL)
            ORDER BY p.name, p.id');
        $stmt->execute([$today]);
    } else {
        $stmt = database()->query($fields . ', NULL AS quantity_remaining
            FROM products p WHERE p.is_active = 1 AND p.is_orderable = 1
            ORDER BY p.name, p.id');
    }

    return array_map(static fn(array $product): array => [
        'id' => (string) $product['id'],
        'name' => $product['name'],
        'unit' => $product['unit'],
        'price' => moneyCents($product['price']),
        'daily' => (bool) $product['is_daily_sale'],
        'orderable' => (bool) $product['is_orderable'],
        'stock' => isset($product['quantity_remaining']) ? (int) $product['quantity_remaining'] : null,
    ], $stmt->fetchAll());
}
