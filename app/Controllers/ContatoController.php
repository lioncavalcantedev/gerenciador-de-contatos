<?php

declare(strict_types = 1);

namespace App\Controllers;

use App\Models\Contato;
use App\Support\AgrupadorContatosPorLetra;
use App\Support\FormatadorTelefone;
use App\Support\GerenciadorFoto;
use App\Support\IniciaisDoNome;
use Core\Validacao;

class ContatoController
{
    /** @var array<string, list<string>> */
    private const REGRAS_CAMPOS_CONTATO = [
        'nome'     => ['required', 'min:2', 'max:120'],
        'telefone' => ['required', 'telefone'],
        'email'    => ['required', 'email'],
    ];

    public function store(): never
    {
        $usuario   = auth();
        $usuarioId = (int) $usuario->id;
        $dados     = request()->postAll();

        $validacao = Validacao::validar(self::REGRAS_CAMPOS_CONTATO, $dados);

        $nome     = trim((string) ($dados['nome'] ?? ''));
        $telefone = trim((string) ($dados['telefone'] ?? ''));
        $email    = trim((string) ($dados['email'] ?? ''));

        if ($email !== '' && Contato::emailJaUsadoPorUsuario($usuarioId, $email)) {
            $validacao->validacoes['email'][] = 'Este e-mail já está cadastrado em seus contatos.';
        }

        $erroFoto = GerenciadorFoto::validarArquivo();

        if ($erroFoto !== null) {
            $validacao->validacoes['foto'][] = $erroFoto;
        }

        if (count($validacao->validacoes) > 0) {
            json_response([
                'ok'     => false,
                'errors' => $validacao->validacoes,
            ], 422);
        }

        $telefone = FormatadorTelefone::formatar($telefone);

        $id = Contato::criar($usuarioId, $nome, $telefone, $email);

        $fotoUrl = null;

        if (GerenciadorFoto::eValido()) {
            $caminhoSalvo = GerenciadorFoto::salvar($usuarioId, $id);

            if ($caminhoSalvo === null) {
                Contato::excluir($id, $usuarioId);

                json_response([
                    'ok'     => false,
                    'errors' => ['foto' => ['Não foi possível salvar a foto. Tente outro arquivo.']],
                ], 422);
            }

            Contato::atualizarFoto($id, $usuarioId, $caminhoSalvo);
            $fotoUrl = $caminhoSalvo;
        }

        json_response([
            'ok'      => true,
            'contato' => $this->contatoParaJson(
                $this->contatoRespostaDeCampos($id, $nome, $telefone, $email, $fotoUrl),
                incluirLetra: true
            ),
        ], 201);
    }

    public function ocultar(): never
    {
        $usuarioId = (int) auth()->id;

        $criptografados = Contato::criptografarTodosDoUsuario($usuarioId);

        json_response([
            'ok'             => true,
            'criptografados' => $criptografados,
        ]);
    }

    public function show(): never
    {
        $usuarioId = (int) auth()->id;
        $id        = (int) route_param('id', 0);

        if ($id <= 0) {
            $this->abortContatoNaoEncontrado();
        }

        $contato = Contato::buscarPorIdParaUsuario($id, $usuarioId);

        if ($contato === null) {
            $this->abortContatoNaoEncontrado();
        }

        json_response([
            'ok'      => true,
            'contato' => $this->contatoParaJson(Contato::descriptografarCampos($contato)),
        ]);
    }

    public function visualizar(): never
    {
        $usuario   = auth();
        $usuarioId = (int) $usuario->id;
        $id        = (int) route_param('id', 0);
        $senha     = (string) request()->post('senha', '');

        if ($id <= 0) {
            $this->abortContatoNaoEncontrado();
        }

        if ($senha === '') {
            json_response([
                'ok'     => false,
                'errors' => ['senha' => ['Informe sua senha.']],
            ], 422);
        }

        if (! password_verify($senha, (string) $usuario->senha)) {
            json_response([
                'ok'     => false,
                'errors' => ['senha' => ['Senha incorreta.']],
            ], 422);
        }

        $contato = Contato::buscarPorIdParaUsuario($id, $usuarioId);

        if ($contato === null) {
            $this->abortContatoNaoEncontrado();
        }

        json_response([
            'ok'      => true,
            'contato' => $this->contatoParaJson(Contato::descriptografarCampos($contato)),
        ]);
    }

