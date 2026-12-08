<?php
/**
 * Panel general.
 * Reuno tres indicadores, dos graficas, los cinco registros mas recientes y
 * accesos directos. El filtro por categoria y proveedor se actualiza con
 * JavaScript y tambien funciona con la recarga normal del formulario.
 */

require __DIR__ . '/../app/bootstrap.php';
require APP_ROOT . '/app/panel_datos.php';
requerirSesion();

$categoriaId = (int) pedir('categoria', 0);
$proveedorId = (int) pedir('proveedor', 0);

$categorias = todos('SELECT id, nombre FROM categorias ORDER BY nombre ASC');
$proveedores = todos('SELECT id, nombre FROM proveedores ORDER BY nombre ASC');
$datos = datosPanel($categoriaId, $proveedorId);

$titulo_pagina = t('panel.titulo');
$pagina_activa = 'panel';
$usar_chart = true;
require APP_ROOT . '/app/vistas/header.php';
?>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea">Petabyte</p>
        <h1><?= e(t('panel.titulo')) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('panel.subtitulo')) ?></p>
    </div>
    <div class="acciones-pagina">
        <a class="boton boton-primario" href="<?= e(url('productos/form.php')) ?>">
            <?= icono('mas') ?>
            <span><?= e(t('productos.nuevo')) ?></span>
        </a>
    </div>
</div>

