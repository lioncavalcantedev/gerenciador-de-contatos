<?php

declare(strict_types = 1);

function base_path(string $path): string
{
    return __DIR__ . '/../' . $path;
}

function request()
{
    return new Core\Request();
}

function route_param(string $key, mixed $default = null): mixed
{
    $params = Core\Route::params();

    return array_key_exists($key, $params) ? $params[$key] : $default;
}

function abort(int $code): void
{
    http_response_code($code);

    view((string) $code);

    exit();
}

function view(string $view, array $data = [], string $template = 'app')
{
    foreach ($data as $key => $value) {
        $$key = $value;
    }

    $viewPath = base_path("views/{$view}.php");

    ob_start();
    require $viewPath;
    $content = ob_get_clean();

    require base_path("views/template/{$template}.php");
}

function redirect(string $uri): void
{
    header('Location: ' . $uri);
    exit;
}

/**
 * @param array<string, mixed> $data
 */
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($data, JSON_UNESCAPED_UNICODE);

    exit;
}

function auth(): mixed
{
    if (! isset($_SESSION['auth'])) {
        return null;
    }

    return $_SESSION['auth'];
}

function flash(): Core\Flash
{
    return new Core\Flash();
}

function erros_validacao_ordenados(array $campos, ?array $validacoes = null): array
{
    if ($validacoes === null) {
        $validacoes = flash()->get('validacoes');
        $validacoes = is_array($validacoes) ? $validacoes : [];
    }

    $errosOrdenados = [];
    foreach ($campos as $campo) {
        if (! empty($validacoes[$campo])) {
            foreach ($validacoes[$campo] as $erro) {
                $errosOrdenados[] = $erro;
            }
        }
    }

    return $errosOrdenados;
}

function old_input(string $key): string
{
    $v = request()->post($key);

    if ($v === null || is_array($v)) {
        return '';
    }

    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function config(?string $chave = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = require base_path('/config/config.php');
    }

    if ($chave === null || $chave === '') {
        return $config;
    }

    $tmp = $config;
    foreach (explode('.', $chave) as $segmento) {
        if (! is_array($tmp) || ! array_key_exists($segmento, $tmp)) {
            return null;
        }
        $tmp = $tmp[$segmento];
    }

    return $tmp;
}

function env(string $key, mixed $default = null): mixed
{
    static $env = null;

    if ($env === null) {
        $caminho = base_path('.env');
        $parseado = is_readable($caminho) ? parse_ini_file($caminho) : false;
        $env = is_array($parseado) ? $parseado : [];
    }

    return array_key_exists($key, $env) ? $env[$key] : $default;
}
