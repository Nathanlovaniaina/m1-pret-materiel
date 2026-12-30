<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';

Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});

Flight::start();
