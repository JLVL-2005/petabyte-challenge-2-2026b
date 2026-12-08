<?php
/**
 * Funciones de apoyo que uso en todas las paginas.
 * Aqui concentro el escape de texto, la construccion de rutas, los avisos
 * y los iconos para no repetir codigo en cada modulo.
 */

function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config($clave, $defecto = null)
{
    $partes = explode('.', $clave);
    $valor = $GLOBALS['config'];
    foreach ($partes as $parte) {
        if (!is_array($valor) || !array_key_exists($parte, $valor)) {
            return $defecto;
        }
        $valor = $valor[$parte];
    }
    return $valor;
}

function url($ruta = '')
{
    $base = defined('URL_BASE') ? URL_BASE : '';
    return $base . '/' . ltrim($ruta, '/');
}

function asset($ruta)
{
    return url('assets/' . ltrim($ruta, '/'));
}

function redirigir($ruta)
{
    header('Location: ' . $ruta);
    exit;
}

function volverSeguro($destino, $defecto = 'index.php')
{
    $destino = trim((string) $destino);
    if ($destino === '' || strpos($destino, '//') === 0 || strpos($destino, '\\') !== false) {
        return url($defecto);
    }
    if (strpos($destino, "\n") !== false || strpos($destino, "\r") !== false) {
        return url($defecto);
    }
    $partes = parse_url($destino);
    if ($partes === false || isset($partes['host'])) {
        return url($defecto);
    }
    if (substr($destino, 0, 1) !== '/') {
        return url($destino);
    }
    return $destino;
}

function cookiePath()
{
    return URL_BASE === '' ? '/' : URL_BASE;
}

function flash($tipo, $texto)
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][] = ['tipo' => $tipo, 'texto' => $texto];
}

function flashExito($texto)
{
    flash('exito', $texto);
}

function flashError($texto)
{
    flash('error', $texto);
}

function flashAviso($texto)
{
    flash('aviso', $texto);
}

function consumirFlash()
{
    $mensajes = isset($_SESSION['flash']) && is_array($_SESSION['flash']) ? $_SESSION['flash'] : [];
    unset($_SESSION['flash']);
    return $mensajes;
}

function moneda($valor)
{
    return '$' . number_format((float) $valor, 2, '.', ',');
}

function monedaCorta($valor)
{
    return '$' . number_format((float) $valor, 0, '.', ',');
}

function numero($valor)
{
    return number_format((float) $valor, 0, '.', ',');
}

function fechaCorta($fecha)
{
    if (!$fecha) {
        return '';
    }
    $ts = strtotime($fecha);
    if ($ts === false) {
        return '';
    }
    return idiomaActual() === 'en' ? date('M j, Y', $ts) : date('d/m/Y', $ts);
}

function fechaHora($fecha)
{
    if (!$fecha) {
        return '';
    }
    $ts = strtotime($fecha);
    if ($ts === false) {
        return '';
    }
    return idiomaActual() === 'en' ? date('M j, Y H:i', $ts) : date('d/m/Y H:i', $ts);
}

function recortar($texto, $limite = 90)
{
    $texto = trim((string) $texto);
    if (mb_strlen($texto, 'UTF-8') <= $limite) {
        return $texto;
    }
    return mb_substr($texto, 0, $limite, 'UTF-8') . '...';
}

function iniciales($nombre)
{
    $partes = preg_split('/\s+/', trim((string) $nombre));
    $letras = '';
    foreach ($partes as $parte) {
        if ($parte !== '' && mb_strlen($letras, 'UTF-8') < 2) {
            $letras .= mb_strtoupper(mb_substr($parte, 0, 1, 'UTF-8'), 'UTF-8');
        }
    }
    return $letras !== '' ? $letras : 'P';
}

function imagenProducto($ruta)
{
    $ruta = trim((string) $ruta);
    if ($ruta === '') {
        return asset('img/productos/sin-imagen.svg');
    }
    if (preg_match('#^https?://#i', $ruta)) {
        return $ruta;
    }
    return url(ltrim($ruta, '/'));
}

function paginaError($codigo, $titulo, $texto)
{
    http_response_code((int) $codigo);
    $usuario = function_exists('usuarioActual') ? usuarioActual() : null;
    $destino = $usuario ? url('index.php') : url('login.php');
    $etiqueta = $usuario ? t('comun.volver_panel') : t('comun.volver_inicio');
    if (!headers_sent()) {
        header('Content-Type: text/html; charset=UTF-8');
    }
    echo '<!DOCTYPE html><html lang="' . e(idiomaActual()) . '" data-tema="' . e(temaActual()) . '">';
    echo '<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($titulo) . ' | Petabyte</title>';
    echo '<link rel="stylesheet" href="' . e(asset('css/app.css')) . '"></head>';
    echo '<body class="cuerpo-error"><main class="pagina-error">';
    echo '<a class="marca-error" href="' . e($destino) . '">Petabyte</a>';
    echo '<p class="etiqueta-error">Error ' . (int) $codigo . '</p>';
    echo '<h1>' . e($titulo) . '</h1>';
    echo '<p>' . e($texto) . '</p>';
    echo '<a class="boton boton-primario" href="' . e($destino) . '">' . e($etiqueta) . '</a>';
    echo '</main></body></html>';
    exit;
}

function estadoClase($estado)
{
    $mapa = [
        'Nuevo' => 'estado-nuevo',
        'Reacondicionado' => 'estado-reacondicionado',
        'Usado' => 'estado-usado',
    ];
    return isset($mapa[$estado]) ? $mapa[$estado] : 'estado-nuevo';
}

