<?php
/**
 * Lista de categorias.
 * Busco por nombre o descripcion, filtro por departamento y muestro cuantos
 * productos dependen de cada categoria.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/categorias.php';
requerirSesion();

$filtros = filtrosCategorias($_GET);
$total = contarCategorias($filtros);
$totalPaginas = max(1, (int) ceil($total / $filtros['por_pagina']));
if ($filtros['pagina'] > $totalPaginas) {
    $filtros['pagina'] = $totalPaginas;
}
$categorias = $total > 0 ? listarCategorias($filtros) : [];

$desde = $total === 0 ? 0 : (($filtros['pagina'] - 1) * $filtros['por_pagina']) + 1;
$hasta = min($total, $filtros['pagina'] * $filtros['por_pagina']);

function enlaceCategorias($filtros, $pagina)
{
    $parametros = $filtros;
    $parametros['pagina'] = $pagina;
    return url('categorias/?' . http_build_query($parametros));
}

$titulo_pagina = t('categorias.titulo');
$pagina_activa = 'categorias';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('index.php')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('comun.volver_panel')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e(t('nav.gestion')) ?></p>
        <h1><?= e(t('categorias.titulo')) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('categorias.subtitulo')) ?></p>
    </div>
    <div class="acciones-pagina">
        <a class="boton boton-primario" href="<?= e(url('categorias/form.php')) ?>">
            <?= icono('mas') ?>
            <span><?= e(t('categorias.nueva')) ?></span>
        </a>
    </div>
</div>

<form method="get" action="<?= e(url('categorias/')) ?>" class="toolbar">
    <div class="campo campo-busqueda">
        <label for="busqueda"><?= e(t('comun.buscar')) ?></label>
        <input type="text" name="q" id="busqueda" value="<?= e($filtros['q']) ?>"
               placeholder="<?= e(t('categorias.buscar')) ?>" maxlength="80">
    </div>

    <div class="campo">
        <label for="filtroDepartamento"><?= e(t('categorias.filtro_departamento')) ?></label>
        <select name="departamento" id="filtroDepartamento">
            <option value=""><?= e(t('comun.todos')) ?></option>
            <?php foreach (['Computo', 'Movil', 'Audio', 'Accesorios', 'Almacenamiento', 'Hogar'] as $departamento): ?>
                <option value="<?= e($departamento) ?>"<?= $filtros['departamento'] === $departamento ? ' selected' : '' ?>>
                    <?= e(t('departamento.' . $departamento)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="filtroOrden"><?= e(t('categorias.orden')) ?></label>
        <select name="orden" id="filtroOrden">
            <option value="nombre_asc"<?= $filtros['orden'] === 'nombre_asc' ? ' selected' : '' ?>><?= e(t('categorias.orden_nombre_asc')) ?></option>
            <option value="nombre_desc"<?= $filtros['orden'] === 'nombre_desc' ? ' selected' : '' ?>><?= e(t('categorias.orden_nombre_desc')) ?></option>
            <option value="productos"<?= $filtros['orden'] === 'productos' ? ' selected' : '' ?>><?= e(t('categorias.orden_productos')) ?></option>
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
        <a class="enlace-suave" href="<?= e(url('categorias/')) ?>"><?= e(t('comun.limpiar')) ?></a>
    </div>
</form>

<div class="barra-resultados">
    <span><strong><?= e(t('categorias.contador', ['total' => numero($total)])) ?></strong></span>
    <?php if ($total > 0): ?>
        <span><?= e(t('paginacion.mostrando', ['desde' => $desde, 'hasta' => $hasta, 'total' => numero($total)])) ?></span>
    <?php endif; ?>
</div>

<?php if ($total === 0): ?>
    <section class="vacio">
        <?= icono('etiqueta') ?>
        <h2><?= e(t('categorias.sin_resultados')) ?></h2>
        <p><?= e(t('categorias.crear_desde_vacio')) ?></p>
        <a class="boton boton-secundario" href="<?= e(url('categorias/')) ?>"><?= e(t('comun.limpiar')) ?></a>
    </section>
<?php else: ?>
    <div class="tabla-principal">
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('comun.nombre')) ?></th>
                        <th scope="col"><?= e(t('comun.departamento')) ?></th>
                        <th scope="col"><?= e(t('comun.descripcion')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('categorias.productos')) ?></th>
                        <th scope="col"><?= e(t('comun.estado')) ?></th>
                        <th scope="col" class="columna-acciones"><?= e(t('comun.acciones')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $categoria): ?>
                        <tr>
                            <td><strong><?= e($categoria['nombre']) ?></strong></td>
                            <td><?= e(t('departamento.' . $categoria['departamento'])) ?></td>
                            <td><?= e(recortar($categoria['descripcion'], 70)) ?></td>
                            <td class="columna-numero">
                                <?php if ((int) $categoria['total_productos'] > 0): ?>
                                    <a class="enlace-suave" href="<?= e(url('productos/?categoria=' . (int) $categoria['id'])) ?>">
                                        <?= e(t('categorias.con_productos', ['total' => (int) $categoria['total_productos']])) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="texto-suave"><?= e(t('categorias.sin_productos')) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ((int) $categoria['activo'] === 1): ?>
                                    <span class="etiqueta-estado estado-nuevo"><?= e(t('comun.activo')) ?></span>
                                <?php else: ?>
                                    <span class="etiqueta-estado estado-usado"><?= e(t('comun.inactivo')) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="acciones-tabla">
                                    <a class="accion-icono" href="<?= e(url('productos/?categoria=' . (int) $categoria['id'])) ?>"
                                       title="<?= e(t('comun.ver')) ?>" aria-label="<?= e(t('comun.ver')) ?>">
                                        <?= icono('ver') ?>
                                    </a>
                                    <a class="accion-icono" href="<?= e(url('categorias/form.php?id=' . (int) $categoria['id'])) ?>"
                                       title="<?= e(t('comun.editar')) ?>" aria-label="<?= e(t('comun.editar')) ?>">
                                        <?= icono('editar') ?>
                                    </a>
                                    <?php if (puedeEliminar()): ?>
                                        <button type="button" class="accion-icono peligro" data-eliminar="<?= e(url('categorias/eliminar.php')) ?>"
                                                data-nombre="<?= e($categoria['nombre']) ?>"
                                                data-mensaje="<?= e(t('categorias.eliminar_texto')) ?>"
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
                   href="<?= e(enlaceCategorias($filtros, max(1, $filtros['pagina'] - 1))) ?>"><?= icono('izquierda') ?></a>

                <?php
                $inicio = max(1, $filtros['pagina'] - 2);
                $fin = min($totalPaginas, $inicio + 4);
                $inicio = max(1, $fin - 4);
                ?>
                <?php for ($pagina = $inicio; $pagina <= $fin; $pagina++): ?>
                    <a class="pagina-enlace<?= $pagina === $filtros['pagina'] ? ' activo' : '' ?>"
                       href="<?= e(enlaceCategorias($filtros, $pagina)) ?>"><?= $pagina ?></a>
                <?php endfor; ?>

                <a class="pagina-enlace<?= $filtros['pagina'] >= $totalPaginas ? ' deshabilitado' : '' ?>"
                   href="<?= e(enlaceCategorias($filtros, min($totalPaginas, $filtros['pagina'] + 1))) ?>"><?= icono('derecha') ?></a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
