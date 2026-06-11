<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Models\Usuario;
use Core\Validacao;

class LoginController
{
    public function index()
    {
        return view('login.view', $this->dadosView(), 'guest');
    }

    public function store()
    {
        $validacao = Validacao::validar([
            'email' => ['required', 'email'],
            'senha' => ['required'],
        ], request()->postAll());

        if ($validacao->naoPassou()) {
            return view('login.view', $this->dadosView(), 'guest');
        }

        $usuario = Usuario::buscarPorEmail((string) request()->post('email'));

        if (! $usuario || ! password_verify((string) request()->post('senha'), (string) $usuario->senha)) {
            flash()->push('validacoes', ['email' => ['E-mail ou senha incorretos.']]);

            return view('login.view', $this->dadosView(), 'guest');
        }

        session_regenerate_id(true);
        $_SESSION['auth'] = $usuario;

        return redirect('/');
    }

    private function dadosView(): array
    {
        $campos = ['email', 'senha'];
        $validacoes = flash()->get('validacoes');
        $validacoes = is_array($validacoes) ? $validacoes : [];

        return [
            'errosOrdenados'   => erros_validacao_ordenados($campos, $validacoes),
            'validacoesCampos' => $validacoes,
        ];
    }
}
