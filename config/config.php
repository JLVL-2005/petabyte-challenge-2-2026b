<?php
/**
 * Carga la configuracion base y permite sobrescribirla con config.local.php.
 */

$config = require __DIR__ . '/config.example.php';
$local = __DIR__ . '/config.local.php';

if (is_file($local)) {
    $ajustes = require $local;
    foreach ($ajustes as $grupo => $valores) {
        if (is_array($valores)) {
            $config[$grupo] = array_merge($config[$grupo], $valores);
        } else {
            $config[$grupo] = $valores;
        }
    }
}

return $config;
