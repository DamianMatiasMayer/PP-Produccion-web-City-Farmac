<?php
$titulo = 'Registro';
$mostrar_menu = false;
require_once '../../config.php';
require_once '../../includes/conexion.php';
require_once '../../modelos/usuario_modelo.php';
require_once '../../includes/csrf.php';

/** @var mysqli $conexion */

$nombre = '';
$email = '';
$tipo = '';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $clave = isset($_POST['clave']) ? $_POST['clave'] : '';
    $confirmacion = isset($_POST['confirmacion']) ? $_POST['confirmacion'] : '';

    if (!csrf_validar()) {
        $error = 'La solicitud no es válida. Recargá la página e intentá de nuevo.';
    } elseif ($nombre === '' || mb_strlen($nombre) > 100) {
        $error = 'Ingresá tu nombre (hasta 100 caracteres).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $error = 'Ingresá un email válido.';
    } elseif (strlen($clave) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres.';
    } elseif ($clave !== $confirmacion) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (usuario_email_existe($conexion, $email)) {
        $error = 'Ya existe una cuenta con ese email.';
    } else {
        $error = '';
    }

    if ($error !== '') {
        $tipo = 'error';
        $mensaje = $error;
    } elseif (usuario_registrar($conexion, $nombre, $email, $clave)) {
        $tipo = 'exito';
        $mensaje = 'Cuenta creada. Un administrador debe asignarte un perfil antes de que puedas ingresar al panel.';
        $nombre = '';
        $email = '';
    } else {
        $tipo = 'error';
        $mensaje = 'No se pudo crear la cuenta. Intentá nuevamente.';
    }
}

require_once '../../includes/admin/header.php';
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