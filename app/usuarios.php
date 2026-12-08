<?php
/**
 * Consultas y validaciones de usuarios.
 * Las contrasenas se guardan con password_hash y nunca se muestran de nuevo.
 * Protejo al ultimo administrador para no dejar el sistema sin acceso.
 */

function filtrosUsuarios($entrada)
{
    $filtros = [
        'q' => textoLimpio(isset($entrada['q']) ? $entrada['q'] : '', 80),
        'rol' => isset($entrada['rol']) ? (string) $entrada['rol'] : '',
        'por_pagina' => (int) (isset($entrada['por_pagina']) ? $entrada['por_pagina'] : 25),
        'pagina' => max(1, (int) (isset($entrada['pagina']) ? $entrada['pagina'] : 1)),
    ];

    if (!opcionValida($filtros['rol'], ['administrador', 'usuario'])) {
        $filtros['rol'] = '';
    }
    if (!opcionValida($filtros['por_pagina'], [10, 25, 50])) {
        $filtros['por_pagina'] = 25;
    }

    return $filtros;
}

function condicionesUsuarios($filtros)
{
    $condiciones = [];
    $parametros = [];

    if ($filtros['q'] !== '') {
        $busqueda = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $filtros['q']);
        $condiciones[] = '(u.nombre LIKE :busqueda_nombre OR u.usuario LIKE :busqueda_usuario OR u.correo LIKE :busqueda_correo)';
        $parametros['busqueda_nombre'] = '%' . $busqueda . '%';
        $parametros['busqueda_usuario'] = '%' . $busqueda . '%';
        $parametros['busqueda_correo'] = '%' . $busqueda . '%';
    }
    if ($filtros['rol'] !== '') {
        $condiciones[] = 'u.rol = :rol';
        $parametros['rol'] = $filtros['rol'];
    }

    $sql = empty($condiciones) ? '' : ' WHERE ' . implode(' AND ', $condiciones);
    return [$sql, $parametros];
}

function contarUsuarios($filtros)
{
    list($where, $parametros) = condicionesUsuarios($filtros);
    return (int) valor('SELECT COUNT(*) FROM usuarios u' . $where, $parametros);
}

function listarUsuarios($filtros)
{
    list($where, $parametros) = condicionesUsuarios($filtros);
    $pagina = max(1, (int) $filtros['pagina']);
    $porPagina = (int) $filtros['por_pagina'];
    $offset = ($pagina - 1) * $porPagina;

    return todos(
        'SELECT u.id, u.nombre, u.usuario, u.correo, u.rol, u.foto, u.activo, u.ultimo_acceso, u.creado_en
         FROM usuarios u' . $where . '
         ORDER BY u.rol ASC, u.nombre ASC
         LIMIT ' . $porPagina . ' OFFSET ' . $offset,
        $parametros
    );
}

function usuarioPorId($id)
{
    return uno('SELECT * FROM usuarios WHERE id = :id LIMIT 1', ['id' => (int) $id]);
}

function contarAdministradores($excluirId = 0)
{
    return (int) valor(
        'SELECT COUNT(*) FROM usuarios WHERE rol = :rol AND activo = 1 AND id <> :id',
        ['rol' => 'administrador', 'id' => (int) $excluirId]
    );
}

function validarUsuario($datos, $id = 0, $claveObligatoria = true)
{
    $errores = [];

    if (!longitudEntre($datos['nombre'], 3, 100)) {
        $errores['nombre'] = t('validacion.nombre_corto');
    }

    if (!preg_match('/^[A-Za-z0-9._-]{3,40}$/', $datos['usuario'])) {
        $errores['usuario'] = t('usuarios.usuario_repetido');
    } else {
        $repetido = uno(
            'SELECT id FROM usuarios WHERE usuario = :usuario AND id <> :id LIMIT 1',
            ['usuario' => $datos['usuario'], 'id' => (int) $id]
        );
        if ($repetido) {
            $errores['usuario'] = t('usuarios.usuario_repetido');
        }
    }

    if (!correoValido($datos['correo'])) {
        $errores['correo'] = t('validacion.correo');
    } else {
        $repetido = uno(
            'SELECT id FROM usuarios WHERE correo = :correo AND id <> :id LIMIT 1',
            ['correo' => $datos['correo'], 'id' => (int) $id]
        );
        if ($repetido) {
            $errores['correo'] = t('usuarios.correo_repetido');
        }
    }

    if (!opcionValida($datos['rol'], ['administrador', 'usuario'])) {
        $errores['rol'] = t('validacion.rol');
    }

    if ($claveObligatoria || $datos['contrasena'] !== '') {
        if (strlen($datos['contrasena']) < 8) {
            $errores['contrasena'] = t('usuarios.contrasena_corta');
        } elseif ($datos['contrasena'] !== $datos['confirmar_contrasena']) {
            $errores['confirmar_contrasena'] = t('usuarios.contrasena_distinta');
        }
    }

    return $errores;
}
