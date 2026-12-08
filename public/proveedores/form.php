<?php
/**
 * Formulario de proveedores.
 * Registro los datos de contacto, el pais, el tiempo de entrega y la
 * calificacion. Valido el correo y el sitio web antes de guardar.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/proveedores.php';
requerirSesion();

$id = (int) pedir('id', 0);
$editando = $id > 0;
$proveedor = null;

if ($editando) {
    $proveedor = proveedorPorId($id);
    if (!$proveedor) {
        flashError(t('proveedores.no_encontrado'));
        redirigir(url('proveedores/'));
    }
}

$valores = [
    'nombre' => '',
    'contacto' => '',
    'correo' => '',
    'telefono' => '',
    'pais' => 'México',
    'ciudad' => '',
    'sitio_web' => '',
    'tiempo_entrega_dias' => '7',
    'calificacion' => '4.0',
    'activo' => 1,
];

if ($proveedor) {
    foreach ($valores as $campo => $valor) {
        if (array_key_exists($campo, $proveedor)) {
            $valores[$campo] = $proveedor[$campo];
        }
    }
}

$errores = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificarCsrf();

    $valores['nombre'] = textoLimpio(post('nombre'), 120);
    $valores['contacto'] = textoLimpio(post('contacto'), 100);
    $valores['correo'] = textoLimpio(post('correo'), 120);
    $valores['telefono'] = textoLimpio(post('telefono'), 30);
    $valores['pais'] = textoLimpio(post('pais'), 60);
    $valores['ciudad'] = textoLimpio(post('ciudad'), 80);
    $valores['sitio_web'] = textoLimpio(post('sitio_web'), 180);
    $valores['tiempo_entrega_dias'] = textoLimpio(post('tiempo_entrega_dias'), 2);
    $valores['calificacion'] = numeroParaBase(post('calificacion'));
    $valores['activo'] = post('activo') ? 1 : 0;

    $errores = validarProveedor($valores, $id);

    if (empty($errores)) {
        if ($editando) {
            consulta(
                'UPDATE proveedores SET nombre = :nombre, contacto = :contacto, correo = :correo,
                        telefono = :telefono, pais = :pais, ciudad = :ciudad, sitio_web = :sitio_web,
                        tiempo_entrega_dias = :tiempo_entrega_dias, calificacion = :calificacion, activo = :activo
                 WHERE id = :id',
                [
                    'nombre' => $valores['nombre'],
                    'contacto' => $valores['contacto'],
                    'correo' => $valores['correo'],
                    'telefono' => $valores['telefono'],
                    'pais' => $valores['pais'],
                    'ciudad' => $valores['ciudad'],
                    'sitio_web' => $valores['sitio_web'] !== '' ? $valores['sitio_web'] : null,
                    'tiempo_entrega_dias' => (int) $valores['tiempo_entrega_dias'],
                    'calificacion' => $valores['calificacion'],
                    'activo' => (int) $valores['activo'],
                    'id' => $id,
                ]
            );
            flashExito(t('proveedores.actualizado'));
        } else {
            consulta(
                'INSERT INTO proveedores (nombre, contacto, correo, telefono, pais, ciudad, sitio_web,
                                          tiempo_entrega_dias, calificacion, activo, registrado_en)
                 VALUES (:nombre, :contacto, :correo, :telefono, :pais, :ciudad, :sitio_web,
                         :tiempo_entrega_dias, :calificacion, :activo, CURDATE())',
                [
                    'nombre' => $valores['nombre'],
                    'contacto' => $valores['contacto'],
                    'correo' => $valores['correo'],
                    'telefono' => $valores['telefono'],
                    'pais' => $valores['pais'],
                    'ciudad' => $valores['ciudad'],
                    'sitio_web' => $valores['sitio_web'] !== '' ? $valores['sitio_web'] : null,
                    'tiempo_entrega_dias' => (int) $valores['tiempo_entrega_dias'],
                    'calificacion' => $valores['calificacion'],
                    'activo' => (int) $valores['activo'],
                ]
            );
            flashExito(t('proveedores.creado'));
        }
        redirigir(url('proveedores/'));
    }

    if (!empty($errores)) {
        flashError(t('proveedores.error_guardar'));
    }
}

$titulo_pagina = $editando ? t('proveedores.editar') : t('proveedores.nuevo');
$pagina_activa = 'proveedores';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('proveedores/')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('proveedores.volver')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e(t('proveedores.titulo')) ?></p>
        <h1><?= e($titulo_pagina) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('proveedores.subtitulo')) ?></p>
    </div>
</div>

<?php if (!empty($errores)): ?>
    <div class="aviso aviso-error" role="alert">
        <span class="aviso-icono"><?= icono('alerta') ?></span>
        <span class="aviso-texto"><?= e(t('validacion.general')) ?></span>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('proveedores/form.php' . ($editando ? '?id=' . $id : ''))) ?>"
      class="formulario-diseno" data-validar>
    <?= csrfCampo() ?>

    <section class="seccion-formulario">
        <h2><?= e(t('proveedores.contacto_info')) ?></h2>
        <p class="seccion-nota"><?= e(t('productos.form_texto')) ?></p>

        <div class="rejilla-campos">
            <div class="campo<?= isset($errores['nombre']) ? ' con-error' : '' ?>">
                <label for="nombre"><?= e(t('proveedores.nombre')) ?> *</label>
                <input type="text" name="nombre" id="nombre" value="<?= e($valores['nombre']) ?>" required minlength="3" maxlength="120">
                <span class="campo-error"<?= isset($errores['nombre']) ? '' : ' hidden' ?>><?= e(isset($errores['nombre']) ? $errores['nombre'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['contacto']) ? ' con-error' : '' ?>">
                <label for="contacto"><?= e(t('proveedores.contacto')) ?> *</label>
                <input type="text" name="contacto" id="contacto" value="<?= e($valores['contacto']) ?>" required minlength="3" maxlength="100">
                <span class="campo-error"<?= isset($errores['contacto']) ? '' : ' hidden' ?>><?= e(isset($errores['contacto']) ? $errores['contacto'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['correo']) ? ' con-error' : '' ?>">
                <label for="correo"><?= e(t('proveedores.correo')) ?> *</label>
                <input type="email" name="correo" id="correo" value="<?= e($valores['correo']) ?>" required maxlength="120">
                <span class="campo-error"<?= isset($errores['correo']) ? '' : ' hidden' ?>><?= e(isset($errores['correo']) ? $errores['correo'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['telefono']) ? ' con-error' : '' ?>">
                <label for="telefono"><?= e(t('proveedores.telefono')) ?> *</label>
                <input type="tel" name="telefono" id="telefono" value="<?= e($valores['telefono']) ?>" required maxlength="30">
                <span class="campo-error"<?= isset($errores['telefono']) ? '' : ' hidden' ?>><?= e(isset($errores['telefono']) ? $errores['telefono'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['pais']) ? ' con-error' : '' ?>">
                <label for="pais"><?= e(t('proveedores.pais')) ?> *</label>
                <input type="text" name="pais" id="pais" value="<?= e($valores['pais']) ?>" required minlength="2" maxlength="60">
                <span class="campo-error"<?= isset($errores['pais']) ? '' : ' hidden' ?>><?= e(isset($errores['pais']) ? $errores['pais'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['ciudad']) ? ' con-error' : '' ?>">
                <label for="ciudad"><?= e(t('proveedores.ciudad')) ?> *</label>
                <input type="text" name="ciudad" id="ciudad" value="<?= e($valores['ciudad']) ?>" required minlength="2" maxlength="80">
                <span class="campo-error"<?= isset($errores['ciudad']) ? '' : ' hidden' ?>><?= e(isset($errores['ciudad']) ? $errores['ciudad'] : '') ?></span>
            </div>

            <div class="campo campo-completo<?= isset($errores['sitio_web']) ? ' con-error' : '' ?>">
                <label for="sitio_web"><?= e(t('proveedores.sitio')) ?> (<?= e(t('comun.opcional')) ?>)</label>
                <input type="url" name="sitio_web" id="sitio_web" value="<?= e($valores['sitio_web']) ?>" maxlength="180"
                       placeholder="https://www.ejemplo.com">
                <span class="campo-error"<?= isset($errores['sitio_web']) ? '' : ' hidden' ?>><?= e(isset($errores['sitio_web']) ? $errores['sitio_web'] : '') ?></span>
            </div>
        </div>
    </section>

    <section class="seccion-formulario">
        <h2><?= e(t('proveedores.condiciones')) ?></h2>
        <p class="seccion-nota"><?= e(t('productos.seccion_comercial')) ?></p>

        <div class="rejilla-campos rejilla-campos-3">
            <div class="campo<?= isset($errores['tiempo_entrega_dias']) ? ' con-error' : '' ?>">
                <label for="tiempo_entrega_dias"><?= e(t('proveedores.entrega')) ?> *</label>
                <input type="number" name="tiempo_entrega_dias" id="tiempo_entrega_dias"
                       value="<?= e($valores['tiempo_entrega_dias']) ?>" required min="1" max="60" step="1">
                <span class="campo-error"<?= isset($errores['tiempo_entrega_dias']) ? '' : ' hidden' ?>><?= e(isset($errores['tiempo_entrega_dias']) ? $errores['tiempo_entrega_dias'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['calificacion']) ? ' con-error' : '' ?>">
                <label for="calificacion"><?= e(t('proveedores.calificacion')) ?> *</label>
                <input type="number" name="calificacion" id="calificacion" value="<?= e($valores['calificacion']) ?>"
                       required min="1" max="5" step="0.1">
                <span class="campo-error"<?= isset($errores['calificacion']) ? '' : ' hidden' ?>><?= e(isset($errores['calificacion']) ? $errores['calificacion'] : '') ?></span>
            </div>

            <div class="campo-check">
                <input type="checkbox" name="activo" id="activo" value="1"<?= (int) $valores['activo'] === 1 ? ' checked' : '' ?>>
                <label for="activo"><?= e(t('proveedores.activo')) ?></label>
            </div>
        </div>
    </section>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-primario">
            <?= icono('check') ?>
            <span><?= e($editando ? t('comun.guardar') : t('proveedores.nuevo')) ?></span>
        </button>
    </div>
</form>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
