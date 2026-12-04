<?php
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