<?php

require_once __DIR__ . "/env.php";
class Connection
{
    public static function createConn(): PDO{
        $dsn = match (DB_TYPE) {
            'mysql' => sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME),
            default => throw new InvalidArgumentException("Tipus no es soporta"),
        };

        return new PDO($dsn, DB_USER, DB_PASSWORD, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}