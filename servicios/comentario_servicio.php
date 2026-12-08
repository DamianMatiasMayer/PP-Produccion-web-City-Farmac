<?php
require_once __DIR__ . '/../modelos/comentario_modelo.php';
require_once __DIR__ . '/../validacion/ComentarioValidador.php';
require_once __DIR__ . '/mail_servicio.php';


function comentario_registrar_publico($conexion, $id_producto, $email, $comentario, $ranking, $ip)
{
     $error = ComentarioValidador::validar($conexion, $id_producto, $email, $comentario, $ranking);
    if ($error !== '') {
        return $error;
    }
    if (comentario_ip_alcanzo_limite_diario($conexion, $ip)) {
        return 'Ya dejaste un comentario hoy. Podés dejar otro mañana.';
    }
    if (!comentario_crear($conexion, $id_producto, $email, $comentario, $ranking, $ip)) {
        return 'No se pudo guardar el comentario. Intentá nuevamente.';
    }

    mail_enviar(
        $email,
        'Recibimos tu comentario - City Farmac',
        "Hola,\n\nRecibimos tu comentario y será publicado una vez que sea revisado por nuestro equipo.\n\n"
        . "Gracias por escribirnos.\nCity Farmac"
    );

    return '';
}