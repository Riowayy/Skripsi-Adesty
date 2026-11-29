<?php

declare(strict_types=1);

function berkatConfig(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $rootConfig = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config.php';
    $configFile = getenv('BERKAT_CONFIG_FILE') ?: $rootConfig;
    $file = realpath($configFile);
    if ($file === false || !is_file($file) || !is_readable($file)) {
        throw new RuntimeException('Konfigurasi database tidak tersedia.');
    }

    $documentRoot = realpath(($_SERVER['DOCUMENT_ROOT'] ?? '') ?: dirname(__DIR__));
    if ($file !== $rootConfig && $documentRoot !== false) {
        $directory = strtolower(str_replace('\\', '/', rtrim($documentRoot, '/\\'))) . '/';
        if (str_starts_with(strtolower(str_replace('\\', '/', $file)), $directory)) {
            throw new RuntimeException('Konfigurasi alternatif harus berada di luar document root.');
        }
    }

    $settings = require $file;
    if (!is_array($settings)) {
        throw new RuntimeException('Konfigurasi database tidak valid.');
    }
    return $config = $settings;
}

function database(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $config = berkatConfig();
    $host = $config['host'] ?? '';
    $port = filter_var($config['port'] ?? 3306, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
    $name = $config['database'] ?? '';
    $username = $config['username'] ?? '';
    $password = $config['password'] ?? '';
    if (!is_string($host) || !preg_match('/\A[0-9a-z.:-]+\z/i', $host)
        || $port === false || !is_string($name) || !preg_match('/\A[0-9a-z_]+\z/i', $name)
        || !is_string($username) || $username === '' || !is_string($password)) {
        throw new RuntimeException('Konfigurasi database tidak valid.');
    }

    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    $pdo->exec("SET time_zone = '+00:00'");

    return $pdo;
}
