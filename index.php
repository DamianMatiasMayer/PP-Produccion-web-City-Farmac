<?php
$titulo = 'Inicio';
require_once 'config.php';
require_once 'includes/conexion.php';
require_once 'modelos/catalogo.php';
$productos = catalogo_home($conexion);
require_once 'includes/publico/header.php';
?>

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