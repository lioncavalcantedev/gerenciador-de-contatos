<?php

declare(strict_types = 1);

namespace App\Support;

/**
 * Máscara brasileira: (XX) XXXX-XXXX (10 dígitos) ou (XX) XXXXX-XXXX (11 dígitos).
 */
final class FormatadorTelefone
{
    public static function soDigitos(string $valor): string
    {
        return preg_replace('/\D+/', '', $valor) ?? '';
    }

    public static function formatar(string $valor): string
    {
        $digitos = self::soDigitos($valor);

        if ($digitos === '') {
            return '';
        }

        if (strlen($digitos) === 10) {
            return sprintf(
                '(%s) %s-%s',
                substr($digitos, 0, 2),
                substr($digitos, 2, 4),
                substr($digitos, 6, 4)
            );
        }

        if (strlen($digitos) === 11) {
            return sprintf(
                '(%s) %s-%s',
                substr($digitos, 0, 2),
                substr($digitos, 2, 5),
                substr($digitos, 7, 4)
            );
        }

        return $valor;
    }
}
