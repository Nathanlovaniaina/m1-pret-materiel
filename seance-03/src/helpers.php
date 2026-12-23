<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : trim($chemin, '/');
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    exit;
}
