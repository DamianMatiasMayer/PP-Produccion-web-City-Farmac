<?php
$titulo = 'Ingresar';
$mostrar_menu = false;
require_once '../../config.php';
require_once '../../includes/conexion.php';
require_once '../../modelos/usuario_modelo.php';
session_start();
require_once '../../includes/csrf.php';

/** @var mysqli $conexion */

if (isset($_SESSION['usuario_id'])) {
    header('Location: inicio.php');
    exit();
}

$tipo = '';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $clave = isset($_POST['clave']) ? $_POST['clave'] : '';

    if (!csrf_validar()) {
        $tipo = 'error';
        $mensaje = 'La solicitud no es válida. Recargá la página e intentá de nuevo.';
    } else {
        $usuario = usuario_obtener_por_email($conexion, $email);

        if ($usuario === null || !password_verify($clave, $usuario['password'])) {
            $tipo = 'error';
            $mensaje = 'Email o contraseña incorrectos.';
        } elseif ((int) $usuario['activo'] !== 1) {
            $tipo = 'error';
            $mensaje = 'Tu cuenta está inactiva. Consultá con un administrador.';
        } elseif ($usuario['perfil_id'] === null || (int) $usuario['perfil_activo'] !== 1) {
            $tipo = 'error';
            $mensaje = 'Tu cuenta todavía no tiene un perfil asignado.';
        } else {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = (int) $usuario['id'];
            $_SESSION['usuario'] = $usuario['nombre'];
            $_SESSION['perfil_id'] = (int) $usuario['perfil_id'];
            header('Location: inicio.php');
            exit();
        }
    }
}

require_once '../../includes/admin/header.php';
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