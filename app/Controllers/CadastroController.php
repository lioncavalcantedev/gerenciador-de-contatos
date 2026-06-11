<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Models\Usuario;
use Core\Validacao;

class CadastroController
{
    public function index()
    {
        return view('cadastro.view', $this->dadosView(), 'guest');
    }

    public function store()
    {
        $validacao = Validacao::validar([
            'nome'  => ['required'],
            'email' => ['required', 'email', 'unique:usuarios'],
            'senha' => ['required', 'min:8', 'max:30', 'strong'],
            'senha_confirmacao' => ['required', 'confirmed'],
        ], request()->postAll());

        if ($validacao->naoPassou()) {
            return view('cadastro.view', $this->dadosView(), 'guest');
        }

        Usuario::criar(
            (string) request()->post('nome'),
            (string) request()->post('email'),
            (string) request()->post('senha')
        );

        flash()->push('sucesso', 'Registrado com sucesso! 👍');

        return redirect('/login');
    }

    private function dadosView(): array
    {
        $campos = ['nome', 'email', 'senha', 'senha_confirmacao'];
        $validacoes = flash()->get('validacoes');
        $validacoes = is_array($validacoes) ? $validacoes : [];

        return [
            'errosOrdenados'   => erros_validacao_ordenados($campos, $validacoes),
            'validacoesCampos' => $validacoes,
        ];
    }
}
