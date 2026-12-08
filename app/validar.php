<?php
/**
 * Limpieza y validacion de datos del servidor.
 * No confio en la validacion del navegador: cada formulario vuelve a
 * comprobar tipos, longitudes, formatos y opciones permitidas.
 */

function post($clave, $defecto = '')
{
    return isset($_POST[$clave]) ? $_POST[$clave] : $defecto;
}

function pedir($clave, $defecto = '')
{
    return isset($_GET[$clave]) ? $_GET[$clave] : $defecto;
}

function texto($valor)
{
    return trim(strip_tags((string) $valor));
}

function textoLimpio($valor, $limite = 400)
{
    $valor = preg_replace('/\s+/u', ' ', texto($valor));
    return mb_substr($valor, 0, $limite, 'UTF-8');
}

function enteroValido($valor)
{
    return filter_var($valor, FILTER_VALIDATE_INT) !== false;
}

function enteroPositivo($valor)
{
    $numero = filter_var($valor, FILTER_VALIDATE_INT);
    return $numero !== false && $numero > 0;
}

function enteroCeroArriba($valor)
{
    $numero = filter_var($valor, FILTER_VALIDATE_INT);
    return $numero !== false && $numero >= 0;
}

function decimalPositivo($valor)
{
    if (!is_numeric($valor)) {
        return false;
    }
    return (float) $valor > 0;
}

function decimalRango($valor, $minimo, $maximo)
{
    if (!is_numeric($valor)) {
        return false;
    }
    $numero = (float) $valor;
    return $numero >= $minimo && $numero <= $maximo;
}

function correoValido($valor)
{
    return filter_var($valor, FILTER_VALIDATE_EMAIL) !== false;
}

function urlValida($valor)
{
    return filter_var($valor, FILTER_VALIDATE_URL) !== false;
}

function fechaValida($valor, $formato = 'Y-m-d')
{
    $fecha = DateTime::createFromFormat($formato, (string) $valor);
    return $fecha && $fecha->format($formato) === (string) $valor;
}

function opcionValida($valor, $opciones)
{
    return in_array($valor, $opciones, true);
}

function longitudEntre($texto, $minimo, $maximo)
{
    $largo = mb_strlen(trim((string) $texto), 'UTF-8');
    return $largo >= $minimo && $largo <= $maximo;
}

function agregarError(&$errores, $campo, $mensaje)
{
    if (!isset($errores[$campo])) {
        $errores[$campo] = $mensaje;
    }
}

function tieneErrores($errores)
{
    return is_array($errores) && count($errores) > 0;
}

function valorAnterior($campo, $defecto = '')
{
    return isset($_POST[$campo]) ? (string) $_POST[$campo] : $defecto;
}

/**
 * Convierte un numero escrito con coma o punto a formato de base de datos.
 */
function numeroParaBase($valor)
{
    $valor = str_replace(',', '.', trim((string) $valor));
    return is_numeric($valor) ? $valor : '0';
}
