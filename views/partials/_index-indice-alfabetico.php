<?php

declare(strict_types = 1);

use App\Support\AgrupadorContatosPorLetra;

/**
 * @var array<string, list<\App\Models\Contato>> $contatosPorLetra
 * @var list<string>                          $letrasIndice
 */
?>
<nav class="alphabet-rail scrollbar-none w-full min-w-0 max-w-full shrink-0 rounded-[20px] bg-[var(--accent-brand)] p-3 max-lg:flex max-lg:flex-wrap max-lg:justify-center max-lg:gap-1 max-lg:overflow-x-hidden lg:flex lg:max-h-full lg:min-h-0 lg:w-[55px] lg:shrink-0 lg:gap-2.5 lg:self-stretch lg:overflow-x-hidden lg:overflow-y-auto lg:overscroll-contain lg:flex-col lg:items-center lg:p-4 lg:px-2 lg:py-3.5" aria-label="Índice alfabético">
    <?php foreach ($letrasIndice as $letra): ?>
        <?php
            $existe  = AgrupadorContatosPorLetra::temGrupo($contatosPorLetra, $letra);
            $idSecao = AgrupadorContatosPorLetra::idSecaoParaLetra($letra);
            $rotulo  = htmlspecialchars($letra, ENT_QUOTES, 'UTF-8');
            $classes = 'alphabet-link flex h-[26px] w-[26px] shrink-0 select-none items-center justify-center overflow-hidden rounded-md text-center font-bold leading-none lg:h-auto lg:min-h-[25px] lg:w-full lg:overflow-visible lg:rounded-lg ';
            $classes .= $existe ? 'cursor-pointer' : 'cursor-default';
        ?>
        <?php if ($existe): ?>
            <a href="#<?= htmlspecialchars($idSecao, ENT_QUOTES, 'UTF-8') ?>" data-letra="<?= $rotulo ?>" class="<?= $classes ?>" data-rail-letter><?= $rotulo ?></a>
        <?php else: ?>
            <span class="<?= $classes ?>" aria-hidden="true"><?= $rotulo ?></span>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
