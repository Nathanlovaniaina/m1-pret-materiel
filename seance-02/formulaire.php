<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements  WHERE etat = "Disponible" ORDER BY reference')->fetchAll(PDO::FETCH_ASSOC);
// $equipements = [];
$etat_color = [
    'Disponible' => 'text-bg-success',
    'Prêté' => 'text-bg-warning',
    'En panne' => 'text-bg-danger'
];
$errors = [];
$message_success = '';
$nom_emprunteur = '';
$email = '';
$id_equipement = (int) ($_GET['equipement'] ?? 0);
$date_sortie = '';
$date_retour = '';
$remarques = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_emprunteur = trim($_POST['emprunteur'] ?? '');
$email = trim($_POST['email'] ?? '');
$id_equipement = (int) ($_POST['equipement'] ?? 0);
$date_sortie = $_POST['date_sortie'] ?? '';
$date_retour = $_POST['date_retour'] ?? '';
$remarques = trim($_POST['remarques'] ?? '');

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
            $remarques !== '' ? $remarques : null
        ]);

        $stmtUpdate = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmtUpdate->execute([$id_equipement]);

        $pdo->commit();

        header('Location: detail.php?id=' . $id_equipement);
        exit;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $errors[] = "Erreur lors de l'enregistrement du prêt";
    }
}
}




$pageTitle = 'Nouveau prêt | Prêt de matériel';
$activePage = 'nouveau_pret';
require __DIR__ . '/inc/header.php';
?>

    <main class="container my-5">
        <h1>Nouveau prêt</h1>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $err): ?>
                    <?= e($err) ?>;
                <?php endforeach ?>
            </div>
        <?php endif ?>
        <?php if ($message_success !== ''): ?>
            <div class="alert alert-success"><?= e($message_success) ?></div>
        <?php endif ?>
        <form action="formulaire.php" method="post">

            <div class="mb-3">
                <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                <input type="text" class="form-control" id="emprunteur" name="emprunteur"
                    value="<?= e($nom_emprunteur) ?>" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
            </div>

            <div class="mb-3">
                <label for="equipement" class="form-label">Équipement</label>
                <?php if (count($equipements) > 0): ?>
                    <select class="form-select" id="equipement" name="equipement">
                        <?php foreach ($equipements as $equipement): ?>
                            <option value="<?= e($equipement['id']) ?>" <?= (int) $equipement['id'] === $id_equipement ? 'selected' : '' ?>><?= e($equipement['reference']) ?></option>
                        <?php endforeach ?>
                    </select>
                <?php else: ?>
                    <p>Aucun equipement disponible</p>
                <?php endif ?>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" class="form-control" id="date_sortie" name="date_sortie"
                        value="<?= e($date_sortie) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" class="form-control" id="date_retour" name="date_retour"
                        value="<?= e($date_retour) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="remarques" class="form-label">Remarques</label>
                <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($remarques) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
        </form>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
