<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/conexion.php';
require_once __DIR__ . '/../../modelos/catalogo.php';
require_once __DIR__ . '/../../modelos/comentario_modelo.php';
require_once __DIR__ . '/../../servicios/comentario_servicio.php';
require_once __DIR__ . '/../../includes/csrf.php';

/** @var mysqli $conexion */

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Solo productos visibles (regla de visibilidad); si no existe o no se puede mostrar, devuelve null
$producto = catalogo_producto($conexion, $id);

// Producto inexistente o no visible: página 404 del sitio
if ($producto === null) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

// Alta de comentario: se guarda pendiente de moderación y se redirige (PRG)
$form_email = '';
$form_valoracion = '';
$form_texto = '';
$tipo = '';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_email      = isset($_POST['email']) ? trim($_POST['email']) : '';
    $form_valoracion = isset($_POST['valoracion']) ? trim($_POST['valoracion']) : '';
    $form_texto      = isset($_POST['comentario']) ? trim($_POST['comentario']) : '';

    $ranking = ctype_digit($form_valoracion) ? (int) $form_valoracion : 0;
    $ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';

    if (!csrf_validar()) {
        $error = 'La solicitud no es válida. Recargá la página e intentá de nuevo.';
    } else {
        $error = comentario_registrar_publico($conexion, $id, $form_email, $form_texto, $ranking, $ip);
    }

    if ($error === '') {
        header('Location: detalle.php?id=' . $id . '&ok=comentario#titulo-nuevo-comentario');
        exit;
    }
    // Hubo un error (o se alcanzó el límite diario): se vuelve a mostrar el formulario
    // con lo que escribió el usuario
    $tipo = 'error';
    $mensaje = $error;
} elseif (isset($_GET['ok']) && $_GET['ok'] === 'comentario') {
    $tipo = 'exito';
    $mensaje = '¡Gracias por tu comentario! Será publicado cuando sea aprobado.';
}

// Datos extra del producto
$detalle = array(
    'modelo'      => $producto['modelo'] !== null ? $producto['modelo'] : 'No disponible',
    'descripcion' => $producto['descripcion'],
);

// Comentarios aprobados, con las claves que usa la vista
$lista = array();
foreach (comentarios_aprobados_de_producto($conexion, $id) as $c) {
    $lista[] = array(
        'email'      => $c['email'],
        'comentario' => $c['comentario'],
        'valoracion' => $c['ranking'],
        'fecha'      => $c['fecha_creacion'],
    );
}

// Ranking promedio (solo comentarios aprobados), ya calculado en la consulta
$promedio = $producto['ranking'];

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