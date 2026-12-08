<?php
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../modelos/marca_modelo.php';

/** @var mysqli $conexion */

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$marca = $id > 0 ? marca_obtener($conexion, $id) : null;
$no_encontrada = ($id > 0 && $marca === null);
$modo_edicion = ($marca !== null);

// Valores iniciales del formulario (precargados al modificar)
$nombre = $modo_edicion ? $marca['nombre'] : '';

$tipo = '';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$no_encontrada) {
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';

    $error = marca_validar($conexion, $nombre, $id);
    if ($error !== '') {
        // Se vuelve a mostrar el formulario con lo que escribió el usuario
        $tipo = 'error';
        $mensaje = $error;
    } else {
        $guardado = $modo_edicion
            ? marca_actualizar($conexion, $id, $nombre)
            : marca_crear($conexion, $nombre);

        if ($guardado) {
            header('Location: marcas.php?ok=' . ($modo_edicion ? 'modificada' : 'creada'));
            exit;
        }
        $tipo = 'error';
        $mensaje = 'No se pudo guardar la marca. Intentá nuevamente.';
    }
}

if ($no_encontrada) {
    $titulo = 'Marca no encontrada';
} else {
    $titulo = $modo_edicion ? 'Editar marca' : 'Nueva marca';
}
require_once '../../includes/admin/header.php';
?>

<main class="pagina-form">
    <h1><?php echo $titulo; ?></h1>

    <?php if ($no_encontrada) { ?>
        <p class="vacio">No existe una marca con ese ID.</p>
        <a class="boton" href="marcas.php">Volver a Marcas</a>
    <?php } else { ?>

        <?php if ($mensaje !== '') {
            include '../../includes/componentes/aviso.php';
        } ?>

        <form class="formulario" method="POST">
            <?php echo csrf_campo(); ?>
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" required maxlength="<?php echo MARCA_NOMBRE_MAX; ?>"
                       value="<?php echo htmlspecialchars($nombre); ?>">
            </div>

            <div class="acciones-form">
                <button type="submit" class="boton">Guardar marca</button>
                <a class="boton boton-secundario" href="marcas.php">Cancelar</a>
            </div>
        </form>
    <?php } ?>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>