<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> | <?php echo NOMBRE_SITIO; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/publico.css?v=5">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/publico.css">
</head>
<body>

        <header class="encabezado">
        <div class="encabezado-principal">
            <a class="logo" href="<?php echo BASE_URL; ?>index.php"><strong>CITY</strong>FARMAC</a>

            <a class="icono icono-der" href="<?php echo BASE_URL; ?>vistas/admin/login.php" aria-label="Ingresar al panel">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
            </a>
        </div>

        <nav class="menu-principal">
            <ul>
                <li><a href="<?php echo BASE_URL; ?>index.php">Inicio</a></li>
                <li><a href="<?php echo BASE_URL; ?>vistas/publico/listado.php">Productos</a></li>
                <li><a href="<?php echo BASE_URL; ?>vistas/publico/contacto.php">Contáctenos</a></li>
            </ul>
        </nav>
    </header>

    <div class="beneficios">
        <span>Envío gratis en compras mayores a $50.000</span>
        <span>Retiro en sucursal</span>
        <span>Atención farmacéutica</span>
    </div>