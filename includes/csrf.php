<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_campo()
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_validar()
{
    $enviado = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    $guardado = isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : '';
    return $guardado !== '' && hash_equals($guardado, $enviado);
}