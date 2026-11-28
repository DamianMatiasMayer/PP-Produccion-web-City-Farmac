<?php

function catalogo_consultar($conexion, $sql, $tipos = '', $parametros = array())
{
    $stmt = mysqli_prepare($conexion, $sql);
    if ($tipos !== '') {
        mysqli_stmt_bind_param($stmt, $tipos, ...$parametros);
    }
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $filas = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $filas;
}

function catalogo_sql_base()
{
    return 'SELECT p.id, p.nombre, p.descripcion, p.modelo, p.precio, p.imagen, p.destacado,
                   m.nombre AS marca,
                   sc.nombre AS subcategoria,
                   pc.nombre AS categoria,
                   COALESCE(ROUND(AVG(c.ranking), 1), 0) AS ranking
            FROM productos p
            INNER JOIN marcas m      ON m.id = p.marca_id
            INNER JOIN categorias sc ON sc.id = p.categoria_id
            LEFT JOIN categorias pc  ON pc.id = sc.categoria_padre_id
            LEFT JOIN comentarios c  ON c.producto_id = p.id AND c.aprobado = 1
            WHERE p.activo = 1
              AND m.activo = 1
              AND sc.activo = 1
              AND (pc.id IS NULL OR pc.activo = 1)';
}

function catalogo_home($conexion)
{
    $base = catalogo_sql_base();
    $sql = "SELECT * FROM (
                ($base GROUP BY p.id ORDER BY ranking DESC LIMIT 10)
                UNION
                ($base AND p.destacado = 1 GROUP BY p.id)
            ) AS candidatos
            ORDER BY RAND()
            LIMIT 6";
    return catalogo_consultar($conexion, $sql);
}