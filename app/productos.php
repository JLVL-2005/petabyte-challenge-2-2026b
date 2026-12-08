<?php
/**
 * Consultas y validaciones del catalogo de productos.
 * Concentro aqui los filtros para que la lista, el contador y la exportacion
 * trabajen exactamente con los mismos criterios.
 */

function filtrosProductos($entrada)
{
    $filtros = [
        'q' => textoLimpio(isset($entrada['q']) ? $entrada['q'] : '', 80),
        'categoria' => max(0, (int) (isset($entrada['categoria']) ? $entrada['categoria'] : 0)),
        'proveedor' => max(0, (int) (isset($entrada['proveedor']) ? $entrada['proveedor'] : 0)),
        'estado' => isset($entrada['estado']) ? (string) $entrada['estado'] : '',
        'stock' => isset($entrada['stock']) ? (string) $entrada['stock'] : '',
        'orden' => isset($entrada['orden']) ? (string) $entrada['orden'] : 'reciente',
        'por_pagina' => (int) (isset($entrada['por_pagina']) ? $entrada['por_pagina'] : config('app.registros_por_pagina', 10)),
        'pagina' => max(1, (int) (isset($entrada['pagina']) ? $entrada['pagina'] : 1)),
    ];

    if (!opcionValida($filtros['estado'], ['Nuevo', 'Reacondicionado', 'Usado'])) {
        $filtros['estado'] = '';
    }
    if (!opcionValida($filtros['stock'], ['disponible', 'bajo', 'agotado'])) {
        $filtros['stock'] = '';
    }
    if (!opcionValida($filtros['por_pagina'], [10, 25, 50])) {
        $filtros['por_pagina'] = 10;
    }

    $ordenes = [
        'reciente' => 'p.creado_en DESC, p.id DESC',
        'nombre_asc' => 'p.nombre ASC',
        'nombre_desc' => 'p.nombre DESC',
        'precio_asc' => 'p.precio ASC',
        'precio_desc' => 'p.precio DESC',
        'stock_asc' => 'p.existencias ASC',
        'stock_desc' => 'p.existencias DESC',
    ];
    if (!array_key_exists($filtros['orden'], $ordenes)) {
        $filtros['orden'] = 'reciente';
    }

    return $filtros;
}

function condicionesProductos($filtros)
{
    $condiciones = [];
    $parametros = [];

    if ($filtros['q'] !== '') {
        $busqueda = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);
        $condiciones[] = '(p.nombre LIKE :busqueda_nombre OR p.marca LIKE :busqueda_marca OR p.modelo LIKE :busqueda_modelo OR p.sku LIKE :busqueda_sku)';
        $parametros['busqueda_nombre'] = '%' . $busqueda . '%';
        $parametros['busqueda_marca'] = '%' . $busqueda . '%';
        $parametros['busqueda_modelo'] = '%' . $busqueda . '%';
        $parametros['busqueda_sku'] = '%' . $busqueda . '%';
    }
    if ($filtros['categoria'] > 0) {
        $condiciones[] = 'p.categoria_id = :categoria';
        $parametros['categoria'] = $filtros['categoria'];
    }
    if ($filtros['proveedor'] > 0) {
        $condiciones[] = 'p.proveedor_id = :proveedor';
        $parametros['proveedor'] = $filtros['proveedor'];
    }
    if ($filtros['estado'] !== '') {
        $condiciones[] = 'p.estado = :estado';
        $parametros['estado'] = $filtros['estado'];
    }
    if ($filtros['stock'] === 'disponible') {
        $condiciones[] = 'p.existencias > 5';
    } elseif ($filtros['stock'] === 'bajo') {
        $condiciones[] = 'p.existencias BETWEEN 1 AND 5';
    } elseif ($filtros['stock'] === 'agotado') {
        $condiciones[] = 'p.existencias = 0';
    }

    $sql = empty($condiciones) ? '' : ' WHERE ' . implode(' AND ', $condiciones);
    return [$sql, $parametros];
}

function contarProductos($filtros)
{
    list($where, $parametros) = condicionesProductos($filtros);
    return (int) valor(
        'SELECT COUNT(*)
         FROM productos p
         INNER JOIN categorias c ON c.id = p.categoria_id
         INNER JOIN proveedores pr ON pr.id = p.proveedor_id' . $where,
        $parametros
    );
}

