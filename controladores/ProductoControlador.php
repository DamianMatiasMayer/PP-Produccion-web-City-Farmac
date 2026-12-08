<?php

require_once __DIR__ . '/../modelos/producto_modelo.php';
require_once __DIR__ . '/../validacion/ProductoValidador.php';

class ProductoControlador
{
    public static function listar(mysqli $conexion): array
    {
        $f_categoria = isset($_GET['categoria']) ? (int) $_GET['categoria'] : 0;
        $f_sub = isset($_GET['subcategoria']) ? (int) $_GET['subcategoria'] : 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado'])) {
            $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
            $resultado = ($id > 0 && producto_cambiar_estado($conexion, $id)) ? 'ok=estado' : 'error=estado';
            header('Location: ' . self::urlListado($f_categoria, $f_sub, $resultado));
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

        return array(
            'f_categoria' => $f_categoria,
            'f_sub' => $f_sub,
            'arbol' => producto_arbol_categorias($conexion),
            'productos' => productos_listar($conexion, $f_categoria, $f_sub),
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }

    public static function formulario(mysqli $conexion): array
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $producto = $id > 0 ? producto_obtener($conexion, $id) : null;
        $no_encontrado = ($id > 0 && $producto === null);
        $modo_edicion = ($producto !== null);

        $valores = array(
            'nombre'       => $modo_edicion ? $producto['nombre'] : '',
            'descripcion'  => $modo_edicion ? $producto['descripcion'] : '',
            'precio'       => $modo_edicion ? $producto['precio'] : '',
            'categoria_id' => $modo_edicion ? (int) $producto['categoria_id'] : 0,
            'marca_id'     => $modo_edicion ? (int) $producto['marca_id'] : 0,
            'modelo'       => $modo_edicion ? (string) $producto['modelo'] : '',
            'destacado'    => $modo_edicion ? (bool) $producto['destacado'] : false,
        );

        $tipo = '';
        $mensaje = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$no_encontrado) {
            $valores['nombre']       = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $valores['descripcion']  = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
            $valores['precio']       = isset($_POST['precio']) ? str_replace(',', '.', trim($_POST['precio'])) : '';
            $valores['categoria_id'] = isset($_POST['categoria_id']) ? (int) $_POST['categoria_id'] : 0;
            $valores['marca_id']     = isset($_POST['marca_id']) ? (int) $_POST['marca_id'] : 0;
            $valores['modelo']       = isset($_POST['modelo']) ? trim($_POST['modelo']) : '';
            $valores['destacado']    = isset($_POST['destacado']);
            $archivo = $_FILES['imagen'] ?? null;
            $imagen = '';

            $error = ProductoValidador::validar($conexion, $valores, $archivo, $producto);
            if ($error === '') {
                $hay_archivo = ($archivo !== null && $archivo['error'] !== UPLOAD_ERR_NO_FILE);
                if ($hay_archivo) {
                    $imagen = producto_guardar_imagen($archivo);
                    if ($imagen === '') {
                        $error = 'No se pudo guardar la imagen. Intentá nuevamente.';
                    }
                }
            }
            if ($error === '') {
                $guardado = $modo_edicion
                    ? producto_actualizar($conexion, $id, $valores, $imagen)
                    : producto_crear($conexion, $valores, $imagen);
                if ($guardado) {
                    header('Location: productos.php?ok=' . ($modo_edicion ? 'modificado' : 'creado'));
                    exit;
                }
                $error = 'No se pudo guardar el producto. Intentá nuevamente.';
            }
            $tipo = 'error';
            $mensaje = $error;
        }

        if ($no_encontrado) {
            $titulo = 'Producto no encontrado';
        } else {
            $titulo = $modo_edicion ? 'Editar producto' : 'Nuevo producto';
        }

        return array(
            'no_encontrado' => $no_encontrado,
            'modo_edicion' => $modo_edicion,
            'producto' => $producto,
            'valores' => $valores,
            'arbol' => producto_arbol_categorias($conexion, true, $valores['categoria_id']),
            'marcas' => producto_marcas_opciones($conexion, $modo_edicion ? (int) $producto['marca_id'] : 0),
            'titulo' => $titulo,
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }

    private static function urlListado(int $categoria, int $sub, string $extra = ''): string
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
}