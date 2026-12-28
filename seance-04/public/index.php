<?php
require __DIR__ . '/../src/config.php';
require RACINE . '/src/db.php';
require RACINE . '/src/helpers.php';
require RACINE . '/src/router.php';
require RACINE . '/src/actions.php';

$routes = require RACINE . '/src/routes.php';

// Exécutée à la fin de chaque requête, même après le exit de erreur() ou de rediriger()
register_shutdown_function('journaliser_acces', $_SERVER['REQUEST_METHOD'], chemin_courant());
repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
