<?php
/**
 * Variáveis injetadas por view() antes do partial da página.
 *
 * @var string $content
 * @var string $emailUsuario
 * @var bool $indiceAtivo true quando a view index está sendo exibida
 */
$indiceAtivo = (bool) ($indiceAtivo ?? false);
$emailUsuario   = isset($emailUsuario) ? (string) $emailUsuario : '';
$emailEscapado  = htmlspecialchars($emailUsuario, ENT_QUOTES, 'UTF-8');
$estadoPrivacidade = isset($estadoPrivacidade) && is_array($estadoPrivacidade)
    ? $estadoPrivacidade
    : ['mascarada' => false, 'desmascarados' => []];
$privacidadeServidorMascarada = $indiceAtivo && ! empty($estadoPrivacidade['mascarada']);
?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-dvh max-h-dvh overflow-hidden" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciador de contatos</title>

    <link rel="icon" href="/images/logo-mark.svg" type="image/svg+xml" sizes="any" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;600;700&family=Sora:wght@800&display=swap" rel="stylesheet" />

    <link href="/css/styles.css" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/fill/style.css" />

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <?php if ($indiceAtivo && $emailUsuario !== ''): ?>
        <script>
            (function () {
                var email = <?= json_encode($emailUsuario, JSON_UNESCAPED_UNICODE) ?>;
                var servidorMascarada = <?= $privacidadeServidorMascarada ? 'true' : 'false' ?>;
                var chave = 'gerenciador-contatos-privacidade:' + email;

                if (servidorMascarada) {
                    return;
                }

                try {
                    var bruto = localStorage.getItem(chave);

                    if (!bruto) {
                        return;
                    }

                    var dados = JSON.parse(bruto);

                    if (!dados || !dados.mascarada) {
                        return;
                    }

                    document.documentElement.setAttribute('data-contatos-privacidade-aguardando', '');
                } catch (erro) {
                    /* ignora */
                }
            })();
        </script>
        <style>
            html[data-contatos-privacidade-aguardando] [data-contato-telefone],
            html[data-contatos-privacidade-aguardando] [data-contato-email] {
                visibility: hidden;
            }
        </style>
    <?php endif; ?>
</head>
<body class="relative flex h-full min-h-0 w-full flex-col bg-[var(--background-primary)] text-[var(--content-body)]">
    <div class="flex min-h-0 min-w-0 flex-1 w-full flex-col gap-[25px] px-4 py-6 sm:px-6 sm:py-8 lg:flex-row lg:px-[36px] lg:py-[39px]">
        <aside class="grid w-full shrink-0 grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-x-3 lg:flex lg:w-[8%] lg:flex-col lg:items-center lg:gap-0 lg:self-stretch lg:justify-between">
            <a href="/" class="block shrink-0 justify-self-start" aria-label="Início">
                <img alt="" class="h-8 w-[29px]" src="/images/logo-mark.svg" width="29" height="32" decoding="async"/>
            </a>

            <nav class="flex flex-row items-center justify-center justify-self-center gap-3 lg:flex-col lg:gap-3" aria-label="Navegação principal">
                <span
                    class="flex items-center justify-center rounded-2xl p-3 <?= $indiceAtivo
                        ? 'bg-[var(--background-tertiary)] text-[var(--accent-brand)]'
                        : 'bg-[var(--background-secondary)] text-[var(--content-muted)] hover:text-[var(--content-body)]' ?>"
                    title="Contatos"
                    <?= $indiceAtivo ? 'aria-current="page"' : '' ?>
                >
                    <i class="ph ph-user-circle text-2xl" aria-hidden="true"></i>
                </span>

                <span class="flex cursor-not-allowed items-center justify-center rounded-2xl bg-[var(--background-secondary)] p-3 text-[var(--content-muted)] opacity-60" title="Configurações (em breve)" aria-hidden="true">
                    <i class="ph ph-gear text-2xl"></i>
                </span>

                <a href="/logout" class="flex items-center justify-center rounded-2xl bg-[var(--background-secondary)] p-3 text-[var(--content-muted)] transition-colors hover:text-[var(--content-body)]" title="Sair">
                    <i class="ph ph-sign-out text-2xl" aria-hidden="true"></i>
                </a>
            </nav>

            <div class="flex min-w-0 max-w-[min(100%,11rem)] flex-col items-end gap-0.5 text-right text-xsmall leading-snug text-[var(--content-muted)] justify-self-end sm:max-w-[min(100%,14rem)] lg:hidden">
                <span class="sr-only">Logado como: </span>
                <span class="hidden shrink-0 font-bold sm:inline">Logado como:</span>
                <span class="w-full min-w-0 truncate font-normal text-[var(--content-body)]" title="<?= $emailEscapado ?>"><?= $emailEscapado ?></span>
            </div>

            <div class="hidden w-full max-w-[7rem] flex-col gap-1 text-xsmall leading-snug text-[var(--content-muted)] lg:flex">
                <span class="font-bold text-[var(--content-muted)]">Logado como:</span>
                <span class="break-all font-normal text-[var(--content-body)]"><?= $emailEscapado ?></span>
            </div>
        </aside>

        <main
            class="<?= $indiceAtivo ? 'main-index-contatos ' : '' ?>flex min-h-0 min-w-0 w-full max-w-full flex-1 flex-col overflow-hidden"
            <?= $indiceAtivo && $emailUsuario !== '' ? 'data-usuario-email="' . $emailEscapado . '"' : '' ?>
        >
            <?= $content ?? '' ?>
        </main>
    </div>
    <div
        id="toast-container"
        class="pointer-events-none fixed bottom-6 left-1/2 z-50 flex w-max max-w-[90vw] -translate-x-1/2 flex-col gap-3 md:left-auto md:right-6 md:translate-x-0"
        aria-live="polite"
    ></div>
    <script src="/js/toast.js" defer></script>
    <?php if ($indiceAtivo): ?>
        <script src="/js/contato-formulario.js" defer></script>
        <script src="/js/index-contatos.js" defer></script>
    <?php endif; ?>
</body>
</html>