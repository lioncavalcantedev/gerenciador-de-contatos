<?php

declare(strict_types = 1);

namespace Core;

use PDO;
use PDOStatement;

class Database
{
    private PDO $db;

    public function __construct(array $config)
    {
        $driver = (string) ($config['driver'] ?? '');
        $dsn = $this->getDsn($config);

        $usuario = null;
        $senha = null;

        if ($driver !== 'sqlite') {
            $usuario = $config['user'] ?? $config['username'] ?? null;
            $senha = $config['password'] ?? $config['pass'] ?? null;
        }

        $this->db = new PDO($dsn, $usuario, $senha, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    private function getDsn(array $config): string
    {
        $driver = (string) ($config['driver'] ?? '');

        unset($config['driver']);

        if ($driver === 'sqlite') {
            return $driver . ':' . ($config['database'] ?? '');
        }

        unset($config['user'], $config['username'], $config['password'], $config['pass']);

        return $driver . ':' . http_build_query($config, '', ';');
    }

    public function query(string $query, ?string $class = null, array $params = []): PDOStatement
    {
        $prepare = $this->db->prepare($query);

        if ($class !== null) {
            $prepare->setFetchMode(PDO::FETCH_CLASS, $class);
        }

        $prepare->execute($params);

        return $prepare;
    }

    public function lastInsertId(): string
    {
        return $this->db->lastInsertId();
    }
}
