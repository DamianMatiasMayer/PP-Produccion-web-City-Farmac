<?php
function usuario_obtener_por_email(mysqli $conexion, string $email): ?array
{
    $sql = 'SELECT u.id, u.nombre, u.email, u.password, u.activo, u.perfil_id,
                   p.activo AS perfil_activo
            FROM usuarios u
            LEFT JOIN perfiles p ON p.id = u.perfil_id
            WHERE u.email = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $usuario = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);
    return $usuario ?: null;
}

function usuario_email_existe(mysqli $conexion, string $email, int $excluir_id = 0): bool
{
    $sql = 'SELECT COUNT(*) AS total FROM usuarios WHERE email = ? AND id <> ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $email, $excluir_id);
    mysqli_stmt_execute($stmt);
    $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return (int) $fila['total'] > 0;
}

function usuario_registrar(mysqli $conexion, string $nombre, string $email, string $clave): bool
{
    $hash = password_hash($clave, PASSWORD_DEFAULT);
    $sql = 'INSERT INTO usuarios (nombre, email, password, perfil_id, activo) VALUES (?, ?, ?, NULL, 1)';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'sss', $nombre, $email, $hash);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function usuarios_listar(mysqli $conexion): array
{
    $sql = 'SELECT u.id, u.nombre, u.email, u.activo, u.perfil_id, p.nombre AS perfil
            FROM usuarios u
            LEFT JOIN perfiles p ON p.id = u.perfil_id
            ORDER BY u.nombre ASC';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $usuarios = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $usuarios;
}

function usuario_cambiar_estado(mysqli $conexion, int $id): bool
{
    $sql = 'UPDATE usuarios SET activo = IF(activo = 1, 0, 1) WHERE id = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $ok = mysqli_stmt_execute($stmt);
    $afectadas = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $ok && $afectadas > 0;
}

/** Devuelve un usuario por id, o null si no existe. */
function usuario_obtener(mysqli $conexion, int $id): ?array
{
    $sql = 'SELECT id, nombre, email, perfil_id, activo FROM usuarios WHERE id = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $usuario ?: null;
}


function usuario_validar(mysqli $conexion, string $nombre, string $email, string $clave, int $perfil_id, int $id = 0): string
{
    if ($nombre === '' || mb_strlen($nombre) > 100) {
        return 'El nombre es obligatorio (hasta 100 caracteres).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        return 'Ingresá un email válido.';
    }
    if (usuario_email_existe($conexion, $email, $id)) {
        return 'Ya existe un usuario con ese email.';
    }
    if ($id === 0 && strlen($clave) < 8) {
        return 'La contraseña debe tener al menos 8 caracteres.';
    }
    if ($id > 0 && $clave !== '' && strlen($clave) < 8) {
        return 'La nueva contraseña debe tener al menos 8 caracteres.';
    }
    if ($perfil_id > 0 && !perfil_activo_existe($conexion, $perfil_id)) {
        return 'El perfil elegido no es válido.';
    }
    return '';
}

function usuario_crear(mysqli $conexion, string $nombre, string $email, string $clave, int $perfil_id): bool
{
    $hash = password_hash($clave, PASSWORD_DEFAULT);
    $perfil = $perfil_id > 0 ? $perfil_id : null;
    $sql = 'INSERT INTO usuarios (nombre, email, password, perfil_id, activo) VALUES (?, ?, ?, ?, 1)';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'sssi', $nombre, $email, $hash, $perfil);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function usuario_actualizar(mysqli $conexion, int $id, string $nombre, string $email, string $clave, int $perfil_id): bool
{
    $perfil = $perfil_id > 0 ? $perfil_id : null;
    if ($clave !== '') {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $sql = 'UPDATE usuarios SET nombre = ?, email = ?, password = ?, perfil_id = ? WHERE id = ?';
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, 'sssii', $nombre, $email, $hash, $perfil, $id);
    } else {
        $sql = 'UPDATE usuarios SET nombre = ?, email = ?, perfil_id = ? WHERE id = ?';
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, 'ssii', $nombre, $email, $perfil, $id);
    }
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}