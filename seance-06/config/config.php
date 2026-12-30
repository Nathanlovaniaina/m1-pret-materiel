<?php
const NOM_APPLICATION = 'Pret de matériel';
define('RACINE', dirname(__DIR__));
if (!defined('DB_FILE')) {
    define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');
}
// define('DB_FILE', RACINE . '/public/pret.sqlite');