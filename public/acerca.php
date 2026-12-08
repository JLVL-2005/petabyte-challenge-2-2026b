<?php
/**
 * Acerca de Petabyte.
 * Presento mi perfil de estudiante, los datos academicos, los aprendizajes
 * del proyecto y la reflexion personal. Desde esta pagina puedo cambiar mi
 * fotografia sin salir del sistema.
 */

require __DIR__ . '/../app/bootstrap.php';
require APP_ROOT . '/app/archivos.php';
requerirSesion();

$usuario = usuarioActual();
$erroresFoto = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verificarCsrf();

    $foto = textoLimpio(post('foto'), 300);

    list($rutaSubida, $errorSubida) = guardarImagenSubida('foto_archivo', 'perfil');
    if ($rutaSubida !== null) {
        $foto = $rutaSubida;
    }
    if ($errorSubida !== null) {
        $erroresFoto['foto'] = $errorSubida;
    }

    if ($foto !== '') {
        $esUrl = preg_match('#^https?://#i', $foto);
        $esRuta = preg_match('#^assets/img/[A-Za-z0-9._/-]+$#', $foto);
        if ((!$esUrl && !$esRuta) || strpos($foto, '..') !== false) {
            $erroresFoto['foto'] = t('acerca.foto_error');
        }
    } else {
        $erroresFoto['foto'] = t('acerca.foto_error');
    }

    if (empty($erroresFoto)) {
        consulta('UPDATE usuarios SET foto = :foto WHERE id = :id', [
            'foto' => $foto,
            'id' => (int) $usuario['id'],
        ]);
        flashExito(t('acerca.foto_exito'));
        redirigir(url('acerca.php'));
    }

    flashError(t('acerca.foto_error'));
}

$foto = !empty($usuario['foto']) ? $usuario['foto'] : 'assets/img/perfil/jose-luis.png';
$anio = date('Y');

$titulo_pagina = t('acerca.titulo');
$pagina_activa = 'acerca';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('index.php')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('acerca.volver')) ?></span>
</a>

<div class="acerca-hero">
    <div class="acerca-retrato">
        <img id="vistaRetrato" src="<?= e(imagenProducto($foto)) ?>" alt="<?= e(t('acerca.foto_alt')) ?>">
    </div>

    <div>
        <p class="sobrelinea"><?= e(t('acerca.kicker')) ?></p>
        <h1><?= e(t('acerca.nombre')) ?></h1>
        <p class="acerca-intro"><?= e(t('acerca.subtitulo')) ?></p>

        <dl class="acerca-datos">
            <div>
                <dt><?= e(t('acerca.carrera_label')) ?></dt>
                <dd><?= e(t('acerca.carrera')) ?></dd>
            </div>
            <div>
                <dt><?= e(t('acerca.universidad_label')) ?></dt>
                <dd><?= e(t('acerca.universidad')) ?></dd>
            </div>
            <div>
                <dt><?= e(t('acerca.semestre_label')) ?></dt>
                <dd><?= e(t('acerca.semestre')) ?></dd>
            </div>
            <div>
                <dt><?= e(t('acerca.materia_label')) ?></dt>
                <dd><?= e(t('acerca.materia')) ?></dd>
            </div>
            <div>
                <dt><?= e(t('acerca.profesor_label')) ?></dt>
                <dd><?= e(t('acerca.profesor')) ?></dd>
            </div>
            <div>
                <dt><?= e(t('acerca.perfil')) ?></dt>
                <dd><?= e($usuario['nombre']) ?></dd>
            </div>
        </dl>
    </div>
</div>

