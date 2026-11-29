# City Farmac

Sitio público y panel de administración de City Farmac (PHP, MySQL/MariaDB, HTML y CSS ).
**PP: Producción Web · Analista de Sistemas — Da Vinci · Instancia 2 de 3 (Base de datos y ABM)**
**Integrantes:** Damian Mayer · Franco Di Giovanni

En esta instancia el sitio lee de la base de datos `city_farmac` y el panel permite administrar categorías, marcas, productos y comentarios. Login, registro, usuarios y perfiles siguen con los datos de ejemplo de `datosTemporales/` (quedan para la próxima instancia), y el formulario de Contáctenos sigue simulado.

## Cómo abrir el proyecto

1. Instalar XAMPP (PHP 8 o superior) y copiar el proyecto en:
   `C:\xampp\htdocs\ProduccionWeb\PP-Produccion-web-City-Farmac\`
2. En el XAMPP Control Panel, iniciar **Apache** y **MySQL**.
3. Crear la base y cargar los datos (ver la sección siguiente).
4. Abrir `http://localhost/ProduccionWeb/PP-Produccion-web-City-Farmac/`

Abrir siempre por `http://localhost/...`, no con doble clic en el archivo.

## Base de datos

### Conexión

Se configura en `includes/conexion.php`. Valores por defecto de XAMPP:

| Dato | Valor |
|---|---|
| Servidor | `localhost` |
| Usuario | `root` |
| Contraseña | *(vacía)* |
| Base de datos | `city_farmac` |

Si el servidor es otro o tiene contraseña, se cambian ahí. Si no se puede conectar, el sitio muestra un mensaje de error.

### Archivos

- `database.sql`: crea la base `city_farmac` (con `DROP DATABASE IF EXISTS` al principio) y sus tablas: `categorias`, `marcas`, `productos` y `comentarios`.
- `datos_prueba.sql`: carga categorías, marcas, productos y comentarios de ejemplo.
- `DER.pdf`: diagrama entidad-relación.

**Importante:** los dos scripts **borran y vuelven a crear los datos**. Si se ejecutan de nuevo se pierde lo cargado desde el panel.

### Crear la base y cargar los datos

**Opción A: desde la terminal (recomendada).** Abrir PowerShell en la carpeta del proyecto y ejecutar, en este orden:

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u root --default-character-set=utf8mb4 -e "source database.sql"
& "C:\xampp\mysql\bin\mysql.exe" -u root --default-character-set=utf8mb4 -e "source datos_prueba.sql"
```

(En CMD se escribe igual, sin el `&` inicial.) Hay que ejecutarlo **desde la carpeta del proyecto** para que encuentre los archivos, y con `--default-character-set=utf8mb4` para que los acentos y la ñ se carguen bien.

**Opción B: desde phpMyAdmin** (`http://localhost/phpmyadmin`): pestaña *Importar* y elegir primero `database.sql` y después `datos_prueba.sql`.
Algunas instalaciones de phpMyAdmin **bloquean la sentencia `DROP DATABASE`** del primer script y la importación falla. En ese caso se usa la opción A, o se crea la base `city_farmac` a mano (cotejamiento `utf8mb4_general_ci`) y se importan los scripts sin esa línea.

### Datos de ejemplo

3 categorías principales con sus subcategorías, 6 marcas, 20 productos (algunos inactivos o destacados) y 30 comentarios (aprobados y pendientes), para poder probar todas las reglas.

## Dónde se configura la ruta base

En `config.php`, constante `BASE_URL`. Se calcula **automáticamente** a partir de la ubicación del proyecto, así que no hay que editar nada si se cambia o renombra la carpeta (funciona en `htdocs`, en subcarpetas o en la raíz del servidor). Todos los links, imágenes, CSS se arman a partir de ella.

## Acceso al panel

URL del panel: `http://localhost/ProduccionWeb/PP-Produccion-web-City-Farmac/vistas/admin/login.php`

