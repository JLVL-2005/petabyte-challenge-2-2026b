<?php
/**
 * Consultas y validaciones de las categorias.
 * Uso un LEFT JOIN para mostrar cuantas productos tiene cada categoria sin
 * perder las que todavia estan vacias.
 */

function filtrosCategorias($entrada)
{
    $filtros = [
        'q' => textoLimpio(isset($entrada['q']) ? $entrada['q'] : '', 80),
        'departamento' => isset($entrada['departamento']) ? (string) $entrada['departamento'] : '',
        'orden' => isset($entrada['orden']) ? (string) $entrada['orden'] : 'nombre_asc',
        'por_pagina' => (int) (isset($entrada['por_pagina']) ? $entrada['por_pagina'] : 25),
        'pagina' => max(1, (int) (isset($entrada['pagina']) ? $entrada['pagina'] : 1)),
    ];

    $departamentos = ['Computo', 'Movil', 'Audio', 'Accesorios', 'Almacenamiento', 'Hogar'];
    if (!opcionValida($filtros['departamento'], $departamentos)) {
        $filtros['departamento'] = '';
    }
    if (!opcionValida($filtros['por_pagina'], [10, 25, 50])) {
        $filtros['por_pagina'] = 25;
    }
    if (!opcionValida($filtros['orden'], ['nombre_asc', 'nombre_desc', 'productos'])) {
        $filtros['orden'] = 'nombre_asc';
    }

    return $filtros;
}

function condicionesCategorias($filtros)
{
    $condiciones = [];
    $parametros = [];

    if ($filtros['q'] !== '') {
        $busqueda = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);
        $condiciones[] = '(c.nombre LIKE :busqueda_nombre OR c.descripcion LIKE :busqueda_descripcion)';
        $parametros['busqueda_nombre'] = '%' . $busqueda . '%';
        $parametros['busqueda_descripcion'] = '%' . $busqueda . '%';
    }
    if ($filtros['departamento'] !== '') {
        $condiciones[] = 'c.departamento = :departamento';
        $parametros['departamento'] = $filtros['departamento'];
    }

    $sql = empty($condiciones) ? '' : ' WHERE ' . implode(' AND ', $condiciones);
    return [$sql, $parametros];
}

function contarCategorias($filtros)
{
    list($where, $parametros) = condicionesCategorias($filtros);
    return (int) valor('SELECT COUNT(*) FROM categorias c' . $where, $parametros);
}

function listarCategorias($filtros, $conLimite = true)
{
    list($where, $parametros) = condicionesCategorias($filtros);

    $ordenes = [
        'nombre_asc' => 'c.nombre ASC',
        'nombre_desc' => 'c.nombre DESC',
        'productos' => 'total_productos DESC, c.nombre ASC',
    ];
    $orden = isset($ordenes[$filtros['orden']]) ? $ordenes[$filtros['orden']] : $ordenes['nombre_asc'];

    $sql = 'SELECT c.*, COUNT(p.id) AS total_productos
            FROM categorias c
            LEFT JOIN productos p ON p.categoria_id = c.id' . $where . '
            GROUP BY c.id, c.nombre, c.descripcion, c.departamento, c.activo, c.creado_en
            ORDER BY ' . $orden;

    if ($conLimite) {
        $pagina = max(1, (int) $filtros['pagina']);
        $porPagina = (int) $filtros['por_pagina'];
        $offset = ($pagina - 1) * $porPagina;
        $sql .= ' LIMIT ' . $porPagina . ' OFFSET ' . $offset;
    }

    return todos($sql, $parametros);
}

function categoriaPorId($id)
{
    return uno('SELECT * FROM categorias WHERE id = :id LIMIT 1', ['id' => (int) $id]);
}

function validarCategoria($datos, $id = 0)
{
    $errores = [];

    if (!longitudEntre($datos['nombre'], 3, 80)) {
        $errores['nombre'] = t('validacion.nombre_corto');
    } else {
        $repetida = uno(
            'SELECT id FROM categorias WHERE nombre = :nombre AND id <> :id LIMIT 1',
            ['nombre' => $datos['nombre'], 'id' => (int) $id]
        );
        if ($repetida) {
            $errores['nombre'] = t('categorias.nombre_repetido');
        }
    }

    if (!longitudEntre($datos['descripcion'], 10, 220)) {
        $errores['descripcion'] = t('validacion.descripcion_corta');
    }

    if (!opcionValida($datos['departamento'], ['Computo', 'Movil', 'Audio', 'Accesorios', 'Almacenamiento', 'Hogar'])) {
        $errores['departamento'] = t('validacion.opcion');
    }

    return $errores;
}

function productosDeCategoria($id)
{
    return (int) valor('SELECT COUNT(*) FROM productos WHERE categoria_id = :id', ['id' => (int) $id]);
}
