<?php
/**
 * Conexion a MySQL con PDO.
 * Uso una sola instancia durante la peticion y preparo todas las consultas
 * para evitar inyeccion de SQL. Las credenciales viven en config.local.php.
 */

function db()
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = config('db.host', '127.0.0.1');
    $puerto = (int) config('db.port', 3306);
    $nombre = config('db.name', 'petabyte_tienda');
    $usuario = config('db.user', 'petabyte_app');
    $clave = config('db.pass', '');
    $charset = config('db.charset', 'utf8mb4');

    $dsn = 'mysql:host=' . $host . ';port=' . $puerto . ';dbname=' . $nombre . ';charset=' . $charset;

    try {
        $pdo = new PDO($dsn, $usuario, $clave, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]);
    } catch (PDOException $error) {
        error_log('Error de conexion: ' . $error->getMessage());
        http_response_code(500);
        if (!headers_sent()) {
            header('Content-Type: text/html; charset=UTF-8');
        }
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Petabyte</title>';
        echo '<link rel="stylesheet" href="' . e(url('assets/css/app.css')) . '"></head><body>';
        echo '<main class="pagina-error"><h1>No fue posible conectar con la base de datos</h1>';
        echo '<p>Revisa la configuracion de MySQL en config.local.php y confirma que el servicio este activo.</p>';
        echo '<a class="boton boton-primario" href="' . e(url('login.php')) . '">Volver al inicio</a></main></body></html>';
        exit;
    }

    return $pdo;
}

/**
 * Ejecuta una consulta preparada y devuelve la sentencia.
 */
function consulta($sql, $parametros = [])
{
    $sentencia = db()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia;
}

/**
 * Devuelve todos los registros de una consulta.
 */
function todos($sql, $parametros = [])
{
    return consulta($sql, $parametros)->fetchAll();
}

/**
 * Devuelve un solo registro o nulo.
 */
function uno($sql, $parametros = [])
{
    $registro = consulta($sql, $parametros)->fetch();
    return $registro === false ? null : $registro;
}

/**
 * Devuelve un valor escalar.
 */
function valor($sql, $parametros = [])
{
    $resultado = consulta($sql, $parametros)->fetchColumn();
    return $resultado === false ? null : $resultado;
}
