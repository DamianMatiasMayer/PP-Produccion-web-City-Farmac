<?php

require_once __DIR__ . '/Validador.php';
require_once __DIR__ . '/../modelos/categoria_modelo.php';

class CategoriaValidador
{
    const NOMBRE_MAX = 100;

    public static function validar(mysqli $conexion, string $nombre, ?int $id_padre, int $id_excluir = 0): string
    {
        $nombre = trim($nombre);

        $error = Validador::requerido($nombre, 'El nombre es obligatorio.')
            ?: Validador::largoMaximo($nombre, self::NOMBRE_MAX, 'El nombre no puede superar los ' . self::NOMBRE_MAX . ' caracteres.');
        if ($error !== '') {
            return $error;
        }

        if ($id_padre !== null && categoria_obtener_principal($conexion, $id_padre) === null) {
            return 'La categoría principal elegida no existe.';
        }

        if (categoria_nombre_repetido($conexion, $nombre, $id_padre, $id_excluir)) {
            return $id_padre === null
                ? 'Ya existe una categoría con ese nombre.'
                : 'Ya existe una subcategoría con ese nombre dentro de esta categoría.';
        }
        return '';
    }
}