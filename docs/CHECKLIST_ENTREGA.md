# Lista de verificación de la entrega

Esta lista me sirvió para revisar que el proyecto estuviera completo antes de publicarlo. La dejé en el repositorio para que la revisión sea rápida y para demostrar que cada punto se comprobó.

## Proyecto

1. La aplicación abre desde `public` y no expone `app`, `config`, `database`, `lang`, `logs`, `docs` ni `prompts`.
2. La base de datos se llama `petabyte_tienda` y usa `utf8mb4`.
3. Los conteos son 25 categorías, 50 proveedores, 100 productos y 2 usuarios.
4. El modelo está en tercera forma normal, con llaves primarias, llaves foráneas, restricciones e índices.
5. Las credenciales locales están en `config/config.local.php`, excluido por `.gitignore`.
6. La configuración de ejemplo usa una contraseña de plantilla.

## Funcionalidad

1. El acceso funciona con usuario o correo y contraseña.
2. Los roles Administrador y Usuario tienen permisos distintos.
3. El Usuario no ve eliminación ni administración de cuentas.
4. El Administrador puede eliminar y administrar usuarios.
5. El panel muestra tres indicadores, dos gráficas, filtro dinámico, cinco recientes y accesos directos.
6. El catálogo tiene búsqueda, filtros, orden, paginación de 10, 25 y 50, contador, detalle y CSV.
7. El formulario de producto valida en el navegador y en el servidor.
8. Categorías y proveedores tienen CRUD, búsqueda, filtro, orden y paginación.
9. La eliminación de categorías y proveedores se bloquea cuando hay productos relacionados.
10. Usuarios tiene validaciones, contraseña cifrada y protección de la cuenta propia.
11. Reportes muestra INNER JOIN, LEFT JOIN, WHERE, ORDER BY, GROUP BY, HAVING, COUNT, SUM, AVG, MIN, MAX y el JOIN de tres entidades.
12. Acerca de tiene perfil, presentación, intereses, pasatiempos, aspiraciones, materia, conocimientos, importancia, reflexión, foto, versión, identificador y declaraciones.
13. El idioma español e inglés funciona en todas las pantallas.
14. Las paletas Arena, Marfil y Negro se conservan al navegar.
15. Todas las ventanas tienen botón de retorno y no hay funciones repetidas en botones distintos.

## Seguridad

1. Las consultas usan PDO con marcadores y emulación desactivada.
2. Los formularios llevan token CSRF.
3. Las salidas se escapan para evitar XSS.
4. Las cargas revisan tipo real, tamaño y nombre.
5. Las sesiones usan cookies HttpOnly y SameSite.
6. El bloqueo de intentos funciona después de cinco fallos.
7. Los errores se ocultan cuando `debug` está desactivado.
8. No hay contraseñas reales en los archivos publicados.

## Documentación

1. README con descripción, instalación, roles, base de datos, seguridad y enlaces.
2. Guía de instalación.
3. Explicación del modelo relacional.
4. Documento de pruebas.
5. Prompt maestro.
6. Doce interacciones con inteligencia artificial.
7. Diecinueve capturas de las funcionalidades.
8. PDF único de evidencias.
9. ZIP instalable en el escritorio.
10. Repositorio privado con el profesor invitado.

## Cierre

1. Todos los archivos PHP pasan `php -l`.
2. La revisión final no muestra errores en la consola del navegador.
3. Los registros temporales de las pruebas se eliminaron.
4. La rama `main` está publicada en GitHub.
5. La invitación al profesor tiene permiso de escritura.
