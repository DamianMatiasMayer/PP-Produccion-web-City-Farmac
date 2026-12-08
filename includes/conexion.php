<?php

$archivo_config = __DIR__ . '/../config/base_datos.php';
if (!file_exists($archivo_config)) {
    die('Falta config/base_datos.php. Copiá config/base_datos.ejemplo.php con ese nombre y completá los datos.');
}
require_once $archivo_config;

$conexion = mysqli_connect(DB_SERVIDOR, DB_USUARIO, DB_CLAVE, DB_NOMBRE);

if (!$conexion) {
    die('Error al conectar con la base de datos: ' . mysqli_connect_error());
}

mysqli_query($conexion, 'SET NAMES utf8mb4');