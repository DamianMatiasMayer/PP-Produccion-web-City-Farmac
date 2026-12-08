<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/conexion.php';
require_once __DIR__ . '/../../controladores/AuthControlador.php';

/** @var mysqli $conexion */

$datos = AuthControlador::registro($conexion);
$nombre = $datos['nombre'];
$email = $datos['email'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];
$titulo = 'Registro';
$mostrar_menu = false;

require_once __DIR__ . '/../../includes/admin/header.php';
?>

<main class="acceso">
    <h1>Crear cuenta</h1>

    <?php if ($mensaje !== '') {
        include '../../includes/componentes/aviso.php';
    } ?>

    <form class="formulario" method="POST" action="registro.php">
        <?php echo csrf_campo(); ?>
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" required placeholder="Tu nombre"
                value="<?php echo htmlspecialchars($nombre); ?>">
        </div>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required placeholder="tuemail@mail.com" autocomplete="off"
                value="<?php echo htmlspecialchars($email); ?>">
        </div>
        <div class="campo">
            <label for="clave">Contraseña</label>
            <input type="password" name="clave" id="clave" required minlength="8" placeholder="Mínimo 8 caracteres">
        </div>
        <div class="campo">
            <label for="confirmacion">Confirmar contraseña</label>
            <input type="password" name="confirmacion" id="confirmacion" required minlength="8" placeholder="Repetí tu contraseña">
        </div>
        <button type="submit" class="boton">Registrarme</button>
    </form>

    <p class="enlace-acceso">¿Ya tenés cuenta? <a href="login.php">Ingresá</a></p>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>