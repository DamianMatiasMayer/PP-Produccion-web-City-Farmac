<?php

require_once __DIR__ . '/../modelos/producto_modelo.php';

class ProductoValidador
{
    public static function validar(mysqli $conexion, array $valores, ?array $archivo, ?array $actual): string
    {
        return self::datosBasicos($valores)
            ?: self::categoria($conexion, $valores['categoria_id'], $actual)
            ?: self::marca($conexion, $valores['marca_id'], $actual)
            ?: self::imagen($archivo, $actual === null);
    }

    private static function datosBasicos(array $valores): string
    {
        if ($valores['nombre'] === '') {
            return 'El nombre es obligatorio.';
        }
        if (mb_strlen($valores['nombre']) > PRODUCTO_NOMBRE_MAX) {
            return 'El nombre no puede superar los ' . PRODUCTO_NOMBRE_MAX . ' caracteres.';
        }
        if ($valores['descripcion'] === '') {
            return 'La descripción es obligatoria.';
        }
        if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $valores['precio']) || (float) $valores['precio'] <= 0) {
            return 'El precio debe ser un número mayor a cero (hasta 2 decimales).';
        }
        if (mb_strlen($valores['modelo']) > PRODUCTO_MODELO_MAX) {
            return 'El modelo no puede superar los ' . PRODUCTO_MODELO_MAX . ' caracteres.';
        }
        return '';
    }

    private static function categoria(mysqli $conexion, int $categoria_id, ?array $actual): string
    {
        $actual_cat = $actual ? (int) $actual['categoria_id'] : 0;
        foreach (producto_arbol_categorias($conexion, true, $actual_cat) as $principal) {
            foreach ($principal['subs'] as $sub) {
                if ($sub['id'] === $categoria_id) {
                    return '';
                }
            }
        }
        return 'Seleccioná una categoría válida.';
    }

    private static function marca(mysqli $conexion, int $marca_id, ?array $actual): string
    {
        $actual_marca = $actual ? (int) $actual['marca_id'] : 0;
        foreach (producto_marcas_opciones($conexion, $actual_marca) as $marca) {
            if ((int) $marca['id'] === $marca_id) {
                return '';
            }
        }
        return 'Seleccioná una marca válida.';
    }

    public static function imagen(?array $archivo, bool $obligatoria): string
    {
        $sin_archivo = ($archivo === null || $archivo['error'] === UPLOAD_ERR_NO_FILE);
        if ($sin_archivo) {
            return $obligatoria ? 'La imagen es obligatoria.' : '';
        }
        if ($archivo['error'] === UPLOAD_ERR_INI_SIZE || $archivo['error'] === UPLOAD_ERR_FORM_SIZE) {
            return 'La imagen supera el peso máximo permitido (2 MB).';
        }
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return 'No se pudo subir la imagen. Intentá nuevamente.';
        }
        if ($archivo['size'] > PRODUCTO_IMAGEN_MAX_BYTES) {
            return 'La imagen supera el peso máximo permitido (2 MB).';
        }
        $info = @getimagesize($archivo['tmp_name']);
        if ($info === false || !isset(PRODUCTO_IMAGEN_TIPOS[$info['mime']])) {
            return 'La imagen debe ser un archivo JPG, PNG o WEBP.';
        }
        return '';
    }
}