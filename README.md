# City Farmac

Sitio público y panel de administración de City Farmac (PHP, MySQL/MariaDB, HTML, CSS y JS).
**PP: Producción Web · Analista de Sistemas — Da Vinci · Instancia 3 de 3 (Autenticación, perfiles y arquitectura)**
**Integrantes:** Damian Mayer · Franco Di Giovanni

En esta instancia el panel pasa a tener login real con usuarios y perfiles guardados en la base, control de acceso centralizado por sección, y los formularios públicos de Comentarios y Contáctenos ya no son simulados: se procesan y notifican por mail. El código además quedó separado en capas: rutas (las vistas) → controladores → modelos/servicios, con validación centralizada.

## Cómo abrir el proyecto

1. Clonar el repositorio dentro de la carpeta de XAMPP:
   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/DamianMatiasMayer/PP-Produccion-web-City-Farmac.git ProduccionWeb/PP-Produccion-web-City-Farmac
   ```
   (si ya lo tenés clonado en otro lado, basta con copiar o mover la carpeta a esa ruta)
2. Instalar XAMPP (PHP 8 o superior) si no está instalado.
3. En el XAMPP Control Panel, iniciar **Apache** y **MySQL**.
4. Crear la base y cargar los datos (ver la sección siguiente).
5. Configurar la conexión a la base y el correo (ver "Archivos de configuración" más abajo).
6. Abrir `http://localhost/ProduccionWeb/PP-Produccion-web-City-Farmac/`

Abrir siempre por `http://localhost/...`, no con doble clic en el archivo.

## Base de datos

### Conexión a la base de datos

La conexión ya no se edita en el código: se configura en un archivo aparte que **no se sube al repositorio** (tiene datos propios de cada entorno). Para crearlo:

1. Copiar `config/base_datos.ejemplo.php` como `config/base_datos.php`.
2. Completar los datos. Valores por defecto de XAMPP:

| Constante | Valor |
|---|---|
| `DB_SERVIDOR` | `localhost` |
| `DB_USUARIO` | `root` |
| `DB_CLAVE` | *(vacía)* |
| `DB_NOMBRE` | `city_farmac` |

Si no se puede conectar, el sitio muestra un mensaje de error.

### Archivos

- `database.sql`: crea la base `city_farmac` (con `DROP DATABASE IF EXISTS` al principio) y sus tablas: `categorias`, `marcas`, `productos`, `comentarios`, `usuarios`, `perfiles`, `secciones` y `perfil_seccion`.
- `datos_prueba.sql`: carga categorías, marcas, productos y comentarios de ejemplo, más las secciones del panel, dos perfiles (Administrador y Editor) y dos usuarios de prueba (ver más abajo).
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

## Configuración de correo

Las notificaciones por mail (comentarios pendientes de aprobación y el formulario de Contáctenos) se configuran en `config/correo.php`. A diferencia de `base_datos.php`, este archivo **sí se versiona**, porque sus valores por defecto no necesitan nada instalado:

| Constante | Qué es |
|---|---|
| `MAIL_MODO` | `'log'` (por defecto): no envía nada de verdad, solo registra cada mail en un archivo. También soporta `'mailtrap'` o `'mailhog'` para probar envíos reales en desarrollo. |
| `MAIL_LOG_PATH` | Ruta del archivo donde se registran los mails en modo `'log'` (`mail_log.txt`, en la raíz del proyecto). No se versiona. |
| `MAIL_REMITENTE` | Dirección que figura como remitente de los mails. |
| `MAIL_SMTP_HOST` / `MAIL_SMTP_PUERTO` / `MAIL_SMTP_USUARIO` / `MAIL_SMTP_CLAVE` | Datos del servidor SMTP, solo necesarios si se usa `'mailtrap'` o `'mailhog'`. |
| `AREAS_CONTACTO` | Las áreas que aparecen en el `<select>` del formulario de Contáctenos, con el email de cada una a donde se notifica la consulta. |

Con `MAIL_MODO = 'log'` (el valor con el que viene el repo) no hace falta configurar nada para probar el proyecto: basta con abrir `mail_log.txt` después de dejar un comentario o enviar una consulta de contacto para ver el mail que se "envió".

## Dónde se configura la ruta base

En `config.php`, constante `BASE_URL`. Se calcula **automáticamente** a partir de la ubicación del proyecto, así que no hay que editar nada si se cambia o renombra la carpeta (funciona en `htdocs`, en subcarpetas o en la raíz del servidor). Todos los links, imágenes, CSS y JS se arman a partir de ella.

## Acceso al panel

URL del panel: `http://localhost/ProduccionWeb/PP-Produccion-web-City-Farmac/vistas/admin/login.php`

Hay dos usuarios de prueba (cargados por `datos_prueba.sql`), cada uno con un perfil distinto:

| Usuario | Email | Contraseña | Perfil | Acceso |
|---|---|---|---|---|
| Administrador | `admin@cityfarmac.com` | `Admin1234` | Administrador | Todas las secciones |
| Editor | `editor@cityfarmac.com` | `Editor1234` | Editor | Solo Productos y Comentarios |

