<?php
namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $requete): void
    {
        $chemin = $requete->chemin();
        $methode = $requete->methode();
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, $cible]) {
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);
            [$classe, $methode_controleur] = $cible;
            $controleur = new $classe($requete);
            $controleur->$methode_controleur(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($requete);
        if ($chemin_connu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
            return;
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
