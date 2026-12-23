<h1>Équipements</h1>
<form method="get" action="<?= e(url('/equipements')) ?>" class="row g-2 mb-4">
    <div class="col-auto">
        <input type="text" name="q" class="form-control" placeholder="Rechercher (désignation ou état)..." value="<?= e($q) ?>">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Rechercher</button>
    </div>
</form>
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
        <?php foreach ($equipements as $eq): ?>
            <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge rounded-pill <?= e($etat_color[$eq['etat']] ?? 'text-bg-secondary') ?>"><?= e($eq['etat']) ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>
