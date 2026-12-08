<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/conexion.php';
require_once __DIR__ . '/../../controladores/DetalleControlador.php';

/** @var mysqli $conexion */

$datos = DetalleControlador::mostrar($conexion);

// Producto inexistente o no visible: página 404 del sitio
if ($datos['producto'] === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$id = $datos['id'];
$producto = $datos['producto'];
$detalle = $datos['detalle'];
$lista = $datos['lista'];
$promedio = $datos['promedio'];
$form_email = $datos['form_email'];
$form_valoracion = $datos['form_valoracion'];
$form_texto = $datos['form_texto'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];

$titulo = $producto['nombre'];
require_once __DIR__ . '/../../includes/publico/header.php';
?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/detalle.css">

<main>
    <nav class="migas" aria-label="Ruta de navegación">
        <a href="<?php echo BASE_URL; ?>index.php">Inicio</a> &rsaquo;
        <span><?php echo htmlspecialchars($producto['nombre']); ?></span>
    </nav>

    <article class="detalle-producto">
        <img src="<?php echo BASE_URL; ?>assets/img/<?php echo $producto['imagen']; ?>"
             alt="<?php echo htmlspecialchars($producto['nombre']); ?>">

        <div class="detalle-info">
            <h1><?php echo htmlspecialchars($producto['nombre']); ?></h1>

            <dl class="detalle-datos">
                <dt>Marca</dt>
                <dd><?php echo htmlspecialchars($producto['marca']); ?></dd>
                <dt>Modelo</dt>
                <dd><?php echo htmlspecialchars($detalle['modelo']); ?></dd>
            </dl>

            <p class="detalle-ranking">
                <?php
                $valor = $promedio;
                include __DIR__ . '/../../includes/componentes/estrellas.php';
                ?>
                <span><?php echo number_format($promedio, 1, ',', '.'); ?> / 5</span>
            </p>

            <p class="detalle-precio">$<?php echo $producto['precio']; ?></p>

            <h2>Descripción</h2>
            <p><?php echo htmlspecialchars($detalle['descripcion']); ?></p>
        </div>
    </article>

    <section class="comentarios" aria-labelledby="titulo-comentarios">
        <h2 id="titulo-comentarios">Comentarios</h2>

        <?php if (count($lista) === 0) { ?>
            <p>Todavía no hay comentarios para este producto.</p>
        <?php } ?>

        <?php foreach ($lista as $comentario) { ?>
            <article class="comentario">
                <p class="comentario-cabecera">
                    <strong><?php echo htmlspecialchars($comentario['email']); ?></strong>
                    <time datetime="<?php echo $comentario['fecha']; ?>">
                        <?php echo date('d/m/Y', strtotime($comentario['fecha'])); ?>
                    </time>
                </p>
                <p>
                    <?php
                    $valor = $comentario['valoracion'];
                    include __DIR__ . '/../../includes/componentes/estrellas.php';
                    ?>
                </p>
                <p><?php echo htmlspecialchars($comentario['comentario']); ?></p>
            </article>
        <?php } ?>
    </section>

    <section class="nuevo-comentario" aria-labelledby="titulo-nuevo-comentario">
        <h2 id="titulo-nuevo-comentario">Dejá tu comentario</h2>

        <?php
        if ($mensaje !== '') {
            include __DIR__ . '/../../includes/componentes/aviso.php';
        }
        ?>
        

        <form action="" method="post" class="formulario-comentario">
            <?php echo csrf_campo(); ?>
            <div class="campo">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required maxlength="120"
                       autocomplete="email"
                       value="<?php echo htmlspecialchars($form_email); ?>">
            </div>

            <div class="campo">
                <label for="valoracion">Valoración (1 a 5)</label>
                <input type="number" id="valoracion" name="valoracion" required
                       min="1" max="5" step="1"
                       value="<?php echo htmlspecialchars($form_valoracion); ?>">
            </div>

            <div class="campo">
                <label for="comentario">Comentario</label>
                <textarea id="comentario" name="comentario" rows="4" required
                          minlength="5" maxlength="500"><?php echo htmlspecialchars($form_texto); ?></textarea>
            </div>

            <button type="submit">Enviar comentario</button>
        </form>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/publico/footer.php'; ?>