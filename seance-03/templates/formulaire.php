<h1>Nouveau prêt</h1>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>
<form action="<?= e(url('/prets/nouveau')) ?>" method="post">

    <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($nom_emprunteur) ?>" required>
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
            <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($date_sortie) ?>" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($date_retour) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" class="form-control" name="remarques" rows="3"><?= e($remarques) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>
