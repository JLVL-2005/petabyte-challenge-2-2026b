# Pruebas de Petabyte

Este documento reúne las pruebas funcionales, de permisos, de seguridad, de idioma, de paletas y de base de datos que se ejecutaron antes de preparar la entrega. Las pruebas se hicieron en el servidor local `http://127.0.0.1:8080`, con Apache, PHP 7.3.10 y MySQL 8.0.17.

## Resumen

1. Pruebas funcionales: aprobadas.
2. Pruebas de permisos: aprobadas.
3. Pruebas de seguridad: aprobadas.
4. Pruebas de idioma: aprobadas.
5. Pruebas de paletas: aprobadas.
6. Pruebas de base de datos: aprobadas.
7. Revisión de sintaxis PHP: aprobada.
8. Conteos finales: 100 productos, 50 proveedores, 25 categorías y 2 usuarios.

## Pruebas funcionales

### Acceso

1. Se abrió `login.php` sin sesión y se mostró el formulario.
2. Se intentó entrar a `productos/` sin sesión y el sistema redirigió a `login.php`.
3. Se entró con el usuario `admin` y la contraseña correcta. El sistema abrió el panel general.
4. Se cerró la sesión desde el botón de la barra superior y el sistema volvió al acceso.
5. Se intentó entrar con una contraseña incorrecta y se mostró el mensaje de credenciales.
6. Se repitieron cinco intentos fallidos y el sistema bloqueó los intentos durante dos minutos.

### Panel general

1. Se mostraron tres indicadores: productos registrados, valor del inventario y productos con stock bajo.
2. Se mostró la gráfica de barras por categoría.
3. Se mostró la gráfica de distribución por estado.
4. Se mostraron los cinco registros más recientes.
5. Se seleccionó la categoría Laptops y los indicadores y las gráficas se actualizaron sin recargar la página.
6. Se usó el enlace para limpiar el filtro y volvieron los valores generales.

### Productos

1. La lista mostró cien registros y diez filas por página.
2. La búsqueda por `apple` devolvió veintiocho registros.
3. Los filtros de categoría, proveedor, condición y disponibilidad se combinaron correctamente.
4. El orden por precio descendente colocó primero el producto más caro.
5. La paginación conservó la búsqueda, los filtros y el orden.
6. El contador mostró el total de registros encontrados y el rango visible.
7. El enlace para limpiar filtros devolvió la lista completa.
8. La exportación CSV respetó los filtros y el orden, se abrió con acentos correctos y usó punto y coma como separador.
9. El detalle del producto mostró imagen, precio, SKU, condición, existencias, garantía, categoría, departamento y datos del proveedor.
10. El formulario de alta validó los campos obligatorios, el precio, las existencias, la garantía y el SKU duplicado.
11. El formulario de edición cargó los valores actuales y guardó los cambios.
12. La eliminación se confirmó con una modal y solo se permitió al Administrador.
13. La imagen se guardó con un nombre seguro y se mostró la vista previa.

### Categorías

1. La lista mostró veinticinco categorías.
2. La búsqueda por nombre o descripción funcionó.
3. El filtro por departamento funcionó.
4. El orden por nombre funcionó.
5. El formulario validó nombre, descripción y departamento.
6. La eliminación se bloqueó cuando la categoría tenía productos.

### Proveedores

1. La lista mostró cincuenta proveedores.
2. La búsqueda por nombre, contacto o ciudad funcionó.
3. El filtro por tiempo de entrega funcionó.
4. El orden por nombre funcionó.
5. El formulario validó nombre, contacto, correo, teléfono, país, ciudad, tiempo de entrega y calificación.
6. El correo duplicado se rechazó.
7. La eliminación se bloqueó cuando el proveedor tenía productos.

### Usuarios

1. La lista mostró las dos cuentas.
2. La búsqueda por nombre, usuario o correo funcionó.
3. El filtro por rol funcionó.
4. El alta de usuario validó nombre, usuario, correo, rol y contraseña.
5. La contraseña se guardó con `password_hash`.
6. El usuario y el correo duplicados se rechazaron.
7. La cuenta propia no mostró la opción de eliminación.
8. La eliminación del último administrador se bloqueó.

### Reportes

