<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../includes/admin/auth.php';
require_once __DIR__ . '/../../includes/conexion.php';
require_once __DIR__ . '/../../controladores/ProductoControlador.php';

/** @var mysqli $conexion */

$datos = ProductoControlador::listar($conexion);
$f_categoria = $datos['f_categoria'];
$f_sub = $datos['f_sub'];
$arbol = $datos['arbol'];
$productos = $datos['productos'];
$tipo = $datos['tipo'];
$mensaje = $datos['mensaje'];
$titulo = 'Productos';

require_once __DIR__ . '/../../includes/admin/header.php';
?>

<main>
    <h1>Productos</h1>

    <?php if ($mensaje !== '') {
        include '../../includes/componentes/aviso.php';
    } ?>

    <div class="barra-admin">
        <form class="filtros-admin" method="GET" action="productos.php">
            <div class="campo">
                <label for="categoria">Categoría</label>
                <select name="categoria" id="categoria">
                    <option value="0">Todas</option>
                    <?php foreach ($arbol as $principal) { ?>
                        <option value="<?php echo $principal['id']; ?>"
                            <?php echo ($principal['id'] === $f_categoria) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($principal['nombre']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="campo">
                <label for="subcategoria">Subcategoría</label>
                <select name="subcategoria" id="subcategoria">
                    <option value="0">Todas</option>
                    <?php foreach ($arbol as $principal) { ?>
                        <optgroup label="<?php echo htmlspecialchars($principal['nombre']); ?>">
                            <?php foreach ($principal['subs'] as $sub) { ?>
                                <option value="<?php echo $sub['id']; ?>"
                                    data-categoria="<?php echo $principal['id']; ?>"
                                    <?php echo ($sub['id'] === $f_sub) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($sub['nombre']); ?>
                                </option>
                            <?php } ?>
                        </optgroup>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="boton">Filtrar</button>
        </form>

        <a class="boton" href="producto_form.php">Nuevo producto</a>
    </div>

    <script src="<?php echo BASE_URL; ?>assets/js/productos-admin.js" defer></script>

    <?php if (count($productos) > 0) { ?>
        <div class="tabla-contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Marca</th>
                        <th scope="col">Categoría</th>
                        <th scope="col">Subcategoría</th>
                        <th scope="col">Precio</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Destacado</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p) { ?>
                        <tr>
                            <td><?php echo (int) $p['id']; ?></td>
                            <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($p['marca']); ?></td>
                            <td><?php echo htmlspecialchars((string) $p['categoria']); ?></td>
                            <td><?php echo htmlspecialchars($p['subcategoria']); ?></td>
                            <td>$<?php echo number_format((float) $p['precio'], 2, ',', '.'); ?></td>
                            <td>
                                <?php
                                $activo = (int) $p['activo'];
                                include '../../includes/componentes/estado.php';
                                ?>
                            </td>
                            <td><?php echo $p['destacado'] ? 'Sí' : 'No'; ?></td>
                            <td class="acciones">
                                <a href="producto_form.php?id=<?php echo (int) $p['id']; ?>">Modificar</a>
                                <?php
                                $id_item = (int) $p['id'];
                                include '../../includes/componentes/boton_estado.php';
                                ?>
                                <a href="comentarios.php?producto=<?php echo (int) $p['id']; ?>">Ver comentarios</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <p class="vacio">No hay productos para mostrar</p>
    <?php } ?>
</main>

<?php require_once '../../includes/admin/footer.php'; ?>