<?php

declare(strict_types = 1);

use App\Controllers\IndexController;
use App\Controllers\LoginController;
use App\Controllers\CadastroController;
use App\Controllers\ContatoController;
use App\Controllers\LogoutController;
use App\Middlewares\GuestMiddleware;
use App\Middlewares\AuthMiddleware;
use Core\Route;

(new Route())

    // Não autenticado ->
    ->get('/login', [LoginController::class, 'index'], GuestMiddleware::class)
    ->post('/login', [LoginController::class, 'store'], GuestMiddleware::class)
    ->get('/cadastro', [CadastroController::class,'index'], GuestMiddleware::class)
    ->post('/cadastro', [CadastroController::class,'store'], GuestMiddleware::class)
    
    // Autenticado ->
    ->get('/', IndexController::class, AuthMiddleware::class)
    ->post('/contatos', [ContatoController::class, 'store'], AuthMiddleware::class)
    ->post('/contatos/ocultar', [ContatoController::class, 'ocultar'], AuthMiddleware::class)
    ->get('/contatos/{id}', [ContatoController::class, 'show'], AuthMiddleware::class)
    ->post('/contatos/{id}/visualizar', [ContatoController::class, 'visualizar'], AuthMiddleware::class)
    ->put('/contatos/{id}', [ContatoController::class, 'update'], AuthMiddleware::class)
    ->delete('/contatos/{id}', [ContatoController::class, 'destroy'], AuthMiddleware::class)
    ->get('/logout', LogoutController::class, AuthMiddleware::class)

    ->run();
