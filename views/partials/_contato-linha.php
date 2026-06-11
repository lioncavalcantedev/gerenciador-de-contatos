<?php

declare(strict_types = 1);

use App\Models\Contato;
use App\Support\IniciaisDoNome;
use App\Support\PrivacidadeContatos;

/**
 * @var Contato $contato
 * @var bool    $modoTemplate quando true, renderiza estrutura vazia para <template> (clone no JS)
 */
$modoTemplate      = (bool) ($modoTemplate ?? false);
$estadoPrivacidade = $estadoPrivacidade ?? ['mascarada' => false, 'desmascarados' => []];
$linhaMascarada    = false;
$telExibicao       = '';
$emailExibicao     = '';
$dataMascaradoAttr = 'false';

if ($modoTemplate) {
    $nomeEsc      = '';
    $telEsc       = '';
    $emailEsc     = '';
    $buscaAttr    = '';
    $iniciais     = '';
    $fotoEsc      = '';
    $contatoId    = 0;
    $dataNomeAttr = '';
    $iniciaisAttr = '';
    $fotoAttr     = '';
    $telAttr      = '';
    $emailAttr    = '';
} else {
    $exibicao     = PrivacidadeContatos::dadosExibicaoContato($contato, $estadoPrivacidade);
    $nomeEsc      = htmlspecialchars($contato->nome, ENT_QUOTES, 'UTF-8');
    $telExibicao  = htmlspecialchars($exibicao['telefone'], ENT_QUOTES, 'UTF-8');
    $emailExibicao = htmlspecialchars($exibicao['email'], ENT_QUOTES, 'UTF-8');
    $buscaAttr    = htmlspecialchars($exibicao['busca'], ENT_QUOTES, 'UTF-8');
    $iniciais     = htmlspecialchars(IniciaisDoNome::de($contato->nome), ENT_QUOTES, 'UTF-8');
    $fotoEsc      = $contato->foto !== null && $contato->foto !== ''
        ? htmlspecialchars($contato->foto, ENT_QUOTES, 'UTF-8')
        : '';
    $contatoId         = (int) $contato->id;
    $dataNomeAttr      = $nomeEsc;
    $iniciaisAttr      = $iniciais;
    $fotoAttr          = $fotoEsc;
    $linhaMascarada    = $exibicao['mascarado'];
    $dataMascaradoAttr = $linhaMascarada ? 'true' : 'false';

    if ($exibicao['expor_dados_attr']) {
        $telAttr  = htmlspecialchars($exibicao['telefone'], ENT_QUOTES, 'UTF-8');
        $emailAttr = htmlspecialchars($exibicao['email'], ENT_QUOTES, 'UTF-8');
    } else {
        $telAttr   = '';
        $emailAttr = '';
    }

    $telEsc   = $telAttr;
    $emailEsc = $emailAttr;
}
?>
<tr
    class="contato-linha border-b border-solid border-[var(--border-primary)] last:border-b-0"
    data-busca="<?= $buscaAttr ?>"
    data-contato-id="<?= $contatoId ?>"
    data-nome="<?= $dataNomeAttr ?>"
    data-telefone="<?= $telAttr ?>"
    data-email="<?= $emailAttr ?>"
    data-foto-url="<?= $fotoAttr ?>"
    data-iniciais="<?= $iniciaisAttr ?>"
    data-contato-mascarado="<?= $dataMascaradoAttr ?>"
    data-contato-criptografado="<?= $modoTemplate ? 'false' : (PrivacidadeContatos::contatoEstaCriptografado($contato) ? 'true' : 'false') ?>"
>
    <td class="py-3 pr-2 align-top">
        <div class="flex min-w-0 gap-3">
            <?php if ($modoTemplate): ?>
                <div data-contato-avatar class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[var(--background-tertiary)] text-small font-semibold text-[var(--content-body)]" aria-hidden="true"></div>
            <?php elseif ($fotoEsc !== ''): ?>
                <img src="<?= $fotoEsc ?>" alt="" class="size-11 shrink-0 rounded-xl object-cover" width="44" height="44" decoding="async"/>
            <?php else: ?>
                <div class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-[var(--background-tertiary)] text-small font-semibold text-[var(--content-body)]" aria-hidden="true"><?= $iniciais ?></div>
            <?php endif; ?>
            <div class="flex min-w-0 flex-col justify-center gap-0.5">
                <span data-contato-nome class="truncate text-medium text-[var(--content-body)]"><?= $nomeEsc ?></span>
            </div>
        </div>
    </td>
    <td data-contato-telefone class="py-3 pr-2 align-top text-medium text-[var(--content-body)]"><?= $modoTemplate ? $telEsc : $telExibicao ?></td>
    <td data-contato-email class="py-3 pr-2 align-top text-medium text-[var(--content-body)]"><?= $modoTemplate ? $emailEsc : $emailExibicao ?></td>
    <td class="py-3 align-top">
        <div class="flex flex-wrap items-center justify-end gap-2">
            <button type="button" data-acao-editar-contato class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-solid border-[var(--border-primary)] px-2 py-2 text-xsmall font-semibold text-[var(--content-primary)] transition-colors hover:border-[var(--content-muted)]">
                <i class="ph ph-pencil-simple text-xs" aria-hidden="true"></i>
                Editar
            </button>
            <button type="button" data-acao-excluir-contato class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-solid border-[var(--border-primary)] p-2 text-[var(--content-primary)] transition-colors hover:border-[var(--content-muted)]" aria-label="Excluir contato">
                <i class="ph ph-trash text-xs" aria-hidden="true"></i>
            </button>
            <button type="button" data-acao-visualizar-contato class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-solid border-[var(--border-primary)] p-2 text-[var(--content-primary)] transition-colors hover:border-[var(--content-muted)]" aria-label="Visualizar informações">
                <i class="ph ph-lock text-xs" aria-hidden="true"></i>
            </button>
        </div>
    </td>
</tr>
