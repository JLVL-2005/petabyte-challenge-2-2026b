# Interacciones con inteligencia artificial

Documento las interacciones principales que tuve durante el desarrollo de Petabyte. Usé OpenCode como agente de desarrollo y el modelo DeepSeek V4.1 Flash Free. En cada caso escribí la intención, revisé la propuesta, la probé en el servidor local y corregí lo que no cumplía.

## Interacción 1. Estructura del proyecto

**Prompt:** Propón una estructura de carpetas para un proyecto PHP con docroot en public, configuración fuera del docroot, carpetas para app, database, lang, logs, docs y prompts, y recursos locales de Bootstrap y Chart.js.

**Resultado:** Recibí una separación entre public, app, config, database, lang, logs, docs y prompts, con un archivo bootstrap común y una carpeta de vistas compartidas.

**Revisión:** Comprobé que Apache solo expusiera public. Ajusté la carga de configuración para mezclar config.example.php con config.local.php y dejé las credenciales fuera del repositorio.

## Interacción 2. Modelo relacional en tercera forma normal

**Prompt:** Diseña un modelo relacional para una tienda de tecnología con productos, categorías y proveedores. Necesito llaves primarias, llaves foráneas, restricciones, índices y una explicación de la tercera forma normal.

**Resultado:** Recibí las cuatro tablas, las relaciones, los tipos de datos y las reglas de integridad. La propuesta incluía categorías y proveedores como catálogos independientes y productos como entidad central.

**Revisión:** Revisé que no hubiera datos repetidos. Moví el nombre y el departamento de la categoría a su propia tabla, y el nombre y la ciudad del proveedor a la suya. Agregué restricciones CHECK para precio, garantía, calificación y tiempo de entrega.

## Interacción 3. Datos de ejemplo

**Prompt:** Genera datos coherentes para 25 categorías, 50 proveedores y 100 productos de tecnología, con marcas, modelos, precios, existencias y fechas. No repitas SKU ni nombres.

**Resultado:** Se generó un archivo SQL con los registros y un generador en PHP para reproducirlos. También se preparó la lista de imágenes de DummyJSON y Wikimedia.

**Revisión:** Revisé los conteos, los SKU únicos y las relaciones. Corregí la codificación de los acentos y recargué la base con utf8mb4.

## Interacción 4. Autenticación y roles

**Prompt:** Implementa el inicio de sesión con PDO, password_hash, password_verify, sesiones seguras, cierre de sesión, dos roles y bloqueo después de varios intentos fallidos.

**Resultado:** Se creó auth.php con las funciones de sesión, permisos y control de intentos. El rol Administrador tiene acceso total y el rol Usuario puede consultar, registrar, modificar y exportar.

**Revisión:** Probé el acceso con las dos cuentas, el cierre de sesión, el error 403 y el bloqueo tras cinco intentos. Corregí la función de bloqueo para que el contador se reiniciara al terminar el tiempo de espera.

## Interacción 5. Panel general

**Prompt:** Construye un panel con tres indicadores, una gráfica de barras por categoría, una gráfica de distribución por estado, un filtro por categoría y proveedor, cinco registros recientes y accesos directos.

**Resultado:** Se creó panel_datos.php con las consultas y panel.js con Chart.js. El filtro actualiza los datos mediante una API JSON y también funciona con la recarga normal del formulario.

**Revisión:** Revisé los totales contra la base, el cambio de filtro y la carga de las gráficas. Ajusté las etiquetas para que no aparecieran claves de idioma.

## Interacción 6. Catálogo de productos

**Prompt:** Desarrolla la lista principal con búsqueda, filtros por categoría, proveedor, condición y disponibilidad, orden, paginación de 10, 25 y 50, contador, detalle, exportación CSV y limpiar filtros.

**Resultado:** Se creó la lista con consultas preparadas, enlaces que conservan los filtros y una exportación que respeta la búsqueda y el orden.

