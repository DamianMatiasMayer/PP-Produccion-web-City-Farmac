<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/conexion.php';
require_once __DIR__ . '/controladores/CatalogoControlador.php';

/** @var mysqli $conexion */

$datos = CatalogoControlador::inicio($conexion);
$productos = $datos['productos'];
$titulo = 'Inicio';

require_once __DIR__ . '/includes/publico/header.php';
?>

<div id="bannerProductos" class="carousel slide banner" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#bannerProductos" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Banner 1"></button>
        <button type="button" data-bs-target="#bannerProductos" data-bs-slide-to="1" aria-label="Banner 2"></button>
        <button type="button" data-bs-target="#bannerProductos" data-bs-slide-to="2" aria-label="Banner 3"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active" data-bs-interval="4000">
                <img src="<?php echo BASE_URL; ?>assets/img/banners/banner-1.jpg" class="d-block w-100" alt="Promoción en protección solar">
            </a>
        </div>
        <div class="carousel-item" data-bs-interval="4000">
                <img src="<?php echo BASE_URL; ?>assets/img/banners/banner-2.jpg" class="d-block w-100" alt="Nueva línea de cuidado facial">
            </a>
        </div>
        <div class="carousel-item" data-bs-interval="4000">
                <img src="<?php echo BASE_URL; ?>assets/img/banners/banner-3.jpg" class="d-block w-100" alt="Perfumes con envío gratis">
            </a>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#bannerProductos" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerProductos" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Siguiente</span>
    </button>
</div>

<main>
    <section>
        <h1>Productos destacados</h1>
        <div class="grilla">
            <?php /** @var array $productos */ ?>
            <?php foreach ($productos as $producto) {
                include 'includes/componentes/tarjeta_producto.php';
            } ?>
        </div>
    </section>
</main>

<?php require_once 'includes/publico/footer.php'; ?>