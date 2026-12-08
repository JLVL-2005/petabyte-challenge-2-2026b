<?php
/**
 * Formulario para registrar o editar un producto.
 * Valido todos los datos en el servidor, compruebo que la categoria y el
 * proveedor existan y guardo la imagen con un nombre seguro.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/productos.php';
require APP_ROOT . '/app/archivos.php';
requerirSesion();

$id = (int) pedir('id', 0);
$editando = $id > 0;
$producto = null;

if ($editando) {
    $producto = productoPorId($id);
    if (!$producto) {
        flashError(t('productos.no_encontrado'));
        redirigir(url('productos/'));
    }
}

$valores = [
    'nombre' => '',
    'descripcion' => '',
    'marca' => '',
    'modelo' => '',
    'sku' => '',
    'precio' => '',
    'existencias' => '0',
    'garantia_meses' => '0',
    'estado' => 'Nuevo',
    'categoria_id' => '',
    'proveedor_id' => '',
    'imagen' => '',
    'destacado' => 0,
];

if ($producto) {
    foreach ($valores as $campo => $valor) {
        if (array_key_exists($campo, $producto)) {
            $valores[$campo] = $producto[$campo];
        }
    }
}

$errores = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificarCsrf();

    $valores['nombre'] = textoLimpio(post('nombre'), 140);
    $valores['descripcion'] = textoLimpio(post('descripcion'), 400);
    $valores['marca'] = textoLimpio(post('marca'), 60);
    $valores['modelo'] = textoLimpio(post('modelo'), 80);
    $valores['sku'] = strtoupper(textoLimpio(post('sku'), 30));
    $valores['precio'] = numeroParaBase(post('precio'));
    $valores['existencias'] = textoLimpio(post('existencias'), 6);
    $valores['garantia_meses'] = textoLimpio(post('garantia_meses'), 3);
    $valores['estado'] = textoLimpio(post('estado'), 20);
    $valores['categoria_id'] = (string) (int) post('categoria_id', 0);
    $valores['proveedor_id'] = (string) (int) post('proveedor_id', 0);
    $valores['imagen'] = textoLimpio(post('imagen'), 220);
    $valores['destacado'] = post('destacado') ? 1 : 0;

    list($rutaSubida, $errorSubida) = guardarImagenSubida('imagen_archivo', 'productos');
    if ($rutaSubida !== null) {
        $valores['imagen'] = $rutaSubida;
    }
    if ($errorSubida !== null) {
        $errores['imagen'] = $errorSubida;
    }

    $errores = array_merge($errores, validarProducto($valores, $id));

    if (empty($errores)) {
        if ($editando) {
            consulta(
                'UPDATE productos SET nombre = :nombre, descripcion = :descripcion, marca = :marca,
                        modelo = :modelo, sku = :sku, precio = :precio, existencias = :existencias,
                        garantia_meses = :garantia_meses, estado = :estado, categoria_id = :categoria_id,
                        proveedor_id = :proveedor_id, imagen = :imagen, destacado = :destacado
                 WHERE id = :id',
                [
                    'nombre' => $valores['nombre'],
                    'descripcion' => $valores['descripcion'],
                    'marca' => $valores['marca'],
                    'modelo' => $valores['modelo'],
                    'sku' => $valores['sku'],
                    'precio' => $valores['precio'],
                    'existencias' => (int) $valores['existencias'],
                    'garantia_meses' => (int) $valores['garantia_meses'],
                    'estado' => $valores['estado'],
                    'categoria_id' => (int) $valores['categoria_id'],
                    'proveedor_id' => (int) $valores['proveedor_id'],
                    'imagen' => $valores['imagen'],
                    'destacado' => (int) $valores['destacado'],
                    'id' => $id,
                ]
            );
            flashExito(t('productos.actualizado'));
        } else {
            consulta(
                'INSERT INTO productos (nombre, descripcion, marca, modelo, sku, precio, existencias,
                                        garantia_meses, estado, categoria_id, proveedor_id, imagen, destacado)
                 VALUES (:nombre, :descripcion, :marca, :modelo, :sku, :precio, :existencias,
                         :garantia_meses, :estado, :categoria_id, :proveedor_id, :imagen, :destacado)',
                [
                    'nombre' => $valores['nombre'],
                    'descripcion' => $valores['descripcion'],
                    'marca' => $valores['marca'],
                    'modelo' => $valores['modelo'],
                    'sku' => $valores['sku'],
                    'precio' => $valores['precio'],
                    'existencias' => (int) $valores['existencias'],
                    'garantia_meses' => (int) $valores['garantia_meses'],
                    'estado' => $valores['estado'],
                    'categoria_id' => (int) $valores['categoria_id'],
                    'proveedor_id' => (int) $valores['proveedor_id'],
                    'imagen' => $valores['imagen'],
                    'destacado' => (int) $valores['destacado'],
                ]
            );
            flashExito(t('productos.creado'));
        }
        redirigir(url('productos/'));
    }

    if (!empty($errores)) {
        flashError(t('productos.error_guardar'));
    }
}

$categorias = todos('SELECT id, nombre FROM categorias ORDER BY nombre ASC');
$proveedores = todos('SELECT id, nombre FROM proveedores ORDER BY nombre ASC');

$titulo_pagina = $editando ? t('productos.editar') : t('productos.nuevo');
$pagina_activa = 'productos';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('productos/')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('comun.volver_lista')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e(t('productos.titulo')) ?></p>
        <h1><?= e($titulo_pagina) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('productos.form_texto')) ?></p>
    </div>
</div>

<?php if (!empty($errores)): ?>
    <div class="aviso aviso-error" role="alert">
        <span class="aviso-icono"><?= icono('alerta') ?></span>
        <span class="aviso-texto"><?= e(t('validacion.general')) ?></span>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('productos/form.php' . ($editando ? '?id=' . $id : ''))) ?>"
      class="formulario-diseno" data-validar enctype="multipart/form-data">
    <?= csrfCampo() ?>

    <section class="seccion-formulario">
        <h2><?= e(t('productos.seccion_general')) ?></h2>
        <p class="seccion-nota"><?= e(t('productos.form_texto')) ?></p>

        <div class="rejilla-campos">
            <div class="campo campo-completo<?= isset($errores['nombre']) ? ' con-error' : '' ?>">
                <label for="nombre"><?= e(t('productos.nombre')) ?> *</label>
                <input type="text" name="nombre" id="nombre" value="<?= e($valores['nombre']) ?>"
                       required minlength="3" maxlength="140">
                <span class="campo-ayuda"><?= e(t('productos.nombre_ayuda')) ?></span>
                <span class="campo-error"<?= isset($errores['nombre']) ? '' : ' hidden' ?>><?= e(isset($errores['nombre']) ? $errores['nombre'] : '') ?></span>
            </div>

            <div class="campo campo-completo<?= isset($errores['descripcion']) ? ' con-error' : '' ?>">
                <label for="descripcion"><?= e(t('productos.descripcion')) ?> *</label>
                <textarea name="descripcion" id="descripcion" rows="4" required minlength="10" maxlength="400"><?= e($valores['descripcion']) ?></textarea>
                <span class="campo-ayuda"><?= e(t('productos.descripcion_ayuda')) ?></span>
                <span class="campo-error"<?= isset($errores['descripcion']) ? '' : ' hidden' ?>><?= e(isset($errores['descripcion']) ? $errores['descripcion'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['marca']) ? ' con-error' : '' ?>">
                <label for="marca"><?= e(t('productos.marca')) ?> *</label>
                <input type="text" name="marca" id="marca" value="<?= e($valores['marca']) ?>" required minlength="2" maxlength="60">
                <span class="campo-error"<?= isset($errores['marca']) ? '' : ' hidden' ?>><?= e(isset($errores['marca']) ? $errores['marca'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['modelo']) ? ' con-error' : '' ?>">
                <label for="modelo"><?= e(t('productos.modelo')) ?> *</label>
                <input type="text" name="modelo" id="modelo" value="<?= e($valores['modelo']) ?>" required maxlength="80">
                <span class="campo-error"<?= isset($errores['modelo']) ? '' : ' hidden' ?>><?= e(isset($errores['modelo']) ? $errores['modelo'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['sku']) ? ' con-error' : '' ?>">
                <label for="sku"><?= e(t('productos.sku')) ?> *</label>
                <input type="text" name="sku" id="sku" value="<?= e($valores['sku']) ?>" required
                       pattern="[A-Za-z0-9-]{3,30}" data-mensaje-patron="<?= e(t('validacion.sku_formato')) ?>">
                <span class="campo-ayuda"><?= e(t('productos.sku_ayuda')) ?></span>
                <span class="campo-error"<?= isset($errores['sku']) ? '' : ' hidden' ?>><?= e(isset($errores['sku']) ? $errores['sku'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['precio']) ? ' con-error' : '' ?>">
                <label for="precio"><?= e(t('productos.precio')) ?> *</label>
                <input type="number" name="precio" id="precio" value="<?= e($valores['precio']) ?>"
                       required min="0.01" max="9999999.99" step="0.01">
                <span class="campo-ayuda"><?= e(t('productos.precio_ayuda')) ?></span>
                <span class="campo-error"<?= isset($errores['precio']) ? '' : ' hidden' ?>><?= e(isset($errores['precio']) ? $errores['precio'] : '') ?></span>
            </div>
        </div>
    </section>

    <section class="seccion-formulario">
        <h2><?= e(t('productos.seccion_inventario')) ?></h2>
        <p class="seccion-nota"><?= e(t('productos.seccion_comercial')) ?></p>

        <div class="rejilla-campos rejilla-campos-3">
            <div class="campo<?= isset($errores['existencias']) ? ' con-error' : '' ?>">
                <label for="existencias"><?= e(t('productos.existencias')) ?> *</label>
                <input type="number" name="existencias" id="existencias" value="<?= e($valores['existencias']) ?>"
                       required min="0" max="32767" step="1">
                <span class="campo-ayuda"><?= e(t('productos.existencias_ayuda')) ?></span>
                <span class="campo-error"<?= isset($errores['existencias']) ? '' : ' hidden' ?>><?= e(isset($errores['existencias']) ? $errores['existencias'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['garantia_meses']) ? ' con-error' : '' ?>">
                <label for="garantia_meses"><?= e(t('productos.garantia')) ?> *</label>
                <input type="number" name="garantia_meses" id="garantia_meses" value="<?= e($valores['garantia_meses']) ?>"
                       required min="0" max="60" step="1">
                <span class="campo-ayuda"><?= e(t('productos.garantia_ayuda')) ?></span>
                <span class="campo-error"<?= isset($errores['garantia_meses']) ? '' : ' hidden' ?>><?= e(isset($errores['garantia_meses']) ? $errores['garantia_meses'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['estado']) ? ' con-error' : '' ?>">
                <label for="estado"><?= e(t('productos.estado')) ?> *</label>
                <select name="estado" id="estado" required>
                    <?php foreach (['Nuevo', 'Reacondicionado', 'Usado'] as $estado): ?>
                        <option value="<?= e($estado) ?>"<?= $valores['estado'] === $estado ? ' selected' : '' ?>><?= e(t('estado.' . $estado)) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="campo-error"<?= isset($errores['estado']) ? '' : ' hidden' ?>><?= e(isset($errores['estado']) ? $errores['estado'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['categoria_id']) ? ' con-error' : '' ?>">
                <label for="categoria_id"><?= e(t('productos.categoria')) ?> *</label>
                <select name="categoria_id" id="categoria_id" required>
                    <option value=""><?= e(t('comun.seleccione')) ?></option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= (int) $categoria['id'] ?>"<?= (int) $valores['categoria_id'] === (int) $categoria['id'] ? ' selected' : '' ?>>
                            <?= e($categoria['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="campo-error"<?= isset($errores['categoria_id']) ? '' : ' hidden' ?>><?= e(isset($errores['categoria_id']) ? $errores['categoria_id'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['proveedor_id']) ? ' con-error' : '' ?>">
                <label for="proveedor_id"><?= e(t('productos.proveedor')) ?> *</label>
                <select name="proveedor_id" id="proveedor_id" required>
                    <option value=""><?= e(t('comun.seleccione')) ?></option>
                    <?php foreach ($proveedores as $proveedor): ?>
                        <option value="<?= (int) $proveedor['id'] ?>"<?= (int) $valores['proveedor_id'] === (int) $proveedor['id'] ? ' selected' : '' ?>>
                            <?= e($proveedor['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="campo-error"<?= isset($errores['proveedor_id']) ? '' : ' hidden' ?>><?= e(isset($errores['proveedor_id']) ? $errores['proveedor_id'] : '') ?></span>
            </div>

            <div class="campo-check">
                <input type="checkbox" name="destacado" id="destacado" value="1"<?= (int) $valores['destacado'] === 1 ? ' checked' : '' ?>>
                <label for="destacado"><?= e(t('productos.destacado')) ?></label>
            </div>
        </div>
    </section>

    <section class="seccion-formulario">
        <h2><?= e(t('comun.imagen')) ?></h2>
        <p class="seccion-nota"><?= e(t('productos.imagen_ayuda')) ?></p>

        <div class="rejilla-campos">
            <div class="campo<?= isset($errores['imagen']) ? ' con-error' : '' ?>">
                <label for="imagen"><?= e(t('productos.imagen')) ?></label>
                <input type="text" name="imagen" id="imagen" value="<?= e($valores['imagen']) ?>" maxlength="220"
                       placeholder="assets/img/productos/mi-imagen.webp">
                <span class="campo-error"<?= isset($errores['imagen']) ? '' : ' hidden' ?>><?= e(isset($errores['imagen']) ? $errores['imagen'] : '') ?></span>
            </div>

            <div class="campo">
                <label for="imagen_archivo"><?= e(t('comun.subir')) ?></label>
                <input type="file" name="imagen_archivo" id="imagen_archivo" accept="image/jpeg,image/png,image/webp"
                       data-vista-previa="#vistaPrevia">
                <span class="campo-ayuda"><?= e(t('acerca.foto_ayuda')) ?></span>
            </div>

            <div class="campo campo-completo">
                <img id="vistaPrevia" class="vista-previa" src="<?= e(imagenProducto($valores['imagen'])) ?>"
                     alt="<?= e(t('productos.imagen_preview')) ?>">
            </div>
        </div>
    </section>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-primario">
            <?= icono('check') ?>
            <span><?= e($editando ? t('comun.guardar') : t('productos.nuevo')) ?></span>
        </button>
    </div>
</form>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
