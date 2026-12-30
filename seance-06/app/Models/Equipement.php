<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }


    public static function tous(string $recherche = ''): array
    {
        $requete = 'SELECT * FROM equipements';

        $parametres = [];

        if ($recherche !== '') {
            $requete .= ' WHERE designation LIKE :recherche';
            $parametres[':recherche'] = '%' . $recherche . '%';
        }

        $requete .= ' ORDER BY reference ASC';

        $stmt = Database::connexion()->prepare($requete);
        $stmt->execute($parametres);

        return $stmt->fetchAll();
    }


    public static function disponibles(): array
    {
        $requete = 'SELECT * FROM equipements WHERE etat = "Disponible"';
        $stmt = Database::connexion()->prepare($requete);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $requete = "SELECT 1 FROM equipements WHERE id = ? AND etat = 'Disponible'";
        $stmt = Database::connexion()->prepare($requete);
        $stmt->execute([$id]);

        return (bool) $stmt->fetchColumn();
    }

    public static function decompte(): array
    {
        $requete = "SELECT COUNT(*) AS nombre, etat FROM equipements GROUP BY etat";
        $stmt = Database::connexion()->prepare($requete);
        $stmt->execute();

        $resultats = [];

        foreach ($stmt->fetchAll() as $ligne) {
            $resultats[$ligne['etat']] = (int) $ligne['nombre'];
        }

        return $resultats;
    }
}
