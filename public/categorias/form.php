<?php
/**
 * Formulario de categorias.
 * Registro y edito el nombre, la descripcion, el departamento y el estado.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/categorias.php';
requerirSesion();

$id = (int) pedir('id', 0);
$editando = $id > 0;
$categoria = null;

if ($editando) {
    $categoria = categoriaPorId($id);
    if (!$categoria) {
        flashError(t('categorias.no_encontrada'));
        redirigir(url('categorias/'));
    }
}

$valores = [
    'nombre' => '',
    'descripcion' => '',
    'departamento' => 'Computo',
    'activo' => 1,
];

if ($categoria) {
    foreach ($valores as $campo => $valor) {
        if (array_key_exists($campo, $categoria)) {
            $valores[$campo] = $categoria[$campo];
        }
    }
}

$errores = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificarCsrf();

    $valores['nombre'] = textoLimpio(post('nombre'), 80);
    $valores['descripcion'] = textoLimpio(post('descripcion'), 220);
    $valores['departamento'] = textoLimpio(post('departamento'), 20);
    $valores['activo'] = post('activo') ? 1 : 0;

    $errores = validarCategoria($valores, $id);

    if (empty($errores)) {
        if ($editando) {
            consulta(
                'UPDATE categorias SET nombre = :nombre, descripcion = :descripcion,
                        departamento = :departamento, activo = :activo WHERE id = :id',
                [
                    'nombre' => $valores['nombre'],
                    'descripcion' => $valores['descripcion'],
                    'departamento' => $valores['departamento'],
                    'activo' => (int) $valores['activo'],
                    'id' => $id,
                ]
            );
            flashExito(t('categorias.actualizada'));
        } else {
            consulta(
                'INSERT INTO categorias (nombre, descripcion, departamento, activo)
                 VALUES (:nombre, :descripcion, :departamento, :activo)',
                [
                    'nombre' => $valores['nombre'],
                    'descripcion' => $valores['descripcion'],
                    'departamento' => $valores['departamento'],
                    'activo' => (int) $valores['activo'],
                ]
            );
            flashExito(t('categorias.creada'));
        }
        redirigir(url('categorias/'));
    }

    if (!empty($errores)) {
        flashError(t('categorias.error_guardar'));
    }
}

$titulo_pagina = $editando ? t('categorias.editar') : t('categorias.nueva');
$pagina_activa = 'categorias';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('categorias/')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('categorias.volver')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e(t('categorias.titulo')) ?></p>
        <h1><?= e($titulo_pagina) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('categorias.subtitulo')) ?></p>
    </div>
</div>

<?php if (!empty($errores)): ?>
    <div class="aviso aviso-error" role="alert">
        <span class="aviso-icono"><?= icono('alerta') ?></span>
        <span class="aviso-texto"><?= e(t('validacion.general')) ?></span>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('categorias/form.php' . ($editando ? '?id=' . $id : ''))) ?>"
      class="formulario-diseno" data-validar>
    <?= csrfCampo() ?>

    <section class="seccion-formulario">
        <h2><?= e(t('categorias.form_titulo')) ?></h2>
        <p class="seccion-nota"><?= e(t('productos.form_texto')) ?></p>

        <div class="rejilla-campos">
            <div class="campo campo-completo<?= isset($errores['nombre']) ? ' con-error' : '' ?>">
                <label for="nombre"><?= e(t('categorias.nombre')) ?> *</label>
                <input type="text" name="nombre" id="nombre" value="<?= e($valores['nombre']) ?>" required minlength="3" maxlength="80">
                <span class="campo-error"<?= isset($errores['nombre']) ? '' : ' hidden' ?>><?= e(isset($errores['nombre']) ? $errores['nombre'] : '') ?></span>
            </div>

            <div class="campo campo-completo<?= isset($errores['descripcion']) ? ' con-error' : '' ?>">
                <label for="descripcion"><?= e(t('categorias.descripcion')) ?> *</label>
                <textarea name="descripcion" id="descripcion" rows="3" required minlength="10" maxlength="220"><?= e($valores['descripcion']) ?></textarea>
                <span class="campo-error"<?= isset($errores['descripcion']) ? '' : ' hidden' ?>><?= e(isset($errores['descripcion']) ? $errores['descripcion'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['departamento']) ? ' con-error' : '' ?>">
                <label for="departamento"><?= e(t('categorias.departamento')) ?> *</label>
                <select name="departamento" id="departamento" required>
                    <?php foreach (['Computo', 'Movil', 'Audio', 'Accesorios', 'Almacenamiento', 'Hogar'] as $departamento): ?>
                        <option value="<?= e($departamento) ?>"<?= $valores['departamento'] === $departamento ? ' selected' : '' ?>>
                            <?= e(t('departamento.' . $departamento)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="campo-error"<?= isset($errores['departamento']) ? '' : ' hidden' ?>><?= e(isset($errores['departamento']) ? $errores['departamento'] : '') ?></span>
            </div>

            <div class="campo-check">
                <input type="checkbox" name="activo" id="activo" value="1"<?= (int) $valores['activo'] === 1 ? ' checked' : '' ?>>
                <label for="activo"><?= e(t('categorias.activa')) ?></label>
            </div>
        </div>
    </section>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-primario">
            <?= icono('check') ?>
            <span><?= e($editando ? t('comun.guardar') : t('categorias.nueva')) ?></span>
        </button>
    </div>
</form>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
