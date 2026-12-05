<?php
$titulo = 'Perfiles';
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../modelos/perfil_modelo.php';

/** @var mysqli $conexion */

$tipo = '';
$mensaje = '';

// Cambio de estado (baja/alta lógica) -> redirige para evitar reenvío del formulario (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id === (int) ($_SESSION['perfil_id'] ?? 0)) {
        // No se puede inactivar el perfil del usuario que está logueado
        header('Location: perfiles.php?error=propio');
    } elseif ($id > 0 && perfil_cambiar_estado($conexion, $id)) {
        header('Location: perfiles.php?ok=estado');
    } else {
        header('Location: perfiles.php?error=estado');
    }
    exit;
}

$ok = $_GET['ok'] ?? '';
$error = $_GET['error'] ?? '';
if ($ok === 'estado') {
    $tipo = 'exito';
    $mensaje = 'Estado del perfil actualizado.';
} elseif ($ok === 'creado') {
    $tipo = 'exito';
    $mensaje = 'Perfil creado correctamente.';
} elseif ($ok === 'modificado') {
    $tipo = 'exito';
    $mensaje = 'Perfil modificado correctamente.';
} elseif ($error === 'propio') {
    $tipo = 'error';
    $mensaje = 'No podés inactivar el perfil con el que iniciaste sesión.';
} elseif ($error === 'estado') {
    $tipo = 'error';
    $mensaje = 'No se pudo actualizar el estado del perfil.';
}

$perfiles = perfiles_listar($conexion);
$secciones_panel = secciones_panel_listar($conexion);

require_once '../../includes/admin/header.php';
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/usuarios-admin.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/perfiles-admin.css">

<main class="usuarios-admin">
    <h1>Perfiles</h1>

    <?php if ($mensaje !== '') {
        include '../../includes/componentes/aviso.php';
    } ?>

    <div class="barra-admin">
        <a class="boton" href="perfil_form.php">Nuevo perfil</a>
    </div>

    <?php if (count($perfiles) > 0) { ?>
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Secciones con acceso</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($perfiles as $p) { ?>
                        <tr>
                            <td><?php echo (int) $p['id']; ?></td>
                            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                            <td>
                                <?php
                                $nombres_secciones = array();
                                foreach ($p['secciones'] as $clave) {
                                    if (isset($secciones_panel[$clave])) {
                                        $nombres_secciones[] = $secciones_panel[$clave];
                                    }
                                }
                                echo count($nombres_secciones) > 0
                                    ? htmlspecialchars(implode(', ', $nombres_secciones))
                                    : 'Sin acceso';
                                ?>
                            </td>
                            <td>
                                <?php
                                $activo = (int) $p['activo'];
                                include '../../includes/componentes/estado.php';
                                ?>
                            </td>
                            <td class="acciones">
                                <a href="perfil_form.php?id=<?php echo (int) $p['id']; ?>">Modificar</a>
                                <?php
                                $id_item = (int) $p['id'];
                                include '../../includes/componentes/boton_estado.php';
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p class="vacio">No hay perfiles para mostrar</p>
    <?php } ?>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>