<?php
require_once __DIR__ . '/../config/correo.php';


function mail_enviar(string $destino, string $asunto, string $cuerpo): bool
{
    switch (MAIL_MODO) {
        case 'mailtrap':
        case 'mailhog':
            return mail_enviar_smtp($destino, $asunto, $cuerpo);
        case 'log':
        default:
            return mail_registrar_en_log($destino, $asunto, $cuerpo);
    }
}

/** Modo de desarrollo: en vez de enviar, deja constancia del mail en un archivo. */
function mail_registrar_en_log(string $destino, string $asunto, string $cuerpo): bool
{
    $linea = sprintf(
        "[%s] De: %s | Para: %s | Asunto: %s\n%s\n%s\n\n",
        date('Y-m-d H:i:s'),
        MAIL_REMITENTE,
        $destino,
        $asunto,
        str_repeat('-', 60),
        $cuerpo
    );
    return file_put_contents(MAIL_LOG_PATH, $linea, FILE_APPEND | LOCK_EX) !== false;
}

/**
 * Envío real vía SMTP (Mailtrap / MailHog), usando sendmail/SMTP simple.
 * Requiere completar MAIL_SMTP_* en config/correo.php.
 */
function mail_enviar_smtp(string $destino, string $asunto, string $cuerpo): bool
{
    if (MAIL_SMTP_HOST === '') {
        return mail_registrar_en_log($destino, $asunto, $cuerpo . "\n(SMTP no configurado, se registró en log)");
    }
    ini_set('SMTP', MAIL_SMTP_HOST);
    ini_set('smtp_port', (string) MAIL_SMTP_PUERTO);
    $cabeceras = 'From: ' . MAIL_REMITENTE . "\r\n";
    return @mail($destino, $asunto, $cuerpo, $cabeceras);
}