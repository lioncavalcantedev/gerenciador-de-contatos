<?php

declare(strict_types = 1);

use App\Models\Contato;
use App\Support\IniciaisDoNome;

/**
 * @var string       $modoModal adicionar|editar
 * @var Contato|null $contatoModal dados iniciais no modo editar
 */
$modoModal    = (string) ($modoModal ?? 'adicionar');
$isEditar     = $modoModal === 'editar';
$contatoModal = ($contatoModal ?? null) instanceof Contato ? $contatoModal : null;

$modalId         = $isEditar ? 'modal-editar-contato' : 'modal-adicionar-contato';
$formId          = $isEditar ? 'form-editar-contato' : 'form-adicionar-contato';
$tituloModal     = $isEditar ? 'Editar contato' : 'Adicionar contato';
$btnFecharId     = $isEditar ? 'btn-fechar-modal-editar-contato' : 'btn-fechar-modal-contato';
$btnCancelarId   = $isEditar ? 'btn-cancelar-modal-editar-contato' : 'btn-cancelar-modal-contato';
$btnSalvarId     = $isEditar ? 'btn-salvar-editar-contato' : 'btn-salvar-contato';
$sufixo          = $isEditar ? '-editar' : '';
$idPreviewFoto   = 'preview-foto-contato' . $sufixo;
$idInputFoto     = 'foto' . $sufixo;
$idLabelFoto     = 'label-foto' . $sufixo;
$idErroFoto      = 'erro-foto' . $sufixo;
$idNome          = 'nome' . $sufixo;
$idTelefone      = 'telefone' . $sufixo;
$idEmail         = 'email' . $sufixo;
$idErroNome      = 'erro-nome' . $sufixo;
$idErroTelefone  = 'erro-telefone' . $sufixo;
$idErroEmail     = 'erro-email' . $sufixo;

$nomeValor     = '';
$telValor      = '';
$emailValor    = '';
$fotoUrlValor  = '';
$iniciaisValor = '';

if ($isEditar && $contatoModal !== null) {
    $nomeValor     = htmlspecialchars($contatoModal->nome, ENT_QUOTES, 'UTF-8');
    $telValor      = htmlspecialchars($contatoModal->telefone, ENT_QUOTES, 'UTF-8');
    $emailValor    = htmlspecialchars($contatoModal->email, ENT_QUOTES, 'UTF-8');
    $iniciaisValor = htmlspecialchars(IniciaisDoNome::de($contatoModal->nome), ENT_QUOTES, 'UTF-8');
    $fotoUrlValor  = ($contatoModal->foto !== null && $contatoModal->foto !== '')
        ? htmlspecialchars($contatoModal->foto, ENT_QUOTES, 'UTF-8')
        : '';
}

