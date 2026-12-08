<?php

require_once __DIR__ . '/../modelos/perfil_modelo.php';
require_once __DIR__ . '/../validacion/PerfilValidador.php';

class PerfilControlador
{
    public static function listar(mysqli $conexion): array
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
            $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
            if ($id === (int) ($_SESSION['perfil_id'] ?? 0)) {
                // No se puede inactivar el perfil del usuario que está logueado
                $destino = 'perfiles.php?error=propio';
            } elseif ($id > 0 && perfil_cambiar_estado($conexion, $id)) {
                $destino = 'perfiles.php?ok=estado';
            } else {
                $destino = 'perfiles.php?error=estado';
            }
            header('Location: ' . $destino);
            exit;
        }

        $mensajes_ok = array(
            'estado' => 'Estado del perfil actualizado.',
            'creado' => 'Perfil creado correctamente.',
            'modificado' => 'Perfil modificado correctamente.',
        );
        $mensajes_error = array(
            'propio' => 'No podés inactivar el perfil con el que iniciaste sesión.',
            'estado' => 'No se pudo actualizar el estado del perfil.',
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
            'perfiles' => perfiles_listar($conexion),
            'secciones_panel' => secciones_panel_listar($conexion),
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }

    public static function formulario(mysqli $conexion): array
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $perfil = $id > 0 ? perfil_obtener($conexion, $id) : null;
        $no_encontrado = ($id > 0 && $perfil === null);
        $modo_edicion = ($perfil !== null);

        $secciones_panel = secciones_panel_listar($conexion);

        $nombre = $modo_edicion ? $perfil['nombre'] : '';
        $seleccionadas = $modo_edicion ? $perfil['secciones'] : array();

        $tipo = '';
        $mensaje = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$no_encontrado) {
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $enviadas = (isset($_POST['secciones']) && is_array($_POST['secciones'])) ? $_POST['secciones'] : array();
            $seleccionadas = array_values(array_intersect(array_keys($secciones_panel), $enviadas));

            $error = PerfilValidador::validar($conexion, $nombre, $seleccionadas, $id);
            if ($error === '') {
                $guardado = $modo_edicion
                    ? perfil_actualizar($conexion, $id, $nombre, $seleccionadas)
                    : perfil_crear($conexion, $nombre, $seleccionadas);
                if ($guardado) {
                    header('Location: perfiles.php?ok=' . ($modo_edicion ? 'modificado' : 'creado'));
                    exit;
                }
                $error = 'No se pudo guardar el perfil. Intentá nuevamente.';
            }
            $tipo = 'error';
            $mensaje = $error;
        }

        if ($no_encontrado) {
            $titulo = 'Perfil no encontrado';
        } else {
            $titulo = $modo_edicion ? 'Editar perfil' : 'Nuevo perfil';
        }

        return array(
            'no_encontrado' => $no_encontrado,
            'modo_edicion' => $modo_edicion,
            'nombre' => $nombre,
            'seleccionadas' => $seleccionadas,
            'secciones_panel' => $secciones_panel,
            'titulo' => $titulo,
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }
}