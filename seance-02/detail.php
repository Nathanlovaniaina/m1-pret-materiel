<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$equipement) {
    http_response_code(404);
}

$etat_color = [
    'Disponible' => 'text-bg-success',
    'Prêté' => 'text-bg-warning',
    'En panne' => 'text-bg-danger'
];

$prets = [];
if ($equipement) {
    $stmtPrets = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmtPrets->execute([$id]);
    $prets = $stmtPrets->fetchAll(PDO::FETCH_ASSOC);
}
$pageTitle = ($equipement ? $equipement['reference'] . ' · ' . $equipement['designation'] : 'Équipement introuvable') . ' | Prêt de matériel';
$activePage = 'equipements';
require __DIR__ . '/inc/header.php';
?>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="mb-4">
                    <a href="liste.php" class="btn btn-sm btn-outline-secondary">&larr; Retour à la liste</a>
                </div>

                <?php if (!$equipement): ?>
                    <div class="alert alert-danger">Équipement introuvable.</div>
                <?php else: ?>
                    <section class="card mb-5">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Détails de l'équipement</span>
                            <span class="badge rounded-pill <?= e($etat_color[$equipement['etat']] ?? 'text-bg-secondary') ?>"><?= e($equipement['etat']) ?></span>
                        </div>
                        <div class="card-body">
                            <h1 class="h5 card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                            <?php if ($equipement['etat'] === 'Disponible'): ?>
                                <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary mt-2">Emprunter cet équipement</a>
                            <?php endif ?>
                        </div>
                    </section>

                    <section>
                        <h2 class="h4 mb-3">Historique des prêts</h2>
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">Emprunteur</th>
                                    <th scope="col">Date de sortie</th>
                                    <th scope="col">Retour prévu</th>
                                    <th scope="col">Retour effectif</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($prets)): ?>
                                    <tr>
                                        <td colspan="4" class="text-muted">Aucun prêt enregistré.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($prets as $pret): ?>
                                        <tr>
                                            <td><?= e($pret['emprunteur']) ?></td>
                                            <td><?= e($pret['date_sortie']) ?></td>
                                            <td><?= e($pret['date_retour_prevue']) ?></td>
                                            <td><?= $pret['date_retour_effective'] ? e($pret['date_retour_effective']) : '—' ?></td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php endif ?>
                            </tbody>
                        </table>
                    </section>
                <?php endif ?>

            </div>
        </div>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
