<?php
namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        $fichier = RACINE . '/app/Views/' . ltrim($gabarit, '/') . '.php';
        if (!is_file($fichier)) {
            $this->erreur(500, 'Gabarit introuvable.');
            return;
        }

        extract($donnees, EXTR_SKIP);

        ob_start();
        require $fichier;
        $contenu = ob_get_clean();

        $titre_page = $titre !== '' ? $titre . ' - ' . NOM_APPLICATION : NOM_APPLICATION;
        $chemin_actif = $this->requete->chemin();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . url($chemin));
        exit;
    }

    protected function json(mixed $donnees, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', [
            'code' => $code,
            'message' => $message,
        ], "Erreur $code");
        exit;
    }
}
