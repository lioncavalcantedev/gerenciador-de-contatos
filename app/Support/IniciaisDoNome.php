<?php

declare(strict_types = 1);

namespace App\Support;

final class IniciaisDoNome
{
    public static function de(string $nome): string
    {
        $nome = trim($nome);

        if ($nome === '') {
            return '?';
        }

        $partes = preg_split('/\s+/u', $nome, -1, PREG_SPLIT_NO_EMPTY);

        if ($partes === false || $partes === []) {
            return '?';
        }

        if (count($partes) >= 2) {
            $a = mb_substr($partes[0], 0, 1, 'UTF-8');
            $b = mb_substr($partes[count($partes) - 1], 0, 1, 'UTF-8');

            return mb_strtoupper($a . $b, 'UTF-8');
        }

        return mb_strtoupper(mb_substr($partes[0], 0, 1, 'UTF-8'), 'UTF-8');
    }
}
