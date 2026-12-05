<?php
const PERFIL_NOMBRE_MAX = 60;

function perfil_claves_secciones(mysqli $conexion, int $perfil_id): array
{
    $sql = 'SELECT s.clave
            FROM perfil_seccion ps
            INNER JOIN secciones s ON s.id = ps.seccion_id
            INNER JOIN perfiles p  ON p.id = ps.perfil_id
            WHERE ps.perfil_id = ? AND p.activo = 1';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $perfil_id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $claves = array();
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $claves[] = $fila['clave'];
    }
    mysqli_stmt_close($stmt);
    return $claves;
}

function perfiles_activos_listar(mysqli $conexion): array
{
    $sql = 'SELECT id, nombre FROM perfiles WHERE activo = 1 ORDER BY nombre ASC';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $perfiles = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $perfiles;
}

function perfil_activo_existe(mysqli $conexion, int $id): bool
{
    $sql = 'SELECT COUNT(*) AS total FROM perfiles WHERE id = ? AND activo = 1';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return (int) $fila['total'] > 0;
}

// ---------------------------------------------------------------------------
// ABM de perfiles (panel admin). Acá se ven también los perfiles inactivos.
// ---------------------------------------------------------------------------

/** Secciones del panel: clave => nombre, en el orden de la tabla. */
function secciones_panel_listar(mysqli $conexion): array
{
    $sql = 'SELECT clave, nombre FROM secciones ORDER BY id ASC';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_execute($stmt);
    $filas = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    $secciones = array();
    foreach ($filas as $fila) {
        $secciones[$fila['clave']] = $fila['nombre'];
    }
    return $secciones;
}

/** Todos los perfiles con las claves de las secciones a las que tienen acceso. */
function perfiles_listar(mysqli $conexion): array
{
    $sql = 'SELECT p.id, p.nombre, p.activo, GROUP_CONCAT(s.clave ORDER BY s.id) AS claves
            FROM perfiles p
            LEFT JOIN perfil_seccion ps ON ps.perfil_id = p.id
            LEFT JOIN secciones s ON s.id = ps.seccion_id
            GROUP BY p.id, p.nombre, p.activo
            ORDER BY p.nombre ASC';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_execute($stmt);
    $perfiles = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    foreach ($perfiles as $i => $perfil) {
        $perfiles[$i]['secciones'] = $perfil['claves'] === null ? array() : explode(',', $perfil['claves']);
        unset($perfiles[$i]['claves']);
    }
    return $perfiles;
}

/** Devuelve un perfil (con sus secciones) por id, o null si no existe. */
function perfil_obtener(mysqli $conexion, int $id): ?array
{
    $sql = 'SELECT id, nombre, activo FROM perfiles WHERE id = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $perfil = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if (!$perfil) {
        return null;
    }

    $sql = 'SELECT s.clave FROM perfil_seccion ps
            INNER JOIN secciones s ON s.id = ps.seccion_id
            WHERE ps.perfil_id = ? ORDER BY s.id ASC';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $perfil['secciones'] = array();
    foreach (mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC) as $fila) {
        $perfil['secciones'][] = $fila['clave'];
    }
    mysqli_stmt_close($stmt);
    return $perfil;
}

/** Indica si ya existe otro perfil con ese nombre (se ignora el perfil $excluir_id). */
function perfil_nombre_existe(mysqli $conexion, string $nombre, int $excluir_id = 0): bool
{
    $sql = 'SELECT COUNT(*) AS total FROM perfiles WHERE nombre = ? AND id <> ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $nombre, $excluir_id);
    mysqli_stmt_execute($stmt);
    $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return (int) $fila['total'] > 0;
}

/** Valida nombre y secciones. Devuelve el mensaje de error, o '' si está todo bien. */
function perfil_validar(mysqli $conexion, string $nombre, array $claves, int $id = 0): string
{
    if ($nombre === '') {
        return 'El nombre del perfil es obligatorio.';
    }
    if (mb_strlen($nombre) > PERFIL_NOMBRE_MAX) {
        return 'El nombre no puede superar los ' . PERFIL_NOMBRE_MAX . ' caracteres.';
    }
    if (perfil_nombre_existe($conexion, $nombre, $id)) {
        return 'Ya existe un perfil con ese nombre.';
    }
    $validas = array_keys(secciones_panel_listar($conexion));
    if (count($claves) === 0 || count(array_diff($claves, $validas)) > 0) {
        return 'Seleccioná al menos una sección del panel.';
    }
    return '';
}

/** Asigna las secciones (por clave) a un perfil. Lanza excepción si falla (la usan crear/actualizar). */
function perfil_asignar_secciones(mysqli $conexion, int $perfil_id, array $claves): void
{
    $sql = 'INSERT INTO perfil_seccion (perfil_id, seccion_id)
            SELECT ?, id FROM secciones WHERE clave = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    $clave = '';
    mysqli_stmt_bind_param($stmt, 'is', $perfil_id, $clave);
    foreach ($claves as $clave) {
        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException('No se pudo asignar la sección.');
        }
    }
    mysqli_stmt_close($stmt);
}

/** Crea un perfil (activo) con sus secciones, todo en una transacción. */
function perfil_crear(mysqli $conexion, string $nombre, array $claves): bool
{
    mysqli_begin_transaction($conexion);
    try {
        $stmt = mysqli_prepare($conexion, 'INSERT INTO perfiles (nombre, activo) VALUES (?, 1)');
        mysqli_stmt_bind_param($stmt, 's', $nombre);
        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException('No se pudo crear el perfil.');
        }
        $perfil_id = (int) mysqli_insert_id($conexion);
        mysqli_stmt_close($stmt);

        perfil_asignar_secciones($conexion, $perfil_id, $claves);
        mysqli_commit($conexion);
        return true;
    } catch (Throwable $e) {
        mysqli_rollback($conexion);
        return false;
    }
}

/** Modifica el nombre y reemplaza las secciones del perfil, en una transacción. */
function perfil_actualizar(mysqli $conexion, int $id, string $nombre, array $claves): bool
{
    mysqli_begin_transaction($conexion);
    try {
        $stmt = mysqli_prepare($conexion, 'UPDATE perfiles SET nombre = ? WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'si', $nombre, $id);
        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException('No se pudo modificar el perfil.');
        }
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($conexion, 'DELETE FROM perfil_seccion WHERE perfil_id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        if (!mysqli_stmt_execute($stmt)) {
            throw new RuntimeException('No se pudieron actualizar las secciones.');
        }
        mysqli_stmt_close($stmt);

        perfil_asignar_secciones($conexion, $id, $claves);
        mysqli_commit($conexion);
        return true;
    } catch (Throwable $e) {
        mysqli_rollback($conexion);
        return false;
    }
}

/** Baja/alta lógica: invierte el estado activo del perfil. */
function perfil_cambiar_estado(mysqli $conexion, int $id): bool
{
    $sql = 'UPDATE perfiles SET activo = IF(activo = 1, 0, 1) WHERE id = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $ok = mysqli_stmt_execute($stmt);
    $afectadas = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $ok && $afectadas > 0;
}