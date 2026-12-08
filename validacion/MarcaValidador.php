<?php

require_once __DIR__ . '/Validador.php';
require_once __DIR__ . '/../modelos/marca_modelo.php';

class MarcaValidador
{
    public static function validar(mysqli $conexion, string $nombre, int $id = 0): string
    {
        return Validador::requerido($nombre, 'El nombre es obligatorio.')
            ?: Validador::largoMaximo($nombre, MARCA_NOMBRE_MAX, 'El nombre no puede superar los ' . MARCA_NOMBRE_MAX . ' caracteres.')
            ?: (marca_nombre_existe($conexion, $nombre, $id) ? 'Ya existe una marca con ese nombre.' : '');
    }
}