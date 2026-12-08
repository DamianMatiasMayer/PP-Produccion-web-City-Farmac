<?php

require_once __DIR__ . '/../modelos/marca_modelo.php';
require_once __DIR__ . '/../validacion/MarcaValidador.php';

class MarcaControlador
{
    public static function listar(mysqli $conexion): array
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
            $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
            if ($id > 0 && marca_cambiar_estado($conexion, $id)) {
                header('Location: marcas.php?ok=estado');
            } else {
                header('Location: marcas.php?error=estado');
            }
            exit;
        }

        $mensajes_ok = array(
            'estado' => 'Estado de la marca actualizado.',
            'creada' => 'Marca creada correctamente.',
            'modificada' => 'Marca modificada correctamente.',
        );
        $mensajes_error = array(
            'estado' => 'No se pudo actualizar el estado de la marca.',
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
            'marcas' => marcas_listar($conexion),
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }

    public static function formulario(mysqli $conexion): array
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $marca = $id > 0 ? marca_obtener($conexion, $id) : null;
        $no_encontrada = ($id > 0 && $marca === null);
        $modo_edicion = ($marca !== null);

        $datos = array(
            'no_encontrada' => $no_encontrada,
            'modo_edicion' => $modo_edicion,
            'nombre' => $modo_edicion ? $marca['nombre'] : '',
            'tipo' => '',
            'mensaje' => '',
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$no_encontrada) {
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $datos['nombre'] = $nombre;

            $error = MarcaValidador::validar($conexion, $nombre, $id);
            if ($error === '') {
                $guardado = $modo_edicion
                    ? marca_actualizar($conexion, $id, $nombre)
                    : marca_crear($conexion, $nombre);
                if ($guardado) {
                    header('Location: marcas.php?ok=' . ($modo_edicion ? 'modificada' : 'creada'));
                    exit;
                }
                $error = 'No se pudo guardar la marca. Intentá nuevamente.';
            }
            $datos['tipo'] = 'error';
            $datos['mensaje'] = $error;
        }

        if ($no_encontrada) {
            $datos['titulo'] = 'Marca no encontrada';
        } else {
            $datos['titulo'] = $modo_edicion ? 'Editar marca' : 'Nueva marca';
        }
        return $datos;
    }
}