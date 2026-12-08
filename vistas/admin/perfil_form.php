<?php
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../controladores/PerfilControlador.php';

/** @var mysqli $conexion */

$datos = PerfilControlador::formulario($conexion);
$no_encontrado = $datos['no_encontrado'];
$modo_edicion = $datos['modo_edicion'];
$nombre = $datos['nombre'];
$seleccionadas = $datos['seleccionadas'];
$secciones_panel = $datos['secciones_panel'];
$titulo = $datos['titulo'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];

require_once '../../includes/admin/header.php';
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/usuarios-admin.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/perfiles-admin.css">

<main class="pagina-form usuarios-admin">
    <h1><?php echo $titulo; ?></h1>

    <?php if ($no_encontrado) { ?>
        <p class="vacio">No existe un perfil con ese ID.</p>
        <a class="boton" href="perfiles.php">Volver a Perfiles</a>
    <?php } else { ?>

        <?php if ($mensaje !== '') {
            include '../../includes/componentes/aviso.php';
        } ?>

        <form class="formulario" method="POST">
            <?php echo csrf_campo(); ?>
            <div class="campo">
                <label for="nombre">Nombre del perfil</label>
                <input type="text" name="nombre" id="nombre" required maxlength="<?php echo PERFIL_NOMBRE_MAX; ?>"
                       value="<?php echo htmlspecialchars($nombre); ?>">
            </div>

            <fieldset class="secciones-acceso">
                <legend>Secciones del panel con acceso</legend>
                <?php foreach ($secciones_panel as $clave => $nombre_seccion) { ?>
                    <div class="campo-check">
                        <input type="checkbox" name="secciones[]"
                               id="seccion-<?php echo htmlspecialchars($clave); ?>"
                               value="<?php echo htmlspecialchars($clave); ?>"
                               <?php echo in_array($clave, $seleccionadas, true) ? 'checked' : ''; ?>>
                        <label for="seccion-<?php echo htmlspecialchars($clave); ?>"><?php echo htmlspecialchars($nombre_seccion); ?></label>
                    </div>
                <?php } ?>
            </fieldset>

            <div class="acciones-form">
                <button type="submit" class="boton">Guardar perfil</button>
                <a class="boton boton-secundario" href="perfiles.php">Cancelar</a>
            </div>
        </form>
    <?php } ?>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>