<?php
/**
 * Lista de usuarios del sistema.
 * Este modulo es exclusivo del rol administrador. El usuario comun nunca
 * entra aqui porque el permiso se comprueba antes de cargar la pagina.
 */

require __DIR__ . '/../../app/bootstrap.php';
require APP_ROOT . '/app/usuarios.php';
requerirAdministrador();

$filtros = filtrosUsuarios($_GET);
$total = contarUsuarios($filtros);
$totalPaginas = max(1, (int) ceil($total / $filtros['por_pagina']));
if ($filtros['pagina'] > $totalPaginas) {
    $filtros['pagina'] = $totalPaginas;
}
$usuarios = $total > 0 ? listarUsuarios($filtros) : [];

$desde = $total === 0 ? 0 : (($filtros['pagina'] - 1) * $filtros['por_pagina']) + 1;
$hasta = min($total, $filtros['pagina'] * $filtros['por_pagina']);
$propio = usuarioActual();

function enlaceUsuarios($filtros, $pagina)
{
    $parametros = $filtros;
    $parametros['pagina'] = $pagina;
    return url('usuarios/?' . http_build_query($parametros));
}

$titulo_pagina = t('usuarios.titulo');
$pagina_activa = 'usuarios';
require APP_ROOT . '/app/vistas/header.php';
?>

<a class="enlace-volver" href="<?= e(url('index.php')) ?>">
    <?= icono('volver') ?>
    <span><?= e(t('comun.volver_panel')) ?></span>
</a>

<div class="cabecera-pagina">
    <div class="cabecera-texto">
        <p class="sobrelinea"><?= e(t('nav.sistema')) ?></p>
        <h1><?= e(t('usuarios.titulo')) ?></h1>
        <p class="cabecera-descripcion"><?= e(t('usuarios.subtitulo')) ?></p>
    </div>
    <div class="acciones-pagina">
        <a class="boton boton-primario" href="<?= e(url('usuarios/form.php')) ?>">
            <?= icono('mas') ?>
            <span><?= e(t('usuarios.nuevo')) ?></span>
        </a>
    </div>
</div>

<form method="get" action="<?= e(url('usuarios/')) ?>" class="toolbar">
    <div class="campo campo-busqueda">
        <label for="busqueda"><?= e(t('comun.buscar')) ?></label>
        <input type="text" name="q" id="busqueda" value="<?= e($filtros['q']) ?>"
               placeholder="<?= e(t('usuarios.buscar')) ?>" maxlength="80">
    </div>

    <div class="campo">
        <label for="filtroRol"><?= e(t('usuarios.filtro_rol')) ?></label>
        <select name="rol" id="filtroRol">
            <option value=""><?= e(t('comun.todos')) ?></option>
            <option value="administrador"<?= $filtros['rol'] === 'administrador' ? ' selected' : '' ?>><?= e(t('rol.administrador')) ?></option>
            <option value="usuario"<?= $filtros['rol'] === 'usuario' ? ' selected' : '' ?>><?= e(t('rol.usuario')) ?></option>
        </select>
    </div>

    <div class="campo">
        <label for="porPagina"><?= e(t('comun.por_pagina')) ?></label>
        <select name="por_pagina" id="porPagina">
            <?php foreach ([10, 25, 50] as $cantidad): ?>
                <option value="<?= $cantidad ?>"<?= $filtros['por_pagina'] === $cantidad ? ' selected' : '' ?>><?= $cantidad ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="toolbar-acciones">
        <button type="submit" class="boton boton-primario">
            <?= icono('filtro') ?>
            <span><?= e(t('comun.filtrar')) ?></span>
        </button>
        <a class="enlace-suave" href="<?= e(url('usuarios/')) ?>"><?= e(t('comun.limpiar')) ?></a>
    </div>
</form>

<div class="barra-resultados">
    <span><strong><?= e(t('usuarios.contador', ['total' => numero($total)])) ?></strong></span>
    <?php if ($total > 0): ?>
        <span><?= e(t('paginacion.mostrando', ['desde' => $desde, 'hasta' => $hasta, 'total' => numero($total)])) ?></span>
    <?php endif; ?>
</div>

<?php if ($total === 0): ?>
    <section class="vacio">
        <?= icono('usuarios') ?>
        <h2><?= e(t('usuarios.sin_resultados')) ?></h2>
        <p><?= e(t('comun.limpiar')) ?></p>
        <a class="boton boton-secundario" href="<?= e(url('usuarios/')) ?>"><?= e(t('comun.limpiar')) ?></a>
    </section>
