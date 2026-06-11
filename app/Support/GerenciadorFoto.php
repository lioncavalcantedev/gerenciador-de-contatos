<?php

declare(strict_types = 1);

namespace App\Support;

final class GerenciadorFoto
{
    private const MAX_BYTES = 2_097_152;

    /** @var array<string, string> */
    private const MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Valida o arquivo enviado no campo `foto`.
     * Retorna null se não há arquivo ou se o arquivo é válido.
     * Retorna uma string de erro se o arquivo é inválido.
     */
    public static function validarArquivo(): ?string
    {
        if (! self::foiEnviado()) {
            return null;
        }

        $arquivo = $_FILES['foto'];

        if (! is_array($arquivo)) {
            return 'Arquivo de foto inválido.';
        }

        $erro = (int) ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($erro === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($erro !== UPLOAD_ERR_OK) {
            return 'Falha ao enviar a foto.';
        }

        if ((int) ($arquivo['size'] ?? 0) > self::MAX_BYTES) {
            return 'A foto deve ter no máximo 2 MB.';
        }

        $tmp = (string) ($arquivo['tmp_name'] ?? '');

        if ($tmp === '' || ! is_uploaded_file($tmp)) {
            return 'Arquivo de foto inválido.';
        }

        $mime = self::mimeReal($tmp);

        if ($mime === null || ! array_key_exists($mime, self::MIMES)) {
            return 'Use uma imagem JPEG, PNG ou WebP.';
        }

        return null;
    }

    /**
     * Retorna true somente se um arquivo foi enviado, passou sem erros e é válido.
     */
    public static function eValido(): bool
    {
        return self::foiEnviado() && self::validarArquivo() === null;
    }

    /**
     * Move o arquivo enviado para o diretório do usuário.
     * Retorna o caminho web (/uploads/...) em caso de sucesso, ou null em caso de falha.
     */
    public static function salvar(int $usuarioId, int $contatoId): ?string
    {
        $arquivo = $_FILES['foto'] ?? null;

        if (! is_array($arquivo)) {
            return null;
        }

        $tmp = (string) ($arquivo['tmp_name'] ?? '');

        if ($tmp === '' || ! is_uploaded_file($tmp)) {
            return null;
        }

        $mime = self::mimeReal($tmp);

        if ($mime === null || ! isset(self::MIMES[$mime])) {
            return null;
        }

        $ext     = self::MIMES[$mime];
        $dirAbs  = base_path("public/uploads/contatos/{$usuarioId}");
        $nomeArq = "{$contatoId}.{$ext}";
        $destAbs = "{$dirAbs}/{$nomeArq}";
        $destWeb = "/uploads/contatos/{$usuarioId}/{$nomeArq}";

        if (! is_dir($dirAbs) && ! mkdir($dirAbs, 0755, true) && ! is_dir($dirAbs)) {
            return null;
        }

        if (! move_uploaded_file($tmp, $destAbs)) {
            return null;
        }

        return $destWeb;
    }

    /**
     * Remove o arquivo de foto do disco, validando path traversal antes de excluir.
     */
    public static function removerDoDisco(string $fotoWeb, int $usuarioId): void
    {
        if ($fotoWeb === '' || ! str_starts_with($fotoWeb, '/uploads/contatos/')) {
            return;
        }

        $dirPermitido = realpath(base_path("public/uploads/contatos/{$usuarioId}"));

        if ($dirPermitido === false) {
            return;
        }

        $caminhoAbs = realpath(base_path('public' . $fotoWeb));

        if ($caminhoAbs === false || ! str_starts_with($caminhoAbs, $dirPermitido . DIRECTORY_SEPARATOR)) {
            return;
        }

        if (is_file($caminhoAbs)) {
            unlink($caminhoAbs);
        }
    }

    private static function foiEnviado(): bool
    {
        return isset($_FILES['foto'])
            && is_array($_FILES['foto'])
            && (int) ($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    private static function mimeReal(string $caminho): ?string
    {
        if (! is_readable($caminho)) {
            return null;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($finfo === false) {
            return null;
        }

        $mime = finfo_file($finfo, $caminho);

        return is_string($mime) && $mime !== '' ? $mime : null;
    }
}
