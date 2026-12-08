<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/admin/auth.php';
require_once __DIR__ . '/../../includes/conexion.php';
require_once __DIR__ . '/../../controladores/ProductoControlador.php';

/** @var mysqli $conexion */

$datos = ProductoControlador::formulario($conexion);
$no_encontrado = $datos['no_encontrado'];
$modo_edicion = $datos['modo_edicion'];
$producto = $datos['producto'];
$valores = $datos['valores'];
$arbol = $datos['arbol'];
$marcas = $datos['marcas'];
$titulo = $datos['titulo'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];

require_once __DIR__ . '/../../includes/admin/header.php';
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