Ingresar con las credenciales de demostración de `config.php`: `admin@cityfarmac.com` / `admin123`.
Con `PANEL_PROTEGIDO` en `false` (en `config.php`) las vistas del panel se abren sin iniciar sesión.

## Qué hace cada parte

**Panel de administración**

- **Categorías:** alta y modificación de categorías principales y subcategorías, y activar/inactivar. Al modificar solo se edita el nombre. No se repiten nombres dentro de la misma categoría padre.
- **Marcas:** alta, modificación y activar/inactivar. El nombre es obligatorio y único.
- **Productos:** listado con filtro por categoría y subcategoría; alta y modificación con nombre, descripción, precio, categoría, marca, modelo, destacado e imagen (JPG, PNG o WEBP de hasta 2 MB, guardada en `assets/img/`); activar/inactivar y acceso a los comentarios de cada producto.
- **Comentarios (moderación):** lista con filtro por estado y por producto, y aprobar/desaprobar.

Las bajas son **lógicas**: no se borra ningún registro, solo se cambia su estado. Todas las consultas usan sentencias preparadas y los formularios validan en el servidor, conservando lo escrito si hay un error.

**Sitio público**

- **Home:** 6 productos al azar entre los 10 mejor ranqueados y los destacados.
- **Listado:** menú de categorías con subcategorías desplegables, filtro por marca y 4 órdenes (destacados, ranqueados, A-Z y Z-A).
- **Detalle:** datos del producto, ranking promedio, comentarios aprobados y formulario para dejar un comentario (queda pendiente hasta que se apruebe en el panel).
- **404:** se muestra si el producto no existe o no es visible.

**Regla de visibilidad:** un producto se muestra al público solo si él, su marca, su subcategoría y la categoría padre están activos. Lo mismo vale para el menú de categorías y el filtro de marcas. El ranking promedio se calcula **solo con comentarios aprobados**.

## Vistas y URL

URL base: `http://localhost/ProduccionWeb/PP-Produccion-web-City-Farmac/`

**Sitio público**

| Vista | URL |
|---|---|
| Home | `index.php` |
| Listado de productos | `vistas/publico/listado.php` |
| Detalle de producto | `vistas/publico/detalle.php?id=1` (id de un producto activo) |
| Contáctenos | `vistas/publico/contacto.php` |
| Error 404 | `vistas/publico/404.php` |

**Panel de administración** (URL base del panel: `http://localhost/ProduccionWeb/PP-Produccion-web-City-Farmac/vistas/admin/`)

| Vista | URL |
|---|---|
| Login / Registro | `login.php` / `registro.php` |
| Inicio del panel | `inicio.php` |
| Productos | `productos.php` · formulario: `producto_form.php` |
| Categorías | `categorias.php` · formulario: `categoria_form.php` |
| Marcas | `marcas.php` · formulario: `marca_form.php` |
| Comentarios | `comentarios.php` |
| Usuarios | `usuarios.php` · formulario: `usuario_form.php` |
| Perfiles | `perfiles.php` · formulario: `perfil_form.php` |
| Cerrar sesión | `salir.php` |

Los formularios de edición reciben el id por URL (por ejemplo, `producto_form.php?id=2`).

## Estructura

```
assets/ (css, js, img)   Estilos, scripts e imágenes (también las que se suben desde el panel)
datosTemporales/         Datos de ejemplo de lo que todavía no usa la base (usuarios, perfiles)
includes/                conexion.php, publico/ y admin/ (header y footer de cada layout) y componentes/ (piezas reutilizables)
modelos/                 Consultas a la base de datos, una por entidad (el HTML no contiene SQL)
vistas/                  publico/ y admin/
config.php               Ruta base y configuración
database.sql             Estructura de la base de datos
datos_prueba.sql         Datos de ejemplo
DER.pdf                  Diagrama entidad-relación
index.php                Home
```