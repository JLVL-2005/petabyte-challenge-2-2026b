<?php
/**
 * Exportacion del catalogo a CSV.
 * Respeto la busqueda, los filtros y el orden que el usuario tiene en la
 * lista, pero sin paginar, para entregar todos los registros encontrados.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/productos.php';
requerirSesion();

$filtros = filtrosProductos($_GET);
$productos = listarProductos($filtros, false);

$archivo = 'petabyte-productos-' . date('Ymd-His') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $archivo . '"');
header('Pragma: no-cache');
header('Expires: 0');

$salida = fopen('php://output', 'w');
fwrite($salida, "\xEF\xBB\xBF");

$encabezados = [
    'SKU',
    t('comun.nombre'),
    t('comun.categoria'),
    t('comun.proveedor'),
    t('comun.marca'),
    t('comun.modelo'),
    t('comun.precio'),
    t('comun.existencias'),
    t('comun.estado'),
    t('comun.garantia'),
    t('comun.fecha_alta'),
];
fputcsv($salida, $encabezados, ';');

foreach ($productos as $producto) {
    fputcsv($salida, [
        $producto['sku'],
        $producto['nombre'],
        $producto['categoria'],
        $producto['proveedor'],
        $producto['marca'],
        $producto['modelo'],
        number_format((float) $producto['precio'], 2, '.', ''),
        (int) $producto['existencias'],
        t('estado.' . $producto['estado']),
        (int) $producto['garantia_meses'],
        fechaCorta($producto['creado_en']),
    ], ';');
}

fclose($salida);
exit;
