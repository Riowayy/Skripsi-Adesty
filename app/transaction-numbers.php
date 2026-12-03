<?php

declare(strict_types=1);

const LEGACY_NUMBER_SUFFIX = '[0-9]{8}-[A-F0-9]{16}';
const DAILY_NUMBER_SUFFIX = '[0-9]{8}-(?!0000)[0-9]{4}';
const INTRADAY_ORDER_NUMBER_PATTERN = 'PSN-(?:H-' . DAILY_NUMBER_SUFFIX . '|' . LEGACY_NUMBER_SUFFIX . ')';

function validOrderNumber(mixed $number): bool
{
    return is_string($number)
        && preg_match('/\APSN-(?:[HT]-' . DAILY_NUMBER_SUFFIX . '|' . LEGACY_NUMBER_SUFFIX . ')\z/', $number) === 1;
}

function validTransactionNumber(mixed $number): bool
{
    return is_string($number)
        && preg_match('/\ATRX-(?:[PHT]-' . DAILY_NUMBER_SUFFIX . '|' . LEGACY_NUMBER_SUFFIX . ')\z/', $number) === 1;
}

function allocateDailyNumber(PDO $pdo, string $kind, DateTimeImmutable $occurredAt): string
{
    if (!$pdo->inTransaction()) {
        throw new LogicException('Nomor harus dialokasikan dalam transaksi penyimpanan.');
    }
    $date = $occurredAt->setTimezone(new DateTimeZone('Asia/Makassar'));
    $key = [$kind, $date->format('Y-m-d')];

    // Insert the day's counter if needed and acquire its InnoDB row lock until commit.
    $pdo->prepare('INSERT INTO daily_number_counters (kind, business_date, last_number) VALUES (?, ?, 0)
        ON DUPLICATE KEY UPDATE last_number = last_number')->execute($key);
    $counter = $pdo->prepare('SELECT last_number FROM daily_number_counters
        WHERE kind = ? AND business_date = ? FOR UPDATE');
    $counter->execute($key);
    $number = (int) $counter->fetchColumn() + 1;
    if ($number > 9999) {
        throw new DomainException('Nomor untuk jenis ini sudah mencapai batas harian.', 409);
    }
    $pdo->prepare('UPDATE daily_number_counters SET last_number = ? WHERE kind = ? AND business_date = ?')
        ->execute([$number, ...$key]);
    return sprintf('%s-%s-%04d', $kind, $date->format('Ymd'), $number);
}
