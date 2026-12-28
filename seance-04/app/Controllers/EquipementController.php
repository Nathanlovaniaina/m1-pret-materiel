<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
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
        $q = $this->requete->get('q');
        $etat = $this->requete->get('etat');
        $equipements = Equipement::tous($q, $etat);

        $this->vue('liste', [
            'equipements' => $equipements,
            'q' => $q,
            'etat' => $etat,
            'etat_color' => $this->etatCouleurs(),
        ], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
            return;
        }

        $prets = Pret::deEquipement($id);

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets' => $prets,
            'etat_color' => $this->etatCouleurs(),
        ], $equipement['reference'] . ' · ' . $equipement['designation']);
    }

    public function apiListe(): void
    {
        $this->json(Equipement::tous());
    }
}
