<?php
namespace App\Controllers;

use Flight;

class AccueilController
{
    public function index(): void
    {
        Flight::render('accueil', [], 'contenu');
        Flight::render('layout', [
            'titre_page' => 'Accueil - ' . NOM_APPLICATION,
            'chemin_actif' => Flight::request()->url,
        ]);
    }
}
