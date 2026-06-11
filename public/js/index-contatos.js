(function () {
    'use strict';

    var CF = window.ContatoFormulario;
    var scrollEl = document.getElementById('lista-contatos-scroll');
    var filtro = document.getElementById('filtro-contatos');
    var rail = document.querySelector('.alphabet-rail');
    var modal = document.getElementById('modal-adicionar-contato');
    var modalEditar = document.getElementById('modal-editar-contato');
    var formContato = document.getElementById('form-adicionar-contato');
    var formEditar = document.getElementById('form-editar-contato');
    var btnAbrirModal = document.getElementById('btn-abrir-modal-contato');
    var btnOcultarContatos = document.getElementById('btn-ocultar-contatos');
    var listaContatosMascarada = false;
    var contatosDesmascarados = new Set();
    var STORAGE_PREFIXO_PRIVACIDADE = 'gerenciador-contatos-privacidade:';
    var COOKIE_PRIVACIDADE = 'gc_privacidade';
    var TAMANHO_MASCARA_TELEFONE = 11;
    var TAMANHO_MASCARA_EMAIL = 26;
    var btnFecharModal = document.getElementById('btn-fechar-modal-contato');
    var btnCancelarModal = document.getElementById('btn-cancelar-modal-contato');
    var btnSalvar = document.getElementById('btn-salvar-contato');
    var btnFecharModalEditar = document.getElementById('btn-fechar-modal-editar-contato');
    var btnCancelarModalEditar = document.getElementById('btn-cancelar-modal-editar-contato');
    var btnSalvarEditar = document.getElementById('btn-salvar-editar-contato');
    var tplSecao = document.getElementById('tpl-contato-secao');
    var tplLinha = document.getElementById('tpl-contato-linha');
    var SUFIXO_EDITAR = '-editar';

    var RAIL_LINK_CLASSES = 'alphabet-link flex h-[26px] w-[26px] shrink-0 select-none items-center justify-center overflow-hidden rounded-md text-center font-bold leading-none lg:h-auto lg:min-h-[25px] lg:w-full lg:overflow-visible lg:rounded-lg cursor-pointer';
    var RAIL_SPAN_CLASSES = 'alphabet-link flex h-[26px] w-[26px] shrink-0 select-none items-center justify-center overflow-hidden rounded-md text-center font-bold leading-none lg:h-auto lg:min-h-[25px] lg:w-full lg:overflow-visible lg:rounded-lg cursor-default';

    function normalizar(s) {
        return (s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    function textoMascarado(tamanho) {
        return '*'.repeat(tamanho);
    }

    function emailUsuarioStorage() {
        var main = document.querySelector('.main-index-contatos');

        return main ? main.getAttribute('data-usuario-email') || '' : '';
    }

    function chavePrivacidadeStorage() {
        var email = emailUsuarioStorage();

        return email ? STORAGE_PREFIXO_PRIVACIDADE + email : '';
    }

    function normalizarDesmascarados(lista) {
        if (!Array.isArray(lista)) {
            return [];
        }

        return lista
            .map(function (id) {
                return parseInt(id, 10);
            })
            .filter(function (id) {
                return id > 0;
            });
    }

    function lerCookiePrivacidade() {
        var email = emailUsuarioStorage();

        if (!email) {
            return null;
        }

        var partes = document.cookie ? document.cookie.split(';') : [];

        for (var i = 0; i < partes.length; i++) {
            var parte = partes[i].trim();

            if (parte.indexOf(COOKIE_PRIVACIDADE + '=') !== 0) {
                continue;
            }

            try {
                var bruto = decodeURIComponent(parte.slice(COOKIE_PRIVACIDADE.length + 1));
                var dados = JSON.parse(bruto);

                if (!dados || dados.e !== email) {
                    return null;
                }

                return {
                    mascarada: Boolean(dados.mascarada),
                    desmascarados: normalizarDesmascarados(dados.desmascarados),
                };
            } catch (erro) {
                return null;
            }
        }

        return null;
    }

    function carregarEstadoPrivacidade() {
        var vazio = { mascarada: false, desmascarados: [] };
        var doCookie = lerCookiePrivacidade();

        if (doCookie) {
            return doCookie;
        }

        var chave = chavePrivacidadeStorage();

        if (!chave) {
            return vazio;
        }

        try {
            var bruto = localStorage.getItem(chave);

            if (!bruto) {
                return vazio;
            }

            var dados = JSON.parse(bruto);

            return {
                mascarada: Boolean(dados.mascarada),
                desmascarados: normalizarDesmascarados(dados.desmascarados),
            };
        } catch (erro) {
            return vazio;
        }
    }

    function salvarEstadoPrivacidade() {
        var email = emailUsuarioStorage();
        var payload = {
            e: email,
            mascarada: listaContatosMascarada,
            desmascarados: Array.from(contatosDesmascarados),
        };
        var chave = chavePrivacidadeStorage();

        if (chave) {
            try {
                localStorage.setItem(
                    chave,
                    JSON.stringify({
                        mascarada: payload.mascarada,
                        desmascarados: payload.desmascarados,
                    })
                );
            } catch (erro) {
                /* storage indisponível */
            }
        }

        if (!email) {
            return;
        }

        document.cookie =
            COOKIE_PRIVACIDADE +
            '=' +
            encodeURIComponent(JSON.stringify(payload)) +
            ';path=/;max-age=31536000;SameSite=Lax';
    }

    function idContatoDaLinha(tr) {
        return parseInt(tr.getAttribute('data-contato-id') || '0', 10);
    }

    function linhaEstaMascarada(tr) {
        return tr.getAttribute('data-contato-mascarado') === 'true';
    }

    function aplicarExibicaoLinha(tr) {
        if (!tr) {
            return;
        }

        var telefone = tr.getAttribute('data-telefone') || '';
        var email = tr.getAttribute('data-email') || '';
        var telEl = tr.querySelector('[data-contato-telefone]');
        var emailEl = tr.querySelector('[data-contato-email]');

        if (linhaEstaMascarada(tr)) {
            if (telEl) {
                telEl.textContent = textoMascarado(TAMANHO_MASCARA_TELEFONE);
            }

            if (emailEl) {
                emailEl.textContent = textoMascarado(TAMANHO_MASCARA_EMAIL);
            }

            return;
        }

        if (telEl) {
            telEl.textContent = telefone;
        }

        if (emailEl) {
            emailEl.textContent = email;
        }
    }

    function linhaEstaCriptografada(tr) {
        return tr.getAttribute('data-contato-criptografado') === 'true';
    }

    function limparDadosSensiveisLinha(tr) {
        if (!tr) {
            return;
        }

        tr.setAttribute('data-telefone', '');
        tr.setAttribute('data-email', '');
    }

    function mascararLinha(tr, limparDados) {
        if (!tr) {
            return;
        }

        if (limparDados || linhaEstaCriptografada(tr)) {
            limparDadosSensiveisLinha(tr);
        }

        tr.setAttribute('data-contato-mascarado', 'true');
        aplicarExibicaoLinha(tr);
    }

    function desmascararLinha(tr, contato) {
        if (!tr) {
            return;
        }

        if (contato) {
            if (contato.telefone !== undefined) {
                tr.setAttribute('data-telefone', contato.telefone || '');
            }

            if (contato.email !== undefined) {
                tr.setAttribute('data-email', contato.email || '');
            }
        }

        tr.setAttribute('data-contato-mascarado', 'false');
        aplicarExibicaoLinha(tr);

        if (contato && (contato.telefone !== undefined || contato.email !== undefined)) {
            tr.setAttribute('data-contato-criptografado', 'true');
        }

        var id = contato && contato.id ? parseInt(String(contato.id), 10) : idContatoDaLinha(tr);

        if (id > 0) {
            contatosDesmascarados.add(id);
        }

        salvarEstadoPrivacidade();
    }

    function linhaContatoPorId(id) {
        if (!scrollEl || !id) {
            return null;
        }

        return scrollEl.querySelector('tr.contato-linha[data-contato-id="' + CSS.escape(String(id)) + '"]');
    }

    function aplicarMascaraGlobalAposOcultar() {
        listaContatosMascarada = true;
        contatosDesmascarados.clear();

        if (!scrollEl) {
            salvarEstadoPrivacidade();

            return;
        }

        scrollEl.querySelectorAll('tr.contato-linha').forEach(function (tr) {
            tr.setAttribute('data-contato-criptografado', 'true');
            mascararLinha(tr, true);
        });

        salvarEstadoPrivacidade();
    }

    function ocultarInformacoesContatos() {
        if (!btnOcultarContatos) {
            return;
        }

        btnOcultarContatos.disabled = true;

        fetch('/contatos/ocultar', {
            method: 'POST',
            headers: { Accept: 'application/json' },
        })
            .then(function (res) {
                var tipo = res.headers.get('content-type') || '';

                if (tipo.indexOf('application/json') === -1) {
                    return { ok: false, data: null };
                }

                return res.json().then(function (data) {
                    return { ok: res.ok, data: data };
                });
            })
            .then(function (resultado) {
                if (!resultado.ok || !resultado.data || !resultado.data.ok) {
                    throw new Error('ocultar');
                }

                aplicarMascaraGlobalAposOcultar();

                if (typeof mostrarToast === 'function') {
                    mostrarToast('Informações dos contatos ocultadas.', 'sucesso');
                }
            })
            .catch(function () {
                if (typeof mostrarToast === 'function') {
                    mostrarToast('Não foi possível ocultar os contatos. Tente novamente.', 'erro');
                }
            })
            .finally(function () {
                btnOcultarContatos.disabled = false;
            });
    }

    function restaurarEstadoPrivacidade() {
        var estado = carregarEstadoPrivacidade();

        listaContatosMascarada = estado.mascarada;
        contatosDesmascarados = new Set(estado.desmascarados);
        document.documentElement.removeAttribute('data-contatos-privacidade-aguardando');

        if (listaContatosMascarada && !lerCookiePrivacidade()) {
            salvarEstadoPrivacidade();
        }

        if (!scrollEl || !listaContatosMascarada) {
            return;
        }

        scrollEl.querySelectorAll('tr.contato-linha').forEach(function (tr) {
            var id = idContatoDaLinha(tr);
            var deveMascarar = !contatosDesmascarados.has(id);

            if (deveMascarar && !linhaEstaMascarada(tr)) {
                mascararLinha(tr, linhaEstaCriptografada(tr));

                return;
            }

            if (!deveMascarar && linhaEstaMascarada(tr)) {
                tr.setAttribute('data-contato-mascarado', 'false');
                aplicarExibicaoLinha(tr);
            }
        });
    }

    function idSecaoParaLetra(letra) {
        return letra === '#' ? 'secao-outros' : 'secao-' + letra;
    }

    function compararLetras(a, b) {
        if (a === '#') {
            return 1;
        }

        if (b === '#') {
            return -1;
        }

        return a.localeCompare(b);
    }

    function linksRail() {
        return rail ? rail.querySelectorAll('a[data-rail-letter]') : [];
    }

    function aplicarFiltro() {
        if (!scrollEl) {
            return;
        }

        var q = filtro ? normalizar(filtro.value) : '';
        var linhas = scrollEl.querySelectorAll('tr.contato-linha');
        var secoes = scrollEl.querySelectorAll('section.contato-secao');

        linhas.forEach(function (tr) {
            var hay = normalizar(tr.getAttribute('data-busca') || '');
            var ok = !q || hay.indexOf(q) !== -1;
            tr.classList.toggle('hidden', !ok);
        });

        secoes.forEach(function (sec) {
            var vis = sec.querySelector('tr.contato-linha:not(.hidden)');
            sec.classList.toggle('hidden', !vis);
        });

        var semResultados = document.getElementById('sem-resultados-busca');
        var nenhumaLinha = q && !scrollEl.querySelector('tr.contato-linha:not(.hidden)');

        if (semResultados) {
            semResultados.classList.toggle('hidden', !nenhumaLinha);
        }

        aplicarLetraAtivaDoScroll();
    }

    function atualizarRailAtivo(letra) {
        linksRail().forEach(function (a) {
            var isAtivo = Boolean(letra && a.getAttribute('data-letra') === letra);
            a.classList.toggle('alphabet-link--ativo', isAtivo);

            if (isAtivo) {
                a.scrollIntoView({ block: 'nearest', inline: 'nearest' });
            }
        });
    }

    function secoesVisiveis() {
        if (!scrollEl) {
            return [];
        }

        return Array.prototype.slice.call(scrollEl.querySelectorAll('section.contato-secao:not(.hidden)'));
    }

    function secaoMaisVisivelFallback() {
        if (!scrollEl) {
            return null;
        }

        var root = scrollEl.getBoundingClientRect();
        var lista = secoesVisiveis();
        var best = null;
        var bestArea = -1;

        lista.forEach(function (sec) {
            var r = sec.getBoundingClientRect();
            var top = Math.max(r.top, root.top);
            var bottom = Math.min(r.bottom, root.bottom);
            var h = Math.max(0, bottom - top);

            if (h > bestArea) {
                bestArea = h;
                best = sec;
            }
        });

        return best;
    }

    function aplicarLetraAtivaDoScroll() {
        var best = secaoMaisVisivelFallback();
        var letra = best ? best.getAttribute('data-secao-letra') : null;

        atualizarRailAtivo(letra);
    }

    if (rail && scrollEl) {
        rail.addEventListener('click', function (e) {
            var a = e.target.closest('a[data-rail-letter]');

            if (!a) {
                return;
            }

            var href = a.getAttribute('href') || '';
            var id = href.charAt(0) === '#' ? href.slice(1) : '';
            var alvo = id ? document.getElementById(id) : null;

            if (alvo && scrollEl.contains(alvo)) {
                e.preventDefault();
                alvo.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });

        var ro = new ResizeObserver(function () {
            aplicarLetraAtivaDoScroll();
        });

        ro.observe(scrollEl);

        scrollEl.addEventListener('scroll', function () {
            aplicarLetraAtivaDoScroll();
        }, { passive: true });
    }

    if (filtro) {
        filtro.addEventListener('input', aplicarFiltro);
    }

    aplicarFiltro();
    restaurarEstadoPrivacidade();

    function limparFormularioModal() {
        if (formContato) {
            formContato.reset();
        }

        CF.limparErrosFormulario('');
        CF.resetarPreviewFoto('');
    }

    function abrirModal() {
        if (!modal) {
            return;
        }

        limparFormularioModal();
        modal.showModal();
    }

    function fecharModal() {
        if (!modal) {
            return;
        }

        modal.close();
        limparFormularioModal();
    }

    function limparFormularioModalEditar() {
        if (formEditar) {
            formEditar.reset();
        }

        CF.limparErrosFormulario(SUFIXO_EDITAR);
        CF.resetarPreviewFoto(SUFIXO_EDITAR);

        if (modalEditar) {
            modalEditar.setAttribute('data-contato-id', '0');
        }
    }

    function preencherFormularioEditar(dados) {
        if (!formEditar || !dados) {
            return;
        }

        var inputNome = document.getElementById(CF.idComSufixo(SUFIXO_EDITAR, 'nome'));
        var inputTelefone = document.getElementById(CF.idComSufixo(SUFIXO_EDITAR, 'telefone'));
        var inputEmail = document.getElementById(CF.idComSufixo(SUFIXO_EDITAR, 'email'));
        var inputId = formEditar.querySelector('input[name="id"]');

        if (inputNome) {
            inputNome.value = dados.nome || '';
        }

        if (inputTelefone) {
            inputTelefone.value = dados.telefone || '';
            CF.aplicarMascaraTelefone(inputTelefone);
        }

        if (inputEmail) {
            inputEmail.value = dados.email || '';
        }

        if (inputId) {
            inputId.value = String(dados.id || '');
        }

        if (modalEditar) {
            modalEditar.setAttribute('data-contato-id', String(dados.id || ''));
        }

        CF.mostrarPreviewExistente(SUFIXO_EDITAR, dados.foto_url || '', dados.iniciais || '');
    }

    function dadosContatoDaLinha(tr) {
        return {
            id: parseInt(tr.getAttribute('data-contato-id') || '0', 10),
            nome: tr.getAttribute('data-nome') || '',
            telefone: tr.getAttribute('data-telefone') || '',
            email: tr.getAttribute('data-email') || '',
            foto_url: tr.getAttribute('data-foto-url') || '',
            iniciais: tr.getAttribute('data-iniciais') || '',
        };
    }

    function buscarContatoParaEdicao(id) {
        return fetch('/contatos/' + id, {
            method: 'GET',
            headers: { Accept: 'application/json' },
        })
            .then(function (res) {
                var tipo = res.headers.get('content-type') || '';

                if (tipo.indexOf('application/json') === -1) {
                    return null;
                }

                return res.json().then(function (data) {
                    if (!res.ok || !data || !data.ok || !data.contato) {
                        return null;
                    }

                    return data.contato;
                });
            })
            .catch(function () {
                return null;
            });
    }

    function abrirModalEditar(dados) {
        if (!modalEditar || !dados || !dados.id) {
            return;
        }

        var precisaBuscar = !dados.telefone && !dados.email;

        if (!precisaBuscar) {
            limparFormularioModalEditar();
            preencherFormularioEditar(dados);
            modalEditar.showModal();

            return;
        }

        buscarContatoParaEdicao(dados.id).then(function (contato) {
            if (!contato) {
                if (typeof mostrarToast === 'function') {
                    mostrarToast('Não foi possível carregar o contato para edição.', 'erro');
                }

                return;
            }

            limparFormularioModalEditar();
            preencherFormularioEditar({
                id: contato.id,
                nome: contato.nome,
                telefone: contato.telefone,
                email: contato.email,
                foto_url: contato.foto_url || dados.foto_url || '',
                iniciais: contato.iniciais || dados.iniciais || '',
            });
            modalEditar.showModal();
        });
    }

    function fecharModalEditar() {
        if (!modalEditar) {
            return;
        }

        modalEditar.close();
        limparFormularioModalEditar();
    }

    function contatoIdEditarAtual() {
        if (!modalEditar) {
            return 0;
        }

        return parseInt(modalEditar.getAttribute('data-contato-id') || '0', 10);
    }

    function ativarLetraNoRail(letra) {
        if (!rail) {
            return;
        }

        var rotulo = letra === '#' ? '#' : letra;
        var existente = rail.querySelector('a[data-letra="' + CSS.escape(letra) + '"]');

        if (existente) {
            return;
        }

        var filhos = rail.children;

        for (var i = 0; i < filhos.length; i++) {
            var el = filhos[i];

            if (el.tagName === 'SPAN' && el.textContent.trim() === rotulo) {
                var link = document.createElement('a');
                link.href = '#' + idSecaoParaLetra(letra);
                link.setAttribute('data-letra', letra);
                link.setAttribute('data-rail-letter', '');
                link.className = RAIL_LINK_CLASSES;
                link.textContent = rotulo;
                el.replaceWith(link);

                return;
            }
        }

        if (letra === '#') {
            var linkHash = document.createElement('a');
            linkHash.href = '#' + idSecaoParaLetra('#');
            linkHash.setAttribute('data-letra', '#');
            linkHash.setAttribute('data-rail-letter', '');
            linkHash.className = RAIL_LINK_CLASSES;
            linkHash.textContent = '#';
            rail.appendChild(linkHash);
        }
    }

    function desativarLetraNoRail(letra) {
        if (!rail) {
            return;
        }

        var link = rail.querySelector('a[data-letra="' + CSS.escape(letra) + '"]');

        if (!link) {
            return;
        }

        if (letra === '#') {
            link.remove();

            return;
        }

        var span = document.createElement('span');
        span.className = RAIL_SPAN_CLASSES;
        span.setAttribute('aria-hidden', 'true');
        span.textContent = letra;
        link.replaceWith(span);
    }

    function criarSecaoContato(letra) {
        if (!tplSecao) {
            return null;
        }

        var titulo = letra === '#' ? '#' : letra;
        var fragment = tplSecao.content.cloneNode(true);
        var section = fragment.querySelector('section');

        if (!section) {
            return null;
        }

        section.id = idSecaoParaLetra(letra);
        section.setAttribute('data-secao-letra', letra);

        var tituloEl = section.querySelector('[data-secao-titulo]');

        if (tituloEl) {
            tituloEl.textContent = titulo;
        }

        return section;
    }

    function preencherAvatar(avatarEl, contato) {
        if (!avatarEl) {
            return;
        }

        avatarEl.innerHTML = '';

        if (contato.foto_url) {
            var img = document.createElement('img');
            img.src = contato.foto_url;
            img.alt = '';
            img.className = 'size-11 shrink-0 rounded-xl object-cover';
            img.width = 44;
            img.height = 44;
            img.decoding = 'async';
            avatarEl.replaceWith(img);

            return;
        }

        avatarEl.textContent = contato.iniciais || '?';
        avatarEl.className = 'flex size-11 shrink-0 items-center justify-center rounded-xl bg-[var(--background-tertiary)] text-small font-semibold text-[var(--content-body)]';
        avatarEl.setAttribute('aria-hidden', 'true');
    }

    function montarLinhaContato(contato) {
        if (!tplLinha) {
            return null;
        }

        var busca = normalizar(contato.nome + ' ' + contato.telefone + ' ' + contato.email);
        var fragment = tplLinha.content.cloneNode(true);
        var tr = fragment.querySelector('tr.contato-linha');

        if (!tr) {
            return null;
        }

        tr.setAttribute('data-busca', busca);
        tr.setAttribute('data-contato-id', String(contato.id));
        tr.setAttribute('data-nome', contato.nome);
        tr.setAttribute('data-telefone', contato.telefone);
        tr.setAttribute('data-email', contato.email);
        tr.setAttribute('data-foto-url', contato.foto_url || '');
        tr.setAttribute('data-iniciais', contato.iniciais || '');
        tr.setAttribute(
            'data-contato-criptografado',
            listaContatosMascarada ? 'true' : 'false'
        );

        var nomeEl = tr.querySelector('[data-contato-nome]');
        var telEl = tr.querySelector('[data-contato-telefone]');
        var emailEl = tr.querySelector('[data-contato-email]');
        var avatarEl = tr.querySelector('[data-contato-avatar]');

        if (nomeEl) {
            nomeEl.textContent = contato.nome;
        }

        if (telEl) {
            telEl.textContent = contato.telefone;
        }

        if (emailEl) {
            emailEl.textContent = contato.email;
        }

        preencherAvatar(avatarEl, contato);

        if (listaContatosMascarada) {
            if (contatosDesmascarados.has(parseInt(String(contato.id), 10))) {
                tr.setAttribute('data-contato-mascarado', 'false');
                aplicarExibicaoLinha(tr);
            } else {
                mascararLinha(tr, true);
            }
        }

        return tr;
    }

    function inserirLinhaOrdenada(tbody, tr, nome) {
        var linhas = tbody.querySelectorAll('tr.contato-linha');
        var inserido = false;

        for (var i = 0; i < linhas.length; i++) {
            var nomeExistente = linhas[i].getAttribute('data-nome') || '';

            if (nome.localeCompare(nomeExistente, 'pt-BR', { sensitivity: 'base' }) < 0) {
                tbody.insertBefore(tr, linhas[i]);
                inserido = true;
                break;
            }
        }

        if (!inserido) {
            tbody.appendChild(tr);
        }
    }

    function inserirContatoNaLista(contato) {
        if (!scrollEl || !contato || !contato.letra) {
            return;
        }

        var vazio = document.getElementById('lista-contatos-vazia');

        if (vazio) {
            vazio.remove();
        }

        var letra = contato.letra;
        var secao = scrollEl.querySelector('section[data-secao-letra="' + CSS.escape(letra) + '"]');

        if (!secao) {
            secao = criarSecaoContato(letra);

            if (!secao) {
                return;
            }

            var secoes = scrollEl.querySelectorAll('section.contato-secao');
            var inseridoSecao = false;

            secoes.forEach(function (existente) {
                var letraExistente = existente.getAttribute('data-secao-letra') || '';

                if (!inseridoSecao && compararLetras(letra, letraExistente) < 0) {
                    scrollEl.insertBefore(secao, existente);
                    inseridoSecao = true;
                }
            });

            if (!inseridoSecao) {
                scrollEl.appendChild(secao);
            }

            ativarLetraNoRail(letra);
        }

        var tbody = secao.querySelector('tbody');
        var tr = montarLinhaContato(contato);

        if (!tbody || !tr) {
            return;
        }

        inserirLinhaOrdenada(tbody, tr, contato.nome);

        secao.scrollIntoView({ behavior: 'smooth', block: 'start' });
        aplicarFiltro();
        atualizarRailAtivo(letra);
    }

    function sincronizarLinhaAposEdicao(contato) {
        if (!scrollEl || !contato || !contato.id) {
            return;
        }

        var tr = linhaContatoPorId(contato.id);
        var estavaDesmascarado =
            contatosDesmascarados.has(parseInt(String(contato.id), 10)) ||
            (tr && !linhaEstaMascarada(tr));

        if (tr) {
            var secao = tr.closest('section.contato-secao');
            tr.remove();

            if (secao && !secao.querySelector('tr.contato-linha')) {
                secao.remove();
            }
        }

        inserirContatoNaLista(contato);

        if (estavaDesmascarado) {
            desmascararLinha(linhaContatoPorId(contato.id), contato);
        }
    }

    function removerContatoDaLista(id, letraSecao) {
        if (!scrollEl || !id) {
            return;
        }

        var tr = linhaContatoPorId(id);

        if (!tr) {
            return;
        }

        var secao = tr.closest('section.contato-secao');
        var letra = letraSecao || (secao ? secao.getAttribute('data-secao-letra') : null);

        tr.remove();

        if (secao && !secao.querySelector('tr.contato-linha')) {
            secao.remove();

            if (letra) {
                desativarLetraNoRail(letra);
            }
        }

        if (!scrollEl.querySelector('section.contato-secao')) {
            var vazio = document.createElement('p');
            vazio.id = 'lista-contatos-vazia';
            vazio.className = 'text-medium text-[var(--content-muted)]';
            vazio.textContent = 'Nenhum contato cadastrado ainda.';
            scrollEl.appendChild(vazio);
        }

        contatosDesmascarados.delete(parseInt(String(id), 10));
        salvarEstadoPrivacidade();
        aplicarFiltro();
        aplicarLetraAtivaDoScroll();
    }

    if (btnOcultarContatos) {
        btnOcultarContatos.addEventListener('click', ocultarInformacoesContatos);
    }

    if (btnAbrirModal) {
        btnAbrirModal.addEventListener('click', abrirModal);
    }

    if (btnFecharModal) {
        btnFecharModal.addEventListener('click', fecharModal);
    }

    if (btnCancelarModal) {
        btnCancelarModal.addEventListener('click', fecharModal);
    }

    if (btnFecharModalEditar) {
        btnFecharModalEditar.addEventListener('click', fecharModalEditar);
    }

    if (btnCancelarModalEditar) {
        btnCancelarModalEditar.addEventListener('click', fecharModalEditar);
    }

    CF.configurarMascaraTelefone(document.getElementById('telefone'));
    CF.configurarMascaraTelefone(document.getElementById(CF.idComSufixo(SUFIXO_EDITAR, 'telefone')));
    CF.configurarInputFoto('');
    CF.configurarInputFoto(SUFIXO_EDITAR);

    if (formContato) {
        formContato.addEventListener('submit', function (e) {
            e.preventDefault();

            CF.enviarFormulario({
                form: formContato,
                btnSalvar: btnSalvar,
                sufixo: '',
                url: '/contatos',
                method: 'POST',
                onSuccess: function (contato) {
                    inserirContatoNaLista(contato);
                    fecharModal();

                    if (typeof mostrarToast === 'function') {
                        mostrarToast('Contato adicionado com sucesso!', 'sucesso');
                    }
                },
            });
        });
    }

    if (formEditar) {
        formEditar.addEventListener('submit', function (e) {
            e.preventDefault();

            var id = contatoIdEditarAtual();

            if (!id) {
                return;
            }

            CF.enviarFormulario({
                form: formEditar,
                btnSalvar: btnSalvarEditar,
                sufixo: SUFIXO_EDITAR,
                url: '/contatos/' + id,
                method: 'PUT',
                onSuccess: function (contato) {
                    sincronizarLinhaAposEdicao(contato);
                    fecharModalEditar();

                    if (typeof mostrarToast === 'function') {
                        mostrarToast('Contato atualizado com sucesso!', 'sucesso');
                    }
                },
            });
        });
    }

    if (scrollEl) {
        scrollEl.addEventListener('click', function (e) {
            var btnEditar = e.target.closest('[data-acao-editar-contato]');

            if (btnEditar) {
                e.preventDefault();

                var trEditar = btnEditar.closest('tr.contato-linha');

                if (trEditar) {
                    abrirModalEditar(dadosContatoDaLinha(trEditar));
                }

                return;
            }

            var btnExcluir = e.target.closest('[data-acao-excluir-contato]');

            if (btnExcluir) {
                e.preventDefault();

                var trExcluir = btnExcluir.closest('tr.contato-linha');

                if (trExcluir) {
                    abrirModalExcluir(dadosContatoDaLinha(trExcluir));
                }

                return;
            }

            var btnVisualizar = e.target.closest('[data-acao-visualizar-contato]');

            if (!btnVisualizar) {
                return;
            }

            e.preventDefault();

            var trVisualizar = btnVisualizar.closest('tr.contato-linha');

            if (trVisualizar) {
                abrirModalVisualizar(dadosContatoDaLinha(trVisualizar));
            }
        });
    }

    var modalVisualizar = document.getElementById('modal-visualizar-contato');
    var formVisualizar = document.getElementById('form-visualizar-contato');
    var inputSenhaVisualizar = document.getElementById('senha-visualizar');
    var erroSenhaVisualizar = document.getElementById('erro-senha-visualizar');
    var btnFecharModalVisualizar = document.getElementById('btn-fechar-modal-visualizar');
    var btnVoltarVisualizar = document.getElementById('btn-voltar-visualizar');
    var btnConfirmarVisualizar = document.getElementById('btn-confirmar-visualizar');

    function limparErroSenhaVisualizar() {
        if (erroSenhaVisualizar) {
            erroSenhaVisualizar.textContent = '';
            erroSenhaVisualizar.classList.add('hidden');
        }

        if (inputSenhaVisualizar) {
            inputSenhaVisualizar.classList.remove(CF.CLASSE_BORDA_ERRO);
            inputSenhaVisualizar.classList.add(CF.CLASSE_BORDA_NORMAL);
        }
    }

    function exibirErroSenhaVisualizar(mensagem) {
        if (erroSenhaVisualizar && mensagem) {
            erroSenhaVisualizar.textContent = mensagem;
            erroSenhaVisualizar.classList.remove('hidden');
        }

        if (inputSenhaVisualizar) {
            inputSenhaVisualizar.classList.remove(CF.CLASSE_BORDA_NORMAL);
            inputSenhaVisualizar.classList.add(CF.CLASSE_BORDA_ERRO);
        }
    }

    function resetarModalVisualizar() {
        if (formVisualizar) {
            formVisualizar.reset();
        }

        limparErroSenhaVisualizar();

        if (modalVisualizar) {
            modalVisualizar.setAttribute('data-contato-id', '0');
        }
    }

    function abrirModalVisualizar(dados) {
        if (!modalVisualizar || !dados || !dados.id) {
            return;
        }

        resetarModalVisualizar();
        modalVisualizar.setAttribute('data-contato-id', String(dados.id));
        modalVisualizar.showModal();

        if (inputSenhaVisualizar) {
            inputSenhaVisualizar.focus();
        }
    }

    function fecharModalVisualizar() {
        if (!modalVisualizar) {
            return;
        }

        modalVisualizar.close();
        resetarModalVisualizar();
    }

    if (btnFecharModalVisualizar) {
        btnFecharModalVisualizar.addEventListener('click', fecharModalVisualizar);
    }

    if (btnVoltarVisualizar) {
        btnVoltarVisualizar.addEventListener('click', fecharModalVisualizar);
    }

    if (formVisualizar) {
        formVisualizar.addEventListener('submit', function (e) {
            e.preventDefault();

            var id = parseInt(modalVisualizar ? modalVisualizar.getAttribute('data-contato-id') || '0' : '0', 10);

            if (!id || !btnConfirmarVisualizar) {
                return;
            }

            limparErroSenhaVisualizar();
            btnConfirmarVisualizar.disabled = true;
            btnConfirmarVisualizar.textContent = 'Confirmando...';

            var body = new FormData(formVisualizar);

            fetch('/contatos/' + id + '/visualizar', {
                method: 'POST',
                body: body,
                headers: { Accept: 'application/json' },
            })
                .then(function (res) {
                    var tipo = res.headers.get('content-type') || '';

                    if (tipo.indexOf('application/json') === -1) {
                        return { ok: false, data: null };
                    }

                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (resultado) {
                    if (resultado.ok && resultado.data && resultado.data.contato) {
                        var contato = resultado.data.contato;

                        desmascararLinha(linhaContatoPorId(contato.id), contato);
                        fecharModalVisualizar();

                        if (typeof mostrarToast === 'function') {
                            mostrarToast('Informações reveladas.', 'sucesso');
                        }

                        return;
                    }

                    if (resultado.data && resultado.data.errors && resultado.data.errors.senha) {
                        exibirErroSenhaVisualizar(resultado.data.errors.senha[0]);

                        return;
                    }

                    if (resultado.data && resultado.data.errors && resultado.data.errors.geral) {
                        if (typeof mostrarToast === 'function') {
                            mostrarToast(resultado.data.errors.geral[0], 'erro');
                        }

                        return;
                    }

                    exibirErroSenhaVisualizar('Não foi possível visualizar o contato. Tente novamente.');
                })
                .catch(function () {
                    exibirErroSenhaVisualizar('Não foi possível visualizar o contato. Tente novamente.');
                })
                .finally(function () {
                    btnConfirmarVisualizar.disabled = false;
                    btnConfirmarVisualizar.textContent = 'Confirmar';
                });
        });
    }

    var modalExcluir = document.getElementById('modal-excluir-contato');
    var textoExcluirContato = document.getElementById('texto-excluir-contato');
    var erroExcluirContato = document.getElementById('erro-excluir-contato');
    var btnFecharModalExcluir = document.getElementById('btn-fechar-modal-excluir');
    var btnCancelarExcluir = document.getElementById('btn-cancelar-excluir');
    var btnConfirmarExcluir = document.getElementById('btn-confirmar-excluir');

    function limparErroExcluir() {
        if (erroExcluirContato) {
            erroExcluirContato.textContent = '';
            erroExcluirContato.classList.add('hidden');
        }
    }

    function exibirErroExcluir(mensagem) {
        if (erroExcluirContato && mensagem) {
            erroExcluirContato.textContent = mensagem;
            erroExcluirContato.classList.remove('hidden');
        }
    }

    function resetarModalExcluir() {
        limparErroExcluir();

        if (modalExcluir) {
            modalExcluir.setAttribute('data-contato-id', '0');
            modalExcluir.removeAttribute('data-secao-letra');
        }

        if (textoExcluirContato) {
            textoExcluirContato.textContent = 'Tem certeza que deseja excluir este contato? Esta ação não pode ser desfeita.';
        }
    }

    function abrirModalExcluir(dados) {
        if (!modalExcluir || !dados || !dados.id) {
            return;
        }

        resetarModalExcluir();
        modalExcluir.setAttribute('data-contato-id', String(dados.id));

        var tr = linhaContatoPorId(dados.id);
        var secao = tr ? tr.closest('section.contato-secao') : null;
        var letra = secao ? secao.getAttribute('data-secao-letra') : null;

        if (letra) {
            modalExcluir.setAttribute('data-secao-letra', letra);
        }

        if (textoExcluirContato && dados.nome) {
            textoExcluirContato.textContent =
                'Tem certeza que deseja excluir ' + dados.nome + '? Esta ação não pode ser desfeita.';
        }

        modalExcluir.showModal();
    }

    function fecharModalExcluir() {
        if (!modalExcluir) {
            return;
        }

        modalExcluir.close();
        resetarModalExcluir();
    }

    if (btnFecharModalExcluir) {
        btnFecharModalExcluir.addEventListener('click', fecharModalExcluir);
    }

    if (btnCancelarExcluir) {
        btnCancelarExcluir.addEventListener('click', fecharModalExcluir);
    }

    if (btnConfirmarExcluir) {
        btnConfirmarExcluir.addEventListener('click', function () {
            if (!modalExcluir) {
                return;
            }

            var id = parseInt(modalExcluir.getAttribute('data-contato-id') || '0', 10);
            var letraSecao = modalExcluir.getAttribute('data-secao-letra') || null;

            if (!id) {
                return;
            }

            limparErroExcluir();
            btnConfirmarExcluir.disabled = true;
            btnConfirmarExcluir.textContent = 'Excluindo...';

            fetch('/contatos/' + id, {
                method: 'DELETE',
                headers: { Accept: 'application/json' },
            })
                .then(function (res) {
                    var tipo = res.headers.get('content-type') || '';

                    if (tipo.indexOf('application/json') === -1) {
                        return { ok: false, data: null };
                    }

                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (resultado) {
                    if (resultado.ok && resultado.data && resultado.data.ok) {
                        removerContatoDaLista(id, letraSecao);
                        fecharModalExcluir();

                        if (typeof mostrarToast === 'function') {
                            mostrarToast('Contato excluído.', 'sucesso');
                        }

                        return;
                    }

                    if (resultado.data && resultado.data.errors && resultado.data.errors.geral) {
                        if (typeof mostrarToast === 'function') {
                            mostrarToast(resultado.data.errors.geral[0], 'erro');
                        }

                        return;
                    }

                    exibirErroExcluir('Não foi possível excluir o contato. Tente novamente.');
                })
                .catch(function () {
                    exibirErroExcluir('Não foi possível excluir o contato. Tente novamente.');
                })
                .finally(function () {
                    btnConfirmarExcluir.disabled = false;
                    btnConfirmarExcluir.textContent = 'Excluir';
                });
        });
    }
})();
