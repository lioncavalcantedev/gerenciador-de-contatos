<div class="flex min-h-screen w-full justify-center bg-[var(--background-secondary)]">
    <?php
        $_validacoesCampos = isset($validacoesCampos) && is_array($validacoesCampos) ? $validacoesCampos : [];
        $_nomeBorderClass = ! empty($_validacoesCampos['nome'] ?? [])
            ? 'border-[var(--accent-red)] hover:border-[var(--accent-red)] focus:border-[var(--accent-red)]'
            : 'border-[var(--border-primary)] hover:border-[var(--content-muted)] focus:border-[var(--accent-brand)]';
        $_emailBorderClass = ! empty($_validacoesCampos['email'] ?? [])
            ? 'border-[var(--accent-red)] hover:border-[var(--accent-red)] focus:border-[var(--accent-red)]'
            : 'border-[var(--border-primary)] hover:border-[var(--content-muted)] focus:border-[var(--accent-brand)]';
    ?>
    <div class="flex w-full min-h-screen flex-col overflow-hidden lg:flex-row">
        <?php require base_path('views/partials/_auth-panel.php') ?>

        <div class="flex min-h-0 w-full min-w-0 flex-1 flex-col items-center justify-center px-4 py-8 sm:px-8 lg:w-1/3 lg:flex-none lg:px-22 lg:py-10">
            <div class="flex min-h-0 w-full min-w-0 max-w-md flex-1 flex-col justify-center lg:max-w-xl mx-auto">
                <div class="flex w-full flex-col justify-center">
                    <p class="text-small w-full text-right font-normal text-[var(--content-body)]">
                        <span>Já tem uma conta?</span>
                        <a class="font-bold text-[var(--accent-brand)] link link-hover no-underline hover:brightness-85" href="/login">Acessar conta</a>
                    </p>
                </div>

                <div class="flex w-full min-w-0 flex-1 flex-col justify-center lg:py-0">
                    <form class="flex w-full flex-col gap-5" action="/cadastro" method="post">
                        <p class="heading w-full text-[var(--content-primary)]">Criar conta</p>

                        <div class="flex w-full flex-col gap-1">
                            <label class="text-medium w-full font-semibold text-[var(--content-primary)]" for="nome">Nome</label>

                            <input id="nome" name="nome" type="text" autocomplete="nome" placeholder="Como você se chama?" value="<?= old_input('nome') ?>" class="h-[39px] min-h-[39px] w-full rounded-lg border border-solid <?= $_nomeBorderClass ?> bg-[var(--background-secondary)] px-3 text-small text-[var(--content-primary)] placeholder:text-[var(--content-placeholder)] focus:outline-none focus:ring-0" required/>
                        </div>

                        <div class="flex w-full flex-col gap-1">
                            <label class="text-medium w-full font-semibold text-[var(--content-primary)]" for="email">E-mail</label>

                            <input id="email" name="email" type="email" autocomplete="email" placeholder="Seu e-mail aqui" value="<?= old_input('email') ?>" class="h-[39px] min-h-[39px] w-full rounded-lg border border-solid <?= $_emailBorderClass ?> bg-[var(--background-secondary)] px-3 text-small text-[var(--content-primary)] placeholder:text-[var(--content-placeholder)] focus:outline-none focus:ring-0" required/>
                        </div>

                        <div class="flex w-full flex-col gap-1">
                            <label class="text-medium w-full font-semibold text-[var(--content-primary)]" for="senha">Senha</label>

                            <?php
                                $fieldId      = 'senha';
                                $fieldName    = 'senha';
                                $placeholder  = 'Escolha uma senha segura';
                                $autocomplete = 'new-password';
                                $value        = old_input('senha');
                                $required     = true;
                                require base_path('views/partials/_password-input.php');
                            ?>
                        </div>

                        <div class="flex w-full flex-col gap-1">
                            <label class="text-medium w-full font-semibold text-[var(--content-primary)]" for="senha_confirmacao">Repetir a senha</label>

                            <?php
                                $fieldId      = 'senha_confirmacao';
                                $fieldName    = 'senha_confirmacao';
                                $placeholder  = 'Repita sua senha para confirmar';
                                $autocomplete = 'new-password';
                                $value        = old_input('senha_confirmacao');
                                $required     = true;
                                require base_path('views/partials/_password-input.php');
                            ?>
                        </div>

                        <?php require base_path('views/partials/_validation-errors.php') ?>

                        <div class="flex w-full justify-end mt-4">
                            <button type="submit" class="btn btn-md w-full min-w-0 rounded-lg border-none bg-[var(--accent-brand)] text-medium text-[var(--content-inverse)] hover:brightness-85 sm:w-auto sm:min-w-[121px]">Criar conta</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = btn.getAttribute('aria-controls');
                var input = id ? document.getElementById(id) : null;

                if (!input) {
                    return;
                }

                var eye = btn.querySelector('.icon-eye');
                var eyeOff = btn.querySelector('.icon-eye-off');
                var willShow = input.type === 'password';

                input.type = willShow ? 'text' : 'password';

                btn.setAttribute('aria-pressed', willShow ? 'true' : 'false');
                btn.setAttribute('aria-label', willShow ? 'Ocultar senha' : 'Mostrar senha');

                if (eye && eyeOff) {
                    eye.classList.toggle('hidden', willShow);
                    eyeOff.classList.toggle('hidden', !willShow);
                }
            });
        });
    })();
</script>
