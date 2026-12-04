<?php
$titulo = 'Acceso denegado';
require_once __DIR__ . '/../../includes/admin/header.php';
?>

<main>
    <h1>403 · Acceso denegado</h1>
    <p class="vacio">Tu perfil no tiene permiso para entrar a esta sección.</p>
    <a class="boton" href="<?php echo BASE_URL; ?>vistas/admin/inicio.php">Volver al inicio</a>
</main>

<?php require_once __DIR__ . '/../../includes/admin/footer.php'; ?>