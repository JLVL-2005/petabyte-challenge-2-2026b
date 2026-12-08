<?php
/**
 * Pantalla de acceso.
 * Valida el formulario en el servidor, limita los intentos fallidos y
 * conserva el destino que la persona queria visitar.
 */

require __DIR__ . '/../app/bootstrap.php';

if (estaAutenticado()) {
    redirigir(url('index.php'));
}

$error = '';
$identificador = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $identificador = texto(post('identificador'));
    $clave = (string) post('contrasena');

    if ($identificador === '' || $clave === '') {
        $error = t('login.error_vacio');
    } else {
        $resultado = iniciarSesion($identificador, $clave);
        if ($resultado['ok']) {
            flashExito($resultado['mensaje']);
            redirigir(destinoDespuesDeLogin());
        }
        $error = $resultado['mensaje'];
    }
}

$tema = temaActual();
$idioma = idiomaActual();
?>
<!DOCTYPE html>
<html lang="<?= e($idioma) ?>" data-tema="<?= e($tema) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(t('login.titulo')) ?> | Petabyte</title>
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
</head>
<body class="cuerpo-acceso">
<main class="acceso-pagina">
    <section class="acceso-presentacion">
        <div class="acceso-marca">
            <span class="marca-nombre">Petabyte</span>
            <span class="marca-lema"><?= e(t('app.tagline')) ?></span>
        </div>
        <div class="acceso-texto">
            <p class="sobrelinea"><?= e(t('app.materia')) ?></p>
            <h1><?= e(t('login.titulo')) ?></h1>
            <p><?= e(t('login.subtitulo')) ?></p>
        </div>
        <div class="acceso-pie">
            <span><?= e(t('pie.autor')) ?></span>
            <span><?= e(t('app.version')) ?></span>
            <span><?= e(t('pie.anio')) ?></span>
        </div>
    </section>

    <section class="acceso-formulario">
        <div class="acceso-preferencias">
            <form method="post" action="<?= e(url('preferencias.php')) ?>" class="selector-form">
                <?= csrfCampo() ?>
                <input type="hidden" name="accion" value="tema">
                <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI'] ?? 'login.php') ?>">
                <label class="selector-etiqueta" for="selectorTema"><?= e(t('tema.etiqueta')) ?></label>
                <select name="tema" id="selectorTema" class="selector" onchange="this.form.submit()">
                    <?php foreach (['arena', 'marfil', 'negro'] as $opcion): ?>
                        <option value="<?= e($opcion) ?>"<?= $tema === $opcion ? ' selected' : '' ?>><?= e(t('tema.' . $opcion)) ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="boton boton-secundario boton-pequeno"><?= e(t('comun.aplicar')) ?></button></noscript>
            </form>
            <form method="post" action="<?= e(url('preferencias.php')) ?>" class="selector-form">
                <?= csrfCampo() ?>
                <input type="hidden" name="accion" value="idioma">
                <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI'] ?? 'login.php') ?>">
                <label class="selector-etiqueta" for="selectorIdioma"><?= e(t('idioma.etiqueta')) ?></label>
                <select name="idioma" id="selectorIdioma" class="selector" onchange="this.form.submit()">
                    <?php foreach (['es', 'en'] as $opcion): ?>
                        <option value="<?= e($opcion) ?>"<?= $idioma === $opcion ? ' selected' : '' ?>><?= e(t('idioma.' . $opcion)) ?></option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit" class="boton boton-secundario boton-pequeno"><?= e(t('comun.aplicar')) ?></button></noscript>
            </form>
        </div>

        <div class="acceso-caja">
            <p class="sobrelinea"><?= e(t('login.titulo')) ?></p>
            <h2><?= e(t('comun.bienvenido')) ?></h2>

            <?php $mensajes = consumirFlash(); ?>
            <?php foreach ($mensajes as $mensaje): ?>
                <div class="aviso aviso-<?= e($mensaje['tipo']) ?>">
                    <?= icono($mensaje['tipo'] === 'exito' ? 'check' : 'info') ?>
                    <span><?= e($mensaje['texto']) ?></span>
                </div>
            <?php endforeach; ?>

            <?php if ($error !== ''): ?>
                <div class="aviso aviso-error" role="alert">
                    <?= icono('alerta') ?>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= e(url('login.php')) ?>" class="formulario-acceso" novalidate>
                <?= csrfCampo() ?>
                <div class="campo">
                    <label for="identificador"><?= e(t('login.usuario')) ?></label>
                    <input type="text" id="identificador" name="identificador" value="<?= e($identificador) ?>"
                           autocomplete="username" required maxlength="120" autofocus>
                    <p class="campo-error" data-error-para="identificador" hidden><?= e(t('validacion.requerido')) ?></p>
                </div>
                <div class="campo">
                    <label for="contrasena"><?= e(t('login.contrasena')) ?></label>
                    <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" required>
                    <p class="campo-error" data-error-para="contrasena" hidden><?= e(t('validacion.requerido')) ?></p>
                </div>
                <button type="submit" class="boton boton-primario boton-ancho"><?= e(t('login.entrar')) ?></button>
            </form>

            <div class="acceso-demo">
                <p class="sobrelinea"><?= e(t('login.demo_titulo')) ?></p>
                <p class="demo-texto"><?= e(t('login.demo_texto')) ?></p>
                <dl class="demo-lista">
                    <div>
                        <dt><?= e(t('login.demo_admin')) ?></dt>
                        <dd>admin / Petabyte2026!</dd>
                    </div>
                    <div>
                        <dt><?= e(t('login.demo_usuario')) ?></dt>
                        <dd>usuario / Usuario2026!</dd>
                    </div>
                </dl>
            </div>

            <p class="acceso-aviso"><?= e(t('login.aviso')) ?></p>
        </div>
    </section>
</main>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
