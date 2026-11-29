<?php

const MARCA_NOMBRE_MAX = 60;

/** Devuelve todas las marcas ordenadas por nombre. */
function marcas_listar(mysqli $conexion): array
{
    $sql = 'SELECT id, nombre, activo FROM marcas ORDER BY nombre ASC';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $marcas = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $marcas;
}

/** Devuelve una marca por id, o null si no existe. */
function marca_obtener(mysqli $conexion, int $id): ?array
{
    $sql = 'SELECT id, nombre, activo FROM marcas WHERE id = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $marca = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);
    return $marca ?: null;
}

/** Indica si ya existe otra marca con ese nombre (se ignora la marca $excluir_id). */
function marca_nombre_existe(mysqli $conexion, string $nombre, int $excluir_id = 0): bool
{
    $sql = 'SELECT COUNT(*) AS total FROM marcas WHERE nombre = ? AND id <> ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $nombre, $excluir_id);
    mysqli_stmt_execute($stmt);
    $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return (int) $fila['total'] > 0;
}

/** Valida el nombre. Devuelve el mensaje de error, o '' si está todo bien. */
function marca_validar(mysqli $conexion, string $nombre, int $id = 0): string
{
    if ($nombre === '') {
        return 'El nombre es obligatorio.';
    }
    if (mb_strlen($nombre) > MARCA_NOMBRE_MAX) {
        return 'El nombre no puede superar los ' . MARCA_NOMBRE_MAX . ' caracteres.';
    }
    if (marca_nombre_existe($conexion, $nombre, $id)) {
        return 'Ya existe una marca con ese nombre.';
    }
    return '';
}

/** Inserta una marca (activa por defecto). Devuelve true si se guardó. */
function marca_crear(mysqli $conexion, string $nombre): bool
{
    $sql = 'INSERT INTO marcas (nombre, activo) VALUES (?, 1)';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 's', $nombre);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

/** Modifica el nombre de una marca. */
function marca_actualizar(mysqli $conexion, int $id, string $nombre): bool
{
    $sql = 'UPDATE marcas SET nombre = ? WHERE id = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'si', $nombre, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

/** Baja/alta lógica: invierte el estado activo de la marca. */
function marca_cambiar_estado(mysqli $conexion, int $id): bool
{
    $sql = 'UPDATE marcas SET activo = IF(activo = 1, 0, 1) WHERE id = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $ok = mysqli_stmt_execute($stmt);
    $afectadas = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $ok && $afectadas > 0;
}