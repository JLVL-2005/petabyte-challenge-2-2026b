<?php
/**
 * Consultas de los reportes.
 * Cada funcion devuelve la sentencia y los parametros para mostrarla en
 * pantalla y ejecutarla con PDO. Uso INNER JOIN, LEFT JOIN, WHERE, GROUP BY,
 * HAVING, ORDER BY y las funciones COUNT, SUM, AVG, MIN y MAX.
 */

function reporteCategorias($categoriaId = 0, $minimo = 0)
{
    $sql = 'SELECT c.nombre AS categoria, c.departamento,
                   COUNT(p.id) AS total_productos,
                   COALESCE(SUM(p.existencias), 0) AS total_existencias,
                   COALESCE(SUM(p.precio * p.existencias), 0) AS valor_inventario,
                   COALESCE(AVG(p.precio), 0) AS precio_promedio,
                   COALESCE(MIN(p.precio), 0) AS precio_minimo,
                   COALESCE(MAX(p.precio), 0) AS precio_maximo
            FROM categorias c
            INNER JOIN productos p ON p.categoria_id = c.id
            WHERE (:categoria = 0 OR c.id = :categoria_filtro)
            GROUP BY c.id, c.nombre, c.departamento
            HAVING COUNT(p.id) >= :minimo
            ORDER BY valor_inventario DESC, c.nombre ASC';

    return [
        'sql' => $sql,
        'parametros' => [
            'categoria' => (int) $categoriaId,
            'categoria_filtro' => (int) $categoriaId,
            'minimo' => (int) $minimo,
        ],
    ];
}

function reporteTresEntidades($categoriaId = 0)
{
    $sql = 'SELECT p.id, p.nombre AS producto, p.sku, p.precio, p.existencias,
                   c.nombre AS categoria, pr.nombre AS proveedor, pr.tiempo_entrega_dias
            FROM productos p
            INNER JOIN categorias c ON c.id = p.categoria_id
            INNER JOIN proveedores pr ON pr.id = p.proveedor_id
            WHERE (:categoria = 0 OR c.id = :categoria_filtro)
            ORDER BY c.nombre ASC, p.nombre ASC
            LIMIT 20';

    return [
        'sql' => $sql,
        'parametros' => [
            'categoria' => (int) $categoriaId,
            'categoria_filtro' => (int) $categoriaId,
        ],
    ];
}

function reporteCategoriasVacias()
{
    return [
        'sql' => 'SELECT c.id, c.nombre AS categoria, c.departamento
                  FROM categorias c
                  LEFT JOIN productos p ON p.categoria_id = c.id
                  WHERE p.id IS NULL
                  ORDER BY c.nombre ASC',
        'parametros' => [],
    ];
}

function reporteProveedoresVacios()
{
    return [
        'sql' => 'SELECT pr.id, pr.nombre AS proveedor, pr.ciudad, pr.pais, pr.calificacion
                  FROM proveedores pr
                  LEFT JOIN productos p ON p.proveedor_id = pr.id
                  WHERE p.id IS NULL
                  ORDER BY pr.nombre ASC',
        'parametros' => [],
    ];
}

function reporteResumen()
{
    return [
        'sql' => 'SELECT COUNT(*) AS total_productos,
                         SUM(existencias) AS total_existencias,
                         SUM(precio * existencias) AS valor_inventario,
                         AVG(precio) AS precio_promedio,
                         MIN(precio) AS precio_minimo,
                         MAX(precio) AS precio_maximo
                  FROM productos',
        'parametros' => [],
    ];
}

function ejecutarReporte($reporte)
{
    return todos($reporte['sql'], $reporte['parametros']);
}