function listarProductos($filtros, $conLimite = true)
{
    list($where, $parametros) = condicionesProductos($filtros);

    $ordenes = [
        'reciente' => 'p.creado_en DESC, p.id DESC',
        'nombre_asc' => 'p.nombre ASC',
        'nombre_desc' => 'p.nombre DESC',
        'precio_asc' => 'p.precio ASC',
        'precio_desc' => 'p.precio DESC',
        'stock_asc' => 'p.existencias ASC',
        'stock_desc' => 'p.existencias DESC',
    ];
    $orden = isset($ordenes[$filtros['orden']]) ? $ordenes[$filtros['orden']] : $ordenes['reciente'];

    $sql = 'SELECT p.*, c.nombre AS categoria, pr.nombre AS proveedor
            FROM productos p
            INNER JOIN categorias c ON c.id = p.categoria_id
            INNER JOIN proveedores pr ON pr.id = p.proveedor_id' . $where . '
            ORDER BY ' . $orden;

    if ($conLimite) {
        $pagina = max(1, (int) $filtros['pagina']);
        $porPagina = (int) $filtros['por_pagina'];
        $offset = ($pagina - 1) * $porPagina;
        $sql .= ' LIMIT ' . $porPagina . ' OFFSET ' . $offset;
    }

    return todos($sql, $parametros);
}

function productoPorId($id)
{
    return uno(
        'SELECT p.*, c.nombre AS categoria, c.departamento, pr.nombre AS proveedor,
                pr.contacto, pr.correo AS proveedor_correo, pr.telefono AS proveedor_telefono,
                pr.tiempo_entrega_dias, pr.calificacion AS proveedor_calificacion
         FROM productos p
         INNER JOIN categorias c ON c.id = p.categoria_id
         INNER JOIN proveedores pr ON pr.id = p.proveedor_id
         WHERE p.id = :id LIMIT 1',
        ['id' => (int) $id]
    );
}

function validarProducto($datos, $id = 0)
{
    $errores = [];

    if (!longitudEntre($datos['nombre'], 3, 140)) {
        $errores['nombre'] = t('validacion.nombre_corto');
    }
    if (!longitudEntre($datos['descripcion'], 10, 400)) {
        $errores['descripcion'] = t('validacion.descripcion_corta');
    }
    if (!longitudEntre($datos['marca'], 2, 60)) {
        $errores['marca'] = t('validacion.requerido');
    }
    if (!longitudEntre($datos['modelo'], 1, 80)) {
        $errores['modelo'] = t('validacion.requerido');
    }
    if (!preg_match('/^[A-Za-z0-9-]{3,30}$/', $datos['sku'])) {
        $errores['sku'] = t('validacion.sku_formato');
    } else {
        $repetido = uno(
            'SELECT id FROM productos WHERE sku = :sku AND id <> :id LIMIT 1',
            ['sku' => $datos['sku'], 'id' => (int) $id]
        );
        if ($repetido) {
            $errores['sku'] = t('validacion.sku_repetido');
        }
    }
    if (!decimalPositivo($datos['precio']) || (float) $datos['precio'] > 9999999.99) {
        $errores['precio'] = t('validacion.precio');
    }
    if (!enteroCeroArriba($datos['existencias']) || (int) $datos['existencias'] > 32767) {
        $errores['existencias'] = t('validacion.existencias');
    }
    if (!enteroCeroArriba($datos['garantia_meses']) || (int) $datos['garantia_meses'] > 60) {
        $errores['garantia_meses'] = t('validacion.garantia');
    }
    if (!opcionValida($datos['estado'], ['Nuevo', 'Reacondicionado', 'Usado'])) {
        $errores['estado'] = t('validacion.opcion');
    }
    if (!enteroPositivo($datos['categoria_id']) || !valor('SELECT COUNT(*) FROM categorias WHERE id = :id', ['id' => (int) $datos['categoria_id']])) {
        $errores['categoria_id'] = t('validacion.opcion');
    }
    if (!enteroPositivo($datos['proveedor_id']) || !valor('SELECT COUNT(*) FROM proveedores WHERE id = :id', ['id' => (int) $datos['proveedor_id']])) {
        $errores['proveedor_id'] = t('validacion.opcion');
    }

    $imagen = trim((string) $datos['imagen']);
    if ($imagen !== '') {
        $esUrl = preg_match('#^https?://#i', $imagen);
        $esRuta = preg_match('#^assets/img/productos/[A-Za-z0-9._/-]+$#', $imagen);
        if ((!$esUrl && !$esRuta) || strpos($imagen, '..') !== false || mb_strlen($imagen, 'UTF-8') > 220) {
            $errores['imagen'] = t('productos.imagen_error');
        }
    }

    return $errores;
}
