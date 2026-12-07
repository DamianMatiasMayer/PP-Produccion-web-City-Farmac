<?php

// 'log' (por defecto, no necesita nada instalado), 'mailtrap' o 'mailhog'
const MAIL_MODO = 'log';

// Usado en modo 'log': cada mail queda registrado acá en vez de enviarse
const MAIL_LOG_PATH = __DIR__ . '/../mail_log.txt';

const MAIL_REMITENTE = 'no-responder@cityfarmac.com';

// SMTP para 'mailtrap' / 'mailhog' (completar si se usa alguno de esos modos)
const MAIL_SMTP_HOST = '';
const MAIL_SMTP_PUERTO = 2525;
const MAIL_SMTP_USUARIO = '';
const MAIL_SMTP_CLAVE = '';

/**
 * Áreas de la empresa para el formulario de Contacto: clave (la que manda el
 * <select>) => [nombre a mostrar, email de destino].
 */
const AREAS_CONTACTO = array(
    'atencion'       => array('nombre' => 'Atención al cliente', 'email' => 'atencion@cityfarmac.com'),
    'ventas'         => array('nombre' => 'Ventas',              'email' => 'ventas@cityfarmac.com'),
    'administracion' => array('nombre' => 'Administración',      'email' => 'administracion@cityfarmac.com'),
    'rrhh'           => array('nombre' => 'Recursos humanos',    'email' => 'rrhh@cityfarmac.com'),
    'marketing'      => array('nombre' => 'Marketing',           'email' => 'marketing@cityfarmac.com'),
);