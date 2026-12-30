<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

class AccueilController
{
    public function index(): void
    {
        $decompte = Equipement::decompte();
        $pretsEnCours = Pret::enCours();

        afficher('accueil', [
            'aujourdhui'   => aujourdhui(),
            'stats'        => [
                'total'       => array_sum($decompte),
                'disponibles' => $decompte['Disponible'],
                'pretes'      => $decompte['Prêté'],
                'en_panne'    => $decompte['En panne'],
            ],
            'pretsEnCours' => $pretsEnCours,
            'nbPrets'      => count($pretsEnCours),
            'nbRetards'    => Pret::nombreRetards(),
        ], 'Tableau de bord');
    }
}
