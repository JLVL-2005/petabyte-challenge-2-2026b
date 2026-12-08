# Petabyte

Petabyte es una tienda de tecnología construida como proyecto académico para la materia de Base de Datos. El sistema administra un catálogo de productos, sus categorías y sus proveedores, con autenticación, roles, reportes SQL, cambios de idioma y tres paletas visuales. Todo el proyecto está desarrollado con PHP, MySQL, PDO y Bootstrap 5, y se apoya en un modelo relacional en tercera forma normal.

**Autor:** José Luis Vidrio Lizaola
**Carrera:** Ingeniería en Computación
**Universidad:** Centro Universitario de los Altos, Universidad de Guadalajara
**Semestre:** Quinto semestre
**Materia:** Base de Datos
**Profesor:** Sergio Franco Casillas
**Versión:** 2.0
**Identificador:** CRUD2-2026B-JLVL-2005
**Repositorio:** https://github.com/JLVL-2005/petabyte-challenge-2-2026b

## Descripción

La aplicación funciona como un panel administrativo. La persona que entra con el rol Administrador puede consultar, registrar, modificar y eliminar productos, categorías, proveedores y usuarios. La persona con el rol Usuario puede consultar, registrar, modificar y exportar información, pero no puede eliminar registros ni administrar cuentas. El panel general resume el inventario con tres indicadores, dos gráficas, cinco registros recientes y accesos directos. La sección de reportes muestra consultas SQL reales con INNER JOIN, LEFT JOIN, WHERE, GROUP BY, HAVING, ORDER BY, COUNT, SUM, AVG, MIN, MAX y un JOIN de tres entidades.

El catálogo incluye cien productos, cincuenta proveedores y veinticinco categorías. Las imágenes de los productos se descargaron de DummyJSON y de Wikimedia Commons, y se reutilizan cuando una categoría no tiene una fotografía propia. Los datos son ficticios y se usan únicamente con fines académicos.

## Capturas

![Panel general](docs/capturas/02-panel-general.png)

![Catálogo de productos](docs/capturas/03-productos-lista.png)

![Reportes](docs/capturas/12-reportes.png)

La evidencia completa, con prompts y capturas de cada funcionalidad, está en `docs/evidencias/Petabyte_Evidencias_CRUD2.pdf`.

## Funcionalidades

1. Inicio de sesión con usuario o correo, contraseña cifrada y control de intentos fallidos.
2. Sesiones protegidas con cookies HttpOnly, SameSite y regeneración de identificador al entrar.
3. Roles Administrador y Usuario, con permisos comprobados en el servidor.
4. Panel general con tres indicadores, gráfica de barras por categoría, gráfica de distribución por estado y filtro dinámico por categoría o proveedor.
5. Catálogo de productos con búsqueda, filtros por categoría, proveedor, condición y disponibilidad, orden, paginación de diez, veinticinco o cincuenta registros y contador de resultados.
6. Ficha de detalle de cada producto con datos comerciales y datos del proveedor.
7. Formulario de producto con validación en el navegador y en el servidor, comprobación de SKU duplicado, carga de imagen y vista previa.
8. Exportación CSV del catálogo que respeta la búsqueda, los filtros y el orden activos.
9. CRUD de categorías con búsqueda, filtro por departamento, orden, paginación y bloqueo de eliminación cuando la categoría tiene productos.
10. CRUD de proveedores con búsqueda, filtro por tiempo de entrega, orden, paginación y bloqueo de eliminación cuando el proveedor tiene productos.
11. CRUD de usuarios exclusivo del Administrador, con validaciones, contraseña cifrada, protección de la cuenta propia y del último administrador.
12. Reportes SQL con consultas visibles y resultados en pantalla.
13. Página Acerca de con perfil académico, presentación, intereses, pasatiempos, aspiraciones, conocimientos, importancia de la materia, reflexión personal y fotografía modificable.
14. Cambio de idioma entre español e inglés.
15. Tres paletas visuales: Arena, Marfil y Negro.
16. Diseño editorial beige y negro, con esquinas rectas, sin sombras, con barra superior y menú lateral desplegable.
17. Botón de retorno en las ventanas del sistema.
18. Avisos de éxito, error y advertencia, además de confirmación antes de eliminar.
19. Protección contra inyección SQL, XSS y CSRF.
20. Credenciales fuera del repositorio mediante `config/config.local.php`.

## Base de datos

La base se llama `petabyte_tienda` y usa el juego de caracteres `utf8mb4` con la colación `utf8mb4_unicode_ci`.

Entidades principales:

1. `categorias`: nombre único, descripción, departamento, estado y fecha de creación.
2. `proveedores`: nombre único, contacto, correo único, teléfono, país, ciudad, sitio web, tiempo de entrega, calificación, estado y fecha de registro.
3. `productos`: nombre, descripción, marca, modelo, SKU único, precio, existencias, garantía, condición, categoría, proveedor, imagen, destacado y fecha de creación.
4. `usuarios`: nombre, usuario único, correo único, contraseña cifrada, rol, fotografía, estado, último acceso y fecha de creación.

El modelo está en tercera forma normal. Cada tabla tiene llave primaria, las relaciones usan llaves foráneas con `ON UPDATE CASCADE` y `ON DELETE RESTRICT`, y existen restricciones `CHECK` para precio, garantía, calificación y tiempo de entrega. También hay índices en las columnas que se usan para buscar, filtrar y ordenar.

## Consultas SQL incluidas

