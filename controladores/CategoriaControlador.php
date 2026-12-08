<?php

require_once __DIR__ . '/../modelos/categoria_modelo.php';
require_once __DIR__ . '/../validacion/CategoriaValidador.php';

class CategoriaControlador
{
    public static function listar(mysqli $conexion): array
    {
        $id_padre = isset($_GET['padre']) ? (int) $_GET['padre'] : 0;
        $padre = $id_padre > 0 ? categoria_obtener_principal($conexion, $id_padre) : null;
        $padre_invalido = ($id_padre > 0 && $padre === null);

        $titulo = ($padre !== null) ? 'Subcategorías de ' . $padre['nombre'] : 'Categorías';

        $mensajes_ok = array(
            'creada' => 'Categoría creada correctamente.',
            'modificada' => 'Categoría modificada correctamente.',
            'activada' => 'Categoría activada correctamente.',
            'inactivada' => 'Categoría inactivada correctamente.',
        );
        $ok = (isset($_GET['ok']) && is_string($_GET['ok'])) ? $_GET['ok'] : '';

        $tipo = '';
        $mensaje = '';
        if (isset($mensajes_ok[$ok])) {
            $tipo = 'exito';
            $mensaje = $mensajes_ok[$ok];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_estado']) && !$padre_invalido) {
            $id_cambiar = isset($_POST['id']) ? (int) $_POST['id'] : 0;
            $nuevo_estado = categoria_cambiar_estado($conexion, $id_cambiar);

            $destino = 'categorias.php';
            $separador = '?';
            if ($id_padre > 0) {
                $destino .= $separador . 'padre=' . $id_padre;
                $separador = '&';
            }
            if ($nuevo_estado === null) {
                $destino .= $separador . 'error=no_encontrada';
            } else {
                $destino .= $separador . 'ok=' . ($nuevo_estado ? 'activada' : 'inactivada');
            }
            header('Location: ' . $destino);
            exit;
        }

        return array(
            'titulo' => $titulo,
            'padre' => $padre,
            'padre_invalido' => $padre_invalido,
            'filas' => $padre_invalido ? array() : categorias_listar($conexion, $id_padre),
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }

    public static function formulario(mysqli $conexion): array
    {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $categoria = $id > 0 ? categoria_obtener($conexion, $id) : null;
        $no_encontrada = ($id > 0 && $categoria === null);
        $modo_edicion = ($categoria !== null);

        $nombre = '';
        $id_padre_sel = 0;
        if ($modo_edicion) {
            $nombre = $categoria['nombre'];
            $id_padre_sel = (int) $categoria['categoria_padre_id'];
        } elseif (isset($_GET['padre'])) {
            $id_padre_sel = (int) $_GET['padre'];
        }

        $tipo = '';
        $mensaje = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$no_encontrada) {
            $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
            $id_padre_sel = isset($_POST['id_padre']) ? (int) $_POST['id_padre'] : 0;
            $id_padre_guardar = ($id_padre_sel > 0) ? $id_padre_sel : null;

            $error = CategoriaValidador::validar($conexion, $nombre, $id_padre_guardar, $modo_edicion ? $id : 0);
            if ($error === '') {
                if ($modo_edicion) {
                    categoria_actualizar($conexion, $id, $nombre, $id_padre_guardar);
                    $ok = 'modificada';
                } else {
                    categoria_crear($conexion, $nombre, $id_padre_guardar);
                    $ok = 'creada';
                }
                $destino = 'categorias.php?ok=' . $ok;
                if ($id_padre_sel > 0) {
                    $destino .= '&padre=' . $id_padre_sel;
                }
                header('Location: ' . $destino);
                exit;
            }
            $tipo = 'error';
            $mensaje = $error;
        }

        $volver = 'categorias.php';
        if ($id_padre_sel > 0) {
            $volver = 'categorias.php?padre=' . $id_padre_sel;
        }

        $tipo_texto = ($id_padre_sel > 0) ? 'subcategoría' : 'categoría';

        if ($no_encontrada) {
            $titulo = 'Categoría no encontrada';
        } else {
            $titulo = $modo_edicion ? ('Editar ' . $tipo_texto) : ('Nueva ' . $tipo_texto);
        }

        return array(
            'id' => $id,
            'no_encontrada' => $no_encontrada,
            'modo_edicion' => $modo_edicion,
            'nombre' => $nombre,
            'id_padre_sel' => $id_padre_sel,
            'principales' => $no_encontrada ? array() : categorias_listar($conexion, 0),
            'volver' => $volver,
            'titulo' => $titulo,
            'tipo_texto' => $tipo_texto,
            'tipo' => $tipo,
            'mensaje' => $mensaje,
        );
    }
}
