<?php
/**
 * Reportes e informacion.
 * Presento varias consultas SQL con su sentencia visible y su resultado en
 * vivo. Todas las operaciones usan parametros preparados.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/reportes.php';
requerirSesion();

$categoriaId = (int) pedir('categoria', 0);
$minimo = (int) pedir('minimo', 0);
if (!in_array($minimo, [0, 3, 5, 10], true)) {
    $minimo = 0;
}

$categorias = todos('SELECT id, nombre FROM categorias ORDER BY nombre ASC');

$reporteCategorias = reporteCategorias($categoriaId, $minimo);
$filasCategorias = ejecutarReporte($reporteCategorias);

$reporteTres = reporteTresEntidades($categoriaId);
$filasTres = ejecutarReporte($reporteTres);

$reporteVacias = reporteCategoriasVacias();
$filasVacias = ejecutarReporte($reporteVacias);

$reporteProveedores = reporteProveedoresVacios();
$filasProveedores = ejecutarReporte($reporteProveedores);

$reporteResumen = reporteResumen();
$resumen = uno($reporteResumen['sql'], $reporteResumen['parametros']);

$titulo_pagina = t('reportes.titulo');
$pagina_activa = 'reportes';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('index.php')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('reportes.volver')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e(t('nav.gestion')) ?></p>
        <h1><?= e(t('reportes.titulo')) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('reportes.subtitulo')) ?></p>
    </div>
</div>

<form method="get" action="<?= e(url('reportes/')) ?>" class="toolbar">
    <div class="campo">
        <label for="filtroCategoria"><?= e(t('reportes.categoria')) ?></label>
        <select name="categoria" id="filtroCategoria">
            <option value="0"><?= e(t('reportes.todas_categorias')) ?></option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= (int) $categoria['id'] ?>"<?= $categoriaId === (int) $categoria['id'] ? ' selected' : '' ?>>
                    <?= e($categoria['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="campo">
        <label for="filtroMinimo"><?= e(t('reportes.minimo')) ?></label>
        <select name="minimo" id="filtroMinimo">
            <option value="0"<?= $minimo === 0 ? ' selected' : '' ?>>0</option>
            <option value="3"<?= $minimo === 3 ? ' selected' : '' ?>>3</option>
            <option value="5"<?= $minimo === 5 ? ' selected' : '' ?>>5</option>
            <option value="10"<?= $minimo === 10 ? ' selected' : '' ?>>10</option>
        </select>
    </div>

    <div class="toolbar-acciones">
        <button type="submit" class="boton boton-primario">
            <?= icono('filtro') ?>
            <span><?= e(t('reportes.aplicar')) ?></span>
        </button>
        <a class="enlace-suave" href="<?= e(url('reportes/')) ?>"><?= e(t('reportes.limpiar')) ?></a>
    </div>
</form>

<?php if ($resumen): ?>
    <div class="tarjetas-resumen">
        <div class="resumen-dato">
            <span><?= e(t('reportes.productos_col')) ?></span>
            <strong><?= numero($resumen['total_productos']) ?></strong>
        </div>
        <div class="resumen-dato">
            <span><?= e(t('reportes.existencias_col')) ?></span>
            <strong><?= numero($resumen['total_existencias']) ?></strong>
        </div>
        <div class="resumen-dato">
            <span><?= e(t('reportes.valor_col')) ?></span>
            <strong><?= monedaCorta($resumen['valor_inventario']) ?></strong>
        </div>
        <div class="resumen-dato">
            <span><?= e(t('reportes.promedio_col')) ?></span>
            <strong><?= monedaCorta($resumen['precio_promedio']) ?></strong>
        </div>
        <div class="resumen-dato">
            <span><?= e(t('reportes.minimo_col')) ?></span>
            <strong><?= monedaCorta($resumen['precio_minimo']) ?></strong>
        </div>
        <div class="resumen-dato">
            <span><?= e(t('reportes.maximo_col')) ?></span>
            <strong><?= monedaCorta($resumen['precio_maximo']) ?></strong>
        </div>
    </div>
<?php endif; ?>

<div class="rejilla-reportes">
    <section class="reporte">
        <header>
            <h2><?= e(t('reportes.por_categoria')) ?></h2>
            <p><?= e(t('reportes.por_categoria_texto')) ?></p>
        </header>

        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('reportes.categoria_col')) ?></th>
                        <th scope="col"><?= e(t('reportes.departamento')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('reportes.productos_col')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('reportes.existencias_col')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('reportes.valor_col')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('reportes.promedio_col')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('reportes.minimo_col')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('reportes.maximo_col')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filasCategorias as $fila): ?>
                        <tr>
                            <td><?= e($fila['categoria']) ?></td>
                            <td><?= e(t('departamento.' . $fila['departamento'])) ?></td>
                            <td class="columna-numero"><?= numero($fila['total_productos']) ?></td>
                            <td class="columna-numero"><?= numero($fila['total_existencias']) ?></td>
                            <td class="columna-numero"><?= monedaCorta($fila['valor_inventario']) ?></td>
                            <td class="columna-numero"><?= moneda($fila['precio_promedio']) ?></td>
                            <td class="columna-numero"><?= moneda($fila['precio_minimo']) ?></td>
                            <td class="columna-numero"><?= moneda($fila['precio_maximo']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($filasCategorias)): ?>
                        <tr><td colspan="8" class="tabla-vacia"><?= e(t('reportes.sin_datos')) ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="sql-titulo"><span><?= e(t('reportes.sql')) ?></span></div>
        <pre class="sql-bloque"><?= e($reporteCategorias['sql']) ?></pre>
    </section>

    <section class="reporte">
        <header>
            <h2><?= e(t('reportes.tres_entidades')) ?></h2>
            <p><?= e(t('reportes.tres_entidades_texto')) ?></p>
        </header>

        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('comun.nombre')) ?></th>
                        <th scope="col"><?= e(t('productos.sku')) ?></th>
                        <th scope="col"><?= e(t('comun.categoria')) ?></th>
                        <th scope="col"><?= e(t('comun.proveedor')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('comun.precio')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('comun.existencias')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('productos.tiempo_entrega')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filasTres as $fila): ?>
                        <tr>
                            <td>
                                <a class="enlace-suave" href="<?= e(url('productos/ver.php?id=' . (int) $fila['id'])) ?>">
                                    <?= e($fila['producto']) ?>
                                </a>
                            </td>
                            <td><?= e($fila['sku']) ?></td>
                            <td><?= e($fila['categoria']) ?></td>
                            <td><?= e($fila['proveedor']) ?></td>
                            <td class="columna-numero"><?= moneda($fila['precio']) ?></td>
                            <td class="columna-numero"><?= (int) $fila['existencias'] ?></td>
                            <td class="columna-numero"><?= (int) $fila['tiempo_entrega_dias'] ?> <?= e(t('productos.dias')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($filasTres)): ?>
                        <tr><td colspan="7" class="tabla-vacia"><?= e(t('reportes.sin_datos')) ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="sql-titulo"><span><?= e(t('reportes.sql')) ?></span></div>
        <pre class="sql-bloque"><?= e($reporteTres['sql']) ?></pre>
    </section>

    <section class="reporte">
        <header>
            <h2><?= e(t('reportes.categorias_sin')) ?></h2>
            <p><?= e(t('reportes.categorias_sin_texto')) ?></p>
        </header>

        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('reportes.categoria_col')) ?></th>
                        <th scope="col"><?= e(t('reportes.departamento')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filasVacias as $fila): ?>
                        <tr>
                            <td><?= e($fila['categoria']) ?></td>
                            <td><?= e(t('departamento.' . $fila['departamento'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($filasVacias)): ?>
                        <tr><td colspan="2" class="tabla-vacia"><?= e(t('reportes.sin_categorias')) ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="sql-titulo"><span><?= e(t('reportes.sql')) ?></span></div>
        <pre class="sql-bloque"><?= e($reporteVacias['sql']) ?></pre>
    </section>

    <section class="reporte">
        <header>
            <h2><?= e(t('reportes.proveedores_sin')) ?></h2>
            <p><?= e(t('reportes.proveedores_sin_texto')) ?></p>
        </header>

        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('comun.proveedor')) ?></th>
                        <th scope="col"><?= e(t('comun.ciudad')) ?></th>
                        <th scope="col"><?= e(t('comun.pais')) ?></th>
                        <th scope="col" class="columna-numero"><?= e(t('productos.calificacion')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($filasProveedores as $fila): ?>
                        <tr>
                            <td><?= e($fila['proveedor']) ?></td>
                            <td><?= e($fila['ciudad']) ?></td>
                            <td><?= e($fila['pais']) ?></td>
                            <td class="columna-numero"><?= e(number_format((float) $fila['calificacion'], 1)) ?> / 5</td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($filasProveedores)): ?>
                        <tr><td colspan="4" class="tabla-vacia"><?= e(t('reportes.sin_proveedores')) ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="sql-titulo"><span><?= e(t('reportes.sql')) ?></span></div>
        <pre class="sql-bloque"><?= e($reporteProveedores['sql']) ?></pre>
    </section>
</div>

<p class="nota-inferior"><?= e(t('reportes.informacion')) ?></p>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
