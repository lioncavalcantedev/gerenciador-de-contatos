<?php

declare(strict_types = 1);

/** @var array<string, list<\App\Models\Contato>> $contatosPorLetra */
/** @var list<string> $letrasIndice */

$contatosPorLetra    = isset($contatosPorLetra) && is_array($contatosPorLetra) ? $contatosPorLetra : [];
$letrasIndice        = isset($letrasIndice) && is_array($letrasIndice) ? $letrasIndice : range('A', 'Z');
$estadoPrivacidade   = isset($estadoPrivacidade) && is_array($estadoPrivacidade)
    ? $estadoPrivacidade
    : ['mascarada' => false, 'desmascarados' => []];
?>

<div class="flex min-h-0 min-w-0 w-full flex-1 flex-col overflow-hidden py-6">
    <div class="flex min-h-0 w-full min-w-0 flex-1 flex-col gap-8 overflow-hidden rounded-[40px] bg-[var(--background-secondary)] p-4 sm:p-8 lg:mx-auto lg:max-w-[1110px] lg:p-10">
        <?php require base_path('views/partials/_index-cabecalho.php'); ?>

        <div class="flex min-h-0 min-w-0 w-full max-w-full flex-1 flex-col gap-4 overflow-hidden sm:gap-6 lg:flex-row lg:items-stretch lg:gap-12">
            <?php require base_path('views/partials/_index-indice-alfabetico.php'); ?>
            <?php require base_path('views/partials/_index-lista-contatos.php'); ?>
        </div>
    </div>
</div>

<?php require base_path('views/partials/_modal-adicionar-contato.php'); ?>
<?php require base_path('views/partials/_modal-visualizar-contato.php'); ?>
<?php require base_path('views/partials/_modal-excluir-contato.php'); ?>
<?php
    $contato = new \App\Models\Contato();
    require base_path('views/partials/_modal-editar-contato.php');
?>
<?php require base_path('views/partials/_index-templates-contatos.php'); ?>
