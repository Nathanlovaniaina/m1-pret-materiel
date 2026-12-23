<?php

function etat_couleurs(): array
{
    return [
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        'En panne' => 'text-bg-danger',
    ];
}

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $q = trim($_GET['q'] ?? '');

    if ($q !== '') {
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? OR etat LIKE ? ORDER BY reference');
        $stmt->execute(['%' . $q . '%', '%' . $q . '%']);
        $equipements = $stmt->fetchAll();
    } else {
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    vue('liste', [
        'equipements' => $equipements,
        'q' => $q,
        'etat_color' => etat_couleurs(),
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $stmtPrets = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmtPrets->execute([$id]);
    $prets = $stmtPrets->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets,
        'etat_color' => etat_couleurs(),
    ], $equipement['reference'] . ' · ' . $equipement['designation']);
}

function action_formulaire(): void
{
    $pdo = connecter();
    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

    vue('formulaire', [
        'equipements' => $equipements,
        'errors' => [],
        'nom_emprunteur' => '',
        'email' => '',
        'id_equipement' => (int) ($_GET['equipement'] ?? 0),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques' => '',
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

    $nom_emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $id_equipement = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques = trim($_POST['remarques'] ?? '');

    $errors = [];
    if ($nom_emprunteur === '') {
        $errors[] = "Nom de l'emprunteur necessaire";
    }
    if ($email === '') {
        $errors[] = "Email necessaire";
    }
    if ($id_equipement <= 0) {
        $errors[] = "Equipement necessaire";
    } else {
        $equipementTrouve = null;
        foreach ($equipements as $eq) {
            if ((int) $eq['id'] === $id_equipement) {
                $equipementTrouve = $eq;
                break;
            }
        }
        if ($equipementTrouve === null) {
            $errors[] = "Equipement introuvable ou indisponible";
        }
    }
    if ($date_sortie === '') {
        $errors[] = "Date de sortie necessaire";
    }
    if ($date_retour === '') {
        $errors[] = "Date de retour necessaire";
    }
    if ($date_sortie !== '' && $date_retour !== '' && $date_retour < $date_sortie) {
        $errors[] = "La date de retour prévue ne peut pas être antérieure à la date de sortie";
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $id_equipement,
                $nom_emprunteur,
                $email,
                $date_sortie,
                $date_retour,
                $remarques !== '' ? $remarques : null,
            ]);

            $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")->execute([$id_equipement]);

            $pdo->commit();

            header('Location: /equipements/' . $id_equipement);
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = "Erreur lors de l'enregistrement du prêt";
        }
    }

    vue('formulaire', [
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

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
        return;
    }

    $pdo->beginTransaction();
    $pdo->prepare("UPDATE prets SET date_retour_effective = date('now') WHERE id = ?")->execute([$id]);
    $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")->execute([(int) $pret['equipement_id']]);
    $pdo->commit();

    header('Location: /equipements/' . (int) $pret['equipement_id']);
    exit;
}
