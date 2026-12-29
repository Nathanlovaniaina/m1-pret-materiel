<?php
namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([$id]);

        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $errors = [];
        $emprunteur = trim((string) ($valeurs['emprunteur'] ?? ''));
        $email = trim((string) ($valeurs['email'] ?? ''));
        $equipement = (int) ($valeurs['equipement'] ?? 0);
        $date_sortie = (string) ($valeurs['date_sortie'] ?? '');
        $date_retour = (string) ($valeurs['date_retour'] ?? '');

        if ($emprunteur === '') {
            $errors[] = "Nom de l'emprunteur necessaire";
        }
        if ($email === '') {
            $errors[] = "Email necessaire";
        }
        if ($equipement <= 0 || !Equipement::estDisponible($equipement)) {
            $errors[] = "Equipement introuvable ou indisponible";
        }
        if ($date_sortie === '') {
            $errors[] = "Date de sortie necessaire";
        }
        if ($date_retour === '') {
            $errors[] = "Date de retour necessaire";
        }
        if ($date_sortie !== '' && $date_retour !== '') {
            if ($date_retour < $date_sortie) {
                $errors[] = "La date de retour prévue ne peut pas être antérieure à la date de sortie";
            } elseif ((new \DateTimeImmutable($date_sortie))->diff(new \DateTimeImmutable($date_retour))->days > 14) {
                $errors[] = "Un prêt ne peut pas dépasser 14 jours";
            }
        }

        return $errors;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                (int) $valeurs['equipement_id'],
                $valeurs['emprunteur'],
                $valeurs['email'],
                $valeurs['date_sortie'],
                $valeurs['date_retour_prevue'],
                $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
            ]);

            $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")
                ->execute([(int) $valeurs['equipement_id']]);

            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function rendre(int $id): ?int
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
        $stmt->execute([$id]);
        $pret = $stmt->fetch();

        if (!$pret) {
            return null;
        }

        $pdo->beginTransaction();
        $pdo->prepare("UPDATE prets SET date_retour_effective = date('now') WHERE id = ?")->execute([$id]);
        $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")->execute([(int) $pret['equipement_id']]);
        $pdo->commit();

        return (int) $pret['equipement_id'];
    }
}
