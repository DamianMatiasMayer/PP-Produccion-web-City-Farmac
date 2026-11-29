<?php


const PRODUCTO_NOMBRE_MAX = 100;
const PRODUCTO_MODELO_MAX = 80;
const PRODUCTO_IMAGEN_MAX_BYTES = 2097152; // 2 MB
const PRODUCTO_IMAGEN_TIPOS = array(
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
);


function productos_listar(mysqli $conexion, int $categoria_id = 0, int $subcategoria_id = 0): array
{
    if ($subcategoria_id > 0) {
        $categoria_id = 0;
    }
    $sql = 'SELECT pr.id, pr.nombre, pr.precio, pr.destacado, pr.activo,
                   m.nombre AS marca, s.nombre AS subcategoria, p.nombre AS categoria
            FROM productos pr
            JOIN categorias s ON s.id = pr.categoria_id
            LEFT JOIN categorias p ON p.id = s.categoria_padre_id
            JOIN marcas m ON m.id = pr.marca_id
            WHERE (? = 0 OR pr.categoria_id = ?)
              AND (? = 0 OR s.categoria_padre_id = ?)
            ORDER BY pr.id ASC';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'iiii', $subcategoria_id, $subcategoria_id, $categoria_id, $categoria_id);
    mysqli_stmt_execute($stmt);
    $productos = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $productos;
}

/** Devuelve un producto por id, o null si no existe. */
function producto_obtener(mysqli $conexion, int $id): ?array
{
    $sql = 'SELECT id, nombre, descripcion, modelo, precio, imagen, destacado, activo, categoria_id, marca_id
            FROM productos WHERE id = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $producto = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $producto ?: null;
}


function producto_arbol_categorias(mysqli $conexion, bool $solo_activas = false, int $incluir_id = 0): array
{
    $sql = 'SELECT id, nombre, categoria_padre_id, activo FROM categorias ORDER BY nombre ASC';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_execute($stmt);
    $filas = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    $principales = array();
    foreach ($filas as $fila) {
        if ($fila['categoria_padre_id'] === null) {
            $principales[(int) $fila['id']] = array(
                'id' => (int) $fila['id'], 'nombre' => $fila['nombre'],
                'activo' => (int) $fila['activo'], 'subs' => array(),
            );
        }
    }
    foreach ($filas as $fila) {
        if ($fila['categoria_padre_id'] === null) {
            continue;
        }
        $padre = (int) $fila['categoria_padre_id'];
        if (!isset($principales[$padre])) {
            continue;
        }
        if ($solo_activas && (int) $fila['id'] !== $incluir_id
            && ((int) $fila['activo'] === 0 || $principales[$padre]['activo'] === 0)) {
            continue;
        }
        $principales[$padre]['subs'][] = array('id' => (int) $fila['id'], 'nombre' => $fila['nombre']);
    }
    if ($solo_activas) {
        $principales = array_filter($principales, function ($p) {
            return count($p['subs']) > 0;
        });
    }
    return array_values($principales);
}

/** Marcas para el select del formulario: activas (más $incluir_id, la marca actual del producto). */
function producto_marcas_opciones(mysqli $conexion, int $incluir_id = 0): array
{
    $sql = 'SELECT id, nombre FROM marcas WHERE activo = 1 OR id = ? ORDER BY nombre ASC';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $incluir_id);
    mysqli_stmt_execute($stmt);
    $marcas = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
    return $marcas;
}


function producto_validar(mysqli $conexion, array $valores, ?array $archivo, ?array $actual): string
{
    if ($valores['nombre'] === '') {
        return 'El nombre es obligatorio.';
    }
    if (mb_strlen($valores['nombre']) > PRODUCTO_NOMBRE_MAX) {
        return 'El nombre no puede superar los ' . PRODUCTO_NOMBRE_MAX . ' caracteres.';
    }
    if ($valores['descripcion'] === '') {
        return 'La descripción es obligatoria.';
    }
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $valores['precio']) || (float) $valores['precio'] <= 0) {
        return 'El precio debe ser un número mayor a cero (hasta 2 decimales).';
    }
    if (mb_strlen($valores['modelo']) > PRODUCTO_MODELO_MAX) {
        return 'El modelo no puede superar los ' . PRODUCTO_MODELO_MAX . ' caracteres.';
    }

    // La categoría tiene que existir, ser una subcategoría y estar disponible
    $categoria_ok = false;
    $actual_cat = $actual ? (int) $actual['categoria_id'] : 0;
    foreach (producto_arbol_categorias($conexion, true, $actual_cat) as $principal) {
        foreach ($principal['subs'] as $sub) {
            if ($sub['id'] === $valores['categoria_id']) {
                $categoria_ok = true;
            }
        }
    }
    if (!$categoria_ok) {
        return 'Seleccioná una categoría válida.';
    }

    $marca_ok = false;
    $actual_marca = $actual ? (int) $actual['marca_id'] : 0;
    foreach (producto_marcas_opciones($conexion, $actual_marca) as $marca) {
        if ((int) $marca['id'] === $valores['marca_id']) {
            $marca_ok = true;
        }
    }
    if (!$marca_ok) {
        return 'Seleccioná una marca válida.';
    }

    return producto_validar_imagen($archivo, $actual === null);
}

