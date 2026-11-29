<?php
require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../../modelos/catalogo.php';
$marcas_pie = catalogo_marcas_activas($conexion);
?>
    <footer class="pie">
        <div class="pie-columnas">
            <div>
                <h2>Marcas</h2>
                <ul>
                    <?php foreach ($marcas_pie as $marca_pie) { ?>
                        <li>
                            <a href="<?php echo BASE_URL; ?>vistas/publico/listado.php?marca=<?php echo urlencode($marca_pie['nombre']); ?>">
                                <?php echo htmlspecialchars($marca_pie['nombre']); ?>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </div>

            <div>
                <h2>Información</h2>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>index.php">Inicio</a></li>
                    <li><a href="<?php echo BASE_URL; ?>vistas/publico/listado.php">Productos</a></li>
                    <li><a href="<?php echo BASE_URL; ?>vistas/publico/contacto.php">Contáctenos</a></li>
                </ul>
            </div>

            <div>
                <h2>Ayuda</h2>
                <ul>
                    <li>Retiro en sucursal</li>
                    <li>Envíos a todo el país</li>
                    <li>Atención farmacéutica</li>
                </ul>
            </div>

            <div>
                <h2>Mi cuenta</h2>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>vistas/admin/login.php">Ingresar</a></li>
                    <li><a href="<?php echo BASE_URL; ?>vistas/admin/registro.php">Crear cuenta</a></li>
                </ul>
            </div>

            <div>
                <h2>Seguinos</h2>
                <ul>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">YouTube</a></li>
                    <li><a href="#">TikTok</a></li>
                </ul>
            </div>
        </div>

        <p class="pie-copy">&copy; <?php echo date('Y'); ?> <?php echo NOMBRE_SITIO; ?>. Todos los derechos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>