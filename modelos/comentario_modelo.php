<?php
/**
 * Modelo de comentarios (tabla `comentarios`).
 *
 * Moderación: un comentario está "aprobado" (aprobado = 1, se muestra en el
 * sitio) o "pendiente" (aprobado = 0). Aprobar / desaprobar es una baja
 * lógica reversible: no se borra ningún comentario.
 * Todas las consultas usan sentencias preparadas.
 */

/** Ejecuta una consulta preparada y devuelve todas las filas como arrays. */
function comentario_consultar($conexion, $sql, $tipos = '', $parametros = array())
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

/**
 * Lista comentarios con el nombre del producto, del más nuevo al más viejo.
 * $estado: 'todos' | 'activos' (aprobados) | 'inactivos' (pendientes)
 * $id_producto: 0 para no filtrar por producto.
 */
function comentarios_listar($conexion, $estado = 'todos', $id_producto = 0)
{
    $sql = 'SELECT c.id, c.producto_id, p.nombre AS producto, c.email, c.comentario,
                   c.ranking, c.ip, c.aprobado, c.fecha_creacion
            FROM comentarios c
            INNER JOIN productos p ON p.id = c.producto_id
            WHERE 1 = 1';
    $tipos = '';
    $parametros = array();

    if ($estado === 'activos') {
        $sql .= ' AND c.aprobado = 1';
    } elseif ($estado === 'inactivos') {
        $sql .= ' AND c.aprobado = 0';
    }
    if ($id_producto > 0) {
        $sql .= ' AND c.producto_id = ?';
        $tipos .= 'i';
        $parametros[] = $id_producto;
    }
    $sql .= ' ORDER BY c.fecha_creacion DESC, c.id DESC';

    return comentario_consultar($conexion, $sql, $tipos, $parametros);
}

/** Nombre de un producto (para mostrar el filtro "Comentarios del producto: ..."), o '' si no existe. */
function comentarios_nombre_producto($conexion, $id_producto)
{
    $filas = comentario_consultar($conexion, 'SELECT nombre FROM productos WHERE id = ?', 'i', array($id_producto));
    return count($filas) > 0 ? $filas[0]['nombre'] : '';
}

/**
 * Aprueba (true) o desaprueba (false) un comentario.
 * Devuelve true si el comentario existe, false si no.
 */
function comentario_cambiar_aprobacion($conexion, $id, $aprobar)
{
    $existe = comentario_consultar($conexion, 'SELECT id FROM comentarios WHERE id = ?', 'i', array($id));
    if (count($existe) === 0) {
        return false;
    }
    $valor = $aprobar ? 1 : 0;
    $stmt = mysqli_prepare($conexion, 'UPDATE comentarios SET aprobado = ? WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $valor, $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return true;
}

/** Comentarios APROBADOS de un producto (para el detalle público), del más nuevo al más viejo. */
function comentarios_aprobados_de_producto($conexion, $id_producto)
{
    return comentario_consultar(
        $conexion,
        'SELECT id, email, comentario, ranking, fecha_creacion
         FROM comentarios WHERE producto_id = ? AND aprobado = 1
         ORDER BY fecha_creacion DESC, id DESC',
        'i',
        array($id_producto)
    );
}

/**
 * Ranking promedio de un producto, calculado SOLO con comentarios aprobados.
 * Devuelve array('promedio' => float|null, 'cantidad' => int); promedio es null si no hay ninguno.
 */
function comentarios_ranking_promedio($conexion, $id_producto)
{
    $filas = comentario_consultar(
        $conexion,
        'SELECT AVG(ranking) AS promedio, COUNT(*) AS cantidad
         FROM comentarios WHERE producto_id = ? AND aprobado = 1',
        'i',
        array($id_producto)
    );
    $cantidad = (int) $filas[0]['cantidad'];
    return array(
        'promedio' => $cantidad > 0 ? round((float) $filas[0]['promedio'], 1) : null,
        'cantidad' => $cantidad,
    );
}

// ---------------------------------------------------------------------------
// Alta de comentarios desde el sitio público
// ---------------------------------------------------------------------------

const COMENTARIO_EMAIL_MAX = 150;
const COMENTARIO_TEXTO_MIN = 5;
const COMENTARIO_TEXTO_MAX = 500;

/**
 * Valida los datos del formulario de comentario del Detalle.
 * Devuelve el mensaje de error, o '' si está todo bien.
 */
function comentario_validar($conexion, $id_producto, $email, $comentario, $ranking)
{
    if ($email === '' || mb_strlen($email) > COMENTARIO_EMAIL_MAX
        || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return 'Ingresá un email válido.';
    }
    if ($comentario === '') {
        return 'El comentario es obligatorio.';
    }
    if (mb_strlen($comentario) < COMENTARIO_TEXTO_MIN) {
        return 'El comentario debe tener al menos ' . COMENTARIO_TEXTO_MIN . ' caracteres.';
    }
    if (mb_strlen($comentario) > COMENTARIO_TEXTO_MAX) {
        return 'El comentario no puede superar los ' . COMENTARIO_TEXTO_MAX . ' caracteres.';
    }
    if ($ranking < 1 || $ranking > 5) {
        return 'Elegí un ranking entre 1 y 5.';
    }
    if (!comentario_producto_visible($conexion, $id_producto)) {
        return 'El producto no está disponible.';
    }
    return '';
}

/** Indica si esa IP ya dejó un comentario hoy (límite: 1 comentario por IP por día). */
function comentario_ip_alcanzo_limite_diario($conexion, $ip)
{
    $filas = comentario_consultar(
        $conexion,
        'SELECT COUNT(*) AS total FROM comentarios WHERE ip = ? AND fecha_creacion >= CURDATE()',
        's',
        array($ip)
    );
    return (int) $filas[0]['total'] > 0;
}

/** Solo se comenta un producto que el público pueda ver (producto, marca y categorías activos). */
function comentario_producto_visible($conexion, $id_producto)
{
    $filas = comentario_consultar(
        $conexion,
        'SELECT pr.id
         FROM productos pr
         JOIN marcas m ON m.id = pr.marca_id AND m.activo = 1
         JOIN categorias s ON s.id = pr.categoria_id AND s.activo = 1
         LEFT JOIN categorias p ON p.id = s.categoria_padre_id
         WHERE pr.id = ? AND pr.activo = 1
           AND (s.categoria_padre_id IS NULL OR p.activo = 1)',
        'i',
        array($id_producto)
    );
    return count($filas) > 0;
}

/**
 * Guarda un comentario nuevo. Queda pendiente de moderación (aprobado = 0)
 * hasta que el administrador lo apruebe. Devuelve true si se guardó.
 */
function comentario_crear($conexion, $id_producto, $email, $comentario, $ranking, $ip)
{
    $stmt = mysqli_prepare(
        $conexion,
        'INSERT INTO comentarios (producto_id, email, comentario, ranking, ip, aprobado)
         VALUES (?, ?, ?, ?, ?, 0)'
    );
    mysqli_stmt_bind_param($stmt, 'issis', $id_producto, $email, $comentario, $ranking, $ip);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}