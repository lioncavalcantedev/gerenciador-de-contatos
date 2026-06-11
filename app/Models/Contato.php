<?php

declare(strict_types = 1);

namespace App\Models;

use App\Support\Criptografador;
use Core\Database;
use RuntimeException;

class Contato
{
    public int|string|null $id = null;

    public int|string|null $usuario_id = null;

    public string $nome = '';

    public string $telefone = '';

    public string $email = '';

    public ?string $foto = null;

    public int|string $criptografado = 0;

    public ?string $email_hash = null;

    public ?string $criado_em = null;

    public ?string $atualizado_em = null;

    private const COLUNAS_SELECT = <<<'SQL'
        id, usuario_id, nome, telefone, email, foto, criptografado, email_hash, criado_em, atualizado_em
        SQL;

    /**
     * @return list<self>
     */
    public static function listarPorUsuarioOrdenadoPorNome(int $usuarioId): array
    {
        $database = self::database();

        $stmt = $database->query(
            query: 'select ' . self::COLUNAS_SELECT . ' from contatos where usuario_id = :usuario_id order by nome collate nocase asc',
            class: self::class,
            params: ['usuario_id' => $usuarioId]
        );

        /** @var list<self> */
        return $stmt->fetchAll();
    }

    public static function buscarPorIdParaUsuario(int $id, int $usuarioId): ?self
    {
        $database = self::database();

        $stmt = $database->query(
            query: 'select ' . self::COLUNAS_SELECT . ' from contatos where id = :id and usuario_id = :usuario_id limit 1',
            class: self::class,
            params: [
                'id'          => $id,
                'usuario_id' => $usuarioId,
            ]
        );

        $contato = $stmt->fetch();

        return $contato instanceof self ? $contato : null;
    }

    public static function emailHashDe(string $email): string
    {
        return hash('sha256', mb_strtolower(trim($email), 'UTF-8'));
    }

    public static function usuarioTemContatosCriptografados(int $usuarioId): bool
    {
        $database = self::database();

        $stmt = $database->query(
            query: <<<'SQL'
                select 1
                from contatos
                where usuario_id = :usuario_id
                  and criptografado = 1
                limit 1
                SQL,
            params: ['usuario_id' => $usuarioId]
        );

        return $stmt->fetch() !== false;
    }

    public static function criptografarTodosDoUsuario(int $usuarioId): int
    {
        $contatos = self::listarPorUsuarioOrdenadoPorNome($usuarioId);
        $total    = 0;

        foreach ($contatos as $contato) {
            if ((int) $contato->criptografado === 1) {
                continue;
            }

            self::criptografarRegistro($contato);
            $total++;
        }

        return $total;
    }

    public static function descriptografarCampos(self $contato): self
    {
        if ((int) $contato->criptografado !== 1) {
            return $contato;
        }

        $copia            = clone $contato;
        $copia->telefone  = Criptografador::descriptografar($contato->telefone);
        $copia->email     = Criptografador::descriptografar($contato->email);

        return $copia;
    }

    public static function criar(
        int $usuarioId,
        string $nome,
        string $telefone,
        string $email,
        ?string $foto = null
    ): int {
        $database    = self::database();
        $criptografar = self::usuarioTemContatosCriptografados($usuarioId);
        $emailHash   = self::emailHashDe($email);

        if ($criptografar) {
            $telefone = Criptografador::criptografar($telefone);
            $email    = Criptografador::criptografar($email);
        }

        $database->query(
            query: <<<'SQL'
                insert into contatos (usuario_id, nome, telefone, email, foto, criptografado, email_hash)
                values (:usuario_id, :nome, :telefone, :email, :foto, :criptografado, :email_hash)
                SQL,
            params: [
                'usuario_id'    => $usuarioId,
                'nome'          => $nome,
                'telefone'      => $telefone,
                'email'         => $email,
                'foto'          => $foto,
                'criptografado' => $criptografar ? 1 : 0,
                'email_hash'    => $emailHash,
            ]
        );

        return (int) $database->lastInsertId();
    }

    public static function atualizarFoto(int $id, int $usuarioId, string $foto): bool
    {
        $database = self::database();

        $stmt = $database->query(
            query: <<<'SQL'
                update contatos
                set foto = :foto,
                    atualizado_em = datetime('now')
                where id = :id and usuario_id = :usuario_id
                SQL,
            params: [
                'foto'       => $foto,
                'id'         => $id,
                'usuario_id' => $usuarioId,
            ]
        );

        return $stmt->rowCount() > 0;
    }

