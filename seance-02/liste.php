<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll(PDO::FETCH_ASSOC);
// $equipements= [];
$etat_color = [
    'Disponible' => 'text-bg-success',
    'Prêté' => 'text-bg-warning',
    'En panne' => 'text-bg-danger'
]
    ;
$pageTitle = 'Équipements | Prêt de matériel';
$activePage = 'equipements';
require __DIR__ . '/inc/header.php';
?>

    <main class="container my-5">
        <h1>Équipements</h1>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th scope="col">Référence</th>
                    <th scope="col">Désignation</th>
                    <th scope="col">État</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($equipements) > 0): ?>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td><span class='badge rounded-pill <?= e($etat_color[$eq['etat']]) ?>'>
                                    <?= e($eq['etat']) ?></span></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Aucun équipement
                        </td>
                    </tr>
                <?php endif ?>
                
                
                <!-- à ajouter : 3 autres équipements -->
            </tbody>
        </table>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
