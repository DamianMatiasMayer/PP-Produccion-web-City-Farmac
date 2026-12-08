<?php
$titulo = 'Contáctenos';
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../servicios/contacto_servicio.php';
require_once __DIR__ . '/../../includes/csrf.php';

$form_nombre = '';
$form_email = '';
$form_telefono = '';
$form_area = '';
$form_comentario = '';
$tipo = '';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $form_email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $form_telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $form_area = isset($_POST['area']) ? trim($_POST['area']) : '';
    $form_comentario = isset($_POST['comentario']) ? trim($_POST['comentario']) : '';

    if (!csrf_validar()) {
        $error = 'La solicitud no es válida. Recargá la página e intentá de nuevo.';
    } else {
        $error = contacto_enviar_consulta($form_nombre, $form_email, $form_telefono, $form_area, $form_comentario);
    }
    if ($error === '') {
        header('Location: contacto.php?ok=1');
        exit;
    }
    // Hubo un error: se vuelve a mostrar el formulario con lo que escribió el usuario
    $tipo = 'error';
    $mensaje = $error;
} elseif (isset($_GET['ok'])) {
    $tipo = 'exito';
    $mensaje = '¡Gracias por escribirnos! Recibimos tu mensaje.';
}

require_once __DIR__ . '/../../includes/publico/header.php';
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/contacto.css">

<main>
    <section>
        <h1>Contáctenos</h1>
        <p>Escribinos tu consulta y te respondemos a la brevedad.</p>

        <?php if ($mensaje !== '') {
            include __DIR__ . '/../../includes/componentes/aviso.php';
        } ?>

        <form action="" method="post" class="formulario-contacto">
            <?php echo csrf_campo(); ?>
            <div class="campo">
                <label for="nombre">Nombre y apellido</label>
                <input type="text" id="nombre" name="nombre" required maxlength="100"
                       autocomplete="name"
                       value="<?php echo htmlspecialchars($form_nombre); ?>">
            </div>

            <div class="campo">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required maxlength="120"
                       autocomplete="email"
                       value="<?php echo htmlspecialchars($form_email); ?>">
            </div>

            <div class="campo">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" required
                       pattern="[0-9+\s\-]{8,20}" maxlength="20" autocomplete="tel"
                       placeholder="Ej: 11 2345-6789"
                       value="<?php echo htmlspecialchars($form_telefono); ?>">
            </div>

            <div class="campo">
                <label for="area">Área de la empresa</label>
                <select id="area" name="area" required>
                    <option value="">Seleccioná un área</option>
                    <?php foreach (AREAS_CONTACTO as $clave => $area) { ?>
                        <option value="<?php echo htmlspecialchars($clave); ?>"
                            <?php echo ($clave === $form_area) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($area['nombre']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="campo">
                <label for="comentario">Comentario</label>
                <textarea id="comentario" name="comentario" rows="5" required
                          minlength="10" maxlength="1000"><?php echo htmlspecialchars($form_comentario); ?></textarea>
            </div>

            <button type="submit">Enviar mensaje</button>
        </form>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/publico/footer.php'; ?>