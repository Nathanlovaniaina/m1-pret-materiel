<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="mb-4">
            <a href="<?= e(url('/equipements')) ?>" class="btn btn-sm btn-outline-secondary">&larr; Retour à la liste</a>
        </div>

        <section class="card mb-5">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Détails de l'équipement</span>
                <span class="badge rounded-pill <?= e($etat_color[$equipement['etat']] ?? 'text-bg-secondary') ?>"><?= e($equipement['etat']) ?></span>
            </div>
            <div class="card-body">
                <h1 class="h5 card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                <?php if ($equipement['etat'] === 'Disponible'): ?>
                    <a href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>" class="btn btn-primary mt-2">Emprunter cet équipement</a>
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
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($prets)): ?>
                        <tr>
                            <td colspan="5" class="text-muted">Aucun prêt enregistré.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($prets as $pret): ?>
                            <tr>
                                <td><?= e($pret['emprunteur']) ?></td>
                                <td><?= e($pret['date_sortie']) ?></td>
                                <td><?= e($pret['date_retour_prevue']) ?></td>
                                <td><?= $pret['date_retour_effective'] ? e($pret['date_retour_effective']) : '—' ?></td>
                                <td>
                                    <?php if (!$pret['date_retour_effective']): ?>
                                        <form method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" class="d-inline">
                                            <button type="submit" class="btn btn-sm btn-outline-success">Retourner</button>
                                        </form>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </section>

    </div>
</div>
