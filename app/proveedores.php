<?php
/**
 * Consultas y validaciones de proveedores.
 * Reviso correo, sitio web, tiempo de entrega y calificacion antes de guardar.
 * El LEFT JOIN permite ver cuales proveedores aun no surten productos.
 */

function filtrosProveedores($entrada)
{
    $filtros = [
        'q' => textoLimpio(isset($entrada['q']) ? $entrada['q'] : '', 80),
        'entrega' => isset($entrada['entrega']) ? (string) $entrada['entrega'] : '',
        'orden' => isset($entrada['orden']) ? (string) $entrada['orden'] : 'nombre_asc',
        'por_pagina' => (int) (isset($entrada['por_pagina']) ? $entrada['por_pagina'] : 25),
        'pagina' => max(1, (int) (isset($entrada['pagina']) ? $entrada['pagina'] : 1)),
    ];

    if (!opcionValida($filtros['entrega'], ['rapida', 'media', 'lenta'])) {
        $filtros['entrega'] = '';
    }
    if (!opcionValida($filtros['por_pagina'], [10, 25, 50])) {
        $filtros['por_pagina'] = 25;
    }
    if (!opcionValida($filtros['orden'], ['nombre_asc', 'nombre_desc', 'calificacion', 'entrega'])) {
        $filtros['orden'] = 'nombre_asc';
    }

    return $filtros;
}

function condicionesProveedores($filtros)
{
    $condiciones = [];
    $parametros = [];

    if ($filtros['q'] !== '') {
        $busqueda = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);
        $condiciones[] = '(pr.nombre LIKE :busqueda_nombre OR pr.contacto LIKE :busqueda_contacto OR pr.ciudad LIKE :busqueda_ciudad)';
        $parametros['busqueda_nombre'] = '%' . $busqueda . '%';
        $parametros['busqueda_contacto'] = '%' . $busqueda . '%';
        $parametros['busqueda_ciudad'] = '%' . $busqueda . '%';
    }
    if ($filtros['entrega'] === 'rapida') {
        $condiciones[] = 'pr.tiempo_entrega_dias <= 7';
    } elseif ($filtros['entrega'] === 'media') {
        $condiciones[] = 'pr.tiempo_entrega_dias BETWEEN 8 AND 15';
    } elseif ($filtros['entrega'] === 'lenta') {
        $condiciones[] = 'pr.tiempo_entrega_dias > 15';
    }

    $sql = empty($condiciones) ? '' : ' WHERE ' . implode(' AND ', $condiciones);
    return [$sql, $parametros];
}

function contarProveedores($filtros)
{
    list($where, $parametros) = condicionesProveedores($filtros);
    return (int) valor('SELECT COUNT(*) FROM proveedores pr' . $where, $parametros);
}

function listarProveedores($filtros, $conLimite = true)
{
    list($where, $parametros) = condicionesProveedores($filtros);

    $ordenes = [
        'nombre_asc' => 'pr.nombre ASC',
        'nombre_desc' => 'pr.nombre DESC',
        'calificacion' => 'pr.calificacion DESC, pr.nombre ASC',
        'entrega' => 'pr.tiempo_entrega_dias ASC, pr.nombre ASC',
    ];
    $orden = isset($ordenes[$filtros['orden']]) ? $ordenes[$filtros['orden']] : $ordenes['nombre_asc'];

    $sql = 'SELECT pr.*, COUNT(p.id) AS total_productos
            FROM proveedores pr
            LEFT JOIN productos p ON p.proveedor_id = pr.id' . $where . '
            GROUP BY pr.id, pr.nombre, pr.contacto, pr.correo, pr.telefono, pr.pais, pr.ciudad,
                     pr.sitio_web, pr.tiempo_entrega_dias, pr.calificacion, pr.activo, pr.registrado_en
            ORDER BY ' . $orden;

    if ($conLimite) {
        $pagina = max(1, (int) $filtros['pagina']);
        $porPagina = (int) $filtros['por_pagina'];
        $offset = ($pagina - 1) * $porPagina;
        $sql .= ' LIMIT ' . $porPagina . ' OFFSET ' . $offset;
    }

    return todos($sql, $parametros);
}

function proveedorPorId($id)
{
    return uno(
        'SELECT pr.*, COUNT(p.id) AS total_productos
         FROM proveedores pr
         LEFT JOIN productos p ON p.proveedor_id = pr.id
         WHERE pr.id = :id
         GROUP BY pr.id, pr.nombre, pr.contacto, pr.correo, pr.telefono, pr.pais, pr.ciudad,
                  pr.sitio_web, pr.tiempo_entrega_dias, pr.calificacion, pr.activo, pr.registrado_en
         LIMIT 1',
        ['id' => (int) $id]
    );
}

function validarProveedor($datos, $id = 0)
{
    $errores = [];

    if (!longitudEntre($datos['nombre'], 3, 120)) {
        $errores['nombre'] = t('validacion.nombre_corto');
    } else {
        $repetido = uno(
            'SELECT id FROM proveedores WHERE nombre = :nombre AND id <> :id LIMIT 1',
            ['nombre' => $datos['nombre'], 'id' => (int) $id]
        );
        if ($repetido) {
            $errores['nombre'] = t('proveedores.nombre_repetido');
        }
    }

    if (!longitudEntre($datos['contacto'], 3, 100)) {
        $errores['contacto'] = t('validacion.requerido');
    }

    if (!correoValido($datos['correo'])) {
        $errores['correo'] = t('validacion.correo');
    } else {
        $repetido = uno(
            'SELECT id FROM proveedores WHERE correo = :correo AND id <> :id LIMIT 1',
            ['correo' => $datos['correo'], 'id' => (int) $id]
        );
        if ($repetido) {
            $errores['correo'] = t('proveedores.correo_repetido');
        }
    }

    if (!preg_match('/^[0-9+()\s-]{7,30}$/', $datos['telefono'])) {
        $errores['telefono'] = t('validacion.telefono');
    }

    if (!longitudEntre($datos['pais'], 2, 60)) {
        $errores['pais'] = t('validacion.requerido');
    }

    if (!longitudEntre($datos['ciudad'], 2, 80)) {
        $errores['ciudad'] = t('validacion.requerido');
    }

    if ($datos['sitio_web'] !== '' && !urlValida($datos['sitio_web'])) {
        $errores['sitio_web'] = t('validacion.url');
    }

    if (!enteroPositivo($datos['tiempo_entrega_dias']) || (int) $datos['tiempo_entrega_dias'] > 60) {
        $errores['tiempo_entrega_dias'] = t('validacion.entero');
    }

    if (!decimalRango($datos['calificacion'], 1, 5)) {
        $errores['calificacion'] = t('validacion.decimal');
    }

    return $errores;
}

function productosDeProveedor($id)
{
    return (int) valor('SELECT COUNT(*) FROM productos WHERE proveedor_id = :id', ['id' => (int) $id]);
}
