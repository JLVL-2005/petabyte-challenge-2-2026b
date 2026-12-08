<?php
/**
 * Lista de proveedores.
 * Busco por nombre, contacto o ciudad, filtro por tiempo de entrega y muestro
 * cuantos productos surte cada proveedor.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/proveedores.php';
requerirSesion();

$filtros = filtrosProveedores($_GET);
$total = contarProveedores($filtros);
$totalPaginas = max(1, (int) ceil($total / $filtros['por_pagina']));
if ($filtros['pagina'] > $totalPaginas) {
    $filtros['pagina'] = $totalPaginas;
}
$proveedores = $total > 0 ? listarProveedores($filtros) : [];

$desde = $total === 0 ? 0 : (($filtros['pagina'] - 1) * $filtros['por_pagina']) + 1;
$hasta = min($total, $filtros['pagina'] * $filtros['por_pagina']);

function enlaceProveedores($filtros, $pagina)
{
    $parametros = $filtros;
    $parametros['pagina'] = $pagina;
    return url('proveedores/?' . http_build_query($parametros));
}

$titulo_pagina = t('proveedores.titulo');
$pagina_activa = 'proveedores';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('index.php')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('comun.volver_panel')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e(t('nav.gestion')) ?></p>
        <h1><?= e(t('proveedores.titulo')) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('proveedores.subtitulo')) ?></p>
    </div>
    <div class="acciones-pagina">
        <a class="boton boton-primario" href="<?= e(url('proveedores/form.php')) ?>">
            <?= icono('mas') ?>
            <span><?= e(t('proveedores.nuevo')) ?></span>
        </a>
    </div>
</div>

<form method="get" action="<?= e(url('proveedores/')) ?>" class="toolbar">
    <div class="campo campo-busqueda">
        <label for="busqueda"><?= e(t('comun.buscar')) ?></label>
        <input type="text" name="q" id="busqueda" value="<?= e($filtros['q']) ?>"
               placeholder="<?= e(t('proveedores.buscar')) ?>" maxlength="80">
    </div>

    <div class="campo">
        <label for="filtroEntrega"><?= e(t('proveedores.filtro_entrega')) ?></label>
        <select name="entrega" id="filtroEntrega">
            <option value=""><?= e(t('proveedores.entrega_todos')) ?></option>
            <option value="rapida"<?= $filtros['entrega'] === 'rapida' ? ' selected' : '' ?>><?= e(t('proveedores.entrega_rapida')) ?></option>
            <option value="media"<?= $filtros['entrega'] === 'media' ? ' selected' : '' ?>><?= e(t('proveedores.entrega_media')) ?></option>
            <option value="lenta"<?= $filtros['entrega'] === 'lenta' ? ' selected' : '' ?>><?= e(t('proveedores.entrega_larga')) ?></option>
        </select>
    </div>

    <div class="campo">
        <label for="filtroOrden"><?= e(t('proveedores.orden')) ?></label>
        <select name="orden" id="filtroOrden">
            <option value="nombre_asc"<?= $filtros['orden'] === 'nombre_asc' ? ' selected' : '' ?>><?= e(t('proveedores.orden_nombre_asc')) ?></option>
            <option value="nombre_desc"<?= $filtros['orden'] === 'nombre_desc' ? ' selected' : '' ?>><?= e(t('proveedores.orden_nombre_desc')) ?></option>
            <option value="calificacion"<?= $filtros['orden'] === 'calificacion' ? ' selected' : '' ?>><?= e(t('proveedores.orden_calificacion')) ?></option>
            <option value="entrega"<?= $filtros['orden'] === 'entrega' ? ' selected' : '' ?>><?= e(t('proveedores.orden_entrega')) ?></option>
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
        <a class="enlace-suave" href="<?= e(url('proveedores/')) ?>"><?= e(t('comun.limpiar')) ?></a>
    </div>
</form>

<div class="barra-resultados">
    <span><strong><?= e(t('proveedores.contador', ['total' => numero($total)])) ?></strong></span>
    <?php if ($total > 0): ?>
        <span><?= e(t('paginacion.mostrando', ['desde' => $desde, 'hasta' => $hasta, 'total' => numero($total)])) ?></span>
    <?php endif; ?>
</div>

<?php if ($total === 0): ?>
    <section class="vacio">
        <?= icono('camion') ?>
        <h2><?= e(t('proveedores.sin_resultados')) ?></h2>
        <p><?= e(t('comun.limpiar')) ?></p>
        <a class="boton boton-secundario" href="<?= e(url('proveedores/')) ?>"><?= e(t('comun.limpiar')) ?></a>
    </section>
<?php else: ?>
    <div class="tabla-principal">
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('comun.nombre')) ?></th>
                        <th scope="col"><?= e(t('proveedores.contacto')) ?></th>
                        <th scope="col"><?= e(t('comun.ciudad')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('proveedores.entrega')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('proveedores.calificacion')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('proveedores.productos')) ?></th>
                        <th scope="col" class="columna-acciones"><?= e(t('comun.acciones')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proveedores as $proveedor): ?>
                        <tr>
                            <td>
                                <strong><?= e($proveedor['nombre']) ?></strong>
                                <small class="celda-fecha"><?= e($proveedor['correo']) ?></small>
                            </td>
                            <td><?= e($proveedor['contacto']) ?></td>
                            <td><?= e($proveedor['ciudad'] . ', ' . $proveedor['pais']) ?></td>
                            <td class="columna-numero"><?= (int) $proveedor['tiempo_entrega_dias'] ?> <?= e(t('productos.dias')) ?></td>
                            <td class="columna-numero"><?= e(number_format((float) $proveedor['calificacion'], 1)) ?> / 5</td>
                            <td class="columna-numero">
                                <?php if ((int) $proveedor['total_productos'] > 0): ?>
                                    <a class="enlace-suave" href="<?= e(url('productos/?proveedor=' . (int) $proveedor['id'])) ?>">
                                        <?= e(t('proveedores.con_productos', ['total' => (int) $proveedor['total_productos']])) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="texto-suave"><?= e(t('proveedores.sin_productos')) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="acciones-tabla">
                                    <a class="accion-icono" href="<?= e(url('productos/?proveedor=' . (int) $proveedor['id'])) ?>"
                                       title="<?= e(t('comun.ver')) ?>" aria-label="<?= e(t('comun.ver')) ?>">
                                        <?= icono('ver') ?>
                                    </a>
                                    <a class="accion-icono" href="<?= e(url('proveedores/form.php?id=' . (int) $proveedor['id'])) ?>"
                                       title="<?= e(t('comun.editar')) ?>" aria-label="<?= e(t('comun.editar')) ?>">
                                        <?= icono('editar') ?>
                                    </a>
                                    <?php if (puedeEliminar()): ?>
                                        <button type="button" class="accion-icono peligro" data-eliminar="<?= e(url('proveedores/eliminar.php')) ?>"
                                                data-nombre="<?= e($proveedor['nombre']) ?>"
                                                data-mensaje="<?= e(t('proveedores.eliminar_texto')) ?>"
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
                   href="<?= e(enlaceProveedores($filtros, max(1, $filtros['pagina'] - 1))) ?>"><?= icono('izquierda') ?></a>

                <?php
                $inicio = max(1, $filtros['pagina'] - 2);
                $fin = min($totalPaginas, $inicio + 4);
                $inicio = max(1, $fin - 4);
                ?>
                <?php for ($pagina = $inicio; $pagina <= $fin; $pagina++): ?>
                    <a class="pagina-enlace<?= $pagina === $filtros['pagina'] ? ' activo' : '' ?>"
                       href="<?= e(enlaceProveedores($filtros, $pagina)) ?>"><?= $pagina ?></a>
                <?php endfor; ?>

                <a class="pagina-enlace<?= $filtros['pagina'] >= $totalPaginas ? ' deshabilitado' : '' ?>"
                   href="<?= e(enlaceProveedores($filtros, min($totalPaginas, $filtros['pagina'] + 1))) ?>"><?= icono('derecha') ?></a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
