<?php

declare(strict_types = 1);

namespace Core;

class Validacao
{
    public array $validacoes = [];

    public static function validar(array $regras, array $dados): self
    {
        $validacao = new self();

        foreach ($regras as $campo => $regrasDoCampo) {
            foreach ($regrasDoCampo as $regra) {
                $valorDoCampo = (string) ($dados[$campo] ?? '');

                if ($regra === 'confirmed') {
                    $validacao->confirmed($campo, $dados);
                } elseif (str_contains($regra, ':')) {
                    $temp = explode(':', $regra);

                    $regra = $temp[0];

                    $regraAr = $temp[1];

                    if (in_array($regra, ['min', 'max'], true)) {
                        $validacao->$regra((int) $regraAr, $campo, $valorDoCampo);
                    } else {
                        $validacao->$regra($regraAr, $campo, $valorDoCampo);
                    }
                } else {
                    $validacao->$regra($campo, $valorDoCampo);
                }
            }
        }

        return $validacao;
    }

    private function required(string $campo, string $valor): void
    {
        if (strlen($valor) == 0) {
            $this->addError($campo, "O $campo é obrigatório.");
        }
    }

    private function email(string $campo, string $valor): void
    {
        if (! filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            $this->addError($campo, "O $campo é inválido.");
        }
    }

    private function confirmed(string $campo, array $dados): void
    {
        if (str_ends_with($campo, '_confirmacao')) {
            $base = substr($campo, 0, -strlen('_confirmacao'));
            $valorPrincipal = (string) ($dados[$base] ?? '');
            $valorConfirmacao = (string) ($dados[$campo] ?? '');
        } elseif (str_ends_with($campo, '_confirmation')) {
            $base = substr($campo, 0, -strlen('_confirmation'));
            $valorPrincipal = (string) ($dados[$base] ?? '');
            $valorConfirmacao = (string) ($dados[$campo] ?? '');
        } else {
            $valorPrincipal = (string) ($dados[$campo] ?? '');
            $valorConfirmacao = (string) ($dados[$campo . '_confirmacao'] ?? $dados[$campo . '_confirmation'] ?? '');
        }

        if ($valorPrincipal !== $valorConfirmacao) {
            $this->addError($campo, 'A senha de confirmação está diferente.');
        }
    }

    private function unique(string $tabela, string $campo, string $valor): void
    {
        if (strlen($valor) == 0) {
            return;
        }

        $db = new Database(config('database'));

        $resultado = $db->query(
            query: "select * from $tabela where $campo = :valor",
            params: ['valor' => $valor]
        )->fetch();

        if ($resultado) {
            $this->addError($campo, "O $campo já está sendo usado.");
        }
    }

    private function min(int $min, string $campo, string $valor): void
    {
        if (strlen($valor) < $min) {
            $this->addError($campo, "A $campo precisa ter um mínimo de $min caracteres.");
        }
    }

    private function max(int $max, string $campo, string $valor): void
    {
        if (strlen($valor) > $max) {
            $this->addError($campo, "O $campo precisa ter um máximo de $max caracteres.");
        }
    }

    private function strong(string $campo, string $valor): void
    {
        if (! strpbrk($valor, "!#$%&'()*+,-./:;<=>?@[\]^_`{|}~")) {
            $this->addError($campo, "A $campo precisa um caractere especial nela.");
        }
    }

    private function telefone(string $campo, string $valor): void
    {
        if ($valor === '') {
            return;
        }

        $digitos = preg_replace('/\D+/', '', $valor) ?? '';

        if (strlen($digitos) < 10 || strlen($digitos) > 11) {
            $this->addError($campo, 'O telefone deve ter 10 ou 11 dígitos.');
        }
    }

    private function addError(string $campo, string $erro): void
    {
        $this->validacoes[$campo][] = $erro;
    }

    public function naoPassou(?string $nomeCustomizado = null): bool
    {
        $chave = 'validacoes';

        if ($nomeCustomizado) {
            $chave .= '_' . $nomeCustomizado;
        }

        flash()->push($chave, $this->validacoes);

        return count($this->validacoes) > 0;
    }
}
