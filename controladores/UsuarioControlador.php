<?php

require_once __DIR__ . '/../modelos/usuario_modelo.php';
require_once __DIR__ . '/../modelos/perfil_modelo.php';
require_once __DIR__ . '/../validacion/UsuarioValidador.php';

class UsuarioControlador
{
    public static function listar(mysqli $conexion): array
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
            $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
            if ($id === (int) $_SESSION['usuario_id']) {
                $destino = 'usuarios.php?error=propio';
            } elseif ($id > 0 && usuario_cambiar_estado($conexion, $id)) {
                $destino = 'usuarios.php?ok=estado';
            } else {
                $destino = 'usuarios.php?error=estado';
            }
            header('Location: ' . $destino);
            exit;
        }

        $mensajes_ok = array(
            'estado' => 'Estado del usuario actualizado.',
            'creado' => 'Usuario creado correctamente.',
            'modificado' => 'Usuario modificado correctamente.',
        );
        $mensajes_error = array(
            'propio' => 'No podés desactivar tu propio usuario.',
            'estado' => 'No se pudo actualizar el estado del usuario.',
        );

        $ok = (isset($_GET['ok']) && is_string($_GET['ok'])) ? $_GET['ok'] : '';
        $error = (isset($_GET['error']) && is_string($_GET['error'])) ? $_GET['error'] : '';

        $tipo = '';
        $mensaje = '';
        if (isset($mensajes_ok[$ok])) {
            $tipo = 'exito';
            $mensaje = $mensajes_ok[$ok];
        } elseif (isset($mensajes_error[$error])) {
            $tipo = 'error';
            $mensaje = $mensajes_error[$error];
        }

        return array(
            'usuarios' => usuarios_listar($conexion),
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }

    public static function formulario(mysqli $conexion): array
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $usuario = $id > 0 ? usuario_obtener($conexion, $id) : null;
        $no_encontrado = ($id > 0 && $usuario === null);
        $modo_edicion = ($usuario !== null);

        $datos = array(
            'no_encontrado' => $no_encontrado,
            'modo_edicion' => $modo_edicion,
            'nombre' => $modo_edicion ? $usuario['nombre'] : '',
            'email' => $modo_edicion ? $usuario['email'] : '',
            'perfil_id' => $modo_edicion ? (int) $usuario['perfil_id'] : 0,
            'perfiles' => perfiles_activos_listar($conexion),
            'tipo' => '',
            'mensaje' => '',
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$no_encontrado) {
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $clave = isset($_POST['clave']) ? $_POST['clave'] : '';
            $perfil_id = isset($_POST['perfil']) ? (int) $_POST['perfil'] : 0;

            $datos['nombre'] = $nombre;
            $datos['email'] = $email;
            $datos['perfil_id'] = $perfil_id;

            $error = UsuarioValidador::validarFormulario($conexion, $nombre, $email, $clave, $perfil_id, $id);
            if ($error === '') {
                $guardado = $modo_edicion
                    ? usuario_actualizar($conexion, $id, $nombre, $email, $clave, $perfil_id)
                    : usuario_crear($conexion, $nombre, $email, $clave, $perfil_id);

                if ($guardado) {
                    // Si se modificó a sí mismo, se actualizan sus datos en la sesión
                    if ($modo_edicion && $id === (int) $_SESSION['usuario_id']) {
                        $_SESSION['perfil_id'] = $perfil_id;
                        $_SESSION['usuario'] = $nombre;
                    }
                    header('Location: usuarios.php?ok=' . ($modo_edicion ? 'modificado' : 'creado'));
                    exit;
                }
                $error = 'No se pudo guardar el usuario. Intentá nuevamente.';
            }
            $datos['tipo'] = 'error';
            $datos['mensaje'] = $error;
        }

        if ($no_encontrado) {
            $datos['titulo'] = 'Usuario no encontrado';
        } else {
            $datos['titulo'] = $modo_edicion ? 'Editar usuario' : 'Nuevo usuario';
        }
        return $datos;
    }
}