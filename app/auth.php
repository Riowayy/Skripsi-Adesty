<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/accounts.php';

const LOGIN_MAX_ATTEMPTS = 12;
const LOGIN_WINDOW_MINUTES = 15;
const SESSION_IDLE_SECONDS = 1800;
const SESSION_MAX_SECONDS = 28800;

// Random bcrypt hash used only for timing parity when no account matches.
const MISSING_ACCOUNT_HASH = '$2y$12$/9bPesltWPz2n69awjc.yOkYxBcVSLzuclF3YfRCy9Pv1VcZtLnby';

function startAuthSession(): void
{
    $https = isset($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off' && $_SERVER['HTTPS'] !== '';
    session_name('berkat_ikhtiar');
    session_cache_limiter('');
    if (!session_start([
        'use_strict_mode' => true,
        'use_only_cookies' => true,
        'use_trans_sid' => false,
        'cookie_lifetime' => 0,
        'cookie_path' => authCookiePath(),
        'cookie_httponly' => true,
        'cookie_secure' => $https,
        'cookie_samesite' => 'Lax',
    ])) {
        throw new RuntimeException('Sesi tidak dapat dimulai.');
    }
    header('Cache-Control: no-store');
}

function authCookiePath(): string
{
    $scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    return rtrim(str_replace('\\', '/', dirname($scriptDirectory)), '/') . '/';
}

function csrfToken(): string
{
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function hasValidCsrfToken(mixed $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirectTo(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function redirectToRoleHome(string $role): never
{
    $path = match ($role) {
        'owner' => '../dashboard%20owner/dashboard.php',
        'cashier' => '../kasir/bt_input_penjualan.php',
        default => '../login/login.php',
    };
    redirectTo($path);
}

function requireRole(?string $requiredRole = null): array
{
    $user = authenticatedUser();
    if ($user === null) {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'HEAD') {
            redirectTo('../login/login.php');
        }
        rejectAuthRequest(401, 'Silakan login terlebih dahulu.');
    }
    if ($requiredRole !== null && $user['role'] !== $requiredRole) {
        rejectAuthRequest(403, 'Anda tidak memiliki akses ke halaman ini.');
    }

    return $user;
}

function authenticatedUser(): ?array
{
    $id = $_SESSION['user_id'] ?? null;
    if ($id === null) {
        return null;
    }

    $now = time();
    if ($now - ($_SESSION['last_seen'] ?? 0) >= SESSION_IDLE_SECONDS
        || $now - ($_SESSION['signed_in_at'] ?? 0) >= SESSION_MAX_SECONDS) {
        resetAuthSession();
        return null;
    }

    $statement = database()->prepare('SELECT id, role FROM users WHERE id = :id AND is_active = 1');
    $statement->execute(['id' => $id]);
    $user = $statement->fetch();
    if (!$user || !in_array($user['role'], ACCOUNT_ROLES, true)) {
        resetAuthSession();
        return null;
    }
    $_SESSION['last_seen'] = $now;

    return $user;
}

function verifyCredentials(string $username, string $password): ?array
{
    $statement = database()->prepare('SELECT id, role, password_hash, is_active FROM users WHERE username = :username');
    $statement->execute(['username' => $username]);
    $user = $statement->fetch();
    $verified = password_verify($password, $user['password_hash'] ?? MISSING_ACCOUNT_HASH);
    if (!$verified || !$user || (int) $user['is_active'] !== 1 || !in_array($user['role'], ACCOUNT_ROLES, true)) {
        return null;
    }

    return $user;
}

function consumeLoginAttempt(): bool
{
    return consumeRequestAttempt('', LOGIN_MAX_ATTEMPTS, LOGIN_WINDOW_MINUTES);
}

function consumeRequestAttempt(string $scope, int $limit, int $window): bool
{
    // Use the server-observed address, without trusting client-supplied proxy headers.
    $client = hash('sha256', $scope . ($_SERVER['REMOTE_ADDR'] ?? ''));
    $cappedAttempts = $limit + 1;
    $pdo = database();
    $pdo->beginTransaction();
    try {
        $statement = $pdo->prepare("
            INSERT INTO auth_login_attempts (client_hash, window_started_at, attempts)
            VALUES (UNHEX(:client), UTC_TIMESTAMP(), 1)
            ON DUPLICATE KEY UPDATE
                attempts = IF(window_started_at <= UTC_TIMESTAMP() - INTERVAL $window MINUTE, 1, LEAST(attempts + 1, $cappedAttempts)),
                window_started_at = IF(window_started_at <= UTC_TIMESTAMP() - INTERVAL $window MINUTE, UTC_TIMESTAMP(), window_started_at)
        ");
        $statement->execute(['client' => $client]);

        $statement = $pdo->prepare('SELECT attempts FROM auth_login_attempts WHERE client_hash = UNHEX(:client)');
        $statement->execute(['client' => $client]);
        $attempts = (int) $statement->fetchColumn();
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }

    return $attempts <= $limit;
}

function signIn(array $user): void
{
    resetAuthSession();
    $now = time();
    $_SESSION = ['user_id' => $user['id'], 'signed_in_at' => $now, 'last_seen' => $now];
}

function resetAuthSession(): void
{
    $_SESSION = [];
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Sesi tidak dapat diperbarui.');
    }
}

function endAuthSession(): void
{
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $cookie['path'],
        'secure' => $cookie['secure'],
        'httponly' => true,
        'samesite' => $cookie['samesite'],
    ]);
    if (!session_destroy()) {
        throw new RuntimeException('Sesi tidak dapat diakhiri.');
    }
}

function rejectAuthRequest(int $status, string $message): never
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=utf-8');
    exit($message);
}
