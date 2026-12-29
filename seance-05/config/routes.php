<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [new AccueilController(), 'index']);
Flight::route('GET /equipements', [new EquipementController(), 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [new EquipementController(), 'detail']);
Flight::route('GET /prets/nouveau', [new PretController(), 'formulaire']);
Flight::route('POST /prets/nouveau', [new PretController(), 'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour', [new PretController(), 'retour']);
Flight::route('GET /api/equipements', [new EquipementController(), 'apiListe']);
Flight::route('GET /api/equipements/@id:[0-9]+', [new EquipementController(), 'apiDetail']);
