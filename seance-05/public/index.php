<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');

require RACINE . '/config/routes.php';

Flight::map('notFound', function (): void {
    Flight::response()->status(404);
    Flight::render('erreur', [
        'code' => 404,
        'message' => 'Page introuvable.',
    ], 'contenu');
    Flight::render('layout', [
        'titre_page' => 'Erreur 404 - ' . NOM_APPLICATION,
        'chemin_actif' => Flight::request()->url,
    ]);
});

Flight::start();
