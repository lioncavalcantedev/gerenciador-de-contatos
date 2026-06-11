<header class="flex w-full shrink-0 flex-col gap-4 lg:flex-row lg:items-center lg:gap-3">
    <h1 class="heading shrink-0 font-bold text-[var(--content-primary)]">Lista de contatos</h1>

    <div class="flex w-full flex-col gap-3 sm:flex-row sm:items-center sm:justify-end lg:flex-1">
        <label class="relative flex w-full max-w-[321px] items-center sm:ml-auto lg:ml-0">
            <span class="pointer-events-none absolute left-3 text-[var(--content-muted)]">
                <i class="ph ph-magnifying-glass text-base" aria-hidden="true"></i>
            </span>
            <input id="filtro-contatos" type="search" autocomplete="off" placeholder="Pesquisar" class="h-[39px] w-full rounded-lg border border-solid border-[var(--border-primary)] bg-[var(--background-secondary)] py-0 pl-10 pr-3 text-small text-[var(--content-primary)] placeholder:text-[var(--content-placeholder)] hover:border-[var(--content-muted)] focus:border-[var(--accent-brand)] focus:outline-none focus:ring-0"/>
        </label>

        <div class="flex shrink-0 items-center gap-2.5">
            <button type="button" id="btn-abrir-modal-contato" class="inline-flex cursor-pointer items-center gap-1 rounded-xl bg-[var(--background-tertiary)] px-3 py-3 text-medium font-semibold text-[var(--content-primary)] transition-opacity hover:opacity-90">
                <i class="ph ph-plus text-base" aria-hidden="true"></i>
                Adicionar contato
            </button>
            <button
                type="button"
                id="btn-ocultar-contatos"
                class="inline-flex cursor-pointer items-center justify-center rounded-xl border border-solid border-[var(--border-primary)] p-3 text-[var(--content-primary)] transition-colors hover:border-[var(--content-muted)]"
                aria-label="Ocultar informações dos contatos"
                title="Ocultar informações"
            >
                <i class="ph ph-lock text-base" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>
