<?php

require_once __DIR__ . '/../modelos/categoria_modelo.php';
require_once __DIR__ . '/../modelos/catalogo.php';

class CatalogoControlador
{
    // index.php
    public static function inicio(mysqli $conexion): array
    {
        return array('productos' => catalogo_home($conexion));
    }

    public static function listado(mysqli $conexion): array
    {
        // Menú: solo categorías activas (nombre principal => nombres de subcategorías)
        $categorias = array();
        foreach (categorias_menu_publico($conexion) as $principal => $subs) {
            $categorias[$principal] = array();
            foreach ($subs as $sub) {
                $categorias[$principal][] = $sub['nombre'];
            }
        }
        $marcas = catalogo_marcas_activas($conexion);

        $ordenes_validos = array('destacados', 'ranking', 'az', 'za');
        $orden = (isset($_GET['orden']) && in_array($_GET['orden'], $ordenes_validos, true))
            ? $_GET['orden']
            : 'destacados';

        $categoria_sel = (isset($_GET['categoria']) && isset($categorias[$_GET['categoria']]))
            ? $_GET['categoria']
            : '';
        $sub_sel = '';
        if ($categoria_sel !== ''
            && isset($_GET['subcategoria'])
            && in_array($_GET['subcategoria'], $categorias[$categoria_sel], true)) {
            $sub_sel = $_GET['subcategoria'];
        }

        $nombres_marcas = array();
        foreach ($marcas as $marca) {
            if ($marca['activo']) {
                $nombres_marcas[] = $marca['nombre'];
            }
        }
        $marca_sel = (isset($_GET['marca']) && in_array($_GET['marca'], $nombres_marcas, true))
            ? $_GET['marca']
            : '';

        return array(
            'categorias' => $categorias,
            'marcas' => $marcas,
            'nombres_marcas' => $nombres_marcas,
            'orden' => $orden,
            'categoria_sel' => $categoria_sel,
            'sub_sel' => $sub_sel,
            'marca_sel' => $marca_sel,
            'productos' => catalogo_listado($conexion, $categoria_sel, $sub_sel, $marca_sel, $orden),
        );
    }

    public static function urlListado(array $datos, array $cambios): string
    {
        $params = array_merge(array(
            'categoria'    => $datos['categoria_sel'],
            'subcategoria' => $datos['sub_sel'],
            'marca'        => $datos['marca_sel'],
            'orden'        => $datos['orden'],
        ), $cambios);
        $params = array_filter($params, function ($v) { return $v !== ''; });
        return 'listado.php' . (count($params) > 0 ? '?' . http_build_query($params) : '');
    }
}