<?php
$titulo = 'Usuarios';
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../modelos/usuario_modelo.php';

/** @var mysqli $conexion */

$tipo = '';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id === (int) $_SESSION['usuario_id']) {
        header('Location: usuarios.php?error=propio');
    } elseif ($id > 0 && usuario_cambiar_estado($conexion, $id)) {
        header('Location: usuarios.php?ok=estado');
    } else {
        header('Location: usuarios.php?error=estado');
    }
    exit;
}

$ok = $_GET['ok'] ?? '';
$error = $_GET['error'] ?? '';
if ($ok === 'estado') {
    $tipo = 'exito';
    $mensaje = 'Estado del usuario actualizado.';
} elseif ($ok === 'creado') {
    $tipo = 'exito';
    $mensaje = 'Usuario creado correctamente.';
} elseif ($ok === 'modificado') {
    $tipo = 'exito';
    $mensaje = 'Usuario modificado correctamente.';
} elseif ($error === 'propio') {
    $tipo = 'error';
    $mensaje = 'No podés desactivar tu propio usuario.';
} elseif ($error === 'estado') {
    $tipo = 'error';
    $mensaje = 'No se pudo actualizar el estado del usuario.';
}

$usuarios = usuarios_listar($conexion);

require_once '../../includes/admin/header.php';
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/usuarios-admin.css">

<main class="usuarios-admin">
    <h1>Usuarios</h1>

    <?php if ($mensaje !== '') {
        include '../../includes/componentes/aviso.php';
    } ?>

    <div class="barra-admin">
        <a class="boton" href="usuario_form.php">Nuevo usuario</a>
    </div>

    <?php if (count($usuarios) > 0) { ?>
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Email</th>
                        <th scope="col">Perfil</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u) { ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td>
                                    <?php echo $u['perfil'] !== null ? htmlspecialchars($u['perfil']) : 'Sin perfil'; ?>
                            </td>
                            <td>
                                <?php
                                $activo = $u['activo'];
                                include '../../includes/componentes/estado.php';
                                ?>
                            </td>
                            <td class="acciones">
                                <a href="usuario_form.php?id=<?php echo $u['id']; ?>">Modificar</a>
                                <?php
                                $id_item = $u['id'];
                                include '../../includes/componentes/boton_estado.php';
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p class="vacio">No hay usuarios para mostrar</p>
    <?php } ?>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>