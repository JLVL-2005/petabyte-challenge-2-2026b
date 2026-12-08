        </main>

        <footer class="pie">
            <div class="pie-texto">
                <span class="pie-marca">Petabyte</span>
                <span><?= e(t('pie.autor')) ?></span>
                <span><?= e(t('app.version')) ?></span>
                <span><?= e(t('pie.anio')) ?></span>
                <span><?= e(t('app.identifier')) ?></span>
            </div>
            <div class="pie-aviso"><?= e(t('pie.aviso')) ?></div>
        </footer>
    </div>
</div>

<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" id="formEliminar">
                <?= csrfCampo() ?>
                <div class="modal-header">
                    <h2 class="modal-title" id="modalEliminarTitulo"><?= e(t('comun.confirmar_eliminar')) ?></h2>
                    <button type="button" class="boton-cerrar-modal" data-bs-dismiss="modal" aria-label="<?= e(t('comun.cerrar')) ?>">
                        <?= icono('cerrar') ?>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="modalEliminarTexto"><?= e(t('comun.eliminar_aviso')) ?></p>
                    <p class="modal-nota"><?= e(t('comun.eliminar_nota')) ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="boton boton-secundario" data-bs-dismiss="modal"><?= e(t('comun.cancelar')) ?></button>
                    <button type="submit" class="boton boton-peligro" id="modalEliminarBoton"><?= e(t('comun.eliminar')) ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
window.PETABYTE = {
    idioma: <?= json_encode(idiomaActual(), JSON_UNESCAPED_UNICODE) ?>,
    urlBase: <?= json_encode(URL_BASE, JSON_UNESCAPED_UNICODE) ?>,
    mensajes: {
        confirmarEliminar: <?= json_encode(t('comun.confirmar_eliminar'), JSON_UNESCAPED_UNICODE) ?>,
        eliminarAviso: <?= json_encode(t('comun.eliminar_aviso'), JSON_UNESCAPED_UNICODE) ?>,
        cargando: <?= json_encode(t('comun.cargando'), JSON_UNESCAPED_UNICODE) ?>,
        errorGeneral: <?= json_encode(t('comun.error_general'), JSON_UNESCAPED_UNICODE) ?>,
        sinDatos: <?= json_encode(t('comun.sin_datos'), JSON_UNESCAPED_UNICODE) ?>,
        productos: <?= json_encode(t('panel.grafica_unidades'), JSON_UNESCAPED_UNICODE) ?>,
        errorPanel: <?= json_encode(t('panel.error'), JSON_UNESCAPED_UNICODE) ?>,
        campoObligatorio: <?= json_encode(t('validacion.requerido'), JSON_UNESCAPED_UNICODE) ?>,
        correoInvalido: <?= json_encode(t('validacion.correo'), JSON_UNESCAPED_UNICODE) ?>,
        numeroInvalido: <?= json_encode(t('validacion.numero'), JSON_UNESCAPED_UNICODE) ?>,
        valorMinimo: <?= json_encode(t('validacion.minimo'), JSON_UNESCAPED_UNICODE) ?>,
        valorMaximo: <?= json_encode(t('validacion.maximo'), JSON_UNESCAPED_UNICODE) ?>,
        caracteresMinimos: <?= json_encode(t('validacion.caracteres'), JSON_UNESCAPED_UNICODE) ?>,
        formatoInvalido: <?= json_encode(t('validacion.formato'), JSON_UNESCAPED_UNICODE) ?>,
        clavesDistintas: <?= json_encode(t('validacion.contrasena_distinta'), JSON_UNESCAPED_UNICODE) ?>
    }
};
</script>
<script src="<?= e(asset('vendor/bootstrap/bootstrap.bundle.min.js')) ?>"></script>
<?php if ($usar_chart): ?>
<script src="<?= e(asset('vendor/chartjs/chart.umd.min.js')) ?>"></script>
<?php endif; ?>
<script src="<?= e(asset('js/app.js')) ?>"></script>
<?php if ($usar_chart): ?>
<script src="<?= e(asset('js/panel.js')) ?>"></script>
<?php endif; ?>
</body>
</html>
