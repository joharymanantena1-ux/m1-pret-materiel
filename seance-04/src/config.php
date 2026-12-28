<?php
define('RACINE', dirname(__DIR__));
define('DB_FILE', RACINE . '/data/pret.sqlite');
define('FICHIER_ACCES', RACINE . '/data/acces.log');
define('NOM_APPLICATION', 'Prêt de matériel');

// php.ini règle PHP sur UTC : sans cette ligne, les heures du journal auraient 3 h de retard
date_default_timezone_set('Indian/Antananarivo');
