<?php

declare(strict_types = 1);

namespace App\Support;

use RuntimeException;

final class Criptografador
{
    private const METODO = 'aes-256-cbc';

    private const TAMANHO_HMAC = 64;

    public static function criptografar(string $texto): string
    {
        if ($texto === '') {
            return '';
        }

        $primeiraChave = self::primeiraChave();
        $segundaChave  = self::segundaChave();
        $ivLength      = openssl_cipher_iv_length(self::METODO);

        if ($ivLength === false) {
            throw new RuntimeException('Não foi possível obter o tamanho do IV.');
        }

        $iv              = openssl_random_pseudo_bytes($ivLength);
        $primeiroCifrado = openssl_encrypt($texto, self::METODO, $primeiraChave, OPENSSL_RAW_DATA, $iv);

        if ($primeiroCifrado === false) {
            throw new RuntimeException('Falha ao criptografar o texto.');
        }

        $hmac = hash_hmac('sha3-512', $primeiroCifrado, $segundaChave, true);

        return base64_encode($iv . $hmac . $primeiroCifrado);
    }

    public static function descriptografar(string $payload): string
    {
        if ($payload === '') {
            return '';
        }

        $primeiraChave = self::primeiraChave();
        $segundaChave  = self::segundaChave();
        $mix           = base64_decode($payload, true);

        if ($mix === false) {
            throw new RuntimeException('Payload de criptografia inválido.');
        }

        $ivLength = openssl_cipher_iv_length(self::METODO);

        if ($ivLength === false) {
            throw new RuntimeException('Não foi possível obter o tamanho do IV.');
        }

        $tamanhoMinimo = $ivLength + self::TAMANHO_HMAC;

        if (strlen($mix) < $tamanhoMinimo) {
            throw new RuntimeException('Payload de criptografia incompleto.');
        }

        $iv              = substr($mix, 0, $ivLength);
        $hmac            = substr($mix, $ivLength, self::TAMANHO_HMAC);
        $primeiroCifrado = substr($mix, $ivLength + self::TAMANHO_HMAC);
        $hmacEsperado    = hash_hmac('sha3-512', $primeiroCifrado, $segundaChave, true);

        if (! hash_equals($hmac, $hmacEsperado)) {
            throw new RuntimeException('Integridade do payload inválida.');
        }

        $texto = openssl_decrypt($primeiroCifrado, self::METODO, $primeiraChave, OPENSSL_RAW_DATA, $iv);

        if ($texto === false) {
            throw new RuntimeException('Falha ao descriptografar o texto.');
        }

        return $texto;
    }

    private static function primeiraChave(): string
    {
        $bruto = (string) config('security.first_key', '');

        if ($bruto === '') {
            throw new RuntimeException('ENCRYPT_FIRST_KEY não configurada.');
        }

        $decodificado = base64_decode($bruto, true);

        return $decodificado !== false ? $decodificado : $bruto;
    }

    private static function segundaChave(): string
    {
        $bruto = (string) config('security.second_key', '');

        if ($bruto === '') {
            throw new RuntimeException('ENCRYPT_SECOND_KEY não configurada.');
        }

        $decodificado = base64_decode($bruto, true);

        return $decodificado !== false ? $decodificado : $bruto;
    }
}
