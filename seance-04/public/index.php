<?php
require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';
require RACINE . '/app/helpers.php';

// Provisoire : à la partie suivante, new Router(...) et new Request() remplacent l'ancien routeur de src/
require RACINE . '/src/db.php';
require RACINE . '/src/router.php';
require RACINE . '/src/actions.php';

$routes = require RACINE . '/src/routes.php';

// Exécutée à la fin de chaque requête, même après le exit de erreur() ou de rediriger()
register_shutdown_function('journaliser_acces', $_SERVER['REQUEST_METHOD'], chemin_courant());
repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
