<?php
/**
 * Encabezado comun del panel.
 * Recibe $titulo_pagina y $pagina_activa para marcar la seccion actual.
 */

if (!isset($titulo_pagina)) {
    $titulo_pagina = t('nav.panel');
}
if (!isset($pagina_activa)) {
    $pagina_activa = '';
}
if (!isset($usar_chart)) {
    $usar_chart = false;
}

$usuario = usuarioActual();
$temas = ['arena', 'marfil', 'negro'];
$idiomas = ['es', 'en'];
$tema = temaActual();
$idioma = idiomaActual();

$menu = [
    t('nav.principal') => [
        ['clave' => 'panel', 'texto' => t('nav.panel'), 'ruta' => 'index.php', 'icono' => 'panel'],
    ],
    t('nav.gestion') => [
        ['clave' => 'productos', 'texto' => t('nav.productos'), 'ruta' => 'productos/', 'icono' => 'caja'],
        ['clave' => 'categorias', 'texto' => t('nav.categorias'), 'ruta' => 'categorias/', 'icono' => 'etiqueta'],
        ['clave' => 'proveedores', 'texto' => t('nav.proveedores'), 'ruta' => 'proveedores/', 'icono' => 'camion'],
        ['clave' => 'reportes', 'texto' => t('nav.reportes'), 'ruta' => 'reportes/', 'icono' => 'grafica'],
    ],
    t('nav.sistema') => [],
];

if (esAdministrador()) {
    $menu[t('nav.sistema')][] = ['clave' => 'usuarios', 'texto' => t('nav.usuarios'), 'ruta' => 'usuarios/', 'icono' => 'usuarios'];
}
$menu[t('nav.sistema')][] = ['clave' => 'acerca', 'texto' => t('nav.acerca'), 'ruta' => 'acerca.php', 'icono' => 'info'];
?>
<!DOCTYPE html>
<html lang="<?= e($idioma) ?>" data-tema="<?= e($tema) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e(t('pie.descripcion')) ?>">
    <title><?= e($titulo_pagina) ?> | Petabyte</title>
    <link rel="stylesheet" href="<?= e(asset('vendor/bootstrap/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
    <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
