(function (global) {
    'use strict';

    var CONFIG = {
        sucesso: {
            classes: 'border-green-800 bg-green-950 text-green-400',
            icon: 'ph-check-circle',
        },
        erro: {
            classes: 'border-red-800 bg-red-950 text-red-400',
            icon: 'ph-warning-circle',
        },
    };

    var HIDE_MS = 5000;
    var TRANSITION_MS = 500;

    function obterContainer() {
        return document.getElementById('toast-container');
    }

    function mostrarToast(mensagem, tipo) {
        if (!mensagem) {
            return;
        }

        var container = obterContainer();

        if (!container) {
            return;
        }

        var config = CONFIG[tipo] || CONFIG.erro;
        var toast = document.createElement('div');

        toast.setAttribute('role', tipo === 'erro' ? 'alert' : 'status');
        toast.setAttribute('aria-live', 'polite');
        toast.className =
            'pointer-events-auto w-max max-w-[90vw] transition-opacity duration-500 ease-out opacity-100';

        toast.innerHTML =
            '<div class="flex items-center gap-3 rounded-xl border px-6 py-3 shadow-2xl backdrop-blur-md ' +
            config.classes +
            '">' +
            '<i class="ph text-[22px] ' +
            config.icon +
            '" aria-hidden="true"></i>' +
            '<span class="font-medium"></span>' +
            '</div>';

        toast.querySelector('span').textContent = String(mensagem);
        container.appendChild(toast);

        window.setTimeout(function () {
            toast.classList.add('opacity-0', 'pointer-events-none');

            window.setTimeout(function () {
                toast.remove();
            }, TRANSITION_MS);
        }, HIDE_MS);
    }

    global.mostrarToast = mostrarToast;
})(window);
