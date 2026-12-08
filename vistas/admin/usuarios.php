<?php
$titulo = 'Usuarios';
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../controladores/UsuarioControlador.php';

/** @var mysqli $conexion */

$datos = UsuarioControlador::listar($conexion);
$usuarios = $datos['usuarios'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];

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