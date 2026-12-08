<?php
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../controladores/CategoriaControlador.php';

/** @var mysqli $conexion */

$datos = CategoriaControlador::formulario($conexion);
$id = $datos['id'];
$no_encontrada = $datos['no_encontrada'];
$modo_edicion = $datos['modo_edicion'];
$nombre = $datos['nombre'];
$id_padre_sel = $datos['id_padre_sel'];
$principales = $datos['principales'];
$volver = $datos['volver'];
$titulo = $datos['titulo'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];

$tipo_texto = $datos['tipo_texto'];
require_once '../../includes/admin/header.php';
?>

<main class="pagina-form">
    <h1><?php echo $titulo; ?></h1>

    <?php if ($no_encontrada) { ?>
        <p class="vacio">No existe una categoría con ese ID.</p>
        <a class="boton" href="categorias.php">Volver a Categorías</a>
    <?php } else { ?>

        <?php if ($mensaje !== '') {
            include '../../includes/componentes/aviso.php';
        } ?>

        <form class="formulario" method="POST">
            <?php echo csrf_campo(); ?>
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" required maxlength="100"
                       value="<?php echo htmlspecialchars($nombre); ?>">
            </div>

            <div class="campo">
                <label for="id_padre">Categoría padre (opcional)</label>
                <select name="id_padre" id="id_padre">
                    <option value="0">Ninguna (es una categoría principal)</option>
                    <?php foreach ($principales as $c) { ?>
                        <?php if ($c['id'] !== $id) { ?>
                            <option value="<?php echo $c['id']; ?>"
                                <?php echo ($c['id'] === $id_padre_sel) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['nombre']); ?>
                            </option>
                        <?php } ?>
                    <?php } ?>
                </select>
                <?php if ($modo_edicion && $id_padre_sel === 0 && categoria_tiene_subcategorias($conexion, $id)) { ?>
                    <small>Esta categoría tiene subcategorías propias, así que no se puede convertir en subcategoría de otra.</small>
                <?php } ?>
            </div>

            <div class="acciones-form">
                <button type="submit" class="boton">Guardar <?php echo $tipo_texto; ?></button>
                <a class="boton boton-secundario" href="<?php echo $volver; ?>">Cancelar</a>
            </div>
        </form>
    <?php } ?>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>