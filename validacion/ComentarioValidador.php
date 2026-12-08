<?php

require_once __DIR__ . '/../modelos/comentario_modelo.php';

class ComentarioValidador
{
    public static function validar($conexion, $id_producto, $email, $comentario, $ranking): string
    {
        if ($email === '' || mb_strlen($email) > COMENTARIO_EMAIL_MAX
            || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return 'Ingresá un email válido.';
        }
        if ($comentario === '') {
            return 'El comentario es obligatorio.';
        }
        if (mb_strlen($comentario) < COMENTARIO_TEXTO_MIN) {
            return 'El comentario debe tener al menos ' . COMENTARIO_TEXTO_MIN . ' caracteres.';
        }
        if (mb_strlen($comentario) > COMENTARIO_TEXTO_MAX) {
            return 'El comentario no puede superar los ' . COMENTARIO_TEXTO_MAX . ' caracteres.';
        }
        if ($ranking < 1 || $ranking > 5) {
            return 'Elegí un ranking entre 1 y 5.';
        }
        if (!comentario_producto_visible($conexion, $id_producto)) {
            return 'El producto no está disponible.';
        }
        return '';
    }
}