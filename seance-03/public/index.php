<?php
require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/router.php';
require __DIR__ . '/../src/actions.php';

$routes = require __DIR__ . '/../src/routes.php';

$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$chemin = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';

repartir($methode, $chemin, $routes);
