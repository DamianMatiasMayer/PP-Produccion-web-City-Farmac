<?php
$titulo = 'Productos';
require_once '../../config.php';
require_once '../../includes/admin/auth.php';
require_once '../../includes/conexion.php';
require_once '../../modelos/producto_modelo.php';

/** @var mysqli $conexion */

$f_categoria = isset($_GET['categoria']) ? (int) $_GET['categoria'] : 0;
$f_sub = isset($_GET['subcategoria']) ? (int) $_GET['subcategoria'] : 0;

// Se conservan los filtros al volver al listado
function productos_url_listado(int $categoria, int $sub, string $extra = ''): string
{
    $params = array();
    if ($categoria > 0) {
        $params[] = 'categoria=' . $categoria;
    }
    if ($sub > 0) {
        $params[] = 'subcategoria=' . $sub;
    }
    if ($extra !== '') {
        $params[] = $extra;
    }
    return 'productos.php' . (count($params) > 0 ? '?' . implode('&', $params) : '');
}

// Cambio de estado (baja/alta lógica) -> redirige para evitar reenvío del formulario (PRG)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $resultado = ($id > 0 && producto_cambiar_estado($conexion, $id)) ? 'ok=estado' : 'error=estado';
    header('Location: ' . productos_url_listado($f_categoria, $f_sub, $resultado));
    exit;
}

$tipo = '';
$mensaje = '';
$ok = $_GET['ok'] ?? '';
$error = $_GET['error'] ?? '';
if ($ok === 'estado') {
    $tipo = 'exito';
    $mensaje = 'Estado del producto actualizado.';
} elseif ($ok === 'creado') {
    $tipo = 'exito';
    $mensaje = 'Producto creado correctamente.';
} elseif ($ok === 'modificado') {
    $tipo = 'exito';
    $mensaje = 'Producto modificado correctamente.';
} elseif ($error === 'estado') {
    $tipo = 'error';
    $mensaje = 'No se pudo actualizar el estado del producto.';
}

$arbol = producto_arbol_categorias($conexion);
$productos = productos_listar($conexion, $f_categoria, $f_sub);

require_once '../../includes/admin/header.php';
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