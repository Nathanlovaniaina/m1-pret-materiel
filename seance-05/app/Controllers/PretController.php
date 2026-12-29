<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();

        Flight::render('formulaire', [
            'equipements' => $equipements,
            'errors' => [],
            'nom_emprunteur' => '',
            'email' => '',
            'id_equipement' => (int) (Flight::request()->query->equipement ?? 0),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ], 'contenu');
        Flight::render('layout', [
            'titre_page' => 'Nouveau prêt - ' . NOM_APPLICATION,
            'chemin_actif' => Flight::request()->url,
        ]);
    }

    public function enregistrer(): void
    {
        $equipements = Equipement::disponibles();
        $data = Flight::request()->data;

        $nom_emprunteur = trim((string) ($data->emprunteur ?? ''));
        $email = trim((string) ($data->email ?? ''));
        $id_equipement = (int) ($data->equipement ?? 0);
        $date_sortie = trim((string) ($data->date_sortie ?? ''));
        $date_retour = trim((string) ($data->date_retour ?? ''));
        $remarques = trim((string) ($data->remarques ?? ''));

        $errors = Pret::valider([
            'emprunteur' => $nom_emprunteur,
            'email' => $email,
            'equipement' => $id_equipement,
            'date_sortie' => $date_sortie,
            'date_retour' => $date_retour,
        ]);

        if (empty($errors)) {
            Pret::enregistrer([
                'equipement_id' => $id_equipement,
                'emprunteur' => $nom_emprunteur,
                'email' => $email,
                'date_sortie' => $date_sortie,
                'date_retour_prevue' => $date_retour,
                'remarques' => $remarques !== '' ? $remarques : null,
            ]);

            Flight::redirect(url('/equipements/' . $id_equipement));
            return;
        }

        Flight::render('formulaire', [
            'equipements' => $equipements,
            'errors' => $errors,
            'nom_emprunteur' => $nom_emprunteur,
            'email' => $email,
            'id_equipement' => $id_equipement,
            'date_sortie' => $date_sortie,
            'date_retour' => $date_retour,
            'remarques' => $remarques,
        ], 'contenu');
        Flight::render('layout', [
            'titre_page' => 'Nouveau prêt - ' . NOM_APPLICATION,
            'chemin_actif' => Flight::request()->url,
        ]);
    }

    public function retour(string $id): void
    {
        $equipement_id = Pret::rendre((int) $id);
        if ($equipement_id === null) {
            Flight::response()->status(404);
            Flight::render('erreur', [
                'code' => 404,
                'message' => 'Prêt introuvable.',
            ], 'contenu');
            Flight::render('layout', [
                'titre_page' => 'Erreur 404 - ' . NOM_APPLICATION,
                'chemin_actif' => Flight::request()->url,
            ]);
            return;
        }

        Flight::redirect(url('/equipements/' . $equipement_id));
    }
}
