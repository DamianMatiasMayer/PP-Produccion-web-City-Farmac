<?php

require_once __DIR__ . '/../modelos/comentario_modelo.php';


class ComentarioControlador
{
    public static function listar(mysqli $conexion): array
    {
        $estados_validos = array('todos', 'activos', 'inactivos');
        $estado = (isset($_GET['estado']) && is_string($_GET['estado']) && in_array($_GET['estado'], $estados_validos, true))
            ? $_GET['estado']
            : 'todos';
        $producto_id = isset($_GET['producto']) ? (int) $_GET['producto'] : 0;
        $nombre_producto = $producto_id > 0 ? comentarios_nombre_producto($conexion, $producto_id) : '';

        $tipo = '';
        $mensaje = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST'
            && isset($_POST['accion'], $_POST['id'])
            && in_array($_POST['accion'], array('aprobar', 'desaprobar'), true)) {
            $id_comentario = (int) $_POST['id'];
            $aprobar = ($_POST['accion'] === 'aprobar');
            if (comentario_cambiar_aprobacion($conexion, $id_comentario, $aprobar)) {
                $tipo = 'exito';
                $mensaje = 'El comentario #' . $id_comentario . ' fue ' . ($aprobar ? 'aprobado' : 'desaprobado') . ' correctamente.';
            } else {
                $tipo = 'error';
                $mensaje = 'No se encontró el comentario.';
            }
        }

        return array(
            'estado' => $estado,
            'producto_id' => $producto_id,
            'nombre_producto' => $nombre_producto,
            'lista' => comentarios_listar($conexion, $estado, $producto_id),
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }
}