<?php
declare(strict_types=1);

class DB
{
    private static ?PDO $instance = null;

    private function __construct() {}

    public static function getConnection(array $config = []): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $host = $config['host'] ?? '127.0.0.1';
        $db   = $config['name'] ?? 'dwes';
        $user = $config['user'] ?? 'dwes';
        $pass = $config['pass'] ?? 'dwes123';
        $charset = $config['charset'] ?? 'utf8mb4';

        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $host, $db, $charset);

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        return new PDO($dsn, $user, $pass, $options);;
    }
}
