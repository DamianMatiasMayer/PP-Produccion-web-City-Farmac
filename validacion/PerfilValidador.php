<?php

require_once __DIR__ . '/Validador.php';
require_once __DIR__ . '/../modelos/perfil_modelo.php';

class PerfilValidador
{
    public static function validar(mysqli $conexion, string $nombre, array $claves, int $id = 0): string
    {
        $error = Validador::requerido($nombre, 'El nombre del perfil es obligatorio.')
            ?: Validador::largoMaximo($nombre, PERFIL_NOMBRE_MAX, 'El nombre no puede superar los ' . PERFIL_NOMBRE_MAX . ' caracteres.')
            ?: (perfil_nombre_existe($conexion, $nombre, $id) ? 'Ya existe un perfil con ese nombre.' : '');
        if ($error !== '') {
            return $error;
        }

        $validas = array_keys(secciones_panel_listar($conexion));
        if (count($claves) === 0 || count(array_diff($claves, $validas)) > 0) {
            return 'Seleccioná al menos una sección del panel.';
        }
        return '';
    }
}