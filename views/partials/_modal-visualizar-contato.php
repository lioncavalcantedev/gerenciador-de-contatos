<dialog id="modal-visualizar-contato" class="modal">
    <div class="modal-box flex w-[calc(100vw-2rem)] max-w-lg max-h-[min(85dvh,100dvh-2rem)] flex-col overflow-hidden rounded-3xl bg-[var(--content-inverse)] shadow-xl p-4 sm:max-w-xl lg:w-[min(30dvw,32rem)] lg:max-w-[32rem]">
        <header class="modal-contato-cabecalho flex shrink-0 items-start justify-between border-b-2 border-solid border-[color-mix(in_srgb,var(--border-primary)_20%,transparent)] p-3">
            <h2 class="heading font-bold text-[var(--content-primary)]">Visualizar informações</h2>
            <button type="button" id="btn-fechar-modal-visualizar" class="btn btn-ghost btn-sm btn-circle text-[var(--content-muted)]" aria-label="Fechar">
                <i class="ph ph-x text-lg" aria-hidden="true"></i>
            </button>
        </header>

        <div class="modal-contato-corpo min-h-0 flex-1 overflow-y-auto px-5 py-8">
            <form id="form-visualizar-contato" class="flex flex-col gap-1" novalidate>
                <label class="text-medium font-semibold text-[var(--content-primary)]" for="senha-visualizar">Senha</label>
                <input
                    id="senha-visualizar"
                    name="senha"
                    type="password"
                    autocomplete="current-password"
                    placeholder="Digite sua senha"
                    class="campo-modal-contato h-[39px] w-full rounded-lg border border-solid border-[var(--border-primary)] bg-[var(--background-secondary)] px-3 text-small text-[var(--content-primary)] placeholder:text-[var(--content-placeholder)] focus:border-[var(--accent-brand)] focus:outline-none focus:ring-0"
                />
                <p id="erro-senha-visualizar" class="hidden text-xsmall text-[var(--accent-red)]" role="alert"></p>
            </form>
        </div>

        <footer class="modal-contato-rodape flex shrink-0 flex-col-reverse gap-2 border-t-2 border-solid border-[color-mix(in_srgb,var(--border-primary)_20%,transparent)] p-4 sm:flex-row sm:justify-end sm:gap-3">
            <button type="button" id="btn-voltar-visualizar" class="w-full rounded-xl bg-[var(--background-tertiary)] px-6 py-2.5 text-medium font-semibold text-[var(--content-primary)] transition-opacity hover:opacity-90 sm:w-auto">
                Voltar
            </button>
            <button type="submit" form="form-visualizar-contato" id="btn-confirmar-visualizar" class="w-full rounded-xl bg-[var(--accent-brand)] px-6 py-2.5 text-medium font-bold text-[var(--content-inverse)] transition-opacity hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">
                Confirmar
            </button>
        </footer>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button type="submit" aria-label="Fechar modal">fechar</button>
    </form>
</dialog>
