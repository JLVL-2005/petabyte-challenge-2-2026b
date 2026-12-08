<?php
/**
 * Carga de imagenes del proyecto.
 * Reviso el tipo real del archivo, su tamano y el nombre antes de guardarlo
 * dentro de assets/img para no aceptar archivos peligrosos.
 */

function guardarImagenSubida($campo, $carpeta = 'perfil')
{
    if (!isset($_FILES[$campo]) || !is_array($_FILES[$campo])) {
        return [null, null];
    }

    $archivo = $_FILES[$campo];
    if (!isset($archivo['error']) || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        return [null, t('validacion.archivo_error')];
    }

    $maximo = (int) config('app.maximo_archivo', 2097152);
    if ((int) $archivo['size'] <= 0 || (int) $archivo['size'] > $maximo) {
        return [null, t('validacion.archivo_tamano')];
    }

    $permitidos = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $informacion = @getimagesize($archivo['tmp_name']);
    $tipo = $informacion && isset($informacion['mime']) ? $informacion['mime'] : '';
    if (!isset($permitidos[$tipo])) {
        return [null, t('validacion.archivo_tipo')];
    }

    $carpeta = preg_replace('/[^a-z0-9_-]/i', '', (string) $carpeta);
    if ($carpeta === '') {
        $carpeta = 'perfil';
    }

    $destinoDirectorio = PUBLIC_ROOT . '/assets/img/' . $carpeta;
    if (!is_dir($destinoDirectorio) && !@mkdir($destinoDirectorio, 0775, true)) {
        return [null, t('validacion.archivo_error')];
    }

    $nombre = 'imagen-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $permitidos[$tipo];
    $destino = $destinoDirectorio . '/' . $nombre;

    if (!@move_uploaded_file($archivo['tmp_name'], $destino)) {
        return [null, t('validacion.archivo_error')];
    }

    @chmod($destino, 0644);
    return ['assets/img/' . $carpeta . '/' . $nombre, null];
}