<div class="acerca-rejilla">
    <article class="acerca-articulo">
        <section>
            <h2><?= e(t('acerca.presentacion_titulo')) ?></h2>
            <p><?= e(t('acerca.presentacion')) ?></p>
        </section>

        <section>
            <h2><?= e(t('acerca.intereses_titulo')) ?></h2>
            <ul>
                <li><?= e(t('acerca.interes_1')) ?></li>
                <li><?= e(t('acerca.interes_2')) ?></li>
                <li><?= e(t('acerca.interes_3')) ?></li>
                <li><?= e(t('acerca.interes_4')) ?></li>
            </ul>
        </section>

        <section>
            <h2><?= e(t('acerca.pasatiempos_titulo')) ?></h2>
            <ul>
                <li><?= e(t('acerca.pasatiempo_1')) ?></li>
                <li><?= e(t('acerca.pasatiempo_2')) ?></li>
                <li><?= e(t('acerca.pasatiempo_3')) ?></li>
                <li><?= e(t('acerca.pasatiempo_4')) ?></li>
            </ul>
        </section>

        <section>
            <h2><?= e(t('acerca.aspiraciones_titulo')) ?></h2>
            <p><?= e(t('acerca.aspiraciones')) ?></p>
        </section>

        <section>
            <h2><?= e(t('acerca.materia_titulo')) ?></h2>
            <p><?= e(t('acerca.importancia')) ?></p>
        </section>

        <section>
            <h2><?= e(t('acerca.conocimientos_titulo')) ?></h2>
            <ul>
                <li><?= e(t('acerca.conocimiento_1')) ?></li>
                <li><?= e(t('acerca.conocimiento_2')) ?></li>
                <li><?= e(t('acerca.conocimiento_3')) ?></li>
            </ul>
        </section>

        <section>
            <h2><?= e(t('acerca.reflexion_titulo')) ?></h2>
            <p><?= e(t('acerca.reflexion_p1')) ?></p>
            <p><?= e(t('acerca.reflexion_p2')) ?></p>
        </section>
    </article>

    <aside class="acerca-lateral">
        <div class="ficha-acerca">
            <h3><?= e(t('acerca.foto_cambiar')) ?></h3>
            <p><?= e(t('acerca.foto_ayuda')) ?></p>

            <?php if (!empty($erroresFoto['foto'])): ?>
                <div class="aviso aviso-error" role="alert">
                    <span class="aviso-texto"><?= e($erroresFoto['foto']) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('acerca.php')) ?>" class="foto-form" enctype="multipart/form-data">
                <?= csrfCampo() ?>
                <div class="campo">
                    <label for="foto"><?= e(t('acerca.foto_url')) ?></label>
                    <input type="text" name="foto" id="foto" value="<?= e($usuario['foto']) ?>" maxlength="300">
                </div>
                <div class="campo">
                    <label for="foto_archivo"><?= e(t('acerca.foto_archivo')) ?></label>
                    <input type="file" name="foto_archivo" id="foto_archivo" accept="image/jpeg,image/png,image/webp"
                           data-vista-previa="#vistaRetrato">
                </div>
                <button type="submit" class="boton boton-secundario boton-ancho">
                    <?= icono('imagen') ?>
                    <span><?= e(t('acerca.foto_actualizar')) ?></span>
                </button>
            </form>
        </div>

        <div class="ficha-acerca">
            <h3><?= e(t('acerca.proyecto_titulo')) ?></h3>
            <dl class="lista-datos">
                <div>
                    <dt><?= e(t('acerca.version')) ?></dt>
                    <dd><?= e(t('app.version')) ?></dd>
                </div>
                <div>
                    <dt><?= e(t('acerca.identificador')) ?></dt>
                    <dd><?= e(t('app.identifier')) ?></dd>
                </div>
                <div>
                    <dt><?= e(t('acerca.anio')) ?></dt>
                    <dd><?= e($anio) ?></dd>
                </div>
                <div>
                    <dt><?= e(t('acerca.repositorio')) ?></dt>
                    <dd>
                        <a href="<?= e(config('app.repositorio')) ?>" target="_blank" rel="noopener">
                            <?= e(config('app.repositorio')) ?>
                        </a>
                    </dd>
                </div>
            </dl>
        </div>

        <div class="declaracion">
            <small><?= e(t('acerca.declaracion_titulo')) ?></small>
            <p><?= e(t('acerca.declaracion_es')) ?></p>
            <p><?= e(t('acerca.declaracion_en')) ?></p>
        </div>
    </aside>
</div>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
