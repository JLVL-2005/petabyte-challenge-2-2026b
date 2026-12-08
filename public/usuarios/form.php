<?php
/**
 * Formulario de usuarios.
 * Solo el administrador entra aqui. Genero el hash de la contrasena y evito
 * que el sistema se quede sin un administrador activo.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/usuarios.php';
require APP_ROOT . '/app/archivos.php';
requerirAdministrador();

$id = (int) pedir('id', 0);
$editando = $id > 0;
$usuarioFila = null;
$propio = usuarioActual();

if ($editando) {
    $usuarioFila = usuarioPorId($id);
    if (!$usuarioFila) {
        flashError(t('usuarios.no_encontrado'));
        redirigir(url('usuarios/'));
    }
}

$valores = [
    'nombre' => '',
    'usuario' => '',
    'correo' => '',
    'rol' => 'usuario',
    'foto' => '',
    'activo' => 1,
    'contrasena' => '',
    'confirmar_contrasena' => '',
];

if ($usuarioFila) {
    foreach ($valores as $campo => $valor) {
        if (array_key_exists($campo, $usuarioFila)) {
            $valores[$campo] = $usuarioFila[$campo];
        }
    }
}

$errores = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificarCsrf();

    $valores['nombre'] = textoLimpio(post('nombre'), 100);
    $valores['usuario'] = textoLimpio(post('usuario'), 40);
    $valores['correo'] = textoLimpio(post('correo'), 120);
    $valores['rol'] = textoLimpio(post('rol'), 20);
    $valores['foto'] = textoLimpio(post('foto'), 300);
    $valores['activo'] = post('activo') ? 1 : 0;
    $valores['contrasena'] = (string) post('contrasena');
    $valores['confirmar_contrasena'] = (string) post('confirmar_contrasena');

    list($rutaSubida, $errorSubida) = guardarImagenSubida('foto_archivo', 'perfil');
    if ($rutaSubida !== null) {
        $valores['foto'] = $rutaSubida;
    }
    if ($errorSubida !== null) {
        $errores['foto'] = $errorSubida;
    }

    $errores = array_merge($errores, validarUsuario($valores, $id, !$editando));

    if ($editando && $usuarioFila['rol'] === 'administrador' && (int) $usuarioFila['activo'] === 1) {
        $sigueSiendoAdmin = $valores['rol'] === 'administrador' && (int) $valores['activo'] === 1;
        if (!$sigueSiendoAdmin && contarAdministradores($id) === 0) {
            $errores['rol'] = t('usuarios.eliminar_ultimo_admin');
        }
    }

    if (empty($errores)) {
        if ($editando) {
            consulta(
                'UPDATE usuarios SET nombre = :nombre, usuario = :usuario, correo = :correo,
                        rol = :rol, foto = :foto, activo = :activo WHERE id = :id',
                [
                    'nombre' => $valores['nombre'],
                    'usuario' => $valores['usuario'],
                    'correo' => $valores['correo'],
                    'rol' => $valores['rol'],
                    'foto' => $valores['foto'] !== '' ? $valores['foto'] : null,
                    'activo' => (int) $valores['activo'],
                    'id' => $id,
                ]
            );
            if ($valores['contrasena'] !== '') {
                consulta(
                    'UPDATE usuarios SET contrasena = :clave WHERE id = :id',
                    ['clave' => password_hash($valores['contrasena'], PASSWORD_DEFAULT), 'id' => $id]
                );
            }
            if ((int) $propio['id'] === $id) {
                $_SESSION['usuario_nombre'] = $valores['nombre'];
                $_SESSION['usuario_rol'] = $valores['rol'];
            }
            flashExito(t('usuarios.actualizado'));
        } else {
            consulta(
                'INSERT INTO usuarios (nombre, usuario, correo, contrasena, rol, foto, activo)
                 VALUES (:nombre, :usuario, :correo, :contrasena, :rol, :foto, :activo)',
                [
                    'nombre' => $valores['nombre'],
                    'usuario' => $valores['usuario'],
                    'correo' => $valores['correo'],
                    'contrasena' => password_hash($valores['contrasena'], PASSWORD_DEFAULT),
                    'rol' => $valores['rol'],
                    'foto' => $valores['foto'] !== '' ? $valores['foto'] : null,
                    'activo' => (int) $valores['activo'],
                ]
            );
            flashExito(t('usuarios.creado'));
        }
        redirigir(url('usuarios/'));
    }

    if (!empty($errores)) {
        flashError(t('usuarios.error_guardar'));
    }
}

$titulo_pagina = $editando ? t('usuarios.editar') : t('usuarios.nuevo');
$pagina_activa = 'usuarios';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('usuarios/')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('usuarios.volver')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e(t('usuarios.titulo')) ?></p>
        <h1><?= e($titulo_pagina) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('usuarios.permisos_texto')) ?></p>
    </div>
</div>

<?php if (!empty($errores)): ?>
    <div class="aviso aviso-error" role="alert">
        <span class="aviso-icono"><?= icono('alerta') ?></span>
        <span class="aviso-texto"><?= e(t('validacion.general')) ?></span>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('usuarios/form.php' . ($editando ? '?id=' . $id : ''))) ?>"
      class="formulario-diseno" data-validar enctype="multipart/form-data">
    <?= csrfCampo() ?>

    <section class="seccion-formulario">
        <h2><?= e(t('usuarios.form_titulo')) ?></h2>
        <p class="seccion-nota"><?= e(t('productos.form_texto')) ?></p>

        <div class="rejilla-campos">
            <div class="campo campo-completo<?= isset($errores['nombre']) ? ' con-error' : '' ?>">
                <label for="nombre"><?= e(t('usuarios.nombre')) ?> *</label>
                <input type="text" name="nombre" id="nombre" value="<?= e($valores['nombre']) ?>" required minlength="3" maxlength="100">
                <span class="campo-error"<?= isset($errores['nombre']) ? '' : ' hidden' ?>><?= e(isset($errores['nombre']) ? $errores['nombre'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['usuario']) ? ' con-error' : '' ?>">
                <label for="usuario"><?= e(t('usuarios.usuario')) ?> *</label>
                <input type="text" name="usuario" id="usuario" value="<?= e($valores['usuario']) ?>" required
                       pattern="[A-Za-z0-9._-]{3,40}" maxlength="40">
                <span class="campo-error"<?= isset($errores['usuario']) ? '' : ' hidden' ?>><?= e(isset($errores['usuario']) ? $errores['usuario'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['correo']) ? ' con-error' : '' ?>">
                <label for="correo"><?= e(t('usuarios.correo')) ?> *</label>
                <input type="email" name="correo" id="correo" value="<?= e($valores['correo']) ?>" required maxlength="120">
                <span class="campo-error"<?= isset($errores['correo']) ? '' : ' hidden' ?>><?= e(isset($errores['correo']) ? $errores['correo'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['rol']) ? ' con-error' : '' ?>">
                <label for="rol"><?= e(t('usuarios.rol')) ?> *</label>
                <select name="rol" id="rol" required>
                    <option value="administrador"<?= $valores['rol'] === 'administrador' ? ' selected' : '' ?>><?= e(t('rol.administrador')) ?></option>
                    <option value="usuario"<?= $valores['rol'] === 'usuario' ? ' selected' : '' ?>><?= e(t('rol.usuario')) ?></option>
                </select>
                <span class="campo-error"<?= isset($errores['rol']) ? '' : ' hidden' ?>><?= e(isset($errores['rol']) ? $errores['rol'] : '') ?></span>
            </div>

            <div class="campo-check">
                <input type="checkbox" name="activo" id="activo" value="1"<?= (int) $valores['activo'] === 1 ? ' checked' : '' ?>>
                <label for="activo"><?= e(t('usuarios.activo')) ?></label>
            </div>
        </div>
    </section>

    <section class="seccion-formulario">
        <h2><?= e(t('comun.contrasena')) ?></h2>
        <p class="seccion-nota"><?= e(t('usuarios.contrasena_ayuda')) ?></p>

        <div class="rejilla-campos">
            <div class="campo<?= isset($errores['contrasena']) ? ' con-error' : '' ?>">
                <label for="contrasena"><?= e(t('usuarios.contrasena')) ?><?= $editando ? '' : ' *' ?></label>
                <input type="password" name="contrasena" id="contrasena" minlength="8"
                       autocomplete="new-password"<?= $editando ? '' : ' required' ?> data-clave>
                <span class="campo-error"<?= isset($errores['contrasena']) ? '' : ' hidden' ?>><?= e(isset($errores['contrasena']) ? $errores['contrasena'] : '') ?></span>
            </div>

            <div class="campo<?= isset($errores['confirmar_contrasena']) ? ' con-error' : '' ?>">
                <label for="confirmar_contrasena"><?= e(t('usuarios.confirmar_contrasena')) ?><?= $editando ? '' : ' *' ?></label>
                <input type="password" name="confirmar_contrasena" id="confirmar_contrasena" minlength="8"
                       autocomplete="new-password"<?= $editando ? '' : ' required' ?> data-confirmar-clave>
                <span class="campo-error"<?= isset($errores['confirmar_contrasena']) ? '' : ' hidden' ?>><?= e(isset($errores['confirmar_contrasena']) ? $errores['confirmar_contrasena'] : '') ?></span>
            </div>
        </div>
    </section>

    <section class="seccion-formulario">
        <h2><?= e(t('usuarios.foto')) ?></h2>
        <p class="seccion-nota"><?= e(t('acerca.foto_ayuda')) ?></p>

        <div class="rejilla-campos">
            <div class="campo<?= isset($errores['foto']) ? ' con-error' : '' ?>">
                <label for="foto"><?= e(t('acerca.foto_url')) ?></label>
                <input type="text" name="foto" id="foto" value="<?= e($valores['foto']) ?>" maxlength="300">
                <span class="campo-error"<?= isset($errores['foto']) ? '' : ' hidden' ?>><?= e(isset($errores['foto']) ? $errores['foto'] : '') ?></span>
            </div>

            <div class="campo">
                <label for="foto_archivo"><?= e(t('comun.subir')) ?></label>
                <input type="file" name="foto_archivo" id="foto_archivo" accept="image/jpeg,image/png,image/webp"
                       data-vista-previa="#vistaFoto">
            </div>

            <div class="campo campo-completo">
                <img id="vistaFoto" class="vista-previa" src="<?= e($valores['foto'] !== '' ? imagenProducto($valores['foto']) : asset('img/productos/sin-imagen.svg')) ?>"
                     alt="<?= e(t('usuarios.foto')) ?>">
            </div>
        </div>
    </section>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-primario">
            <?= icono('check') ?>
            <span><?= e($editando ? t('comun.guardar') : t('usuarios.nuevo')) ?></span>
        </button>
    </div>
</form>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
