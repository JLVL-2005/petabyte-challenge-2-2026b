# Prompt maestro del proyecto Petabyte

Este es el prompt con el que inicié el desarrollo de Petabyte. Lo escribí en primera persona para dejar claro qué necesitaba, qué reglas debía respetar la inteligencia artificial y cómo iba a revisar el resultado. No lo usé como una orden ciega: lo dividí en etapas, revisé cada entrega y corregí lo que no cumplía.

## Prompt

Quiero desarrollar un proyecto académico llamado Petabyte para la materia de Base de Datos. Soy José Luis Vidrio Lizaola, estudio Ingeniería en Computación en el Centro Universitario de los Altos de la Universidad de Guadalajara, curso el quinto semestre y mi profesor es Sergio Franco Casillas. El proyecto debe demostrar un CRUD completo, un modelo relacional en tercera forma normal, autenticación, roles, reportes SQL, internacionalización y un diseño cuidado.

La tienda es de tecnología. Debe tener tres entidades relacionadas: productos, categorías y proveedores. La tabla de usuarios se administra aparte para el acceso al panel. Necesito 100 productos, 50 proveedores y 25 categorías, con llaves primarias, llaves foráneas, restricciones de integridad y datos de ejemplo coherentes. Las imágenes de los productos deben obtenerse de internet y guardarse o referenciarse de forma segura.

El sistema debe incluir:

1. Inicio de sesión con usuario o correo y contraseña cifrada.
2. Sesiones seguras y cierre de sesión.
3. Dos roles: Administrador y Usuario.
4. El Administrador puede consultar, registrar, modificar, eliminar y administrar usuarios.
5. El Usuario puede consultar, registrar, modificar, ver el panel y exportar, pero no puede eliminar ni administrar usuarios.
6. Los permisos se validan en el servidor, no solo en la interfaz.
7. CRUD completo para productos, categorías y proveedores.
8. La entidad principal debe tener búsqueda, dos filtros, orden, paginación de 10, 25 o 50 registros, contador de resultados, detalle, exportación CSV, limpiar filtros, confirmación antes de eliminar y notificaciones.
9. Panel general con tres indicadores, una gráfica de barras, otra gráfica, filtro dinámico, cinco registros recientes y accesos directos.
10. Reportes con INNER JOIN, LEFT JOIN, WHERE, ORDER BY, GROUP BY, HAVING, COUNT, SUM, AVG, MIN, MAX y un JOIN de tres entidades. El SQL debe mostrarse en pantalla.
11. Página Acerca de tipo blog, con fotografía modificable, datos académicos, presentación, intereses, pasatiempos, aspiraciones, materia, conocimientos, importancia de la materia y una reflexión personal de 150 a 250 palabras.
12. Barra superior, menú lateral desplegable, logo, usuario identificado, cambio de idioma español e inglés, tres paletas visuales y pie con nombre, versión y año.
13. Botón de retorno en todas las ventanas y ninguna función repetida en botones distintos.
14. Validación en el navegador y en el servidor.
15. PDO con consultas preparadas.
16. Protección contra inyección SQL, XSS y CSRF.
17. Contraseñas con password_hash y password_verify.
18. Errores controlados y credenciales fuera del repositorio.
19. Documentación, comentarios SQL y comentarios de código en primera persona, como si los hubiera escrito yo.
20. Prompt maestro y al menos diez interacciones de inteligencia artificial documentadas.
21. Un PDF único de evidencias con prompts y capturas de cada funcionalidad.
22. Un ZIP instalable y un repositorio privado en GitHub con el profesor invitado.

Reglas de diseño:

1. Inspiración en likely.com, pero sin copiar su contenido.
2. Solo beige y negro, con una tercera paleta de contraste.
3. Esquinas rectas, sin sombras y sin bordes redondeados.
4. Tipografía editorial, con títulos de serif y texto de sans serif.
5. Nada de emojis, líneas decorativas, guiones largos ni guiones bajos en las redacciones.
6. Nada de diagramas en el README.
7. Las imágenes deben verse coherentes y sin fondos recortados.
8. El diseño debe funcionar en computadora y en dispositivos móviles.

Reglas de trabajo:

1. Antes de escribir código, propón la estructura y espera mi revisión.
2. Explica las decisiones importantes y señala los riesgos.
3. No inventes datos que no se puedan verificar.
4. Si algo falla, muestra el error y la forma de comprobarlo.
5. Después de cada etapa, ejecuta las pruebas y documenta el resultado.
6. No publiques credenciales ni archivos locales en GitHub.
7. Cuando termines una pantalla, revisa que tenga botón de retorno y que no repita funciones.
8. Al final, revisa el proyecto completo, genera las capturas, el PDF, el ZIP y publica el repositorio.

Quiero que el resultado se sienta como un proyecto real, no como una plantilla. Prefiero un sistema sobrio, ordenado y defendible en una revisión académica.

## Cómo usé este prompt

1. Primero pedí la propuesta de estructura y del modelo de datos.
2. Después construí la base, la conexión y la autenticación.
3. Luego desarrollé el panel y el CRUD principal.
4. Continué con categorías, proveedores, usuarios y reportes.
5. Al final trabajé el About, los idiomas, las paletas, la seguridad, las pruebas y la entrega.
6. En cada etapa comparé lo que recibí con este prompt y corregí lo que faltaba.

El detalle de las interacciones está en `prompts/INTERACCIONES_IA.md`.
