<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : trim($chemin, '/');
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}

function url(string $chemin): string
{
    if ($chemin === '' || $chemin === '/') {
        return '/';
    }

    return '/' . ltrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function rediriger(string $chemin, int $code = 302): never
{
    http_response_code($code);
    header('Location: ' . url($chemin));
    exit;
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    $fichier = RACINE . '/templates/' . ltrim($gabarit, '/') . '.php';
    if (!is_file($fichier)) {
        erreur(500, 'Gabarit introuvable.');
        return;
    }

    extract($donnees, EXTR_SKIP);

    ob_start();
    require $fichier;
    $contenu = ob_get_clean();

    $titre_page = $titre !== '' ? $titre . ' - ' . NOM_APPLICATION : NOM_APPLICATION;
    $chemin_actif = chemin_courant();

    require RACINE . '/templates/layout.php';
}