1. INNER JOIN entre categorías y productos para agrupar el inventario.
2. LEFT JOIN para encontrar categorías sin productos.
3. LEFT JOIN para encontrar proveedores sin productos.
4. JOIN de tres entidades para mostrar producto, categoría y proveedor.
5. WHERE para filtrar por categoría, estado, disponibilidad y texto.
6. GROUP BY y HAVING para agrupar categorías con un mínimo de productos.
7. ORDER BY para ordenar por precio, existencias, nombre o fecha.
8. COUNT, SUM, AVG, MIN y MAX para los indicadores y los reportes.
9. Subconsulta y agregación para el valor del inventario.

Las sentencias se muestran en la sección de reportes y se ejecutan con consultas preparadas de PDO.

## Requisitos del entorno

1. PHP 7.3 o superior con las extensiones PDO, pdo_mysql y mbstring.
2. MySQL 5.7 o superior, o MariaDB compatible.
3. Apache con el docroot apuntando a la carpeta `public`.
4. Un navegador moderno con JavaScript habilitado.
5. Los archivos de Bootstrap 5.3.3 y Chart.js 4.4.3 ya están incluidos en `public/assets/vendor`, sin dependencia de CDN.

## Instalación

1. Copia la carpeta `Petabyte` en el servidor local.
2. Copia `config/config.example.php` como `config/config.local.php`.
3. Ajusta en `config/config.local.php` el host, el puerto, el nombre de la base, el usuario y la contraseña de MySQL.
4. Importa el esquema y los datos con los comandos siguientes, ejecutados desde la raíz del proyecto:

```bash
mysql -u root -p --default-character-set=utf8mb4 < database/esquema.sql
mysql -u root -p --default-character-set=utf8mb4 petabyte_tienda < database/datos.sql
```

5. Crea el usuario de aplicación con permisos limitados. El archivo `database/crear_usuario.example.sql` contiene una plantilla.
6. Configura Apache para que el docroot sea la carpeta `public`. Si usas el servidor integrado de PHP, ejecuta:

```bash
php -S 127.0.0.1:8080 -t public
```

7. Abre `http://127.0.0.1:8080` en el navegador.
8. Entra con una de las cuentas de prueba y cambia la contraseña antes de publicar el proyecto.

## Cuentas de prueba

1. Administrador: usuario `admin`, contraseña `Petabyte2026!`.
2. Usuario: usuario `usuario`, contraseña `Usuario2026!`.

Las cuentas se incluyen únicamente para revisar el funcionamiento académico. En un entorno real se deben cambiar las contraseñas y retirar los datos de ejemplo.

## Estructura del proyecto

1. `app`: conexión, autenticación, validaciones, consultas, idioma y vistas compartidas.
2. `config`: configuración base y configuración local.
3. `database`: esquema, datos de ejemplo y generador de datos.
4. `docs`: capturas, evidencias y documentación del proceso.
5. `lang`: diccionarios de español e inglés.
6. `logs`: registro de errores del servidor.
7. `prompts`: prompt maestro e interacciones con inteligencia artificial.
8. `public`: única carpeta expuesta por Apache, con las pantallas y los recursos.
9. `public/assets`: estilos, scripts, fuentes, imágenes y librerías locales.

## Seguridad

1. Las contraseñas se guardan con `password_hash` y se comprueban con `password_verify`.
2. Todas las consultas usan PDO con marcadores y `ATTR_EMULATE_PREPARES` desactivado.
3. Los formularios incluyen un token CSRF ligado a la sesión.
4. Las salidas se escapan con la función `e` para evitar XSS.
5. Los permisos se validan en el servidor antes de cargar cada módulo.
6. Las cargas de imagen revisan el tipo real, el tamaño y el nombre del archivo.
7. Las cookies de sesión usan HttpOnly, SameSite Lax y Secure cuando el sitio funciona con HTTPS.
8. Los errores se ocultan al usuario y se registran en `logs/error.log` cuando `debug` está desactivado.
9. `config/config.local.php` y los archivos de registro están excluidos por `.gitignore`.
10. El acceso directo a `app`, `config`, `database`, `lang`, `logs`, `docs` y `prompts` no está expuesto porque el docroot es `public`.

## Idiomas y paletas

El idioma y la paleta se guardan en la sesión y se aplican en todas las pantallas. Los diccionarios están en `lang/es.php` y `lang/en.php`. Las paletas Arena, Marfil y Negro se definen con variables CSS en `public/assets/css/app.css`.

## Inteligencia artificial

El proyecto se desarrolló con apoyo de inteligencia artificial generativa bajo mi dirección. El prompt maestro está en `prompts/PROMPT_MAESTRO.md` y las interacciones documentadas están en `prompts/INTERACCIONES_IA.md`. Cada propuesta se revisó, se probó y se corrigió antes de integrarla.

## Documentación adicional

1. `docs/INSTALACION.md`: instalación y configuración detallada.
2. `docs/PRUEBAS.md`: pruebas funcionales, de permisos y de seguridad.
3. `docs/MODELO.md`: explicación del modelo relacional y de la tercera forma normal.
4. `prompts/PROMPT_MAESTRO.md`: prompt inicial del proyecto.
5. `prompts/INTERACCIONES_IA.md`: diez o más interacciones documentadas.
6. `docs/evidencias/Petabyte_Evidencias_CRUD2.pdf`: evidencia única con prompts y capturas.

## Declaración

Los datos tienen valor cuando se transforman en información útil. Este sistema fue desarrollado mediante inteligencia artificial generativa, bajo mi dirección, revisión y validación.

Data becomes valuable when transformed into useful information. This system was developed using generative artificial intelligence, under my direction, review and validation.

## Versión

Petabyte 2.0, año 2026, identificador CRUD2-2026B-JLVL-2005.
