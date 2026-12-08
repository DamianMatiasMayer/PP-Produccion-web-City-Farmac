<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/conexion.php';
require_once __DIR__ . '/../../controladores/CatalogoControlador.php';

/** @var mysqli $conexion */

$datos = CatalogoControlador::listado($conexion);
$categorias = $datos['categorias'];
$marcas = $datos['marcas'];
$nombres_marcas = $datos['nombres_marcas'];
$orden = $datos['orden'];
$categoria_sel = $datos['categoria_sel'];
$sub_sel = $datos['sub_sel'];
$marca_sel = $datos['marca_sel'];
$productos = $datos['productos'];
$titulo = 'Productos';

require_once __DIR__ . '/../../includes/publico/header.php';
?>

<main class="listado">
    <div class="barra-listado">
        <nav class="migas" aria-label="Ruta de navegación">
            <a href="<?php echo BASE_URL; ?>index.php">Inicio</a> / <span>Productos</span>
        </nav>
        <p class="cantidad"><?php echo count($productos); ?> productos encontrados</p>
        <form class="orden" method="GET" action="listado.php">
            <input type="hidden" name="categoria" value="<?php echo htmlspecialchars($categoria_sel); ?>">
            <input type="hidden" name="subcategoria" value="<?php echo htmlspecialchars($sub_sel); ?>">
            <input type="hidden" name="marca" value="<?php echo htmlspecialchars($marca_sel); ?>">
            <label for="orden">Ordenar por</label>
            <select name="orden" id="orden">
                <option value="destacados" <?php echo $orden === 'destacados' ? 'selected' : ''; ?>>Destacados</option>
                <option value="ranking" <?php echo $orden === 'ranking' ? 'selected' : ''; ?>>Ranqueados mayor a menor</option>
                <option value="az" <?php echo $orden === 'az' ? 'selected' : ''; ?>>A-Z</option>
                <option value="za" <?php echo $orden === 'za' ? 'selected' : ''; ?>>Z-A</option>
            </select>
            <button type="submit" class="boton">Ordenar</button>
        </form>
    </div>

    <h1>Productos</h1>

    <div class="contenido-listado">
        <aside class="filtros">
            <h2>Categorías</h2>
            <ul>
                <li><a href="<?php echo CatalogoControlador::urlListado($datos, array('categoria' => '', 'subcategoria' => '')); ?>">Todas</a></li>                <?php foreach ($categorias as $principal => $subcategorias) { ?>
                    <li class="categoria">
                        <!-- La categoría seleccionada se muestra desplegada; las demás, cerradas -->
                        <details <?php echo $principal === $categoria_sel ? 'open' : ''; ?>>
                            <summary><?php echo htmlspecialchars($principal); ?></summary>
                            <ul class="subcategorias">
                                    <li><a href="<?php echo CatalogoControlador::urlListado($datos, array('categoria' => $principal, 'subcategoria' => '')); ?>">Ver todo</a></li>
                                <?php foreach ($subcategorias as $sub) { ?>
                                    <li>
                                        <a href="<?php echo CatalogoControlador::urlListado($datos, array('categoria' => $principal, 'subcategoria' => $sub)); ?>"
                                           <?php echo ($principal === $categoria_sel && $sub === $sub_sel) ? 'class="activo" aria-current="true"' : ''; ?>><?php echo htmlspecialchars($sub); ?></a>
                                    </li>
                                <?php } ?>
                            </ul>
                        </details>
                    </li>
                <?php } ?>
            </ul>

            <h2>Marca</h2>
            <form method="GET" action="listado.php">
                <input type="hidden" name="categoria" value="<?php echo htmlspecialchars($categoria_sel); ?>">
                <input type="hidden" name="subcategoria" value="<?php echo htmlspecialchars($sub_sel); ?>">
                <input type="hidden" name="orden" value="<?php echo htmlspecialchars($orden); ?>">
                <label for="marca">Filtrar por marca</label>
                <select name="marca" id="marca">
                    <option value="">Todas las marcas</option>
                    <?php foreach ($nombres_marcas as $nombre) { ?>
                        <option value="<?php echo htmlspecialchars($nombre); ?>" <?php echo $nombre === $marca_sel ? 'selected' : ''; ?>><?php echo htmlspecialchars($nombre); ?></option>
                    <?php } ?>
                </select>
                <button type="submit" class="boton">Filtrar</button>
            </form>
        </aside>

        <?php if (count($productos) > 0) { ?>
            <div class="grilla">
                <?php foreach ($productos as $producto) {
                    include '../../includes/componentes/tarjeta_producto.php';
                } ?>
            </div>
        <?php } else { ?>
            <p class="vacio">No hay productos para mostrar con los filtros elegidos. <a href="listado.php">Quitar filtros</a></p>
        <?php } ?>
    </div>
</main>

<?php require_once '../../includes/publico/footer.php'; ?>