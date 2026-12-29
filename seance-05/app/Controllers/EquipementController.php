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

        afficher('liste', [
            'equipements' => $equipements,
            'q' => $q,
            'etat_color' => $this->etatCouleurs(),
        ], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);

        afficher('detail', [
            'equipement' => $equipement,
            'prets' => $prets,
            'etat_color' => $this->etatCouleurs(),
        ], $equipement['reference'] . ' · ' . $equipement['designation']);
    }
}
