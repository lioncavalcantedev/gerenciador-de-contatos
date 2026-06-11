<?php
/** @var array<int, string>|null $errosOrdenados */
$_erros = isset($errosOrdenados) && is_array($errosOrdenados) ? $errosOrdenados : [];
?>
<?php if ($_erros !== []): ?>
    <div class="flex w-full flex-col gap-[5px]" role="alert">
        <?php foreach ($_erros as $erro): ?>
            <div class="flex w-full gap-1 items-center">
                <span class="inline-flex size-4 shrink-0 items-center justify-center text-[var(--accent-red)]" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-4" fill="currentColor" focusable="false">
                        <path d="M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2zm5 13.59L15.59 17 12 13.41 8.41 17 7 15.59 10.59 12 7 8.41 8.41 7 12 10.59 15.59 7 17 8.41 13.41 12 17 15.59z"/>
                    </svg>
                </span>
                <p class="min-w-0 flex-1 text-xsmall leading-5 text-[var(--content-body)]"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
