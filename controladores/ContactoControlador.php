<?php

require_once __DIR__ . '/../servicios/contacto_servicio.php';
require_once __DIR__ . '/../includes/csrf.php';

class ContactoControlador
{
    public static function formulario(): array
    {
        $datos = array(
            'nombre' => '', 'email' => '', 'telefono' => '', 'area' => '', 'comentario' => '',
            'tipo' => '', 'mensaje' => '',
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos['nombre'] = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $datos['email'] = isset($_POST['email']) ? trim($_POST['email']) : '';
            $datos['telefono'] = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
            $datos['area'] = isset($_POST['area']) ? trim($_POST['area']) : '';
            $datos['comentario'] = isset($_POST['comentario']) ? trim($_POST['comentario']) : '';

            if (!csrf_validar()) {
                $error = 'La solicitud no es válida. Recargá la página e intentá de nuevo.';
            } else {
                $error = contacto_enviar_consulta(
                    $datos['nombre'], $datos['email'], $datos['telefono'], $datos['area'], $datos['comentario']
                );
            }
            if ($error === '') {
                header('Location: contacto.php?ok=1');
                exit;
            }
            $datos['tipo'] = 'error';
            $datos['mensaje'] = $error;
        } elseif (isset($_GET['ok'])) {
            $datos['tipo'] = 'exito';
            $datos['mensaje'] = '¡Gracias por escribirnos! Recibimos tu mensaje.';
        }

        return $datos;
    }
}