<?php

require_once __DIR__ . '/../modelos/contacto_modelo.php';

class ContactoValidador
{
    public static function validar($nombre, $email, $telefono, $area, $comentario): string
    {
        if ($nombre === '' || mb_strlen($nombre) > CONTACTO_NOMBRE_MAX) {
            return 'Ingresá tu nombre y apellido (hasta ' . CONTACTO_NOMBRE_MAX . ' caracteres).';
        }
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return 'Ingresá un email válido.';
        }
        if (!preg_match('/^[0-9+\s\-]{8,20}$/', $telefono)) {
            return 'Ingresá un teléfono válido (entre 8 y 20 caracteres, solo números, espacios, + y -).';
        }
        if (!isset(AREAS_CONTACTO[$area])) {
            return 'Seleccioná un área válida.';
        }
        if ($comentario === '' || mb_strlen($comentario) < CONTACTO_COMENTARIO_MIN) {
            return 'El comentario debe tener al menos ' . CONTACTO_COMENTARIO_MIN . ' caracteres.';
        }
        if (mb_strlen($comentario) > CONTACTO_COMENTARIO_MAX) {
            return 'El comentario no puede superar los ' . CONTACTO_COMENTARIO_MAX . ' caracteres.';
        }
        return '';
    }
}