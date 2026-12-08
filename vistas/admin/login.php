<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/conexion.php';
require_once __DIR__ . '/../../controladores/AuthControlador.php';

/** @var mysqli $conexion */

$datos = AuthControlador::login($conexion);
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];
$titulo = 'Ingresar';
$mostrar_menu = false;

require_once __DIR__ . '/../../includes/admin/header.php';
?>

<main class="acceso">
    <h1>Ingresar</h1>

    <?php if ($mensaje !== '') {
        include '../../includes/componentes/aviso.php';
    } ?>

    <form class="formulario" method="POST" action="login.php">
        <?php echo csrf_campo(); ?>
        <div class="campo">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required placeholder="tuemail@mail.com" autocomplete="off">
        </div>
        <div class="campo">
            <label for="clave">Contraseña</label>
            <input type="password" name="clave" id="clave" required placeholder="Ingresá tu contraseña">
        </div>
        <button type="submit" class="boton">Ingresar</button>
    </form>

    <p class="enlace-acceso">¿No tenés cuenta? <a href="registro.php">Registrate</a></p>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>