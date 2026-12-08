<?php
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../controladores/MarcaControlador.php';

/** @var mysqli $conexion */

$datos = MarcaControlador::formulario($conexion);
$no_encontrada = $datos['no_encontrada'];
$modo_edicion = $datos['modo_edicion'];
$nombre = $datos['nombre'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];
$titulo = $datos['titulo'];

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