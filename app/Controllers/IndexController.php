<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Models\Contato;
use App\Support\AgrupadorContatosPorLetra;
use App\Support\PrivacidadeContatos;

class IndexController
{
    public function __invoke()
    {
        $usuario   = auth();
        $usuarioId = (int) $usuario->id;

        $emailUsuario     = (string) $usuario->email;
        $contatos         = Contato::listarPorUsuarioOrdenadoPorNome($usuarioId);
        $contatosPorLetra = AgrupadorContatosPorLetra::agrupar($contatos);
        $letrasIndice     = AgrupadorContatosPorLetra::letrasDoIndice($contatosPorLetra);
        $estadoPrivacidade = PrivacidadeContatos::estadoDaRequisicao($emailUsuario);

        return view('index.view', [
            'usuario'            => $usuario,
            'emailUsuario'       => $emailUsuario,
            'contatosPorLetra'   => $contatosPorLetra,
            'letrasIndice'       => $letrasIndice,
            'estadoPrivacidade'  => $estadoPrivacidade,
            'indiceAtivo'        => true,
        ], 'app');
    }
}
