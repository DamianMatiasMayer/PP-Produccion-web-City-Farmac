<?php
session_start();
require_once __DIR__ . '/../csrf.php';
require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../../modelos/perfil_modelo.php';

/** @var mysqli $conexion */

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . 'vistas/admin/login.php');
    exit();
}

$secciones_pagina = array(
    'productos.php'      => 'productos',
    'producto_form.php'  => 'productos',
    'categorias.php'     => 'categorias',
    'categoria_form.php' => 'categorias',
    'marcas.php'         => 'marcas',
    'marca_form.php'     => 'marcas',
    'comentarios.php'    => 'comentarios',
    'usuarios.php'       => 'usuarios',
    'usuario_form.php'   => 'usuarios',
    'perfiles.php'       => 'perfiles',
    'perfil_form.php'    => 'perfiles',
);

$secciones_permitidas = perfil_claves_secciones($conexion, (int) $_SESSION['perfil_id']);

$pagina_solicitada = basename($_SERVER['SCRIPT_NAME']);
if (isset($secciones_pagina[$pagina_solicitada])
    && !in_array($secciones_pagina[$pagina_solicitada], $secciones_permitidas, true)) {
    http_response_code(403);
    require __DIR__ . '/../../vistas/admin/403.php';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrf_validar()) {
    http_response_code(403);
    echo 'Solicitud no válida: el token de seguridad es incorrecto o venció. ';
    echo '<a href="' . BASE_URL . 'vistas/admin/inicio.php">Volver al inicio</a>';
    exit();
}