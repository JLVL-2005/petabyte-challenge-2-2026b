<?php
/**
 * Lista principal del catalogo de productos.
 * Combino la busqueda por texto, el filtro por categoria y proveedor, el
 * estado, la disponibilidad, el orden y la paginacion de diez, veinticinco
 * o cincuenta registros. La exportacion respeta los mismos filtros.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/productos.php';
requerirSesion();

$filtros = filtrosProductos($_GET);
$total = contarProductos($filtros);
$totalPaginas = max(1, (int) ceil($total / $filtros['por_pagina']));
if ($filtros['pagina'] > $totalPaginas) {
    $filtros['pagina'] = $totalPaginas;
}
$productos = $total > 0 ? listarProductos($filtros) : [];

$categorias = todos('SELECT id, nombre FROM categorias ORDER BY nombre ASC');
$proveedores = todos('SELECT id, nombre FROM proveedores ORDER BY nombre ASC');

$desde = $total === 0 ? 0 : (($filtros['pagina'] - 1) * $filtros['por_pagina']) + 1;
$hasta = min($total, $filtros['pagina'] * $filtros['por_pagina']);

function enlaceLista($filtros, $pagina)
{
    $parametros = $filtros;
    $parametros['pagina'] = $pagina;
    return url('productos/?' . http_build_query($parametros));
}

function enlaceExportar($filtros)
{
    $parametros = $filtros;
    unset($parametros['pagina']);
    return url('productos/exportar.php?' . http_build_query($parametros));
}

$titulo_pagina = t('productos.titulo');
$pagina_activa = 'productos';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('index.php')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('comun.volver_panel')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e(t('nav.gestion')) ?></p>
        <h1><?= e(t('productos.titulo')) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('productos.subtitulo')) ?></p>
    </div>
    <div class="acciones-pagina">
        <a class="boton boton-secundario" href="<?= e(enlaceExportar($filtros)) ?>">
            <?= icono('descargar') ?>
            <span><?= e(t('comun.exportar')) ?></span>
        </a>
        <a class="boton boton-primario" href="<?= e(url('productos/form.php')) ?>">
            <?= icono('mas') ?>
            <span><?= e(t('productos.nuevo')) ?></span>
        </a>
    </div>
</div>

<form method="get" action="<?= e(url('productos/')) ?>" class="toolbar" data-validar>
    <div class="campo campo-busqueda">
        <label for="busqueda"><?= e(t('comun.buscar')) ?></label>
        <input type="text" name="q" id="busqueda" value="<?= e($filtros['q']) ?>"
               placeholder="<?= e(t('productos.buscar')) ?>" maxlength="80">
    </div>

    <div class="campo">
        <label for="filtroCategoria"><?= e(t('productos.categoria')) ?></label>
        <select name="categoria" id="filtroCategoria">
            <option value="0"><?= e(t('panel.todas_categorias')) ?></option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= (int) $categoria['id'] ?>"<?= $filtros['categoria'] === (int) $categoria['id'] ? ' selected' : '' ?>>
                    <?= e($categoria['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="filtroProveedor"><?= e(t('productos.proveedor')) ?></label>
        <select name="proveedor" id="filtroProveedor">
            <option value="0"><?= e(t('panel.todos_proveedores')) ?></option>
            <?php foreach ($proveedores as $proveedor): ?>
                <option value="<?= (int) $proveedor['id'] ?>"<?= $filtros['proveedor'] === (int) $proveedor['id'] ? ' selected' : '' ?>>
                    <?= e($proveedor['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="filtroEstado"><?= e(t('productos.estado')) ?></label>
        <select name="estado" id="filtroEstado">
            <option value=""><?= e(t('comun.todos')) ?></option>
            <?php foreach (['Nuevo', 'Reacondicionado', 'Usado'] as $estado): ?>
                <option value="<?= e($estado) ?>"<?= $filtros['estado'] === $estado ? ' selected' : '' ?>>
                    <?= e(t('estado.' . $estado)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="filtroStock"><?= e(t('productos.stock')) ?></label>
        <select name="stock" id="filtroStock">
            <option value=""><?= e(t('productos.stock_todos')) ?></option>
            <option value="disponible"<?= $filtros['stock'] === 'disponible' ? ' selected' : '' ?>><?= e(t('productos.stock_disponible')) ?></option>
            <option value="bajo"<?= $filtros['stock'] === 'bajo' ? ' selected' : '' ?>><?= e(t('productos.stock_bajo')) ?></option>
            <option value="agotado"<?= $filtros['stock'] === 'agotado' ? ' selected' : '' ?>><?= e(t('productos.stock_agotado')) ?></option>
        </select>
    </div>

    <div class="campo">
        <label for="filtroOrden"><?= e(t('productos.orden')) ?></label>
        <select name="orden" id="filtroOrden">
            <?php
            $opcionesOrden = [
                'reciente' => 'productos.orden_reciente',
                'nombre_asc' => 'productos.orden_nombre_asc',
                'nombre_desc' => 'productos.orden_nombre_desc',
                'precio_asc' => 'productos.orden_precio_asc',
                'precio_desc' => 'productos.orden_precio_desc',
                'stock_asc' => 'productos.orden_stock_asc',
                'stock_desc' => 'productos.orden_stock_desc',
            ];
            ?>
            <?php foreach ($opcionesOrden as $clave => $etiqueta): ?>
                <option value="<?= e($clave) ?>"<?= $filtros['orden'] === $clave ? ' selected' : '' ?>><?= e(t($etiqueta)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="porPagina"><?= e(t('comun.por_pagina')) ?></label>
        <select name="por_pagina" id="porPagina">
            <?php foreach ([10, 25, 50] as $cantidad): ?>
                <option value="<?= $cantidad ?>"<?= $filtros['por_pagina'] === $cantidad ? ' selected' : '' ?>><?= $cantidad ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="toolbar-acciones">
        <button type="submit" class="boton boton-primario">
            <?= icono('filtro') ?>
            <span><?= e(t('comun.filtrar')) ?></span>
        </button>
        <a class="enlace-suave" href="<?= e(url('productos/')) ?>"><?= e(t('comun.limpiar')) ?></a>
    </div>
</form>

<div class="barra-resultados">
    <span>
        <?php if ($total === 0): ?>
            <?= e(t('productos.sin_resultados')) ?>
        <?php elseif ($total === 1): ?>
            <strong><?= e(t('productos.contador_uno')) ?></strong>
        <?php else: ?>
            <strong><?= e(t('productos.contador', ['total' => numero($total)])) ?></strong>
        <?php endif; ?>
    </span>
    <?php if ($total > 0): ?>
        <span><?= e(t('paginacion.mostrando', ['desde' => $desde, 'hasta' => $hasta, 'total' => numero($total)])) ?></span>
    <?php endif; ?>
</div>

<?php if ($total === 0): ?>
    <section class="vacio">
        <?= icono('buscar') ?>
        <h2><?= e(t('productos.sin_resultados')) ?></h2>
        <p><?= e(t('productos.sin_resultados_texto')) ?></p>
        <a class="boton boton-secundario" href="<?= e(url('productos/')) ?>"><?= e(t('comun.limpiar')) ?></a>
    </section>
<?php else: ?>
    <div class="tabla-principal">
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('comun.nombre')) ?></th>
                        <th scope="col"><?= e(t('comun.categoria')) ?></th>
                        <th scope="col"><?= e(t('comun.proveedor')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('comun.precio')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('comun.existencias')) ?></th>
                        <th scope="col"><?= e(t('comun.estado')) ?></th>
                        <th scope="col" class="columna-acciones"><?= e(t('comun.acciones')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td>
                                <a class="celda-producto" href="<?= e(url('productos/ver.php?id=' . (int) $producto['id'])) ?>">
                                    <img src="<?= e(imagenProducto($producto['imagen'])) ?>" alt="" loading="lazy">
                                    <span class="celda-texto">
                                        <span class="celda-nombre"><?= e($producto['nombre']) ?></span>
                                        <small class="celda-fecha"><?= e($producto['sku']) ?></small>
                                    </span>
                                </a>
                            </td>
                            <td><?= e($producto['categoria']) ?></td>
                            <td><?= e($producto['proveedor']) ?></td>
                            <td class="columna-numero"><?= e(moneda($producto['precio'])) ?></td>
                            <td class="columna-numero">
                                <?= (int) $producto['existencias'] ?>
                                <?php if ((int) $producto['existencias'] === 0): ?>
                                    <span class="etiqueta-estado estado-usado"><?= e(t('productos.agotado')) ?></span>
                                <?php elseif ((int) $producto['existencias'] <= 5): ?>
                                    <span class="etiqueta-estado estado-reacondicionado"><?= e(t('productos.bajo')) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><span class="etiqueta-estado <?= e(estadoClase($producto['estado'])) ?>"><?= e(t('estado.' . $producto['estado'])) ?></span></td>
                            <td>
                                <div class="acciones-tabla">
                                    <a class="accion-icono" href="<?= e(url('productos/ver.php?id=' . (int) $producto['id'])) ?>"
                                       title="<?= e(t('comun.ver')) ?>" aria-label="<?= e(t('comun.ver')) ?>">
                                        <?= icono('ver') ?>
                                    </a>
                                    <a class="accion-icono" href="<?= e(url('productos/form.php?id=' . (int) $producto['id'])) ?>"
                                       title="<?= e(t('comun.editar')) ?>" aria-label="<?= e(t('comun.editar')) ?>">
                                        <?= icono('editar') ?>
                                    </a>
                                    <?php if (puedeEliminar()): ?>
                                        <button type="button" class="accion-icono peligro" data-eliminar="<?= e(url('productos/eliminar.php')) ?>"
                                                data-nombre="<?= e($producto['nombre']) ?>"
                                                data-mensaje="<?= e(t('productos.eliminar_texto')) ?>"
                                                title="<?= e(t('comun.eliminar')) ?>" aria-label="<?= e(t('comun.eliminar')) ?>">
                                            <?= icono('eliminar') ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="paginacion">
            <span><?= e(t('paginacion.pagina_de', ['pagina' => $filtros['pagina'], 'total' => $totalPaginas])) ?></span>
            <div class="paginacion-enlaces">
                <a class="pagina-enlace<?= $filtros['pagina'] <= 1 ? ' deshabilitado' : '' ?>"
                   href="<?= e(enlaceLista($filtros, max(1, $filtros['pagina'] - 1))) ?>"
                   aria-label="<?= e(t('comun.anterior')) ?>"><?= icono('izquierda') ?></a>

                <?php
                $inicio = max(1, $filtros['pagina'] - 2);
                $fin = min($totalPaginas, $inicio + 4);
                $inicio = max(1, $fin - 4);
                ?>
                <?php for ($pagina = $inicio; $pagina <= $fin; $pagina++): ?>
                    <a class="pagina-enlace<?= $pagina === $filtros['pagina'] ? ' activo' : '' ?>"
                       href="<?= e(enlaceLista($filtros, $pagina)) ?>"><?= $pagina ?></a>
                <?php endfor; ?>

                <a class="pagina-enlace<?= $filtros['pagina'] >= $totalPaginas ? ' deshabilitado' : '' ?>"
                   href="<?= e(enlaceLista($filtros, min($totalPaginas, $filtros['pagina'] + 1))) ?>"
                   aria-label="<?= e(t('comun.siguiente')) ?>"><?= icono('derecha') ?></a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