</head>
<body>
<div class="aplicacion">
    <aside class="barra-lateral" id="barraLateral" aria-label="<?= e(t('nav.menu')) ?>">
        <div class="marca">
            <a href="<?= e(url('index.php')) ?>" class="marca-enlace">
                <span class="marca-nombre">Petabyte</span>
                <span class="marca-lema"><?= e(t('app.tagline')) ?></span>
            </a>
            <button type="button" class="boton-cerrar-menu" data-cerrar-menu aria-label="<?= e(t('nav.cerrar_menu')) ?>">
                <?= icono('cerrar') ?>
            </button>
        </div>

        <nav class="menu-lateral">
            <?php foreach ($menu as $grupo => $enlaces): ?>
                <?php if (empty($enlaces)) { continue; } ?>
                <div class="menu-grupo abierto">
                    <button type="button" class="menu-titulo" data-grupo-menu aria-expanded="true">
                        <span><?= e($grupo) ?></span>
                        <?= icono('derecha', 'icono-giro') ?>
                    </button>
                    <div class="menu-enlaces">
                        <?php foreach ($enlaces as $enlace): ?>
                            <a href="<?= e(url($enlace['ruta'])) ?>"
                               class="menu-enlace<?= $pagina_activa === $enlace['clave'] ? ' activo' : '' ?>"
                               <?= $pagina_activa === $enlace['clave'] ? 'aria-current="page"' : '' ?>>
                                <?= icono($enlace['icono']) ?>
                                <span><?= e($enlace['texto']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </nav>

        <div class="lateral-pie">
            <span><?= e(t('app.version')) ?></span>
            <span><?= e(t('app.identifier')) ?></span>
        </div>
    </aside>

    <div class="capa-menu" data-cerrar-menu hidden></div>

    <div class="contenido">
        <header class="barra-superior">
            <div class="barra-izquierda">
                <button type="button" class="boton-menu" data-abrir-menu aria-label="<?= e(t('nav.menu')) ?>" aria-controls="barraLateral">
                    <?= icono('menu') ?>
                </button>
                <div class="barra-titulo">
                    <span class="barra-seccion"><?= e($titulo_pagina) ?></span>
                </div>
            </div>

            <div class="barra-derecha">
                <form method="post" action="<?= e(url('preferencias.php')) ?>" class="selector-form">
                    <?= csrfCampo() ?>
                    <input type="hidden" name="accion" value="tema">
                    <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI'] ?? 'index.php') ?>">
                    <label class="selector-etiqueta" for="selectorTema"><?= e(t('tema.etiqueta')) ?></label>
                    <select name="tema" id="selectorTema" class="selector" onchange="this.form.submit()">
                        <?php foreach ($temas as $opcion): ?>
                            <option value="<?= e($opcion) ?>"<?= $tema === $opcion ? ' selected' : '' ?>><?= e(t('tema.' . $opcion)) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <noscript><button type="submit" class="boton boton-secundario boton-pequeno"><?= e(t('comun.aplicar')) ?></button></noscript>
                </form>

                <form method="post" action="<?= e(url('preferencias.php')) ?>" class="selector-form">
                    <?= csrfCampo() ?>
                    <input type="hidden" name="accion" value="idioma">
                    <input type="hidden" name="volver" value="<?= e($_SERVER['REQUEST_URI'] ?? 'index.php') ?>">
                    <label class="selector-etiqueta" for="selectorIdioma"><?= e(t('idioma.etiqueta')) ?></label>
                    <select name="idioma" id="selectorIdioma" class="selector" onchange="this.form.submit()">
                        <?php foreach ($idiomas as $opcion): ?>
                            <option value="<?= e($opcion) ?>"<?= $idioma === $opcion ? ' selected' : '' ?>><?= e(t('idioma.' . $opcion)) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <noscript><button type="submit" class="boton boton-secundario boton-pequeno"><?= e(t('comun.aplicar')) ?></button></noscript>
                </form>

                <a href="<?= e(url('acerca.php')) ?>" class="usuario-chip" title="<?= e($usuario['nombre']) ?>">
                    <?php if (!empty($usuario['foto'])): ?>
                        <img src="<?= e(imagenProducto($usuario['foto'])) ?>" alt="<?= e($usuario['nombre']) ?>" class="usuario-foto"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <span class="usuario-iniciales" style="display:none"><?= e(iniciales($usuario['nombre'])) ?></span>
                    <?php else: ?>
                        <span class="usuario-iniciales"><?= e(iniciales($usuario['nombre'])) ?></span>
                    <?php endif; ?>
                    <span class="usuario-datos">
                        <span class="usuario-nombre"><?= e($usuario['nombre']) ?></span>
                        <span class="usuario-rol"><?= e(rolEtiqueta($usuario['rol'])) ?></span>
                    </span>
                </a>

                <form method="post" action="<?= e(url('logout.php')) ?>" class="form-salir">
                    <?= csrfCampo() ?>
                    <button type="submit" class="boton-icono" title="<?= e(t('comun.cerrar_sesion')) ?>" aria-label="<?= e(t('comun.cerrar_sesion')) ?>">
                        <?= icono('salir') ?>
                    </button>
                </form>
            </div>
        </header>

        <main class="principal">
            <?php $mensajes = consumirFlash(); ?>
            <?php if (!empty($mensajes)): ?>
                <div class="avisos" role="status" aria-live="polite">
                    <?php foreach ($mensajes as $mensaje): ?>
                        <div class="aviso aviso-<?= e($mensaje['tipo']) ?>" data-aviso>
                            <span class="aviso-icono">
                                <?= icono($mensaje['tipo'] === 'exito' ? 'check' : ($mensaje['tipo'] === 'error' ? 'alerta' : 'info')) ?>
                            </span>
                            <span class="aviso-texto"><?= e($mensaje['texto']) ?></span>
                            <button type="button" class="aviso-cerrar" data-cerrar-aviso aria-label="<?= e(t('comun.cerrar')) ?>">
                                <?= icono('cerrar') ?>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
