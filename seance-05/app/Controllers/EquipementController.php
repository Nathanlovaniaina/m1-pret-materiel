<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    private function etatCouleurs(): array
    {
        return [
            'Disponible' => 'text-bg-success',
            'Prêté' => 'text-bg-warning',
            'En panne' => 'text-bg-danger',
        ];
    }

    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous($q);

        Flight::render('liste', [
            'equipements' => $equipements,
            'q' => $q,
            'etat_color' => $this->etatCouleurs(),
        ], 'contenu');
        Flight::render('layout', [
            'titre_page' => 'Équipements - ' . NOM_APPLICATION,
            'chemin_actif' => Flight::request()->url,
        ]);
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            Flight::response()->status(404);
            Flight::render('erreur', [
                'code' => 404,
                'message' => 'Équipement introuvable.',
            ], 'contenu');
            Flight::render('layout', [
                'titre_page' => 'Erreur 404 - ' . NOM_APPLICATION,
                'chemin_actif' => Flight::request()->url,
            ]);
            return;
        }

        $prets = Pret::deEquipement($id);

        Flight::render('detail', [
            'equipement' => $equipement,
            'prets' => $prets,
            'etat_color' => $this->etatCouleurs(),
        ], 'contenu');
        Flight::render('layout', [
            'titre_page' => $equipement['reference'] . ' · ' . $equipement['designation'] . ' - ' . NOM_APPLICATION,
            'chemin_actif' => Flight::request()->url,
        ]);
    }
}
