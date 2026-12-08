<?php
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../controladores/UsuarioControlador.php';

/** @var mysqli $conexion */

$datos = UsuarioControlador::formulario($conexion);
$no_encontrado = $datos['no_encontrado'];
$modo_edicion = $datos['modo_edicion'];
$nombre = $datos['nombre'];
$email = $datos['email'];
$perfil_id = $datos['perfil_id'];
$perfiles = $datos['perfiles'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];
$titulo = $datos['titulo'];

require_once '../../includes/admin/header.php';
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/usuarios-admin.css">

<main class="pagina-form usuarios-admin">
    <h1><?php echo $titulo; ?></h1>

    <?php if ($no_encontrado) { ?>
        <p class="vacio">No existe un usuario con ese ID.</p>
        <a class="boton" href="usuarios.php">Volver a Usuarios</a>
    <?php } else { ?>

        <?php if ($mensaje !== '') {
            include '../../includes/componentes/aviso.php';
        } ?>

        <form class="formulario" method="POST">
            <?php echo csrf_campo(); ?>
            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" required maxlength="100"
                    autocomplete="name"
                    value="<?php echo htmlspecialchars($nombre); ?>">
            </div>

            <div class="campo">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required maxlength="120"
                    autocomplete="email"
                    value="<?php echo htmlspecialchars($email); ?>">
            </div>

            <div class="campo">
                <label for="clave">Contraseña</label>
                <input type="password" name="clave" id="clave" minlength="8" maxlength="60"
                    autocomplete="new-password"
                    <?php echo $modo_edicion ? '' : 'required'; ?>>
                <?php if ($modo_edicion) { ?>
                    <small>Dejala vacía para mantener la contraseña actual.</small>
                <?php } ?>
            </div>

            <div class="campo">
                <label for="perfil">Perfil</label>
                <select name="perfil" id="perfil">
                    <option value="0">Sin perfil</option>
                    <?php foreach ($perfiles as $p) { ?>
                        <option value="<?php echo (int) $p['id']; ?>"
                            <?php echo ((int) $p['id'] === $perfil_id) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($p['nombre']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="acciones-form">
                <button type="submit" class="boton">Guardar usuario</button>
                <a class="boton boton-secundario" href="usuarios.php">Cancelar</a>
            </div>
        </form>
    <?php } ?>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>