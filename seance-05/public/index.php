<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

// Exécutée à la fin de chaque requête, même après le exit de erreur() ou de rediriger()
register_shutdown_function('journaliser_acces', $_SERVER['REQUEST_METHOD'], chemin_courant());

$routeur = new Router(require RACINE . '/config/routes.php');
$routeur->repartir(new Request());
