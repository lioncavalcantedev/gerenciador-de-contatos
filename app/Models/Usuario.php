<?php

declare(strict_types = 1);

namespace App\Models;

use Core\Database;

class Usuario
{
    public int|string|null $id = null;

    public string $nome = '';

    public string $email = '';

    public string $senha = '';

    public static function criar(string $nome, string $email, string $senhaPlana): void
    {
        $database = self::database();

        $database->query(
            query: 'insert into usuarios (nome, email, senha) values (:nome, :email, :senha)',
            params: [
                'nome'  => $nome,
                'email' => $email,
                'senha' => self::gerarHashSenha($senhaPlana),
            ]
        );
    }

    public static function buscarPorEmail(string $email): ?self
    {
        $database = self::database();

        $stmt = $database->query(
            query: 'select id, nome, email, senha from usuarios where email = :email limit 1',
            class: self::class,
            params: ['email' => $email]
        );

        $usuario = $stmt->fetch();

        return $usuario instanceof self ? $usuario : null;
    }

    private static function database(): Database
    {
        return new Database(config('database'));
    }

    private static function gerarHashSenha(string $senhaPlana): string
    {
        return password_hash($senhaPlana, PASSWORD_DEFAULT);
    }
}