<?php else: ?>
    <div class="tabla-principal">
        <div class="tabla-envoltura">
            <table class="tabla">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('comun.nombre')) ?></th>
                        <th scope="col"><?= e(t('comun.usuario')) ?></th>
                        <th scope="col"><?= e(t('comun.correo')) ?></th>
                        <th scope="col"><?= e(t('comun.rol')) ?></th>
                        <th scope="col"><?= e(t('comun.estado')) ?></th>
                        <th scope="col"><?= e(t('usuarios.ultimo_acceso')) ?></th>
                        <th scope="col" class="columna-acciones"><?= e(t('comun.acciones')) ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuarioFila): ?>
                        <?php $esPropio = (int) $usuarioFila['id'] === (int) $propio['id']; ?>
                        <tr>
                            <td>
                                <span class="celda-producto">
                                    <?php if (!empty($usuarioFila['foto'])): ?>
                                        <img src="<?= e(imagenProducto($usuarioFila['foto'])) ?>" alt="" loading="lazy">
                                    <?php else: ?>
                                        <span class="usuario-iniciales"><?= e(iniciales($usuarioFila['nombre'])) ?></span>
                                    <?php endif; ?>
                                    <span class="celda-texto">
                                        <span class="celda-nombre"><?= e($usuarioFila['nombre']) ?></span>
                                        <?php if ($esPropio): ?><small class="celda-fecha"><?= e(t('usuarios.sesion_actual')) ?></small><?php endif; ?>
                                    </span>
                                </span>
                            </td>
                            <td><?= e($usuarioFila['usuario']) ?></td>
                            <td><?= e($usuarioFila['correo']) ?></td>
                            <td>
                                <span class="etiqueta-estado <?= $usuarioFila['rol'] === 'administrador' ? 'estado-nuevo' : 'estado-usado' ?>">
                                    <?= e(rolEtiqueta($usuarioFila['rol'])) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ((int) $usuarioFila['activo'] === 1): ?>
                                    <span class="etiqueta-estado estado-nuevo"><?= e(t('comun.activo')) ?></span>
                                <?php else: ?>
                                    <span class="etiqueta-estado estado-usado"><?= e(t('comun.inactivo')) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= e($usuarioFila['ultimo_acceso'] ? fechaHora($usuarioFila['ultimo_acceso']) : t('comun.ninguno')) ?></td>
                            <td>
                                <div class="acciones-tabla">
                                    <a class="accion-icono" href="<?= e(url('usuarios/form.php?id=' . (int) $usuarioFila['id'])) ?>"
                                       title="<?= e(t('comun.editar')) ?>" aria-label="<?= e(t('comun.editar')) ?>">
                                        <?= icono('editar') ?>
                                    </a>
                                    <?php if (!$esPropio && !($usuarioFila['rol'] === 'administrador' && (int) $usuarioFila['activo'] === 1 && contarAdministradores((int) $usuarioFila['id']) === 0)): ?>
                                        <button type="button" class="accion-icono peligro" data-eliminar="<?= e(url('usuarios/eliminar.php')) ?>"
                                                data-nombre="<?= e($usuarioFila['nombre']) ?>"
                                                data-mensaje="<?= e(t('usuarios.eliminar_texto')) ?>"
                                                title="<?= e(t('comun.eliminar')) ?>" aria-label="<?= e(t('comun.eliminar')) ?>">
                                            <?= icono('eliminar') ?>
                                        </button>
                                    <?php else: ?>
                                        <span class="accion-icono deshabilitado" title="<?= e(t('usuarios.no_puedes_eliminar')) ?>">
                                            <?= icono('candado') ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="paginacion">
            <span><?= e(t('paginacion.pagina_de', ['pagina' => $filtros['pagina'], 'total' => $totalPaginas])) ?></span>
            <div class="paginacion-enlaces">
                <a class="pagina-enlace<?= $filtros['pagina'] <= 1 ? ' deshabilitado' : '' ?>"
                   href="<?= e(enlaceUsuarios($filtros, max(1, $filtros['pagina'] - 1))) ?>"><?= icono('izquierda') ?></a>

                <?php
                $inicio = max(1, $filtros['pagina'] - 2);
                $fin = min($totalPaginas, $inicio + 4);
                $inicio = max(1, $fin - 4);
                ?>
                <?php for ($pagina = $inicio; $pagina <= $fin; $pagina++): ?>
                    <a class="pagina-enlace<?= $pagina === $filtros['pagina'] ? ' activo' : '' ?>"
                       href="<?= e(enlaceUsuarios($filtros, $pagina)) ?>"><?= $pagina ?></a>
                <?php endfor; ?>

                <a class="pagina-enlace<?= $filtros['pagina'] >= $totalPaginas ? ' deshabilitado' : '' ?>"
                   href="<?= e(enlaceUsuarios($filtros, min($totalPaginas, $filtros['pagina'] + 1))) ?>"><?= icono('derecha') ?></a>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require APP_ROOT . '/app/vistas/footer.php'; ?>
