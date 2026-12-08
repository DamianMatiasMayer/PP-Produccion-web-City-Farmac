<?php
require_once __DIR__ . '/../modelos/contacto_modelo.php';
require_once __DIR__ . '/../validacion/ContactoValidador.php';
require_once __DIR__ . '/mail_servicio.php';


function contacto_enviar_consulta($nombre, $email, $telefono, $area, $comentario)
{
    $error = ContactoValidador::validar($nombre, $email, $telefono, $area, $comentario);
    if ($error !== '') {
        return $error;
    }

    $destino = AREAS_CONTACTO[$area]['email'];
    $cuerpo = "Nueva consulta desde el sitio de City Farmac\n\n"
        . "Nombre: $nombre\n"
        . "Email: $email\n"
        . "Teléfono: $telefono\n"
        . "Área: " . AREAS_CONTACTO[$area]['nombre'] . "\n\n"
        . "Comentario:\n$comentario";

    if (!mail_enviar($destino, 'Nueva consulta de contacto - City Farmac', $cuerpo)) {
        return 'No se pudo enviar tu consulta. Intentá nuevamente.';
    }
    return '';
}