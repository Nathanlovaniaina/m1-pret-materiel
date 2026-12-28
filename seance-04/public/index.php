<?php
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/router.php';
require __DIR__ . '/../src/actions.php';

$routes = require __DIR__ . '/../src/routes.php';

$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$chemin = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';

register_shutdown_function(function () use ($methode, $chemin): void {
    $code = http_response_code() ?: 200;
    $ligne = sprintf("[%s] %s %s %d\n", date('Y-m-d H:i:s'), $methode, $chemin, $code);
    file_put_contents(RACINE . '/data/acces.log', $ligne, FILE_APPEND | LOCK_EX);
});

repartir($methode, $chemin, $routes);
