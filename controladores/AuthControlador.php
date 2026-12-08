<?php

require_once __DIR__ . '/../modelos/usuario_modelo.php';
require_once __DIR__ . '/../validacion/UsuarioValidador.php';
require_once __DIR__ . '/../includes/csrf.php';

class AuthControlador
{
    // Pantalla login.php
    public static function login(mysqli $conexion): array
    {
        if (isset($_SESSION['usuario_id'])) {
            header('Location: inicio.php');
            exit();
        }

        $tipo = '';
        $mensaje = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $clave = isset($_POST['clave']) ? $_POST['clave'] : '';

            if (!csrf_validar()) {
                $tipo = 'error';
                $mensaje = 'La solicitud no es válida. Recargá la página e intentá de nuevo.';
            } else {
                $usuario = usuario_obtener_por_email($conexion, $email);

                if ($usuario === null || !password_verify($clave, $usuario['password'])) {
                    $tipo = 'error';
                    $mensaje = 'Email o contraseña incorrectos.';
                } elseif ((int) $usuario['activo'] !== 1) {
                    $tipo = 'error';
                    $mensaje = 'Tu cuenta está inactiva. Consultá con un administrador.';
                } elseif ($usuario['perfil_id'] === null || (int) $usuario['perfil_activo'] !== 1) {
                    $tipo = 'error';
                    $mensaje = 'Tu cuenta todavía no tiene un perfil asignado.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = (int) $usuario['id'];
                    $_SESSION['usuario'] = $usuario['nombre'];
                    $_SESSION['perfil_id'] = (int) $usuario['perfil_id'];
                    header('Location: inicio.php');
                    exit();
                }
            }
        }

        return array('tipo' => $tipo, 'mensaje' => $mensaje);
    }

    public static function registro(mysqli $conexion): array
    {
        $nombre = '';
        $email = '';
        $tipo = '';
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $clave = isset($_POST['clave']) ? $_POST['clave'] : '';
            $confirmacion = isset($_POST['confirmacion']) ? $_POST['confirmacion'] : '';

            if (!csrf_validar()) {
                $error = 'La solicitud no es válida. Recargá la página e intentá de nuevo.';
            } else {
                $error = UsuarioValidador::validarRegistro($conexion, $nombre, $email, $clave, $confirmacion);
            }

            if ($error !== '') {
                $tipo = 'error';
                $mensaje = $error;
            } elseif (usuario_registrar($conexion, $nombre, $email, $clave)) {
                $tipo = 'exito';
                $mensaje = 'Cuenta creada. Un administrador debe asignarte un perfil antes de que puedas ingresar al panel.';
                $nombre = '';
                $email = '';
            } else {
                $tipo = 'error';
                $mensaje = 'No se pudo crear la cuenta. Intentá nuevamente.';
            }
        }

        return array('nombre' => $nombre, 'email' => $email, 'tipo' => $tipo, 'mensaje' => $mensaje);
    }

    public static function salir(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = array();
        session_destroy();
        header('Location: login.php');
        exit();
    }
}