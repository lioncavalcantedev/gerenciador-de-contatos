<template id="tpl-contato-secao">
    <section class="contato-secao mb-8 scroll-mt-4 last:mb-0" data-secao-letra="">
        <div class="mb-5 flex flex-col gap-5">
            <h2 data-secao-titulo class="text-small font-bold uppercase tracking-wide text-[var(--content-primary)]"></h2>
            <div class="h-px w-full bg-[var(--border-primary)]" role="presentation"></div>
        </div>
        <div class="max-w-full overflow-x-auto overscroll-x-contain">
            <table class="w-full min-w-[600px] table-fixed border-collapse text-left">
                <?php require base_path('views/partials/_contato-tabela-thead.php'); ?>
                <tbody></tbody>
            </table>
        </div>
    </section>
</template>

<template id="tpl-contato-linha">
    <?php
        $modoTemplate      = true;
        $estadoPrivacidade = ['mascarada' => false, 'desmascarados' => []];
        $contato           = new \App\Models\Contato();
        require base_path('views/partials/_contato-linha.php');
    ?>
</template>