<section class="tarjeta tarjeta-filtros">
    <div class="filtros-texto">
        <h2><?= e(t('panel.filtrar_titulo')) ?></h2>
        <p><?= e(t('panel.filtrar_texto')) ?></p>
    </div>
    <form method="get" action="<?= e(url('index.php')) ?>" class="filtros-panel" id="formPanel">
        <div class="campo campo-en-linea">
            <label for="filtroCategoria"><?= e(t('panel.filtro_categoria')) ?></label>
            <select name="categoria" id="filtroCategoria" class="selector selector-ancho" data-filtro-panel>
                <option value="0"><?= e(t('panel.todas_categorias')) ?></option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= (int) $categoria['id'] ?>"<?= $categoriaId === (int) $categoria['id'] ? ' selected' : '' ?>>
                        <?= e($categoria['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo campo-en-linea">
            <label for="filtroProveedor"><?= e(t('panel.filtro_proveedor')) ?></label>
            <select name="proveedor" id="filtroProveedor" class="selector selector-ancho" data-filtro-panel>
                <option value="0"><?= e(t('panel.todos_proveedores')) ?></option>
                <?php foreach ($proveedores as $proveedor): ?>
                    <option value="<?= (int) $proveedor['id'] ?>"<?= $proveedorId === (int) $proveedor['id'] ? ' selected' : '' ?>>
                        <?= e($proveedor['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <noscript><button type="submit" class="boton boton-secundario"><?= e(t('comun.aplicar')) ?></button></noscript>
        <a class="enlace-suave" href="<?= e(url('index.php')) ?>"><?= e(t('comun.limpiar')) ?></a>
    </form>
</section>

<section class="rejilla-indicadores" aria-live="polite" id="indicadoresPanel">
    <article class="tarjeta indicador">
        <div class="indicador-cabecera">
            <span class="indicador-icono"><?= icono('caja') ?></span>
            <span class="indicador-nota"><?= e(t('panel.kpi_productos_nota')) ?></span>
        </div>
        <p class="indicador-valor" data-kpi="productos"><?= numero($datos['kpis']['productos']) ?></p>
        <p class="indicador-titulo"><?= e(t('panel.kpi_productos')) ?></p>
    </article>

    <article class="tarjeta indicador">
        <div class="indicador-cabecera">
            <span class="indicador-icono"><?= icono('tendencia') ?></span>
            <span class="indicador-nota"><?= e(t('panel.kpi_valor_nota')) ?></span>
        </div>
        <p class="indicador-valor" data-kpi="valor"><?= monedaCorta($datos['kpis']['valor']) ?></p>
        <p class="indicador-titulo"><?= e(t('panel.kpi_valor')) ?></p>
    </article>

    <article class="tarjeta indicador indicador-acento">
        <div class="indicador-cabecera">
            <span class="indicador-icono"><?= icono('alerta') ?></span>
            <span class="indicador-nota"><?= e(t('panel.kpi_bajo_nota')) ?></span>
        </div>
        <p class="indicador-valor" data-kpi="bajo"><?= numero($datos['kpis']['bajo']) ?></p>
        <p class="indicador-titulo"><?= e(t('panel.kpi_bajo')) ?></p>
    </article>
</section>

<section class="rejilla-graficas">
    <article class="tarjeta tarjeta-grafica">
        <div class="tarjeta-cabecera">
            <div>
                <h2><?= e(t('panel.grafica_categorias')) ?></h2>
                <p><?= e(t('panel.filtrar_texto')) ?></p>
            </div>
        </div>
        <div class="lienzo-grafica lienzo-barras">
            <canvas id="graficaCategorias" aria-label="<?= e(t('panel.grafica_categorias')) ?>" role="img"></canvas>
        </div>
    </article>

    <article class="tarjeta tarjeta-grafica">
        <div class="tarjeta-cabecera">
            <div>
                <h2><?= e(t('panel.grafica_estados')) ?></h2>
                <p><?= e(t('panel.kpi_productos_nota')) ?></p>
            </div>
        </div>
        <div class="lienzo-grafica lienzo-dona">
            <canvas id="graficaEstados" aria-label="<?= e(t('panel.grafica_estados')) ?>" role="img"></canvas>
        </div>
    </article>
</section>

<div class="rejilla-inferior">
    <section class="tarjeta tarjeta-tabla">
        <div class="tarjeta-cabecera">
            <div>
                <h2><?= e(t('panel.recientes')) ?></h2>
                <p><?= e(t('panel.recientes_texto')) ?></p>
            </div>
            <a class="enlace-suave" href="<?= e(url('productos/')) ?>"><?= e(t('comun.ver_todos')) ?></a>
        </div>
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('comun.nombre')) ?></th>
                        <th scope="col"><?= e(t('comun.categoria')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('comun.precio')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('comun.existencias')) ?></th>
                    </tr>
                </thead>
                <tbody data-tabla-recientes>
                    <?php foreach ($datos['recientes'] as $producto): ?>
                        <tr>
                            <td>
                                <a class="celda-producto" href="<?= e(url('productos/ver.php?id=' . (int) $producto['id'])) ?>">
                                    <img src="<?= e($producto['imagen']) ?>" alt="" loading="lazy">
                                    <span class="celda-texto">
                                        <span class="celda-nombre"><?= e($producto['nombre']) ?></span>
                                        <small class="celda-fecha"><?= e($producto['fecha']) ?></small>
                                    </span>
                                </a>
                            </td>
                            <td><?= e($producto['categoria']) ?></td>
                            <td class="columna-numero"><?= e($producto['precio']) ?></td>
                            <td class="columna-numero"><?= (int) $producto['existencias'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($datos['recientes'])): ?>
                        <tr><td colspan="4" class="tabla-vacia"><?= e(t('panel.sin_datos')) ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="tarjeta tarjeta-accesos">
        <div class="tarjeta-cabecera">
            <div>
                <h2><?= e(t('panel.accesos')) ?></h2>
                <p><?= e(t('panel.accesos_texto')) ?></p>
            </div>
        </div>
        <div class="lista-accesos">
            <a class="acceso" href="<?= e(url('productos/')) ?>">
                <span class="acceso-icono"><?= icono('caja') ?></span>
                <span><strong><?= e(t('panel.acceso_productos')) ?></strong><small><?= e(t('productos.subtitulo')) ?></small></span>
                <?= icono('derecha') ?>
            </a>
            <a class="acceso" href="<?= e(url('categorias/')) ?>">
                <span class="acceso-icono"><?= icono('etiqueta') ?></span>
                <span><strong><?= e(t('panel.acceso_categorias')) ?></strong><small><?= e(t('categorias.subtitulo')) ?></small></span>
                <?= icono('derecha') ?>
            </a>
            <a class="acceso" href="<?= e(url('reportes/')) ?>">
                <span class="acceso-icono"><?= icono('grafica') ?></span>
                <span><strong><?= e(t('panel.acceso_reportes')) ?></strong><small><?= e(t('reportes.subtitulo')) ?></small></span>
                <?= icono('derecha') ?>
            </a>
            <a class="acceso" href="<?= e(url('acerca.php')) ?>">
                <span class="acceso-icono"><?= icono('info') ?></span>
                <span><strong><?= e(t('panel.acceso_acerca')) ?></strong><small><?= e(t('acerca.subtitulo')) ?></small></span>
                <?= icono('derecha') ?>
            </a>
        </div>
    </aside>
</div>

<script type="application/json" id="datosPanel"><?= json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
