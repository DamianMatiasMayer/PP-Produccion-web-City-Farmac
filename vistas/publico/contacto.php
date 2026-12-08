<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controladores/ContactoControlador.php';

$datos = ContactoControlador::formulario();
$form_nombre = $datos['nombre'];
$form_email = $datos['email'];
$form_telefono = $datos['telefono'];
$form_area = $datos['area'];
$form_comentario = $datos['comentario'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];
$titulo = 'Contáctenos';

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