/** Valida la imagen subida. En el alta es obligatoria; al modificar es opcional. */
function producto_validar_imagen(?array $archivo, bool $obligatoria): string
{
    $sin_archivo = ($archivo === null || $archivo['error'] === UPLOAD_ERR_NO_FILE);
    if ($sin_archivo) {
        return $obligatoria ? 'La imagen es obligatoria.' : '';
    }
    if ($archivo['error'] === UPLOAD_ERR_INI_SIZE || $archivo['error'] === UPLOAD_ERR_FORM_SIZE) {
        return 'La imagen supera el peso máximo permitido (2 MB).';
    }
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return 'No se pudo subir la imagen. Intentá nuevamente.';
    }
    if ($archivo['size'] > PRODUCTO_IMAGEN_MAX_BYTES) {
        return 'La imagen supera el peso máximo permitido (2 MB).';
    }
    $info = @getimagesize($archivo['tmp_name']);
    if ($info === false || !isset(PRODUCTO_IMAGEN_TIPOS[$info['mime']])) {
        return 'La imagen debe ser un archivo JPG, PNG o WEBP.';
    }
    return '';
}

/** Guarda la imagen en assets/img con un nombre único. Devuelve el nombre del archivo o '' si falla. */
function producto_guardar_imagen(array $archivo): string
{
    $info = getimagesize($archivo['tmp_name']);
    $extension = PRODUCTO_IMAGEN_TIPOS[$info['mime']];
    $nombre = 'producto-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $extension;
    $destino = __DIR__ . '/../assets/img/' . $nombre;
    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
        return '';
    }
    return $nombre;
}

/** Inserta un producto (activo por defecto). Devuelve true si se guardó. */
function producto_crear(mysqli $conexion, array $v, string $imagen): bool
{
    $sql = 'INSERT INTO productos (nombre, descripcion, modelo, precio, imagen, destacado, activo, categoria_id, marca_id)
            VALUES (?, ?, ?, ?, ?, ?, 1, ?, ?)';
    $modelo = $v['modelo'] === '' ? null : $v['modelo'];
    $destacado = $v['destacado'] ? 1 : 0;
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'sssssiii', $v['nombre'], $v['descripcion'], $modelo, $v['precio'],
        $imagen, $destacado, $v['categoria_id'], $v['marca_id']);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

/** Modifica un producto. Si $imagen es '' se conserva la imagen actual. */
function producto_actualizar(mysqli $conexion, int $id, array $v, string $imagen): bool
{
    $modelo = $v['modelo'] === '' ? null : $v['modelo'];
    $destacado = $v['destacado'] ? 1 : 0;
    if ($imagen === '') {
        $sql = 'UPDATE productos SET nombre = ?, descripcion = ?, modelo = ?, precio = ?, destacado = ?,
                       categoria_id = ?, marca_id = ? WHERE id = ?';
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, 'ssssiiii', $v['nombre'], $v['descripcion'], $modelo, $v['precio'],
            $destacado, $v['categoria_id'], $v['marca_id'], $id);
    } else {
        $sql = 'UPDATE productos SET nombre = ?, descripcion = ?, modelo = ?, precio = ?, imagen = ?, destacado = ?,
                       categoria_id = ?, marca_id = ? WHERE id = ?';
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, 'sssssiiii', $v['nombre'], $v['descripcion'], $modelo, $v['precio'],
            $imagen, $destacado, $v['categoria_id'], $v['marca_id'], $id);
    }
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

/** Baja/alta lógica: invierte el estado activo del producto. */
function producto_cambiar_estado(mysqli $conexion, int $id): bool
{
    $sql = 'UPDATE productos SET activo = IF(activo = 1, 0, 1) WHERE id = ?';
    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $ok = mysqli_stmt_execute($stmt);
    $afectadas = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $ok && $afectadas > 0;
}