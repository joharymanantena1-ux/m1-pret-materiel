<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;
use flight\net\Route;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
Flight::route('GET /api/equipements', [EquipementController::class, 'api']);
Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);

Flight::map('notFound', function (): void {
    erreur(404, 'Page introuvable.');
});

Flight::map('methodNotFound', function (Route $route): void {
    Flight::response()->header('Allow', implode(', ', $route->methods));
    erreur(405, 'Méthode non autorisée pour cette adresse.');
});

Flight::map('error', function (Throwable $e): void {
    // Retire les morceaux de page déjà produits avant l'erreur
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    journaliser_erreur($e);
    erreur(500, "Une erreur interne s'est produite. Réessayez plus tard.");
});
