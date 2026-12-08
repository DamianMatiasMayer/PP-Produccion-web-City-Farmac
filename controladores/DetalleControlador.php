<?php

require_once __DIR__ . '/../modelos/catalogo.php';
require_once __DIR__ . '/../modelos/comentario_modelo.php';
require_once __DIR__ . '/../servicios/comentario_servicio.php';
require_once __DIR__ . '/../includes/csrf.php';

class DetalleControlador
{
    public static function mostrar(mysqli $conexion): array
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        $producto = catalogo_producto($conexion, $id);
        if ($producto === null) {
            return array('producto' => null);
        }

        $form_email = '';
        $form_valoracion = '';
        $form_texto = '';
        $tipo = '';
        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form_email      = isset($_POST['email']) ? trim($_POST['email']) : '';
            $form_valoracion = isset($_POST['valoracion']) ? trim($_POST['valoracion']) : '';
            $form_texto      = isset($_POST['comentario']) ? trim($_POST['comentario']) : '';

            $ranking = ctype_digit($form_valoracion) ? (int) $form_valoracion : 0;
            $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';

            if (!csrf_validar()) {
                $error = 'La solicitud no es válida. Recargá la página e intentá de nuevo.';
            } else {
                $error = comentario_registrar_publico($conexion, $id, $form_email, $form_texto, $ranking, $ip);
            }

            if ($error === '') {
                header('Location: detalle.php?id=' . $id . '&ok=comentario#titulo-nuevo-comentario');
                exit;
            }
            // Hubo un error (o se alcanzó el límite diario): se vuelve a mostrar el formulario
            $tipo = 'error';
            $mensaje = $error;
        } elseif (isset($_GET['ok']) && $_GET['ok'] === 'comentario') {
            $tipo = 'exito';
            $mensaje = '¡Gracias por tu comentario! Será publicado cuando sea aprobado.';
        }

        $lista = array();
        foreach (comentarios_aprobados_de_producto($conexion, $id) as $c) {
            $lista[] = array(
                'email'      => $c['email'],
                'comentario' => $c['comentario'],
                'valoracion' => $c['ranking'],
                'fecha'      => $c['fecha_creacion'],
            );
        }

        return array(
            'id' => $id,
            'producto' => $producto,
            'detalle' => array(
                'modelo'      => $producto['modelo'] !== null ? $producto['modelo'] : 'No disponible',
                'descripcion' => $producto['descripcion'],
            ),
            'lista' => $lista,
            'promedio' => $producto['ranking'],
            'form_email' => $form_email,
            'form_valoracion' => $form_valoracion,
            'form_texto' => $form_texto,
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }
}