Las contraseñas se guardan hasheadas (`password_hash`/`password_verify`), nunca en texto plano.

## Control de acceso

El acceso se valida de forma centralizada en `includes/admin/auth.php`, que se incluye al principio de cada vista del panel:

- Si no hay sesión iniciada (`$_SESSION['usuario_id']`), redirige a `login.php`.
- Según la página pedida, chequea si la sección a la que pertenece está entre las secciones permitidas para el perfil logueado (tabla `perfil_seccion`, vía `perfil_claves_secciones()`). Si no, responde **403** y muestra `vistas/admin/403.php`. Esto corre server-side en cada request, así que no se puede saltear escribiendo la URL directamente.
- En cualquier POST al panel, valida también el token CSRF (`csrf_validar()`); si no es válido o venció, responde 403.
- El login regenera el ID de sesión (`session_regenerate_id`) para evitar fijación de sesión, y las contraseñas se verifican con `password_verify()` contra el hash guardado.

El menú del panel solo muestra los links a las secciones permitidas para el perfil logueado.

## Qué hace cada parte

**Panel de administración**

- **Categorías:** alta y modificación de categorías principales y subcategorías (incluye cambiar la categoría padre de una subcategoría ya creada), y activar/inactivar. No se repiten nombres dentro de la misma categoría padre; una categoría no puede ser su propia padre; una categoría que ya tiene subcategorías no se puede convertir en subcategoría de otra.
- **Marcas:** alta, modificación y activar/inactivar. El nombre es obligatorio y único.
- **Productos:** listado con filtro por categoría y subcategoría; alta y modificación con nombre, descripción, precio, categoría, marca, modelo, destacado e imagen (JPG, PNG o WEBP de hasta 2 MB, guardada en `assets/img/`); activar/inactivar y acceso a los comentarios de cada producto.
- **Comentarios (moderación):** lista con filtro por estado y por producto, y aprobar/desaprobar.
- **Usuarios:** alta y modificación (nombre, email, contraseña, perfil), activar/inactivar.
- **Perfiles:** alta y modificación (nombre y qué secciones del panel puede ver), activar/inactivar. No se puede inactivar el propio perfil mientras se está logueado con él.

Las bajas son **lógicas**: no se borra ningún registro, solo se cambia su estado. Todas las consultas usan sentencias preparadas y los formularios validan en el servidor, conservando lo escrito si hay un error.

**Sitio público**

- **Home:** 6 productos al azar entre los 10 mejor ranqueados y los destacados.
- **Listado:** menú de categorías con subcategorías desplegables, filtro por marca y 4 órdenes (destacados, ranqueados, A-Z y Z-A).
- **Detalle:** datos del producto, ranking promedio, comentarios aprobados y formulario real para dejar un comentario (queda pendiente de moderación hasta que se aprueba en el panel; máximo 1 comentario por día por dirección IP).
- **Contáctenos:** formulario real. Según el área elegida, se le notifica por mail al responsable configurado en `config/correo.php`.
- **404:** se muestra si el producto no existe o no es visible.

**Regla de visibilidad:** un producto se muestra al público solo si él, su marca, su subcategoría y la categoría padre están activos. Lo mismo vale para el menú de categorías y el filtro de marcas. El ranking promedio se calcula **solo con comentarios aprobados**.

**Notificaciones por mail:** en desarrollo, `config/correo.php` tiene `MAIL_MODO = 'log'`, así que en vez de enviar un mail de verdad, cada envío se registra en `mail_log.txt` (en la raíz del proyecto). Ese archivo no se versiona.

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
| Acceso denegado | `403.php` |

Los formularios de edición reciben el id por URL (por ejemplo, `producto_form.php?id=2`).

`registro.php` es un alta libre: cualquiera puede crear una cuenta, pero queda **sin perfil asignado** hasta que un administrador le asigna uno desde Usuarios — hasta entonces no puede ingresar al panel.

## Estructura

```
assets/ (css, js, img)   Estilos, scripts e imágenes (también las que se suben desde el panel)
config/                  base_datos.ejemplo.php (plantilla), base_datos.php (propio, no se versiona), correo.php
controladores/           Reciben la petición de cada vista, llaman al validador/modelo y deciden la respuesta
validacion/              Una clase por entidad con las reglas de validación, más Validador.php (reglas genéricas reutilizables)
servicios/               Reglas de negocio que no son solo validación (límite de 1 comentario por IP por día, envío de mails)
includes/                conexion.php, csrf.php, admin/ (auth.php: control de acceso, header y footer del panel) y componentes/ (piezas reutilizables)
modelos/                 Consultas a la base de datos, una por entidad (el HTML no contiene SQL)
vistas/                  publico/ y admin/ (solo arman el HTML a partir de lo que devuelve el controlador)
config.php               Ruta base y nombre del sitio
database.sql             Estructura de la base de datos
datos_prueba.sql         Datos de ejemplo (incluye usuarios, perfiles y secciones)
DER.pdf                  Diagrama entidad-relación
index.php                Home
```