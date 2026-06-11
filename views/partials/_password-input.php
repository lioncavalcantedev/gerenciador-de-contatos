<?php
    $_inputRequired = ! empty($required ?? false);
    $_fieldValidationErrors = isset($validacoesCampos) && is_array($validacoesCampos) ? $validacoesCampos : [];
    $_hasFieldError = ! empty($_fieldValidationErrors[$fieldName] ?? []);
    $_inputBorderClass = $_hasFieldError
        ? 'border-[var(--accent-red)] hover:border-[var(--accent-red)] focus:border-[var(--accent-red)]'
        : 'border-[var(--border-primary)] hover:border-[var(--content-muted)] focus:border-[var(--accent-brand)]';
?>
<div class="relative w-full">
    <input
        id="<?= htmlspecialchars($fieldId, ENT_QUOTES, 'UTF-8') ?>"
        name="<?= htmlspecialchars($fieldName, ENT_QUOTES, 'UTF-8') ?>" 
        type="password"
        autocomplete="<?= htmlspecialchars($autocomplete, ENT_QUOTES, 'UTF-8') ?>"
        placeholder="<?= htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8') ?>"
        value="<?= $value ?>"
        class="h-[39px] min-h-[39px] w-full rounded-lg border border-solid <?= $_inputBorderClass ?> bg-[var(--background-secondary)] py-0 pl-3 pr-11 text-small text-[var(--content-primary)] placeholder:text-[var(--content-placeholder)] focus:outline-none focus:ring-0"
        <?= $_inputRequired ? 'required' : '' ?>
    />

    <button
        type="button"
        class="absolute right-0 top-0 inline-flex h-[39px] w-10 shrink-0 cursor-pointer items-center justify-center rounded-lg border-0 bg-transparent p-0 text-[var(--content-muted)] transition-colors hover:text-[var(--content-primary)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--accent-brand)]"
        data-password-toggle
        aria-controls="<?= htmlspecialchars($fieldId, ENT_QUOTES, 'UTF-8') ?>"
        aria-label="Mostrar senha"
        aria-pressed="false"
    >
        <span class="icon-eye pointer-events-none" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </span>

        <span class="icon-eye-off pointer-events-none hidden" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
            </svg>
        </span>
    </button>
</div>
