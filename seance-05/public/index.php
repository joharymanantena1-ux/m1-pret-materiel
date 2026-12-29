<?php
// Une erreur que Flight n'attrape pas va dans la sortie du serveur, jamais dans la page
ini_set('display_errors', '0');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

Flight::set('flight.views.path', RACINE . '/app/Views');
// /Equipements n'est pas la même adresse que /equipements
Flight::set('flight.case_sensitive', true);
// Un champ _method ou un en-tête ne peut pas changer la méthode de la requête
Flight::set('flight.allow_method_override', false);

// Exécutée à la fin de chaque requête, même après le exit de erreur()
register_shutdown_function(fn () => journaliser_acces(Flight::request()->method, chemin_courant()));

require RACINE . '/config/routes.php';

Flight::start();
