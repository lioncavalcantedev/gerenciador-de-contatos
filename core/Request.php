<?php

declare(strict_types = 1);

namespace Core;

class Request
{
    public function get(string $key, mixed $default = null): mixed
    {
        return isset($_GET[$key]) ? $_GET[$key] : $default;
    }

    public function post(string $key, mixed $default = null): mixed
    {
        return isset($_POST[$key]) ? $_POST[$key] : $default;
    }

    /** @return array<string, mixed> */
    public function postAll(): array
    {
        return $_POST;
    }
}
