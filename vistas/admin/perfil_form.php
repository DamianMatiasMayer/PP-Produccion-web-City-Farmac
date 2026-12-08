<?php
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../modelos/perfil_modelo.php';

/** @var mysqli $conexion */

// perfil_form.php        -> alta de un perfil nuevo
// perfil_form.php?id=2   -> modificación del perfil 2
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$perfil = $id > 0 ? perfil_obtener($conexion, $id) : null;
$no_encontrado = ($id > 0 && $perfil === null);
$modo_edicion = ($perfil !== null);

$secciones_panel = secciones_panel_listar($conexion);

// Valores iniciales del formulario (precargados al modificar)
$nombre = $modo_edicion ? $perfil['nombre'] : '';
$seleccionadas = $modo_edicion ? $perfil['secciones'] : array();

$tipo = '';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$no_encontrado) {
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $enviadas = (isset($_POST['secciones']) && is_array($_POST['secciones'])) ? $_POST['secciones'] : array();
    // Solo se aceptan secciones que existen en el panel
    $seleccionadas = array_values(array_intersect(array_keys($secciones_panel), $enviadas));

    $error = perfil_validar($conexion, $nombre, $seleccionadas, $id);
    if ($error === '') {
        $guardado = $modo_edicion
            ? perfil_actualizar($conexion, $id, $nombre, $seleccionadas)
            : perfil_crear($conexion, $nombre, $seleccionadas);
        if ($guardado) {
            header('Location: perfiles.php?ok=' . ($modo_edicion ? 'modificado' : 'creado'));
            exit;
        }
        $error = 'No se pudo guardar el perfil. Intentá nuevamente.';
    }
    // Hubo un error: se vuelve a mostrar el formulario con lo que escribió el usuario
    $tipo = 'error';
    $mensaje = $error;
}

if ($no_encontrado) {
    $titulo = 'Perfil no encontrado';
} else {
    $titulo = $modo_edicion ? 'Editar perfil' : 'Nuevo perfil';
}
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