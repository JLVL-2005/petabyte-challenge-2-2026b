<?php
/**
 * Ficha de detalle de un producto.
 * Muestro la imagen, los datos comerciales y la informacion del proveedor.
 * Desde aqui se puede editar, eliminar si la cuenta es administradora o
 * regresar al catalogo.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/productos.php';
requerirSesion();

$id = (int) pedir('id', 0);
$producto = $id > 0 ? productoPorId($id) : null;

if (!$producto) {
    paginaError(404, t('productos.no_encontrado'), t('error.404_texto'));
}

$titulo_pagina = t('productos.detalle');
$pagina_activa = 'productos';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('productos/')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('productos.volver_catalogo')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e($producto['categoria']) ?></p>
        <h1><?= e($producto['nombre']) ?></h1>
        <p class="cabecera-descripcion"><?= e($producto['marca'] . ' ' . $producto['modelo']) ?></p>
    </div>
    <div class="acciones-pagina">
        <a class="boton boton-secundario" href="<?= e(url('productos/form.php?id=' . (int) $producto['id'])) ?>">
            <?= icono('editar') ?>
            <span><?= e(t('comun.editar')) ?></span>
        </a>
        <?php if (puedeEliminar()): ?>
            <button type="button" class="boton boton-peligro" data-eliminar="<?= e(url('productos/eliminar.php')) ?>"
                    data-nombre="<?= e($producto['nombre']) ?>"
                    data-mensaje="<?= e(t('productos.eliminar_texto')) ?>">
                <?= icono('eliminar') ?>
                <span><?= e(t('comun.eliminar')) ?></span>
            </button>
        <?php endif; ?>
    </div>
</div>

<div class="detalle-producto">
    <div class="detalle-imagen">
        <img src="<?= e(imagenProducto($producto['imagen'])) ?>" alt="<?= e($producto['nombre']) ?>">
    </div>

    <div class="detalle-datos">
        <p class="sobrelinea"><?= e(t('productos.detalle')) ?></p>
        <p class="detalle-precio"><?= e(moneda($producto['precio'])) ?></p>
        <p class="detalle-descripcion"><?= e($producto['descripcion']) ?></p>

        <dl class="lista-datos">
            <div>
                <dt><?= e(t('comun.marca')) ?></dt>
                <dd><?= e($producto['marca']) ?></dd>
            </div>
            <div>
                <dt><?= e(t('comun.modelo')) ?></dt>
                <dd><?= e($producto['modelo']) ?></dd>
            </div>
            <div>
                <dt><?= e(t('productos.sku')) ?></dt>
                <dd><?= e($producto['sku']) ?></dd>
            </div>
            <div>
                <dt><?= e(t('comun.estado')) ?></dt>
                <dd><span class="etiqueta-estado <?= e(estadoClase($producto['estado'])) ?>"><?= e(t('estado.' . $producto['estado'])) ?></span></dd>
            </div>
            <div>
                <dt><?= e(t('comun.existencias')) ?></dt>
                <dd>
                    <?= (int) $producto['existencias'] ?>
                    <?php if ((int) $producto['existencias'] === 0): ?>
                        <span class="etiqueta-estado estado-usado"><?= e(t('productos.agotado')) ?></span>
                    <?php elseif ((int) $producto['existencias'] <= 5): ?>
                        <span class="etiqueta-estado estado-reacondicionado"><?= e(t('productos.bajo')) ?></span>
                    <?php endif; ?>
                </dd>
            </div>
            <div>
                <dt><?= e(t('productos.garantia')) ?></dt>
                <dd><?= (int) $producto['garantia_meses'] > 0 ? e(t('productos.garantia_meses', ['meses' => (int) $producto['garantia_meses']])) : e(t('productos.sin_garantia')) ?></dd>
            </div>
            <div>
                <dt><?= e(t('comun.categoria')) ?></dt>
                <dd><?= e($producto['categoria']) ?></dd>
            </div>
            <div>
                <dt><?= e(t('comun.departamento')) ?></dt>
                <dd><?= e(t('departamento.' . $producto['departamento'])) ?></dd>
            </div>
            <div>
                <dt><?= e(t('comun.fecha_alta')) ?></dt>
                <dd><?= e(fechaCorta($producto['creado_en'])) ?></dd>
            </div>
            <div>
                <dt><?= e(t('comun.destacado')) ?></dt>
                <dd><?= (int) $producto['destacado'] === 1 ? e(t('comun.si')) : e(t('comun.no')) ?></dd>
            </div>
        </dl>
    </div>
</div>

<section class="bloque-info">
    <h2><?= e(t('productos.proveedor_info')) ?></h2>
    <p><strong><?= e(t('comun.nombre')) ?>:</strong> <?= e($producto['proveedor']) ?></p>
    <p><strong><?= e(t('productos.contacto')) ?>:</strong> <?= e($producto['contacto']) ?></p>
    <p><strong><?= e(t('comun.correo')) ?>:</strong> <?= e($producto['proveedor_correo']) ?></p>
    <p><strong><?= e(t('comun.telefono')) ?>:</strong> <?= e($producto['proveedor_telefono']) ?></p>
    <p><strong><?= e(t('productos.tiempo_entrega')) ?>:</strong> <?= (int) $producto['tiempo_entrega_dias'] ?> <?= e(t('productos.dias')) ?></p>
    <p><strong><?= e(t('productos.calificacion')) ?>:</strong> <?= e(number_format((float) $producto['proveedor_calificacion'], 1)) ?> / 5</p>
</section>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
