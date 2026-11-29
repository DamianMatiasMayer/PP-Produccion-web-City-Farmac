<?php
$titulo = 'Marcas';
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../modelos/marca_modelo.php';

/** @var mysqli $conexion */

$tipo = '';
$mensaje = '';

// Cambio de estado (baja/alta lógica) -> redirige para evitar reenvío del formulario (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    if ($id > 0 && marca_cambiar_estado($conexion, $id)) {
        header('Location: marcas.php?ok=estado');
    } else {
        header('Location: marcas.php?error=estado');
    }
    exit;
}

// Mensajes fijos según el resultado de la operación anterior
$ok = $_GET['ok'] ?? '';
$error = $_GET['error'] ?? '';
if ($ok === 'estado') {
    $tipo = 'exito';
    $mensaje = 'Estado de la marca actualizado.';
} elseif ($ok === 'creada') {
    $tipo = 'exito';
    $mensaje = 'Marca creada correctamente.';
} elseif ($ok === 'modificada') {
    $tipo = 'exito';
    $mensaje = 'Marca modificada correctamente.';
} elseif ($error === 'estado') {
    $tipo = 'error';
    $mensaje = 'No se pudo actualizar el estado de la marca.';
}

$marcas = marcas_listar($conexion);

require_once '../../includes/admin/header.php';
?>

<main>
    <h1>Marcas</h1>

    <?php if ($mensaje !== '') {
        include '../../includes/componentes/aviso.php';
    } ?>

    <div class="barra-admin">
        <a class="boton" href="marca_form.php">Nueva marca</a>
    </div>

    <?php if (count($marcas) > 0) { ?>
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($marcas as $m) { ?>
                        <tr>
                            <td><?php echo (int) $m['id']; ?></td>
                            <td><?php echo htmlspecialchars($m['nombre']); ?></td>
                            <td>
                                <?php
                                $activo = (int) $m['activo'];
                                include '../../includes/componentes/estado.php';
                                ?>
                            </td>
                            <td class="acciones">
                                <a href="marca_form.php?id=<?php echo (int) $m['id']; ?>">Modificar</a>
                                <?php
                                $id_item = (int) $m['id'];
                                include '../../includes/componentes/boton_estado.php';
                                ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p class="vacio">No hay marcas para mostrar</p>
    <?php } ?>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>