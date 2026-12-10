<?php

// Los datos vienen del archivo .env (docker-compose los pasa al contenedor)
return [
    'host'        => 'db',
    'base_dades'  => getenv('MYSQL_DATABASE') ?: 'techleads',
    'usuari'      => getenv('MYSQL_USER') ?: 'techleads',
    'contrasenya' => getenv('MYSQL_PASSWORD') ?: '',
    'charset'     => 'utf8mb4',
];
