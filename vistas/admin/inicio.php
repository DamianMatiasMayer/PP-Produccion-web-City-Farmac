<?php
$titulo = 'Inicio';
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/admin/header.php';
?>

<main>
    <h1>Bienvenido al panel</h1>
    <p>Sesión iniciada como <strong><?php echo isset($_SESSION['usuario']) ? htmlspecialchars($_SESSION['usuario']) : 'invitado'; ?></strong>.</p>

    <ul class="accesos">
        <?php foreach ($secciones_menu as $archivo => $seccion) {
            $clave_seccion = isset($secciones_pagina[$archivo]) ? $secciones_pagina[$archivo] : null;
            if ($clave_seccion === null || !in_array($clave_seccion, $secciones_permitidas, true)) {
                continue;
            } ?>
            <li><a href="<?php echo $archivo; ?>"><?php echo $seccion[0]; ?></a></li>
        <?php } ?>
    </ul>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>