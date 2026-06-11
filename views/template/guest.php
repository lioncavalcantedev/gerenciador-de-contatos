<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciador de contatos</title>

    <link rel="icon" href="/images/logo-mark.svg" type="image/svg+xml" sizes="any" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;600;700&family=Sora:wght@800&display=swap" rel="stylesheet" />

    <link href="/css/styles.css" rel="stylesheet" type="text/css" />

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <?php
        $flashConfig = [
            'sucesso' => [
                'classes' => 'border-green-800 bg-green-950 text-green-400',
                'icon' => 'ph-check-circle',
            ],
            'erro' => [
                'classes' => 'border-red-800 bg-red-950 text-red-400',
                'icon' => 'ph-warning-circle',
            ],
        ];

        $mensagem = null;
        $cor = '';
        $icone = '';

        foreach ($flashConfig as $tipo => $config) {
            $msg = flash()->get($tipo);
            if (! $msg) {
                continue;
            }

            $mensagem = $msg;
            $cor = $config['classes'];
            $icone = $config['icon'];
            break;
        }
    ?>

    <?php if ($mensagem): ?>
        <div id="flash-message" role="status" aria-live="polite" class="fixed z-50 bottom-6 left-1/2 -translate-x-1/2 md:translate-x-0 md:left-auto md:right-6 w-max max-w-[90vw] transition-opacity duration-500 ease-out opacity-100">
            <div class="flex items-center gap-3 rounded-xl border px-6 py-3 shadow-2xl backdrop-blur-md <?= htmlspecialchars($cor, ENT_QUOTES, 'UTF-8') ?>">
                <i class="ph text-[22px] <?= htmlspecialchars($icone, ENT_QUOTES, 'UTF-8') ?>"></i>

                <span class="font-medium"><?= htmlspecialchars((string) $mensagem, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>
        <script>
            (function () {
                var el = document.getElementById('flash-message');
                if (! el) {
                    return;
                }

                var hideMs = 5000;
                var transitionMs = 500;

                window.setTimeout(function () {
                    el.classList.add('opacity-0', 'pointer-events-none');
                    window.setTimeout(function () {
                        el.remove();
                    }, transitionMs);
                }, hideMs);
            })();
        </script>
    <?php endif; ?>

    <?= $content ?? '' ?>
</body>
</html>