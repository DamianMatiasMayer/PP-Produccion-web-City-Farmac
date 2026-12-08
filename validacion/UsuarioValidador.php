<?php

require_once __DIR__ . '/Validador.php';
require_once __DIR__ . '/../modelos/usuario_modelo.php';
require_once __DIR__ . '/../modelos/perfil_modelo.php';

class UsuarioValidador
{
    const NOMBRE_MAX = 100;
    const EMAIL_MAX = 150;
    const CLAVE_MIN = 8;

    public static function validarRegistro(mysqli $conexion, string $nombre, string $email, string $clave, string $confirmacion): string
    {
        return self::datosBasicos($conexion, $nombre, $email, 0)
            ?: Validador::largoMinimo($clave, self::CLAVE_MIN, 'La contraseña debe tener al menos 8 caracteres.')
            ?: Validador::coincide($clave, $confirmacion, 'Las contraseñas no coinciden.');
    }

    public static function validarFormulario(mysqli $conexion, string $nombre, string $email, string $clave, int $perfil_id, int $id = 0): string
    {
        $error = self::datosBasicos($conexion, $nombre, $email, $id);
        if ($error !== '') {
            return $error;
        }

        if ($id === 0) {
            $error = Validador::largoMinimo($clave, self::CLAVE_MIN, 'La contraseña debe tener al menos 8 caracteres.');
        } elseif ($clave !== '') {
            $error = Validador::largoMinimo($clave, self::CLAVE_MIN, 'La nueva contraseña debe tener al menos 8 caracteres.');
        }
        if ($error !== '') {
            return $error;
        }

        if ($perfil_id > 0 && !perfil_activo_existe($conexion, $perfil_id)) {
            return 'El perfil elegido no es válido.';
        }
        return '';
    }

    private static function datosBasicos(mysqli $conexion, string $nombre, string $email, int $id): string
    {
        return Validador::requerido($nombre, 'El nombre es obligatorio (hasta 100 caracteres).')
            ?: Validador::largoMaximo($nombre, self::NOMBRE_MAX, 'El nombre es obligatorio (hasta 100 caracteres).')
            ?: Validador::email($email, 'Ingresá un email válido.')
            ?: Validador::largoMaximo($email, self::EMAIL_MAX, 'Ingresá un email válido.')
            ?: (usuario_email_existe($conexion, $email, $id) ? 'Ya existe un usuario con ese email.' : '');
    }
}