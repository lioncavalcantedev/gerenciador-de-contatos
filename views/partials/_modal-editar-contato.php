<?php

declare(strict_types = 1);

/** @var \App\Models\Contato|null $contato */
$modoModal    = 'editar';
$contatoModal = $contato ?? null;
require base_path('views/partials/_modal-formulario-contato.php');