function rolEtiqueta($rol)
{
    return $rol === 'administrador' ? t('rol.administrador') : t('rol.usuario');
}

function icono($nombre, $clase = '')
{
    $trazos = [
        'panel' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>',
        'caja' => '<path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/>',
        'etiqueta' => '<path d="M20 13l-7 7-9-9V4h7l9 9z"/><circle cx="7.5" cy="7.5" r="1"/>',
        'camion' => '<path d="M3 6h11v10H3z"/><path d="M14 9h4l3 3v4h-7z"/><circle cx="7" cy="18" r="1.5"/><circle cx="17" cy="18" r="1.5"/>',
        'grafica' => '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20H2"/>',
        'usuarios' => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3 2.5-5 6-5s6 2 6 5"/><path d="M16 5a3 3 0 0 1 0 6"/><path d="M18 15c2 .6 3 2 3 5"/>',
        'usuario' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.5-7 8-7s8 3 8 7"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6"/><path d="M12 7h.01"/>',
        'salir' => '<path d="M9 5H5v14h4"/><path d="M14 8l4 4-4 4"/><path d="M18 12H9"/>',
        'buscar' => '<circle cx="11" cy="11" r="7"/><path d="M16.5 16.5L21 21"/>',
        'mas' => '<path d="M12 5v14"/><path d="M5 12h14"/>',
        'editar' => '<path d="M4 20h4l10-10-4-4L4 16v4z"/><path d="M13.5 6.5l4 4"/>',
        'eliminar' => '<path d="M4 7h16"/><path d="M9 7V5h6v2"/><path d="M6 7l1 13h10l1-13"/><path d="M10 11v6"/><path d="M14 11v6"/>',
        'ver' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'descargar' => '<path d="M12 4v11"/><path d="M7 11l5 5 5-5"/><path d="M5 20h14"/>',
        'subir' => '<path d="M12 20V9"/><path d="M7 13l5-5 5 5"/><path d="M5 4h14"/>',
        'volver' => '<path d="M19 12H5"/><path d="M11 6l-6 6 6 6"/>',
        'sol' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="M5 5l1.5 1.5"/><path d="M17.5 17.5L19 19"/><path d="M19 5l-1.5 1.5"/><path d="M6.5 17.5L5 19"/>',
        'luna' => '<path d="M20 15a8 8 0 0 1-11-11 9 9 0 1 0 11 11z"/>',
        'paleta' => '<path d="M12 3a9 9 0 1 0 0 18h1a2 2 0 0 0 0-4h-1a2 2 0 0 1 0-4h4a4 4 0 0 0 4-4c0-3-4-6-8-6z"/><circle cx="7" cy="10" r="1"/><circle cx="9" cy="6" r="1"/><circle cx="14" cy="6" r="1"/>',
        'globo' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3c3 3 3 15 0 18"/><path d="M12 3c-3 3-3 15 0 18"/>',
        'check' => '<path d="M4 12l5 5L20 6"/>',
        'alerta' => '<path d="M12 3l9 17H3L12 3z"/><path d="M12 9v5"/><path d="M12 17h.01"/>',
        'cerrar' => '<path d="M6 6l12 12"/><path d="M18 6L6 18"/>',
        'izquierda' => '<path d="M15 6l-6 6 6 6"/>',
        'derecha' => '<path d="M9 6l6 6-6 6"/>',
        'filtro' => '<path d="M3 5h18l-7 8v6l-4 2v-8L3 5z"/>',
        'actualizar' => '<path d="M20 7v5h-5"/><path d="M4 17v-5h5"/><path d="M6 9a7 7 0 0 1 11-2l3 3"/><path d="M18 15a7 7 0 0 1-11 2l-3-3"/>',
        'imagen' => '<rect x="3" y="4" width="18" height="16"/><circle cx="8" cy="9" r="1.5"/><path d="M21 15l-5-5-8 8"/>',
        'correo' => '<rect x="3" y="5" width="18" height="14"/><path d="M3 7l9 6 9-6"/>',
        'telefono' => '<path d="M5 4h4l2 5-3 2a12 12 0 0 0 5 5l2-3 5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'mapa' => '<path d="M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'estrella' => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z"/>',
        'reloj' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'escudo' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/>',
        'base' => '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5"/><path d="M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>',
        'codigo' => '<path d="M8 7l-5 5 5 5"/><path d="M16 7l5 5-5 5"/><path d="M13 4l-2 16"/>',
        'menu' => '<path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/>',
        'llave' => '<circle cx="8" cy="8" r="4"/><path d="M11 11l9 9"/><path d="M17 17l2-2"/><path d="M15 19l2-2"/>',
        'bolsa' => '<path d="M5 8h14l-1 12H6L5 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
        'tendencia' => '<path d="M3 17l6-6 4 4 7-7"/><path d="M15 8h5v5"/>',
        'inventario' => '<path d="M4 4h16v4H4z"/><path d="M5 8v12h14V8"/><path d="M9 12h6"/>',
        'documento' => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4"/><path d="M9 12h6"/><path d="M9 16h6"/>',
        'enlace' => '<path d="M14 4h6v6"/><path d="M20 4l-9 9"/><path d="M18 14v5H5V6h5"/>',
        'candado' => '<rect x="4" y="10" width="16" height="11"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
    ];

    $contenido = isset($trazos[$nombre]) ? $trazos[$nombre] : $trazos['info'];
    $claseFinal = trim('icono ' . $clase);
    return '<svg class="' . e($claseFinal) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $contenido . '</svg>';
}
