<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre_page) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?= $chemin_actif === '/' ? 'active' : '' ?>" <?= $chemin_actif === '/' ? 'aria-current="page"' : '' ?> href="<?= e(url('/')) ?>">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= str_starts_with($chemin_actif, 'equipements') ? 'active' : '' ?>" <?= str_starts_with($chemin_actif, 'equipements') ? 'aria-current="page"' : '' ?> href="<?= e(url('/equipements')) ?>">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $chemin_actif === 'prets/nouveau' ? 'active' : '' ?>" <?= $chemin_actif === 'prets/nouveau' ? 'aria-current="page"' : '' ?> href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <?= $contenu ?>
    </main>

    <footer class="container text-center border-top py-4 mt-5">
        <p class="mb-0 small">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