1. Se mostró el inventario por categoría con INNER JOIN, GROUP BY, HAVING y las funciones COUNT, SUM, AVG, MIN y MAX.
2. Se mostraron las categorías sin productos con LEFT JOIN.
3. Se mostraron los proveedores sin productos con LEFT JOIN.
4. Se mostró el JOIN de tres entidades con producto, categoría y proveedor.
5. El filtro por categoría y el mínimo de productos actualizaron los resultados.
6. La sentencia SQL se mostró junto con el resultado.

### Acerca de

1. Se mostraron los datos académicos: carrera, universidad, semestre, materia y profesor.
2. Se mostraron la presentación, los intereses, los pasatiempos, las aspiraciones, los conocimientos y la reflexión personal.
3. Se mostraron la versión, el identificador, el año y el repositorio.
4. Se mostraron las declaraciones exactas en español e inglés.
5. Se cambió la fotografía desde el formulario y se restauró la imagen original.

## Pruebas de permisos

1. El rol Usuario no vio el enlace de Usuarios en el menú lateral.
2. El rol Usuario no vio los botones de eliminación en productos, categorías ni proveedores.
3. El rol Usuario recibió un error 403 al abrir `usuarios/` directamente.
4. El rol Usuario pudo consultar, registrar, modificar y exportar productos.
5. El rol Administrador pudo eliminar productos, categorías, proveedores y usuarios.
6. El Administrador no pudo eliminar su propia cuenta.
7. El Administrador no pudo eliminar la última cuenta con rol administrador.

## Pruebas de seguridad

1. Se abrió `productos/` sin sesión y el sistema redirigió a `login.php`.
2. Se llamó a `api/panel.php` sin sesión y el sistema respondió con código 401 y un JSON de error.
3. Se envió una petición de eliminación sin token CSRF y el sistema rechazó la operación con el mensaje de sesión expirada o formulario no válido.
4. Se envió una eliminación con token y un identificador inexistente y el sistema respondió que el registro no existe.
5. Se buscó el texto `<script>alert(1)</script>` y el sistema eliminó las etiquetas y no ejecutó código.
6. Se buscó la cadena `' OR 1=1 --` y el sistema no devolvió todos los registros; la consulta preparada trató el texto como un valor.
7. Se intentó subir un archivo de texto como imagen y el sistema rechazó la carga por tipo no permitido.
8. Se comprobó que las contraseñas se guardan con `password_hash` y se verifican con `password_verify`.
9. Se comprobó que la sesión se regenera al iniciar sesión.
10. Se comprobó que las cookies usan HttpOnly y SameSite Lax.
11. Se comprobó que `config/config.local.php` no se publica en el repositorio.
12. Se comprobó que los errores no se muestran al usuario cuando `debug` está desactivado.

## Pruebas de idioma

1. Se cambió el idioma a inglés desde la barra superior y se revisaron el panel, el catálogo, las categorías, los proveedores, los usuarios, los reportes y la página Acerca de.
2. No se mostraron claves de traducción sin resolver.
3. Se volvió al español y los textos se restauraron.
4. Los nombres de productos, categorías y proveedores se conservaron porque son datos, no etiquetas de la interfaz.

## Pruebas de paletas

1. Se aplicó la paleta Arena y se revisaron el panel, el catálogo y los formularios.
2. Se aplicó la paleta Marfil y se revisó el contraste.
3. Se aplicó la paleta Negro y se revisó el contraste.
4. Se confirmó que las tres paletas usan beige y negro, esquinas rectas y sin sombras.
5. Se confirmó que la paleta seleccionada se conserva al navegar.

## Pruebas de base de datos

1. Se comprobó que las tablas usan InnoDB y `utf8mb4`.
2. Se comprobó que las llaves primarias existen en las cuatro tablas.
3. Se comprobó que las llaves foráneas de productos apuntan a categorías y proveedores.
4. Se comprobó que las restricciones `CHECK` existen y se aplican.
5. Se comprobó que los índices de búsqueda y filtros existen.
6. Se comprobó que los conteos finales son 25 categorías, 50 proveedores, 100 productos y 2 usuarios.
7. Se eliminaron los registros temporales de las pruebas y se verificaron de nuevo los conteos.

## Revisión de sintaxis

Se ejecutó `php -l` sobre todos los archivos PHP de `public`, `app` y `lang`. No se encontraron errores de sintaxis.

## Evidencias

Las capturas de las pruebas están en `docs/capturas`. La evidencia completa con prompts y capturas está en `docs/evidencias/Petabyte_Evidencias_CRUD2.pdf`.
