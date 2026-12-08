<?php
/**
 * Configuracion base de Petabyte.
 * Copia este archivo como config.local.php y ajusta los datos de conexion.
 * El archivo config.local.php no se publica en GitHub.
 */

return [
    'app' => [
        'nombre' => 'Petabyte',
        'version' => '2.0',
        'anio' => 2026,
        'autor' => 'José Luis Vidrio Lizaola',
        'usuario_github' => 'JLVL-2005',
        'identificador' => 'CRUD2-2026B-JLVL-2005',
        'repositorio' => 'https://github.com/JLVL-2005/petabyte-challenge-2-2026b',
        'materia' => 'Base de Datos',
        'profesor' => 'Sergio Franco Casillas',
        'zona_horaria' => 'America/Mexico_City',
        'url_base' => '',
        'debug' => false,
        'registros_por_pagina' => 10,
        'maximo_archivo' => 2097152,
    ],
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'petabyte_tienda',
        'user' => 'petabyte_app',
        'pass' => 'cambiar_esta_contrasena',
        'charset' => 'utf8mb4',
    ],
];