    public static function emailJaUsadoPorUsuario(
        int $usuarioId,
        string $email,
        ?int $ignorarId = null
    ): bool {
        $database  = self::database();
        $emailHash = self::emailHashDe($email);

        $sql = <<<'SQL'
            select 1
            from contatos
            where usuario_id = :usuario_id
              and email_hash = :email_hash
            SQL;

        $params = [
            'usuario_id' => $usuarioId,
            'email_hash' => $emailHash,
        ];

        if ($ignorarId !== null) {
            $sql .= ' and id != :ignorar_id';
            $params['ignorar_id'] = $ignorarId;
        }

        $sql .= ' limit 1';

        $stmt = $database->query(
            query: $sql,
            params: $params
        );

        if ($stmt->fetch() !== false) {
            return true;
        }

        if (! self::usuarioTemContatosCriptografados($usuarioId)) {
            $sqlLegado = <<<'SQL'
                select 1
                from contatos
                where usuario_id = :usuario_id
                  and criptografado = 0
                  and lower(email) = lower(:email)
                SQL;

            $paramsLegado = [
                'usuario_id' => $usuarioId,
                'email'      => $email,
            ];

            if ($ignorarId !== null) {
                $sqlLegado .= ' and id != :ignorar_id';
                $paramsLegado['ignorar_id'] = $ignorarId;
            }

            $sqlLegado .= ' limit 1';

            $stmtLegado = $database->query(
                query: $sqlLegado,
                params: $paramsLegado
            );

            return $stmtLegado->fetch() !== false;
        }

        return false;
    }

    public static function atualizar(
        int $id,
        int $usuarioId,
        string $nome,
        string $telefone,
        string $email
    ): bool {
        $database     = self::database();
        $criptografar = self::usuarioTemContatosCriptografados($usuarioId);
        $emailHash    = self::emailHashDe($email);
        $telefoneGrav = $telefone;
        $emailGrav    = $email;

        if ($criptografar) {
            $telefoneGrav = Criptografador::criptografar($telefone);
            $emailGrav    = Criptografador::criptografar($email);
        }

        $stmt = $database->query(
            query: <<<'SQL'
                update contatos
                set nome = :nome,
                    telefone = :telefone,
                    email = :email,
                    email_hash = :email_hash,
                    criptografado = :criptografado,
                    atualizado_em = datetime('now')
                where id = :id and usuario_id = :usuario_id
                SQL,
            params: [
                'nome'          => $nome,
                'telefone'      => $telefoneGrav,
                'email'         => $emailGrav,
                'email_hash'    => $emailHash,
                'criptografado' => $criptografar ? 1 : 0,
                'id'            => $id,
                'usuario_id'    => $usuarioId,
            ]
        );

        return $stmt->rowCount() > 0;
    }

    public static function excluir(int $id, int $usuarioId): bool
    {
        $database = self::database();

        $stmt = $database->query(
            query: 'delete from contatos where id = :id and usuario_id = :usuario_id',
            params: [
                'id'          => $id,
                'usuario_id' => $usuarioId,
            ]
        );

        return $stmt->rowCount() > 0;
    }

    private static function criptografarRegistro(self $contato): void
    {
        $id = (int) $contato->id;

        if ($id <= 0) {
            return;
        }

        $telefonePlano = $contato->telefone;
        $emailPlano    = $contato->email;

        try {
            $telefoneCifrado = Criptografador::criptografar($telefonePlano);
            $emailCifrado    = Criptografador::criptografar($emailPlano);
        } catch (RuntimeException) {
            return;
        }

        $emailHash = self::emailHashDe($emailPlano);

        self::database()->query(
            query: <<<'SQL'
                update contatos
                set telefone = :telefone,
                    email = :email,
                    email_hash = :email_hash,
                    criptografado = 1,
                    atualizado_em = datetime('now')
                where id = :id and usuario_id = :usuario_id and criptografado = 0
                SQL,
            params: [
                'telefone'   => $telefoneCifrado,
                'email'      => $emailCifrado,
                'email_hash' => $emailHash,
                'id'         => $id,
                'usuario_id' => (int) $contato->usuario_id,
            ]
        );
    }

    private static function database(): Database
    {
        return new Database(config('database'));
    }
}
