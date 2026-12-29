<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;
use App\Core\Controller;
use flight\net\Route;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /api/equipements', [EquipementController::class, 'api']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);

Flight::map('notFound', function (): void {
    (new Controller())->erreur(404, 'Page introuvable.');
});

Flight::map('methodNotFound', function (Route $route): void {
    header('Allow: ' . implode(', ', $route->methods));
    (new Controller())->erreur(405, 'Méthode non autorisée pour cette adresse.');
});
