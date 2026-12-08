<?php
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../modelos/producto_modelo.php';

/** @var mysqli $conexion */

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$producto = $id > 0 ? producto_obtener($conexion, $id) : null;
$no_encontrado = ($id > 0 && $producto === null);
$modo_edicion = ($producto !== null);

// Valores iniciales del formulario (precargados al modificar)
$valores = array(
    'nombre'       => $modo_edicion ? $producto['nombre'] : '',
    'descripcion'  => $modo_edicion ? $producto['descripcion'] : '',
    'precio'       => $modo_edicion ? $producto['precio'] : '',
    'categoria_id' => $modo_edicion ? (int) $producto['categoria_id'] : 0,
    'marca_id'     => $modo_edicion ? (int) $producto['marca_id'] : 0,
    'modelo'       => $modo_edicion ? (string) $producto['modelo'] : '',
    'destacado'    => $modo_edicion ? (bool) $producto['destacado'] : false,
);

$tipo = '';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$no_encontrado) {
    $valores['nombre']       = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $valores['descripcion']  = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
    $valores['precio']       = isset($_POST['precio']) ? str_replace(',', '.', trim($_POST['precio'])) : '';
    $valores['categoria_id'] = isset($_POST['categoria_id']) ? (int) $_POST['categoria_id'] : 0;
    $valores['marca_id']     = isset($_POST['marca_id']) ? (int) $_POST['marca_id'] : 0;
    $valores['modelo']       = isset($_POST['modelo']) ? trim($_POST['modelo']) : '';
    $valores['destacado']    = isset($_POST['destacado']);
    $archivo = $_FILES['imagen'] ?? null;
    $imagen = '';

    $error = producto_validar($conexion, $valores, $archivo, $producto);
    if ($error === '') {
        $hay_archivo = ($archivo !== null && $archivo['error'] !== UPLOAD_ERR_NO_FILE);
        if ($hay_archivo) {
            $imagen = producto_guardar_imagen($archivo);
            if ($imagen === '') {
                $error = 'No se pudo guardar la imagen. Intentá nuevamente.';
            }
        }
    }
    if ($error === '') {
        $guardado = $modo_edicion
            ? producto_actualizar($conexion, $id, $valores, $imagen)
            : producto_crear($conexion, $valores, $imagen);
        if ($guardado) {
            header('Location: productos.php?ok=' . ($modo_edicion ? 'modificado' : 'creado'));
            exit;
        }
        $error = 'No se pudo guardar el producto. Intentá nuevamente.';
    }
    $tipo = 'error';
    $mensaje = $error;
}

$arbol = producto_arbol_categorias($conexion, true, $valores['categoria_id']);
$marcas = producto_marcas_opciones($conexion, $modo_edicion ? (int) $producto['marca_id'] : 0);

if ($no_encontrado) {
    $titulo = 'Producto no encontrado';
} else {
    $titulo = $modo_edicion ? 'Editar producto' : 'Nuevo producto';
}
require_once '../../includes/admin/header.php';
?>

<main class="pagina-form">
    <h1><?php echo $titulo; ?></h1>

    <?php if ($no_encontrado) { ?>
        <p class="vacio">No existe un producto con ese ID.</p>
        <a class="boton" href="productos.php">Volver a Productos</a>
    <?php } else { ?>

        <?php if ($mensaje !== '') {
            include '../../includes/componentes/aviso.php';
        } ?>

        <form class="formulario" method="POST" enctype="multipart/form-data">
            <?php echo csrf_campo(); ?>
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" required maxlength="<?php echo PRODUCTO_NOMBRE_MAX; ?>"
                       value="<?php echo htmlspecialchars($valores['nombre']); ?>">
            </div>

            <div class="campo">
                <label for="descripcion">Descripción</label>
                <textarea name="descripcion" id="descripcion" rows="4" required><?php echo htmlspecialchars($valores['descripcion']); ?></textarea>
            </div>

            <div class="campo">
                <label for="precio">Precio</label>
                <input type="number" name="precio" id="precio" required min="0.01" step="0.01"
                       value="<?php echo htmlspecialchars((string) $valores['precio']); ?>">
            </div>

            <div class="campo">
                <label for="categoria_id">Categoría</label>
                <select name="categoria_id" id="categoria_id" required>
                    <option value="">Seleccioná una categoría</option>
                    <?php foreach ($arbol as $principal) { ?>
                        <optgroup label="<?php echo htmlspecialchars($principal['nombre']); ?>">
                            <?php foreach ($principal['subs'] as $sub) { ?>
                                <option value="<?php echo $sub['id']; ?>"
                                    <?php echo ($sub['id'] === $valores['categoria_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($sub['nombre']); ?>
                                </option>
                            <?php } ?>
                        </optgroup>
                    <?php } ?>
                </select>
            </div>

            <div class="campo">
                <label for="marca_id">Marca</label>
                <select name="marca_id" id="marca_id" required>
                    <option value="">Seleccioná una marca</option>
                    <?php foreach ($marcas as $m) { ?>
                        <option value="<?php echo (int) $m['id']; ?>"
                            <?php echo ((int) $m['id'] === $valores['marca_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($m['nombre']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="campo">
                <label for="modelo">Modelo</label>
                <input type="text" name="modelo" id="modelo" maxlength="<?php echo PRODUCTO_MODELO_MAX; ?>"
                       value="<?php echo htmlspecialchars($valores['modelo']); ?>">
            </div>

            <div class="campo">
                <label for="imagen">Imagen (JPG, PNG o WEBP, hasta 2 MB)</label>
                <?php if ($modo_edicion) { ?>
                    <img class="vista-previa"
                         src="<?php echo BASE_URL; ?>assets/img/<?php echo htmlspecialchars($producto['imagen']); ?>"
                         alt="Imagen actual de <?php echo htmlspecialchars($producto['nombre']); ?>">
                <?php } ?>
                <input type="file" name="imagen" id="imagen" accept="image/png, image/jpeg, image/webp"
                       <?php echo $modo_edicion ? '' : 'required'; ?>>
            </div>

            <div class="campo campo-check">
                <input type="checkbox" name="destacado" id="destacado"
                       <?php echo $valores['destacado'] ? 'checked' : ''; ?>>
                <label for="destacado">Producto destacado</label>
            </div>

            <div class="acciones-form">
                <button type="submit" class="boton">Guardar producto</button>
                <a class="boton boton-secundario" href="productos.php">Cancelar</a>
            </div>
        </form>
    <?php } ?>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>