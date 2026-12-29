<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

return [
    ['GET',  '#^/$#',                   [AccueilController::class, 'index']],
    ['GET',  '#^/equipements$#',        [EquipementController::class, 'liste']],
    ['GET',  '#^/equipements/(\d+)$#',  [EquipementController::class, 'detail']],
    ['GET',  '#^/api/equipements$#',    [EquipementController::class, 'api']],
    ['GET',  '#^/prets/nouveau$#',      [PretController::class, 'formulaire']],
    ['POST', '#^/prets/nouveau$#',      [PretController::class, 'enregistrer']],
    ['POST', '#^/prets/(\d+)/retour$#', [PretController::class, 'retour']],
];
