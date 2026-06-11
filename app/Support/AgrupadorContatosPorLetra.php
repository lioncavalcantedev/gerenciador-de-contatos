<?php

declare(strict_types = 1);

namespace App\Support;

use App\Models\Contato;

/**
 * Agrupa contatos pela primeira letra do nome (UTF-8), com normalização de acentos.
 * Caracteres que não resultarem em A–Z vão para o grupo "#".
 */
final class AgrupadorContatosPorLetra
{
    /**
     * @param list<Contato> $contatos
     *
     * @return array<string, list<Contato>>
     */
    public static function agrupar(array $contatos): array
    {
        $grupos = [];

        foreach ($contatos as $contato) {
            if (! $contato instanceof Contato) {
                continue;
            }

            $letra = self::letraDeAgrupamento($contato->nome);
            $grupos[$letra]   ??= [];
            $grupos[$letra][] = $contato;
        }

        uksort($grupos, static function (string $a, string $b): int {
            if ($a === '#') {
                return 1;
            }

            if ($b === '#') {
                return -1;
            }

            return strcmp($a, $b);
        });

        return $grupos;
    }

    /**
     * Índice alfabético completo A–Z (como no Figma) e "#" opcional se houver registros nesse grupo.
     *
     * @param array<string, list<Contato>> $grupos
     *
     * @return list<string>
     */
    public static function letrasDoIndice(array $grupos): array
    {
        $letras = range('A', 'Z');

        if (! empty($grupos['#'])) {
            $letras[] = '#';
        }

        return $letras;
    }

    public static function idSecaoParaLetra(string $letra): string
    {
        return $letra === '#' ? 'secao-outros' : 'secao-' . $letra;
    }

    /**
     * @param array<string, list<Contato>> $grupos
     */
    public static function temGrupo(array $grupos, string $letra): bool
    {
        return isset($grupos[$letra]) && $grupos[$letra] !== [];
    }

    public static function letraDeAgrupamento(string $nome): string
    {
        $nome = trim($nome);

        if ($nome === '') {
            return '#';
        }

        $primeiro = mb_substr($nome, 0, 1, 'UTF-8');
        $ascii    = self::primeiraLetraLatinAscii($primeiro);

        if ($ascii !== '' && preg_match('/^[A-Z]$/', $ascii) === 1) {
            return $ascii;
        }

        return '#';
    }

    private static function primeiraLetraLatinAscii(string $char): string
    {
        $char = mb_strtoupper($char, 'UTF-8');

        if (class_exists(\Transliterator::class)) {
            $t = \Transliterator::create('Latin-ASCII');

            if ($t !== null) {
                $out = $t->transliterate($char);

                if (is_string($out) && $out !== '') {
                    $char = mb_strtoupper(mb_substr($out, 0, 1, 'UTF-8'), 'UTF-8');
                }
            }
        } elseif (class_exists(\Normalizer::class)) {
            $decomposto = \Normalizer::normalize($char, \Normalizer::FORM_D);

            if (is_string($decomposto)) {
                $semMarcas = preg_replace('/\p{M}/u', '', $decomposto);

                if (is_string($semMarcas) && $semMarcas !== '') {
                    $char = mb_strtoupper(mb_substr($semMarcas, 0, 1, 'UTF-8'), 'UTF-8');
                }
            }
        }

        return mb_substr($char, 0, 1, 'UTF-8');
    }
}
