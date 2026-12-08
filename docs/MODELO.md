# Modelo relacional de Petabyte

El modelo de Petabyte se pensó para una tienda de tecnología con tres entidades relacionadas y una tabla independiente para las cuentas del sistema. La base se llama `petabyte_tienda` y usa `utf8mb4` con la colación `utf8mb4_unicode_ci`.

## Tablas

### categorias

Guarda las familias del catálogo. Cada categoría tiene un nombre único, una descripción, un departamento, un estado y una fecha de creación. El departamento se limita a los valores `Computo`, `Movil`, `Audio`, `Accesorios`, `Almacenamiento` y `Hogar`.

- Llave primaria: `id`.
- Restricción de unicidad: `nombre`.
- Índice: `departamento`.
- Relación: una categoría puede tener muchos productos.

### proveedores

Guarda los datos de contacto y las condiciones de suministro. El nombre y el correo son únicos. La calificación debe estar entre 1 y 5, y el tiempo de entrega entre 1 y 60 días.

- Llave primaria: `id`.
- Restricciones de unicidad: `nombre` y `correo`.
- Restricciones `CHECK`: `calificacion` y `tiempo_entrega_dias`.
- Relación: un proveedor puede surtir muchos productos.

### productos

Es la entidad central. Guarda nombre, descripción, marca, modelo, SKU, precio, existencias, garantía, condición, imagen, destacado y fecha de creación. El SKU es único. El precio debe ser mayor que cero y la garantía no puede superar los sesenta meses.

- Llave primaria: `id`.
- Restricción de unicidad: `sku`.
- Llaves foráneas: `categoria_id` hacia `categorias.id`, `proveedor_id` hacia `proveedores.id`.
- Índices: `categoria_id`, `proveedor_id`, `estado`, `precio` y `existencias`.
- Restricciones `CHECK`: `precio > 0` y `garantia_meses <= 60`.
- Reglas de borrado: `ON UPDATE CASCADE` y `ON DELETE RESTRICT`.

### usuarios

Guarda las cuentas del panel. El usuario y el correo son únicos. La contraseña se almacena con `password_hash`. El rol se limita a `administrador` y `usuario`. La fotografía es opcional y el estado indica si la cuenta puede entrar.

- Llave primaria: `id`.
- Restricciones de unicidad: `usuario` y `correo`.
- No tiene relación con las otras tablas porque las cuentas son independientes del catálogo.

## Relaciones

1. Una categoría tiene muchos productos y un producto pertenece a una sola categoría.
2. Un proveedor tiene muchos productos y un producto pertenece a un solo proveedor.
3. Cada producto relaciona una categoría y un proveedor al mismo tiempo, lo que permite el JOIN de tres entidades.
4. La tabla de usuarios se administra por separado y no participa en las consultas del catálogo.

## Tercera forma normal

### Primera forma normal

Cada columna guarda un solo valor atómico. No hay listas de teléfonos, listas de categorías ni cadenas separadas por comas. Los datos de contacto del proveedor y los datos comerciales del producto viven en columnas independientes.

### Segunda forma normal

Todas las tablas usan una llave primaria simple, por lo que no existen dependencias parciales. Cada atributo depende de la llave completa de su tabla. Por ejemplo, el nombre de la categoría no se guarda en productos, se consulta mediante la llave foránea.

### Tercera forma normal

No hay dependencias transitivas. El nombre y el departamento de la categoría no se repiten en productos. El nombre y la ciudad del proveedor tampoco se repiten en productos. Si cambia el nombre de una categoría o de un proveedor, se actualiza una sola vez y las consultas reflejan el cambio.

## Integridad

1. Las llaves primarias impiden registros duplicados.
2. Las llaves foráneas impiden productos con categorías o proveedores inexistentes.
3. `ON DELETE RESTRICT` impide borrar una categoría o un proveedor que todavía tiene productos.
4. Las restricciones `CHECK` impiden precios negativos, garantías fuera de rango, calificaciones fuera de 1 a 5 y tiempos de entrega fuera de 1 a 60 días.
5. Las restricciones de unicidad impiden SKU, nombres y correos repetidos.

## Volumen de datos

1. Categorías: 25.
2. Proveedores: 50.
3. Productos: 100.
4. Usuarios: 2.

Los datos se generaron con `database/generar_datos.php` y se guardaron en `database/datos.sql`. Las imágenes se descargaron de DummyJSON y de Wikimedia Commons. Cuando una categoría no tiene una imagen propia se reutiliza una imagen relacionada.

## Consultas de ejemplo

### Inventario por categoría

```sql
SELECT c.nombre AS categoria, c.departamento,
       COUNT(p.id) AS total_productos,
       COALESCE(SUM(p.existencias), 0) AS total_existencias,
       COALESCE(SUM(p.precio * p.existencias), 0) AS valor_inventario,
       COALESCE(AVG(p.precio), 0) AS precio_promedio,
       COALESCE(MIN(p.precio), 0) AS precio_minimo,
       COALESCE(MAX(p.precio), 0) AS precio_maximo
FROM categorias c
INNER JOIN productos p ON p.categoria_id = c.id
GROUP BY c.id, c.nombre, c.departamento
HAVING COUNT(p.id) >= 3
ORDER BY valor_inventario DESC, c.nombre ASC;
```

### Categorías sin productos

```sql
SELECT c.id, c.nombre AS categoria, c.departamento
FROM categorias c
LEFT JOIN productos p ON p.categoria_id = c.id
WHERE p.id IS NULL
ORDER BY c.nombre ASC;
```

### Producto con categoría y proveedor

```sql
SELECT p.nombre AS producto, p.sku, p.precio,
       c.nombre AS categoria, pr.nombre AS proveedor
FROM productos p
INNER JOIN categorias c ON c.id = p.categoria_id
INNER JOIN proveedores pr ON pr.id = p.proveedor_id
ORDER BY c.nombre ASC, p.nombre ASC;
```

Estas consultas se ejecutan con PDO y se muestran en la sección de reportes para que el profesor pueda revisar la sentencia y el resultado al mismo tiempo.
