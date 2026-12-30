<?php
$dbTemp = sys_get_temp_dir() . '/test_pret_' . uniqid() . '.sqlite';
define('DB_FILE', $dbTemp);

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$pdo = Database::connexion();
$pdo->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    if ($condition) {
        echo "[OK]    $message\n";
    } else {
        echo "[ÉCHEC] $message\n";
        $echecs++;
    }
}

verifier(count(Equipement::tous()) === 4, 'Equipement::tous() sans recherche retourne 4 équipements');
verifier(count(Equipement::tous('Vidéo')) === 1, 'Equipement::tous("Vidéo") retourne 1 équipement');
verifier(Equipement::trouver(1) !== null, 'Equipement::trouver(1) trouve un équipement existant');
verifier(!Equipement::trouver(999), 'Equipement::trouver(999) retourne false/null');
verifier(count(Equipement::disponibles()) === 2, 'Equipement::disponibles() retourne 2 équipements disponibles');

$erreursValide = Pret::valider([
    'emprunteur' => 'Testeur',
    'email' => 'test@example.com',
    'equipement' => 1,
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
]);
verifier(empty($erreursValide), 'Pret::valider() accepte un prêt valide');

$erreursEmail = Pret::valider([
    'emprunteur' => 'Testeur',
    'email' => '',
    'equipement' => 1,
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
]);
verifier(!empty($erreursEmail), 'Pret::valider() refuse un e-mail invalide/vide');

$erreursPrete = Pret::valider([
    'emprunteur' => 'Testeur',
    'email' => 'test@example.com',
    'equipement' => 2,
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
]);
verifier(!empty($erreursPrete), 'Pret::valider() refuse un équipement déjà prêté');

Pret::enregistrer([
    'equipement_id' => 1,
    'emprunteur' => 'Testeur',
    'email' => 'test@example.com',
    'date_sortie' => '2026-12-28',
    'date_retour_prevue' => '2026-12-30',
    'remarques' => '',
]);
verifier(!Equipement::estDisponible(1), 'Pret::enregistrer() passe l\'équipement 1 à Prêté');

$pretsEq1 = Pret::deEquipement(1);
$dernierPretId = (int) $pretsEq1[0]['id'];
Pret::rendre($dernierPretId);
verifier(Equipement::estDisponible(1), 'Pret::rendre() remet l\'équipement 1 à Disponible');

$pdo = null;
if (is_file($dbTemp)) {
    @unlink($dbTemp);
}

exit($echecs > 0 ? 1 : 0);
