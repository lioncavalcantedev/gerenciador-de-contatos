<dialog id="modal-excluir-contato" class="modal" data-contato-id="0">
    <div class="modal-box flex w-[calc(100vw-2rem)] max-w-lg max-h-[min(85dvh,100dvh-2rem)] flex-col overflow-hidden rounded-3xl bg-[var(--content-inverse)] shadow-xl p-4 sm:max-w-xl lg:w-[min(30dvw,32rem)] lg:max-w-[32rem]">
        <header class="modal-contato-cabecalho flex shrink-0 items-start justify-between border-b-2 border-solid border-[color-mix(in_srgb,var(--border-primary)_20%,transparent)] p-3">
            <h2 class="heading font-bold text-[var(--content-primary)]">Excluir contato</h2>
            <button type="button" id="btn-fechar-modal-excluir" class="btn btn-ghost btn-sm btn-circle text-[var(--content-muted)]" aria-label="Fechar">
                <i class="ph ph-x text-lg" aria-hidden="true"></i>
            </button>
        </header>

        <div class="modal-contato-corpo min-h-0 flex-1 overflow-y-auto px-5 py-8">
            <p id="texto-excluir-contato" class="text-medium text-[var(--content-body)]">
                Tem certeza que deseja excluir este contato? Esta ação não pode ser desfeita.
            </p>
            <p id="erro-excluir-contato" class="hidden text-xsmall text-[var(--accent-red)]" role="alert"></p>
        </div>

        <footer class="modal-contato-rodape flex shrink-0 flex-col-reverse gap-2 border-t-2 border-solid border-[color-mix(in_srgb,var(--border-primary)_20%,transparent)] p-4 sm:flex-row sm:justify-end sm:gap-3">
            <button type="button" id="btn-cancelar-excluir" class="w-full rounded-xl bg-[var(--background-tertiary)] px-6 py-2.5 text-medium font-semibold text-[var(--content-primary)] transition-opacity hover:opacity-90 sm:w-auto">
                Cancelar
            </button>
            <button type="button" id="btn-confirmar-excluir" class="w-full rounded-xl bg-[var(--accent-brand)] px-6 py-2.5 text-medium font-bold text-[var(--content-inverse)] transition-opacity hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">
                Excluir
            </button>
        </footer>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button type="submit" aria-label="Fechar modal">fechar</button>
    </form>
</dialog>
