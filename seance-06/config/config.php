<?php
define('RACINE', dirname(__DIR__));
// Les tests définissent DB_FILE avant d'inclure ce fichier, pour ne pas toucher à la vraie base
if (!defined('DB_FILE')) {
    // Variable d'environnement absente ou vide : chemin par défaut
    define('DB_FILE', getenv('DB_FILE') ?: RACINE . '/data/pret.sqlite');
}
define('FICHIER_ACCES', RACINE . '/data/acces.log');
define('FICHIER_ERREURS', RACINE . '/data/erreurs.log');
define('NOM_APPLICATION', 'Prêt de matériel');

// php.ini règle PHP sur UTC : sans cette ligne, les heures du journal auraient 3 h de retard
date_default_timezone_set('Indian/Antananarivo');
