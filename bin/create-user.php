<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

ini_set('display_errors', '0');
require __DIR__ . '/../app/accounts.php';
require __DIR__ . '/../app/database.php';

$role = $argv[1] ?? '';
$username = strtolower(trim($argv[2] ?? ''));
$name = trim($argv[3] ?? '');

if ($argc !== 4 || !in_array($role, ACCOUNT_ROLES, true) || !validUsername($username)
    || $name === '' || preg_match('/\A.{1,120}\z/us', $name) !== 1) {
    fwrite(STDERR, "Penggunaan: php bin/create-user.php owner|cashier username \"Nama Lengkap\"\n");
    exit(1);
}

if (stream_isatty(STDIN)) {
    fwrite(STDERR, "Masukkan kata sandi melalui stdin dari prompt tersembunyi. Lihat database/README.md.\n");
    exit(1);
}
$password = rtrim(fgets(STDIN, 256) ?: '', "\r\n");
if (!supportedPassword($password) || strlen($password) < 6) {
    fwrite(STDERR, "Kata sandi akun awal harus 6–32 byte.\n");
    exit(1);
}

if (getenv('BERKAT_CONFIG_FILE') === false) {
    putenv('BERKAT_CONFIG_FILE=' . dirname(__DIR__, 3) . '/berkat-ikhtiar/provision.php');
}

try {
    $statement = database()->prepare('INSERT INTO users (name, username, password_hash, role)
        VALUES (:name, :username, :password_hash, :role)');
    $statement->execute([
        'name' => $name,
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
    ]);
    echo "Akun dibuat.\n";
} catch (Throwable $error) {
    $message = $error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062
        ? 'Username sudah digunakan.'
        : 'Akun gagal dibuat. Periksa konfigurasi dan izin database.';
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}
