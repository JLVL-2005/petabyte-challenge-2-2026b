<?php
/**
 * Autenticacion, sesiones y permisos.
 * El rol administrador puede eliminar y administrar usuarios. El rol usuario
 * puede consultar, registrar, modificar y exportar, pero nunca eliminar ni
 * entrar a la administracion de cuentas. Los permisos se comprueban siempre
 * en el servidor, no solo en la interfaz.
 */

function usuarioActual($recargar = false)
{
    static $usuario = null;
    static $cargado = false;

    if ($cargado && !$recargar) {
        return $usuario;
    }

    $cargado = true;
    $usuario = null;

    if (empty($_SESSION['usuario_id'])) {
        return null;
    }

    $registro = uno(
        'SELECT id, nombre, usuario, correo, rol, foto, activo, ultimo_acceso, creado_en
         FROM usuarios WHERE id = :id LIMIT 1',
        ['id' => (int) $_SESSION['usuario_id']]
    );

    if (!$registro || (int) $registro['activo'] !== 1) {
        cerrarSesion();
        return null;
    }

    $usuario = $registro;
    return $usuario;
}

function estaAutenticado()
{
    return usuarioActual() !== null;
}

function esAdministrador()
{
    $usuario = usuarioActual();
    return $usuario !== null && $usuario['rol'] === 'administrador';
}

function esUsuario()
{
    $usuario = usuarioActual();
    return $usuario !== null && $usuario['rol'] === 'usuario';
}

function puedeEliminar()
{
    return esAdministrador();
}

function puedeAdministrarUsuarios()
{
    return esAdministrador();
}

function requerirSesion($json = false)
{
    if (estaAutenticado()) {
        return;
    }

    if ($json) {
        http_response_code(401);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['ok' => false, 'mensaje' => t('login.requerido')]);
        exit;
    }

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
        $_SESSION['destino_pendiente'] = $_SERVER['REQUEST_URI'] ?? '';
    }
    flashAviso(t('login.requerido'));
    redirigir(url('login.php'));
}

function requerirAdministrador($json = false)
{
    requerirSesion($json);

    if (esAdministrador()) {
        return;
    }

    if ($json) {
        http_response_code(403);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['ok' => false, 'mensaje' => t('login.sin_permiso')]);
        exit;
    }

    paginaError(403, t('error.403_titulo'), t('error.403_texto'));
}

function intentosLogin()
{
    if (!isset($_SESSION['intentos_login']) || !is_array($_SESSION['intentos_login'])) {
        $_SESSION['intentos_login'] = ['total' => 0, 'hasta' => 0];
    }
    return $_SESSION['intentos_login'];
}

function loginBloqueado()
{
    $intentos = intentosLogin();
    if ($intentos['hasta'] > time()) {
        return true;
    }
    if ($intentos['hasta'] > 0) {
        $_SESSION['intentos_login'] = ['total' => 0, 'hasta' => 0];
    }
    return false;
}

function registrarIntentoFallido()
{
    $intentos = intentosLogin();
    $intentos['total'] = (int) $intentos['total'] + 1;
    if ($intentos['total'] >= 5) {
        $intentos['hasta'] = time() + 120;
    }
    $_SESSION['intentos_login'] = $intentos;
}

function iniciarSesion($identificador, $clave)
{
    if (loginBloqueado()) {
        return ['ok' => false, 'mensaje' => t('login.error_intentos')];
    }

    $identificador = trim((string) $identificador);
    if ($identificador === '' || $clave === '') {
        return ['ok' => false, 'mensaje' => t('login.error_vacio')];
    }

    $cuenta = uno(
        'SELECT id, nombre, usuario, correo, contrasena, rol, activo
         FROM usuarios WHERE usuario = :usuario OR correo = :correo LIMIT 1',
        ['usuario' => $identificador, 'correo' => $identificador]
    );

    if (!$cuenta || !password_verify($clave, $cuenta['contrasena'])) {
        registrarIntentoFallido();
        return ['ok' => false, 'mensaje' => t('login.error_credenciales')];
    }

    if ((int) $cuenta['activo'] !== 1) {
        return ['ok' => false, 'mensaje' => t('login.error_inactivo')];
    }

    if (password_needs_rehash($cuenta['contrasena'], PASSWORD_DEFAULT)) {
        consulta(
            'UPDATE usuarios SET contrasena = :clave WHERE id = :id',
            ['clave' => password_hash($clave, PASSWORD_DEFAULT), 'id' => (int) $cuenta['id']]
        );
    }

    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) $cuenta['id'];
    $_SESSION['usuario_nombre'] = $cuenta['nombre'];
    $_SESSION['usuario_rol'] = $cuenta['rol'];
    $_SESSION['intentos_login'] = ['total' => 0, 'hasta' => 0];
    unset($_SESSION['destino_pendiente']);
    guardarTokenCsrf();

    consulta(
        'UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id',
        ['id' => (int) $cuenta['id']]
    );

    return ['ok' => true, 'mensaje' => t('login.exito')];
}

function cerrarSesion()
{
    $nombre = session_name();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parametros = session_get_cookie_params();
        setcookie($nombre, '', [
            'expires' => time() - 42000,
            'path' => $parametros['path'],
            'domain' => $parametros['domain'],
            'secure' => $parametros['secure'],
            'httponly' => $parametros['httponly'],
            'samesite' => $parametros['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

function destinoDespuesDeLogin()
{
    $destino = isset($_SESSION['destino_pendiente']) ? $_SESSION['destino_pendiente'] : '';
    unset($_SESSION['destino_pendiente']);

    if ($destino === '' || strpos($destino, 'login.php') !== false) {
        return url('index.php');
    }

    $partes = parse_url($destino);
    if ($partes === false || isset($partes['host'])) {
        return url('index.php');
    }

    return $destino;
}
