<?php

declare(strict_types = 1);

namespace App\Support;

use App\Models\Contato;

final class PrivacidadeContatos
{
    public const COOKIE_NOME = 'gc_privacidade';

    public const TAMANHO_MASCARA_TELEFONE = 11;

    public const TAMANHO_MASCARA_EMAIL = 26;

    /**
     * @return array{mascarada: bool, desmascarados: list<int>}
     */
    public static function estadoDaRequisicao(string $emailUsuario): array
    {
        $vazio = ['mascarada' => false, 'desmascarados' => []];

        if ($emailUsuario === '') {
            return $vazio;
        }

        $bruto = $_COOKIE[self::COOKIE_NOME] ?? '';

        if ($bruto === '') {
            return $vazio;
        }

        $dados = json_decode($bruto, true);

        if (! is_array($dados)) {
            return $vazio;
        }

        $emailCookie = isset($dados['e']) ? (string) $dados['e'] : '';

        if ($emailCookie !== $emailUsuario) {
            return $vazio;
        }

        $desmascarados = [];

        if (isset($dados['desmascarados']) && is_array($dados['desmascarados'])) {
            foreach ($dados['desmascarados'] as $id) {
                $idInt = (int) $id;

                if ($idInt > 0) {
                    $desmascarados[] = $idInt;
                }
            }
        }

        return [
            'mascarada'     => ! empty($dados['mascarada']),
            'desmascarados' => $desmascarados,
        ];
    }

    /**
     * @param array{mascarada: bool, desmascarados: list<int>} $estado
     */
    public static function contatoDeveMascarar(int $contatoId, array $estado): bool
    {
        if ($contatoId <= 0 || ! $estado['mascarada']) {
            return false;
        }

        return ! in_array($contatoId, $estado['desmascarados'], true);
    }

    public static function mascaraTelefone(): string
    {
        return str_repeat('*', self::TAMANHO_MASCARA_TELEFONE);
    }

    public static function mascaraEmail(): string
    {
        return str_repeat('*', self::TAMANHO_MASCARA_EMAIL);
    }

    public static function contatoEstaCriptografado(Contato $contato): bool
    {
        return (int) ($contato->criptografado ?? 0) === 1;
    }

    /**
     * @param array{mascarada: bool, desmascarados: list<int>} $estado
     *
     * @return array{
     *     mascarado: bool,
     *     telefone: string,
     *     email: string,
     *     busca: string,
     *     expor_dados_attr: bool
     * }
     */
    public static function dadosExibicaoContato(Contato $contato, array $estado): array
    {
        $contatoId        = (int) $contato->id;
        $estaCriptografado = self::contatoEstaCriptografado($contato);
        $deveMascarar     = self::contatoDeveMascarar($contatoId, $estado);

        if ($estaCriptografado) {
            $podeRevelar = $estado['mascarada']
                && in_array($contatoId, $estado['desmascarados'], true);

            if (! $podeRevelar) {
                return [
                    'mascarado'        => true,
                    'telefone'         => self::mascaraTelefone(),
                    'email'            => self::mascaraEmail(),
                    'busca'            => mb_strtolower($contato->nome, 'UTF-8'),
                    'expor_dados_attr' => false,
                ];
            }

            $legivel = Contato::descriptografarCampos($contato);

            return [
                'mascarado'        => false,
                'telefone'         => $legivel->telefone,
                'email'            => $legivel->email,
                'busca'            => mb_strtolower(
                    $contato->nome . ' ' . $legivel->telefone . ' ' . $legivel->email,
                    'UTF-8'
                ),
                'expor_dados_attr' => true,
            ];
        }

        if ($deveMascarar) {
            return [
                'mascarado'        => true,
                'telefone'         => self::mascaraTelefone(),
                'email'            => self::mascaraEmail(),
                'busca'            => mb_strtolower(
                    $contato->nome . ' ' . $contato->telefone . ' ' . $contato->email,
                    'UTF-8'
                ),
                'expor_dados_attr' => true,
            ];
        }

        return [
            'mascarado'        => false,
            'telefone'         => $contato->telefone,
            'email'            => $contato->email,
            'busca'            => mb_strtolower(
                $contato->nome . ' ' . $contato->telefone . ' ' . $contato->email,
                'UTF-8'
            ),
            'expor_dados_attr' => true,
        ];
    }
}
