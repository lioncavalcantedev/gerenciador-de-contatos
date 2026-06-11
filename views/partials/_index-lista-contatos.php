<?php

declare(strict_types = 1);

/**
 * @var array<string, list<\App\Models\Contato>> $contatosPorLetra
 */
?>
<div id="lista-contatos-scroll" class="scrollbar-none min-h-0 w-full min-w-0 max-w-full flex-1 scroll-pt-4 overflow-x-hidden overflow-y-auto overscroll-contain lg:pr-14">
    <?php if ($contatosPorLetra === []): ?>
        <p id="lista-contatos-vazia" class="text-medium text-[var(--content-muted)]">Nenhum contato cadastrado ainda.</p>
    <?php else: ?>
        <?php foreach ($contatosPorLetra as $letra => $lista): ?>
            <?php require base_path('views/partials/_contato-secao.php'); ?>
        <?php endforeach; ?>
        <p id="sem-resultados-busca" class="hidden text-medium text-[var(--content-muted)]">
            Nenhum contato encontrado.
        </p>
    <?php endif; ?>
</div>