    public function update(): never
    {
        $usuario   = auth();
        $usuarioId = (int) $usuario->id;
        $id        = (int) route_param('id', 0);
        $dados     = request()->postAll();

        if ($id <= 0) {
            $this->abortContatoNaoEncontrado();
        }

        $contato = Contato::buscarPorIdParaUsuario($id, $usuarioId);

        if ($contato === null) {
            $this->abortContatoNaoEncontrado();
        }

        $validacao = Validacao::validar(self::REGRAS_CAMPOS_CONTATO, $dados);

        $nome     = trim((string) ($dados['nome'] ?? ''));
        $telefone = trim((string) ($dados['telefone'] ?? ''));
        $email    = trim((string) ($dados['email'] ?? ''));

        if ($email !== '' && Contato::emailJaUsadoPorUsuario($usuarioId, $email, $id)) {
            $validacao->validacoes['email'][] = 'Este e-mail já está cadastrado em seus contatos.';
        }

        $erroFoto = GerenciadorFoto::validarArquivo();

        if ($erroFoto !== null) {
            $validacao->validacoes['foto'][] = $erroFoto;
        }

        if (count($validacao->validacoes) > 0) {
            json_response([
                'ok'     => false,
                'errors' => $validacao->validacoes,
            ], 422);
        }

        $telefone = FormatadorTelefone::formatar($telefone);

        Contato::atualizar($id, $usuarioId, $nome, $telefone, $email);

        $fotoUrl = ($contato->foto !== null && $contato->foto !== '') ? $contato->foto : null;

        if (GerenciadorFoto::eValido()) {
            $caminhoSalvo = GerenciadorFoto::salvar($usuarioId, $id);

            if ($caminhoSalvo === null) {
                json_response([
                    'ok'     => false,
                    'errors' => ['foto' => ['Não foi possível salvar a foto. Tente outro arquivo.']],
                ], 422);
            }

            Contato::atualizarFoto($id, $usuarioId, $caminhoSalvo);
            $fotoUrl = $caminhoSalvo;
        }

        json_response([
            'ok'      => true,
            'contato' => $this->contatoParaJson(
                $this->contatoRespostaDeCampos($id, $nome, $telefone, $email, $fotoUrl),
                incluirLetra: true
            ),
        ]);
    }

    public function destroy(): never
    {
        $usuarioId = (int) auth()->id;
        $id        = (int) route_param('id', 0);

        if ($id <= 0) {
            $this->abortContatoNaoEncontrado();
        }

        $contato = Contato::buscarPorIdParaUsuario($id, $usuarioId);

        if ($contato === null) {
            $this->abortContatoNaoEncontrado();
        }

        if ($contato->foto !== null && $contato->foto !== '') {
            GerenciadorFoto::removerDoDisco($contato->foto, $usuarioId);
        }

        if (! Contato::excluir($id, $usuarioId)) {
            $this->abortContatoNaoEncontrado();
        }

        json_response(['ok' => true]);
    }

    private function abortContatoNaoEncontrado(): never
    {
        json_response(['ok' => false, 'errors' => ['geral' => ['Contato não encontrado.']]], 404);
    }

    private function contatoRespostaDeCampos(
        int $id,
        string $nome,
        string $telefone,
        string $email,
        ?string $fotoUrl
    ): Contato {
        $contato          = new Contato();
        $contato->id      = $id;
        $contato->nome    = $nome;
        $contato->telefone = $telefone;
        $contato->email   = $email;
        $contato->foto    = $fotoUrl;

        return $contato;
    }

    /**
     * @return array{
     *     id: int,
     *     nome: string,
     *     telefone: string,
     *     email: string,
     *     iniciais: string,
     *     foto_url: string|null,
     *     letra?: string
     * }
     */
    private function contatoParaJson(Contato $contato, bool $incluirLetra = false): array
    {
        $fotoUrl = ($contato->foto !== null && $contato->foto !== '') ? $contato->foto : null;

        $dados = [
            'id'       => (int) $contato->id,
            'nome'     => $contato->nome,
            'telefone' => $contato->telefone,
            'email'    => $contato->email,
            'iniciais' => IniciaisDoNome::de($contato->nome),
            'foto_url' => $fotoUrl,
        ];

        if ($incluirLetra) {
            $dados['letra'] = AgrupadorContatosPorLetra::letraDeAgrupamento($contato->nome);
        }

        return $dados;
    }
}
