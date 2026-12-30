<?php
namespace App\Controllers;

use Flight;

class AccueilController
{
    public function index(): void
    {
        afficher('accueil', [], 'Accueil');
    }
}
