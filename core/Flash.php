<?php

declare(strict_types = 1);

namespace Core;

class Flash
{
    private const PREFIX = 'flash_';

    public function push(string $chave, mixed $valor): void
    {
        $_SESSION[$this->sessionKey($chave)] = $valor;
    }

    public function get(string $chave, mixed $default = null): mixed
    {
        $sessionKey = $this->sessionKey($chave);

        if (! isset($_SESSION[$sessionKey])) {
            return $default;
        }

        $valor = $_SESSION[$sessionKey];

        unset($_SESSION[$sessionKey]);

        return $valor;
    }

    private function sessionKey(string $chave): string
    {
        return self::PREFIX . $chave;
    }
}