**Revisión:** Probé la búsqueda de apple, el orden por precio, la paginación y el CSV. Confirmé que el CSV usa punto y coma y BOM para abrirse bien en Excel.

## Interacción 7. Formulario de producto

**Prompt:** Crea el formulario de alta y edición de productos con validación en el navegador y en el servidor, comprobación de SKU duplicado, categoría y proveedor existentes, carga de imagen y vista previa.

**Resultado:** Se creó el formulario con todos los campos, mensajes de error y guardado de la imagen con nombre seguro.

**Revisión:** Probé el alta, la edición, el SKU repetido y la imagen inválida. Revisé que el precio, las existencias y la garantía respetaran los límites.

## Interacción 8. Categorías y proveedores

**Prompt:** Desarrolla el CRUD de categorías y el CRUD de proveedores con búsqueda, filtro, orden, paginación, formulario y bloqueo de eliminación cuando tengan productos relacionados.

**Resultado:** Se crearon las dos listas, sus formularios y sus validaciones. La eliminación se bloquea con un mensaje claro cuando existe una llave foránea.

**Revisión:** Probé los conteos, los filtros y la eliminación. Confirmé que la base conserva la integridad referencial.

## Interacción 9. Usuarios

**Prompt:** Crea el módulo de usuarios exclusivo del Administrador, con búsqueda, filtro por rol, validaciones, contraseña cifrada y protección de la cuenta propia y del último administrador.

**Resultado:** Se creó el CRUD de usuarios con roles, estado, fotografía y cambio de contraseña opcional en la edición.

**Revisión:** Probé el alta, la edición y la eliminación. Confirmé que el Usuario recibe 403 y que el Administrador no puede borrar su propia cuenta.

## Interacción 10. Reportes SQL

**Prompt:** Escribe consultas que usen INNER JOIN, LEFT JOIN, WHERE, ORDER BY, GROUP BY, HAVING, COUNT, SUM, AVG, MIN, MAX y un JOIN de tres entidades. Muestra el SQL y el resultado.

**Resultado:** Se crearon las consultas de inventario por categoría, categorías sin productos, proveedores sin productos y productos con categoría y proveedor.

**Revisión:** Ejecuté cada consulta y comparé los totales con el panel. Revisé que las funciones de agregación y los filtros funcionaran juntos.

## Interacción 11. Diseño, idiomas y paletas

**Prompt:** Propón un diseño editorial inspirado en likely.com, solo beige y negro, con esquinas rectas, sin sombras, barra superior, menú lateral desplegable, tres paletas y cambio de idioma español e inglés.

**Resultado:** Se creó una hoja de estilos con variables CSS, tres paletas y diccionarios ES y EN. El menú se adapta a móvil y el idioma se guarda en la sesión.

**Revisión:** Probé las tres paletas y los dos idiomas en el panel, el catálogo, los formularios y el About. Corregí acentos y claves duplicadas.

## Interacción 12. Acerca de y entrega

**Prompt:** Redacta la página Acerca de como un blog personal, con datos académicos, presentación de 60 a 100 palabras, intereses, pasatiempos, aspiraciones, materia, conocimientos, importancia y una reflexión de 150 a 250 palabras en primera persona. Después prepara el README, las pruebas, el PDF de evidencias, el ZIP y el repositorio.

**Resultado:** Se creó la página con fotografía modificable, versión, identificador y declaraciones en español e inglés. También se prepararon la documentación y las capturas.

**Revisión:** Revisé la extensión de los textos, la redacción en primera persona y la ausencia de emojis. Corregí los prefijos repetidos de materia y profesor, y ajusté la reflexión para que sonara más personal. Al final generé el PDF, el ZIP y publiqué el repositorio con el profesor invitado.

## Nota final

La inteligencia artificial me ayudó a proponer, comparar y detectar errores, pero no sustituyó mi revisión. Cada cambio se probó en el servidor local y se corrigió antes de la entrega.
