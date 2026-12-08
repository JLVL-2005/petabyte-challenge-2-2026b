<?php
/**
 * Consultas del panel general.
 * Las uso tanto en la carga inicial como en la actualizacion dinamica para
 * que los indicadores y las graficas salgan siempre de la misma fuente.
 */

function datosPanel($categoriaId = 0, $proveedorId = 0)
{
    $condiciones = [];
    $parametros = [];

    if ($categoriaId > 0) {
        $condiciones[] = 'p.categoria_id = :categoria';
        $parametros['categoria'] = $categoriaId;
    }
    if ($proveedorId > 0) {
        $condiciones[] = 'p.proveedor_id = :proveedor';
        $parametros['proveedor'] = $proveedorId;
    }

    $filtro = empty($condiciones) ? '' : ' WHERE ' . implode(' AND ', $condiciones);

    $kpis = uno(
        'SELECT COUNT(*) AS productos,
                COALESCE(SUM(p.precio * p.existencias), 0) AS valor,
                COALESCE(SUM(CASE WHEN p.existencias <= 5 THEN 1 ELSE 0 END), 0) AS bajo
         FROM productos p' . $filtro,
        $parametros
    );

    $categorias = todos(
        'SELECT c.nombre, COUNT(*) AS total
         FROM productos p
         INNER JOIN categorias c ON c.id = p.categoria_id' . $filtro . '
         GROUP BY c.id, c.nombre
         ORDER BY total DESC, c.nombre ASC
         LIMIT 8',
        $parametros
    );

    $estados = todos(
        'SELECT p.estado, COUNT(*) AS total
         FROM productos p' . $filtro . '
         GROUP BY p.estado
         ORDER BY total DESC',
        $parametros
    );

    $recientes = todos(
        'SELECT p.id, p.nombre, p.imagen, p.precio, p.existencias, p.creado_en,
                c.nombre AS categoria, pr.nombre AS proveedor
         FROM productos p
         INNER JOIN categorias c ON c.id = p.categoria_id
         INNER JOIN proveedores pr ON pr.id = p.proveedor_id' . $filtro . '
         ORDER BY p.creado_en DESC, p.id DESC
         LIMIT 5',
        $parametros
    );

    $etiquetasCategorias = [];
    $valoresCategorias = [];
    foreach ($categorias as $fila) {
        $etiquetasCategorias[] = $fila['nombre'];
        $valoresCategorias[] = (int) $fila['total'];
    }

    $etiquetasEstados = [];
    $valoresEstados = [];
    foreach ($estados as $fila) {
        $etiquetasEstados[] = t('estado.' . $fila['estado']);
        $valoresEstados[] = (int) $fila['total'];
    }

    return [
        'kpis' => [
            'productos' => (int) ($kpis['productos'] ?? 0),
            'valor' => (float) ($kpis['valor'] ?? 0),
            'bajo' => (int) ($kpis['bajo'] ?? 0),
        ],
        'categorias' => [
            'etiquetas' => $etiquetasCategorias,
            'valores' => $valoresCategorias,
        ],
        'estados' => [
            'etiquetas' => $etiquetasEstados,
            'valores' => $valoresEstados,
        ],
        'recientes' => array_map(function ($fila) {
            return [
                'id' => (int) $fila['id'],
                'nombre' => $fila['nombre'],
                'imagen' => imagenProducto($fila['imagen']),
                'precio' => moneda($fila['precio']),
                'existencias' => (int) $fila['existencias'],
                'categoria' => $fila['categoria'],
                'proveedor' => $fila['proveedor'],
                'fecha' => fechaCorta($fila['creado_en']),
            ];
        }, $recientes),
        'filtro' => [
            'categoria' => $categoriaId,
            'proveedor' => $proveedorId,
        ],
    ];
}
