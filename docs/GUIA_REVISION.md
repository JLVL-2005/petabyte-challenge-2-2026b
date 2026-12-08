# Guía rápida de revisión

Esta guía sirve para revisar Petabyte en pocos minutos. Incluye las rutas principales, las cuentas de prueba y los puntos que conviene observar en cada pantalla.

## Antes de entrar

1. Confirma que Apache apunte a la carpeta `public` o que el servidor integrado esté activo con `php -S 127.0.0.1:8080 -t public`.
2. Revisa que MySQL tenga la base `petabyte_tienda` con los datos de ejemplo.
3. Abre `http://127.0.0.1:8080`.

## Cuentas

1. Administrador: usuario `admin`, contraseña `Petabyte2026!`.
2. Usuario: usuario `usuario`, contraseña `Usuario2026!`.

## Recorrido sugerido

### Acceso

1. Entra como Administrador.
2. Observa el panel general, los tres indicadores, las dos gráficas y los cinco registros recientes.
3. Cambia la categoría del filtro a Laptops y confirma que los datos se actualizan.

### Catálogo

1. Abre Productos.
2. Busca `apple` y revisa el contador.
3. Combina la búsqueda con una categoría, una condición y una disponibilidad.
4. Cambia el orden y el número de registros por página.
5. Abre el detalle de un producto.
6. Exporta el CSV y confirma que respeta los filtros y el orden.
7. Abre el formulario de alta y revisa la validación y la vista previa de la imagen.

### Categorías y proveedores

1. Abre Categorías y prueba la búsqueda y el filtro por departamento.
2. Intenta eliminar una categoría con productos y confirma que el sistema lo impide.
3. Abre Proveedores y prueba los filtros y el formulario.

### Usuarios

1. Entra como Administrador.
2. Abre Usuarios y revisa la búsqueda, el filtro por rol y la protección de la cuenta propia.
3. Cierra la sesión y entra como Usuario.
4. Confirma que no aparece el enlace de Usuarios y que no hay botones de eliminación.
5. Intenta abrir `usuarios/` directamente y revisa el error 403.

### Reportes

1. Abre Reportes.
2. Revisa el inventario por categoría, las categorías sin productos, los proveedores sin productos y el JOIN de tres entidades.
3. Observa que cada sección muestra el SQL ejecutado y su resultado.

### Acerca de

1. Abre Acerca de.
2. Revisa los datos académicos, la presentación, los intereses, los pasatiempos, las aspiraciones, los conocimientos, la importancia de la materia y la reflexión personal.
3. Confirma la versión, el identificador, el repositorio y las declaraciones en español e inglés.

### Idioma y paletas

1. Cambia el idioma a inglés y revisa el panel y el catálogo.
2. Vuelve al español.
3. Prueba las paletas Arena, Marfil y Negro.
4. Confirma que el idioma y la paleta se conservan al navegar.

## Rutas principales

1. `login.php`: acceso.
2. `index.php`: panel general.
3. `productos/`: catálogo.
4. `productos/ver.php?id=1`: detalle.
5. `productos/form.php`: alta de producto.
6. `categorias/`: categorías.
7. `proveedores/`: proveedores.
8. `usuarios/`: usuarios, solo Administrador.
9. `reportes/`: reportes SQL.
10. `acerca.php`: perfil del estudiante.
11. `preferencias.php`: cambio de tema e idioma.

## Archivos de apoyo

1. `README.md`: descripción general e instalación.
2. `docs/INSTALACION.md`: configuración detallada.
3. `docs/MODELO.md`: modelo relacional y tercera forma normal.
4. `docs/PRUEBAS.md`: pruebas ejecutadas.
5. `docs/CHECKLIST_ENTREGA.md`: lista de verificación.
6. `prompts/PROMPT_MAESTRO.md`: prompt inicial.
7. `prompts/INTERACCIONES_IA.md`: interacciones documentadas.
8. `docs/evidencias/Petabyte_Evidencias_CRUD2.pdf`: evidencia completa.

## Qué observar en la revisión

1. Que los permisos se validen en el servidor y no solo en la interfaz.
2. Que las consultas preparadas traten los filtros como valores.
3. Que la eliminación respete la integridad referencial.
4. Que el diseño sea coherente en las tres paletas.
5. Que los textos en inglés no muestren claves sin resolver.
6. Que el About esté en primera persona y describa el proceso con honestidad.