$labelFotoTexto = $isEditar ? 'Substituir' : 'Adicionar foto';
$iconeFoto      = $isEditar ? 'ph-upload-simple' : 'ph-plus';
?>
<dialog id="<?= $modalId ?>" class="modal"<?= $isEditar ? ' data-contato-id="' . (int) ($contatoModal->id ?? 0) . '"' : '' ?>>
    <div class="modal-box flex w-[calc(100vw-2rem)] max-w-lg max-h-[min(85dvh,100dvh-2rem)] flex-col overflow-hidden rounded-3xl bg-[var(--content-inverse)] shadow-xl p-4 sm:max-w-xl lg:h-[75dvh] lg:max-h-[75dvh] lg:w-[min(30dvw,32rem)] lg:max-w-[32rem]">
        <header class="modal-contato-cabecalho flex shrink-0 items-start justify-between border-b-2 border-solid border-[color-mix(in_srgb,var(--border-primary)_20%,transparent)] p-3">
            <h2 class="heading font-bold text-[var(--content-primary)]"><?= $tituloModal ?></h2>
            <button type="button" id="<?= $btnFecharId ?>" class="btn btn-ghost btn-sm btn-circle text-[var(--content-muted)]" aria-label="Fechar">
                <i class="ph ph-x text-lg" aria-hidden="true"></i>
            </button>
        </header>

        <div class="modal-contato-corpo min-h-0 flex-1 overflow-y-scroll p-3 flex flex-col">
            <form id="<?= $formId ?>" class="flex flex-col gap-5 my-auto" enctype="multipart/form-data" novalidate>
                <?php if ($isEditar && $contatoModal !== null): ?>
                    <input type="hidden" name="id" value="<?= (int) $contatoModal->id ?>"/>
                <?php endif; ?>

                <div class="flex flex-col items-center gap-3">
                    <div
                        id="<?= $idPreviewFoto ?>"
                        class="flex h-[68px] w-[68px] items-center justify-center overflow-hidden rounded-2xl bg-[var(--background-secondary)] text-[var(--content-muted)]"
                        data-foto-url="<?= $fotoUrlValor ?>"
                        data-iniciais="<?= $iniciaisValor ?>"
                    >
                        <?php if ($isEditar && $fotoUrlValor !== ''): ?>
                            <img src="<?= $fotoUrlValor ?>" alt="" class="size-full object-cover" width="68" height="68" decoding="async"/>
                        <?php elseif ($isEditar && $iniciaisValor !== ''): ?>
                            <span class="text-medium font-semibold text-[var(--content-body)]"><?= $iniciaisValor ?></span>
                        <?php else: ?>
                            <i class="ph-fill ph-user-circle text-3xl text-[var(--content-muted)]" aria-hidden="true"></i>
                        <?php endif; ?>
                    </div>
                    <input type="file" id="<?= $idInputFoto ?>" name="foto" accept="image/jpeg,image/png,image/webp" class="sr-only"/>
                    <label for="<?= $idInputFoto ?>" id="<?= $idLabelFoto ?>" class="inline-flex cursor-pointer items-center gap-1 rounded-xl border border-solid border-[var(--border-primary)] px-3 py-2 text-small font-semibold text-[var(--content-primary)] transition-colors hover:border-[var(--content-muted)]">
                        <i class="ph <?= $iconeFoto ?> text-sm" aria-hidden="true"></i>
                        <?= $labelFotoTexto ?>
                    </label>
                    <p id="<?= $idErroFoto ?>" class="hidden text-xsmall text-[var(--accent-red)]" role="alert"></p>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-medium font-semibold text-[var(--content-primary)]" for="<?= $idNome ?>">Nome</label>
                    <input id="<?= $idNome ?>" name="nome" type="text" autocomplete="name" maxlength="120" placeholder="Nome do contato" value="<?= $nomeValor ?>" class="campo-modal-contato h-[39px] w-full rounded-lg border border-solid border-[var(--border-primary)] bg-[var(--background-secondary)] px-3 text-small text-[var(--content-primary)] placeholder:text-[var(--content-placeholder)] focus:border-[var(--accent-brand)] focus:outline-none focus:ring-0"/>
                    <p id="<?= $idErroNome ?>" class="hidden text-xsmall text-[var(--accent-red)]" role="alert"></p>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-medium font-semibold text-[var(--content-primary)]" for="<?= $idTelefone ?>">Telefone</label>
                    <input id="<?= $idTelefone ?>" name="telefone" type="tel" inputmode="numeric" autocomplete="tel" maxlength="15" placeholder="(00) 00000-0000" value="<?= $telValor ?>" class="campo-modal-contato h-[39px] w-full rounded-lg border border-solid border-[var(--border-primary)] bg-[var(--background-secondary)] px-3 text-small text-[var(--content-primary)] placeholder:text-[var(--content-placeholder)] focus:border-[var(--accent-brand)] focus:outline-none focus:ring-0"/>
                    <p id="<?= $idErroTelefone ?>" class="hidden text-xsmall text-[var(--accent-red)]" role="alert"></p>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-medium font-semibold text-[var(--content-primary)]" for="<?= $idEmail ?>">E-mail</label>
                    <input id="<?= $idEmail ?>" name="email" type="email" autocomplete="email" placeholder="Email do contato" value="<?= $emailValor ?>" class="campo-modal-contato h-[39px] w-full rounded-lg border border-solid border-[var(--border-primary)] bg-[var(--background-secondary)] px-3 text-small text-[var(--content-primary)] placeholder:text-[var(--content-placeholder)] focus:border-[var(--accent-brand)] focus:outline-none focus:ring-0"/>
                    <p id="<?= $idErroEmail ?>" class="hidden text-xsmall text-[var(--accent-red)]" role="alert"></p>
                </div>
            </form>
        </div>

        <footer class="modal-contato-rodape flex shrink-0 flex-col-reverse gap-2 border-t-2 border-solid border-[color-mix(in_srgb,var(--border-primary)_20%,transparent)] p-4 sm:flex-row sm:justify-end sm:gap-3">
            <button type="button" id="<?= $btnCancelarId ?>" class="w-full rounded-xl bg-[var(--background-tertiary)] px-6 py-2.5 text-medium font-semibold text-[var(--content-primary)] transition-opacity hover:opacity-90 sm:w-auto">
                Cancelar
            </button>
            <button type="submit" form="<?= $formId ?>" id="<?= $btnSalvarId ?>" class="w-full rounded-xl bg-[var(--accent-brand)] px-6 py-2.5 text-medium font-bold text-[var(--content-inverse)] transition-opacity hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">
                Salvar
            </button>
        </footer>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button type="submit" aria-label="Fechar modal">fechar</button>
    </form>
</dialog>
