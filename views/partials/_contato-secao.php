<?php

declare(strict_types = 1);

use App\Support\AgrupadorContatosPorLetra;

/**
 * @var string                    $letra
 * @var list<\App\Models\Contato> $lista
 */
$idSecao   = AgrupadorContatosPorLetra::idSecaoParaLetra($letra);
$dataLetra = htmlspecialchars($letra, ENT_QUOTES, 'UTF-8');
$titulo    = htmlspecialchars($letra, ENT_QUOTES, 'UTF-8');
?>
<section id="<?= htmlspecialchars($idSecao, ENT_QUOTES, 'UTF-8') ?>" data-secao-letra="<?= $dataLetra ?>" class="contato-secao mb-8 scroll-mt-4 last:mb-0">
    <div class="mb-5 flex flex-col gap-5">
        <h2 class="text-small font-bold uppercase tracking-wide text-[var(--content-primary)]"><?= $titulo ?></h2>
        <div class="h-px w-full bg-[var(--border-primary)]" role="presentation"></div>
    </div>

    <div class="max-w-full overflow-x-auto overscroll-x-contain">
        <table class="w-full min-w-[600px] table-fixed border-collapse text-left">
            <?php require base_path('views/partials/_contato-tabela-thead.php'); ?>
            <tbody>
                <?php foreach ($lista as $contato): ?>
                    <?php require base_path('views/partials/_contato-linha.php'); ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
