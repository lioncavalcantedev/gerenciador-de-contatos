(function (global) {
    'use strict';

    var CLASSE_BORDA_ERRO = 'border-[var(--accent-red)]';
    var CLASSE_BORDA_NORMAL = 'border-[var(--border-primary)]';
    var FOTO_MAX_BYTES = 2097152;
    var FOTO_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
    var CAMPOS = ['nome', 'telefone', 'email'];

    function idComSufixo(sufixo, base) {
        return base + (sufixo || '');
    }

    function validarArquivoFotoCliente(arquivo) {
        if (!arquivo) {
            return null;
        }

        if (FOTO_MIMES.indexOf(arquivo.type) === -1) {
            return 'Use uma imagem JPEG, PNG ou WebP.';
        }

        if (arquivo.size > FOTO_MAX_BYTES) {
            return 'A foto deve ter no máximo 2 MB.';
        }

        return null;
    }

    function limparErroVisualFoto(sufixo) {
        var erro = document.getElementById(idComSufixo(sufixo, 'erro-foto'));
        var input = document.getElementById(idComSufixo(sufixo, 'foto'));
        var preview = document.getElementById(idComSufixo(sufixo, 'preview-foto-contato'));
        var label = document.getElementById(idComSufixo(sufixo, 'label-foto'));

        if (erro) {
            erro.textContent = '';
            erro.classList.add('hidden');
        }

        if (input) {
            input.classList.remove(CLASSE_BORDA_ERRO);
            input.classList.add(CLASSE_BORDA_NORMAL);
        }

        if (preview) {
            preview.classList.remove('ring-2', 'ring-[var(--accent-red)]');
        }

        if (label) {
            label.classList.remove(CLASSE_BORDA_ERRO);
            label.classList.add(CLASSE_BORDA_NORMAL);
        }
    }

    function exibirErroFoto(sufixo, mensagem) {
        var erro = document.getElementById(idComSufixo(sufixo, 'erro-foto'));
        var preview = document.getElementById(idComSufixo(sufixo, 'preview-foto-contato'));
        var label = document.getElementById(idComSufixo(sufixo, 'label-foto'));

        if (erro && mensagem) {
            erro.textContent = mensagem;
            erro.classList.remove('hidden');
        }

        if (preview) {
            preview.classList.add('ring-2', 'ring-[var(--accent-red)]');
        }

        if (label) {
            label.classList.remove(CLASSE_BORDA_NORMAL);
            label.classList.add(CLASSE_BORDA_ERRO);
        }
    }

    function limparErrosFormulario(sufixo) {
        CAMPOS.forEach(function (campo) {
            var erro = document.getElementById(idComSufixo(sufixo, 'erro-' + campo));
            var input = document.getElementById(idComSufixo(sufixo, campo));

            if (erro) {
                erro.textContent = '';
                erro.classList.add('hidden');
            }

            if (input) {
                input.classList.remove(CLASSE_BORDA_ERRO);
                input.classList.add(CLASSE_BORDA_NORMAL);
            }
        });

        limparErroVisualFoto(sufixo);
    }

    function exibirErrosFormulario(sufixo, errors) {
        limparErrosFormulario(sufixo);

        Object.keys(errors || {}).forEach(function (campo) {
            if (campo === 'geral') {
                return;
            }

            var mensagens = errors[campo];
            var texto = Array.isArray(mensagens) ? mensagens[0] : String(mensagens || '');

            if (!texto) {
                return;
            }

            if (campo === 'foto') {
                exibirErroFoto(sufixo, texto);

                return;
            }

            var erro = document.getElementById(idComSufixo(sufixo, 'erro-' + campo));
            var input = document.getElementById(idComSufixo(sufixo, campo));

            if (erro) {
                erro.textContent = texto;
                erro.classList.remove('hidden');
            }

            if (input) {
                input.classList.remove(CLASSE_BORDA_NORMAL);
                input.classList.add(CLASSE_BORDA_ERRO);
            }
        });
    }

    function exibirErroGeralToast(errors, mensagemFallback) {
        var mensagens = errors && errors.geral;
        var texto = Array.isArray(mensagens) ? mensagens[0] : mensagemFallback;

        if (typeof global.mostrarToast === 'function' && texto) {
            global.mostrarToast(texto, 'erro');
        }
    }

    function resetarPreviewFoto(sufixo) {
        var preview = document.getElementById(idComSufixo(sufixo, 'preview-foto-contato'));

        if (!preview) {
            return;
        }

        preview.innerHTML = '<i class="ph-fill ph-user-circle text-3xl text-[var(--content-muted)]" aria-hidden="true"></i>';
        preview.classList.remove('bg-transparent', 'bg-[var(--background-tertiary)]', 'ring-2', 'ring-[var(--accent-red)]');
        preview.classList.add('bg-[var(--background-secondary)]', 'text-[var(--content-muted)]');
        preview.setAttribute('data-foto-url', '');
        preview.setAttribute('data-iniciais', '');
    }

    function mostrarPreviewFotoArquivo(sufixo, arquivo) {
        var preview = document.getElementById(idComSufixo(sufixo, 'preview-foto-contato'));

        if (!preview || !arquivo) {
            return;
        }

        var reader = new FileReader();

        reader.onload = function (ev) {
            preview.innerHTML = '';
            preview.classList.remove('bg-[var(--background-secondary)]', 'text-[var(--content-muted)]', 'ring-2', 'ring-[var(--accent-red)]');
            preview.classList.add('bg-transparent');

            var img = document.createElement('img');
            img.src = ev.target?.result || '';
            img.alt = '';
            img.className = 'size-full object-cover';
            preview.appendChild(img);
        };

        reader.readAsDataURL(arquivo);
    }

    function mostrarPreviewExistente(sufixo, fotoUrl, iniciais) {
        var preview = document.getElementById(idComSufixo(sufixo, 'preview-foto-contato'));

        if (!preview) {
            return;
        }

        preview.setAttribute('data-foto-url', fotoUrl || '');
        preview.setAttribute('data-iniciais', iniciais || '');
        preview.innerHTML = '';
        preview.classList.remove('ring-2', 'ring-[var(--accent-red)]', 'text-[var(--content-muted)]');

        if (fotoUrl) {
            preview.classList.remove('bg-[var(--background-secondary)]');
            preview.classList.add('bg-transparent');

            var img = document.createElement('img');
            img.src = fotoUrl;
            img.alt = '';
            img.className = 'size-full object-cover';
            preview.appendChild(img);

            return;
        }

        preview.classList.remove('bg-transparent');
        preview.classList.add('bg-[var(--background-secondary)]', 'text-[var(--content-body)]');

        if (iniciais) {
            var span = document.createElement('span');
            span.className = 'text-medium font-semibold text-[var(--content-body)]';
            span.textContent = iniciais;
            preview.appendChild(span);

            return;
        }

        preview.classList.add('text-[var(--content-muted)]');
        preview.innerHTML = '<i class="ph-fill ph-user-circle text-3xl text-[var(--content-muted)]" aria-hidden="true"></i>';
    }

    function soDigitosTelefone(valor) {
        return (valor || '').replace(/\D/g, '').slice(0, 11);
    }

    function mascaraTelefoneBr(digitos) {
        digitos = soDigitosTelefone(digitos);

        if (digitos.length === 0) {
            return '';
        }

        if (digitos.length <= 2) {
            return '(' + digitos;
        }

        if (digitos.length <= 6) {
            return '(' + digitos.slice(0, 2) + ') ' + digitos.slice(2);
        }

        if (digitos.length <= 10) {
            return '(' + digitos.slice(0, 2) + ') ' + digitos.slice(2, 6) + '-' + digitos.slice(6);
        }

        return '(' + digitos.slice(0, 2) + ') ' + digitos.slice(2, 7) + '-' + digitos.slice(7, 11);
    }

    function aplicarMascaraTelefone(input) {
        if (!input) {
            return;
        }

        input.value = mascaraTelefoneBr(input.value);
    }

    function configurarMascaraTelefone(input) {
        if (!input) {
            return;
        }

        input.addEventListener('input', function () {
            aplicarMascaraTelefone(input);
        });

        input.addEventListener('paste', function (e) {
            e.preventDefault();
            var texto = (e.clipboardData || window.clipboardData).getData('text') || '';
            input.value = mascaraTelefoneBr(texto);
        });

        input.addEventListener('keydown', function (e) {
            var permitidas = [
                'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
                'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End',
            ];

            if (permitidas.indexOf(e.key) !== -1 || e.ctrlKey || e.metaKey) {
                return;
            }

            if (!/^\d$/.test(e.key)) {
                e.preventDefault();
            }
        });
    }

    function configurarInputFoto(sufixo) {
        var inputFoto = document.getElementById(idComSufixo(sufixo, 'foto'));

        if (!inputFoto) {
            return;
        }

        inputFoto.addEventListener('change', function () {
            var arquivo = inputFoto.files && inputFoto.files[0];

            if (!arquivo) {
                var preview = document.getElementById(idComSufixo(sufixo, 'preview-foto-contato'));
                var fotoUrl = preview ? preview.getAttribute('data-foto-url') || '' : '';
                var iniciais = preview ? preview.getAttribute('data-iniciais') || '' : '';

                if (sufixo === '-editar' && (fotoUrl || iniciais)) {
                    mostrarPreviewExistente(sufixo, fotoUrl, iniciais);
                } else {
                    resetarPreviewFoto(sufixo);
                }

                limparErroVisualFoto(sufixo);

                return;
            }

            var erroFoto = validarArquivoFotoCliente(arquivo);

            if (erroFoto) {
                inputFoto.value = '';
                if (sufixo === '-editar') {
                    var previewEditar = document.getElementById(idComSufixo(sufixo, 'preview-foto-contato'));
                    mostrarPreviewExistente(
                        sufixo,
                        previewEditar ? previewEditar.getAttribute('data-foto-url') || '' : '',
                        previewEditar ? previewEditar.getAttribute('data-iniciais') || '' : ''
                    );
                } else {
                    resetarPreviewFoto(sufixo);
                }
                exibirErroFoto(sufixo, erroFoto);

                return;
            }

            limparErroVisualFoto(sufixo);
            mostrarPreviewFotoArquivo(sufixo, arquivo);
        });
    }

    function enviarFormulario(opcoes) {
        var form = opcoes.form;
        var btnSalvar = opcoes.btnSalvar;
        var sufixo = opcoes.sufixo || '';
        var url = opcoes.url;
        var method = opcoes.method || 'POST';
        var onSuccess = opcoes.onSuccess;
        var onError = opcoes.onError;

        if (!form || !btnSalvar) {
            return;
        }

        limparErrosFormulario(sufixo);
        btnSalvar.disabled = true;
        btnSalvar.textContent = 'Salvando...';

        var body = new FormData(form);

        if (method !== 'POST') {
            body.append('__method', method);
        }

        fetch(url, {
            method: 'POST',
            body: body,
            headers: { Accept: 'application/json' },
        })
            .then(function (res) {
                var tipo = res.headers.get('content-type') || '';

                if (tipo.indexOf('application/json') === -1) {
                    return { ok: false, status: res.status, data: null };
                }

                return res.json().then(function (data) {
                    return { ok: res.ok, status: res.status, data: data };
                });
            })
            .then(function (resultado) {
                if (resultado.ok && resultado.data && resultado.data.contato) {
                    if (typeof onSuccess === 'function') {
                        onSuccess(resultado.data.contato);
                    }

                    return;
                }

                if (resultado.data && resultado.data.errors) {
                    exibirErrosFormulario(sufixo, resultado.data.errors);

                    if (resultado.data.errors.geral) {
                        exibirErroGeralToast(resultado.data.errors);
                    }

                    if (typeof onError === 'function') {
                        onError(resultado.data.errors);
                    }

                    return;
                }

                exibirErroGeralToast(null, 'Não foi possível salvar o contato. Tente novamente.');
            })
            .catch(function () {
                exibirErroGeralToast(null, 'Não foi possível salvar o contato. Tente novamente.');
            })
            .finally(function () {
                btnSalvar.disabled = false;
                btnSalvar.textContent = 'Salvar';
            });
    }

    global.ContatoFormulario = {
        CLASSE_BORDA_ERRO: CLASSE_BORDA_ERRO,
        CLASSE_BORDA_NORMAL: CLASSE_BORDA_NORMAL,
        limparErrosFormulario: limparErrosFormulario,
        exibirErrosFormulario: exibirErrosFormulario,
        resetarPreviewFoto: resetarPreviewFoto,
        mostrarPreviewExistente: mostrarPreviewExistente,
        mostrarPreviewFotoArquivo: mostrarPreviewFotoArquivo,
        validarArquivoFotoCliente: validarArquivoFotoCliente,
        aplicarMascaraTelefone: aplicarMascaraTelefone,
        configurarMascaraTelefone: configurarMascaraTelefone,
        configurarInputFoto: configurarInputFoto,
        enviarFormulario: enviarFormulario,
        idComSufixo: idComSufixo,
    };
})(window);
