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
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $equipement ? e($equipement['reference'] . ' · ' . $equipement['designation']) : 'Équipement introuvable' ?> | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="index.html">Prêt de matériel</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="index.html">Accueil</a></li>
                        <li class="nav-item"><a class="nav-link" aria-current="page" href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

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

    <footer class="container text-center border-top py-4 mt-5">
        <p class="mb-0 small">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>