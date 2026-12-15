<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

final class Connection
{
    private static ?PDO $connection = null;

    public static function get(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $driver = strtolower(self::requiredEnv('DB_DRIVER'));
        $host = self::requiredEnv('DB_HOST');
        $database = self::requiredEnv('DB_NAME');
        $user = self::requiredEnv('DB_USER');
        $password = self::requiredEnv('DB_PASSWORD');

        $dsn = match ($driver) {
            'mysql' => self::mysqlDsn($host, $database),
            'sqlsrv' => self::sqlServerDsn($host, $database),
            default => throw new \RuntimeException('DB_DRIVER deve ser mysql ou sqlsrv.'),
        };

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        if ($driver === 'mysql') {
            $options[PDO::ATTR_EMULATE_PREPARES] = false;
        }

        self::$connection = new PDO($dsn, $user, $password, $options);

        return self::$connection;
    }

    private static function mysqlDsn(string $host, string $database): string
    {
        $port = self::env('DB_PORT', '3306');

        return "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
    }

    private static function sqlServerDsn(string $host, string $database): string
    {
        $port = self::env('DB_PORT', '1433');
        $encrypt = self::booleanEnv('DB_ENCRYPT', true) ? '1' : '0';
        $trustCertificate = self::booleanEnv('DB_TRUST_SERVER_CERTIFICATE', false) ? '1' : '0';

        return "sqlsrv:Server={$host},{$port};Database={$database};Encrypt={$encrypt};TrustServerCertificate={$trustCertificate}";
    }

    private static function requiredEnv(string $name): string
    {
        $value = getenv($name);

        if ($value === false || trim($value) === '') {
            throw new \RuntimeException("Variavel obrigatoria nao configurada: {$name}");
        }

        return trim($value);
    }

    private static function env(string $name, string $default): string
    {
        $value = getenv($name);

        return $value === false || trim($value) === '' ? $default : trim($value);
    }

    private static function booleanEnv(string $name, bool $default): bool
    {
        $value = getenv($name);

        if ($value === false || trim($value) === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}
