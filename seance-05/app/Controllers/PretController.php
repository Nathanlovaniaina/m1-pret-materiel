<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();

        $this->vue('formulaire', [
            'equipements' => $equipements,
            'errors' => [],
            'nom_emprunteur' => '',
            'email' => '',
            'id_equipement' => (int) $this->requete->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $equipements = Equipement::disponibles();

        $nom_emprunteur = $this->requete->post('emprunteur');
        $email = $this->requete->post('email');
        $id_equipement = (int) $this->requete->post('equipement');
        $date_sortie = $this->requete->post('date_sortie');
        $date_retour = $this->requete->post('date_retour');
        $remarques = $this->requete->post('remarques');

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

            $this->rediriger('/equipements/' . $id_equipement);
        }

        $this->vue('formulaire', [
            'equipements' => $equipements,
            'errors' => $errors,
            'nom_emprunteur' => $nom_emprunteur,
            'email' => $email,
            'id_equipement' => $id_equipement,
            'date_sortie' => $date_sortie,
            'date_retour' => $date_retour,
            'remarques' => $remarques,
        ], 'Nouveau prêt');
    }

    public function retour(int $id): void
    {
        $equipement_id = Pret::rendre($id);
        if ($equipement_id === null) {
            $this->erreur(404, 'Prêt introuvable.');
            return;
        }

        $this->rediriger('/equipements/' . $equipement_id);
    }
}
