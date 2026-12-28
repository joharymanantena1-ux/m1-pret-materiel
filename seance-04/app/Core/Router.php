<?php
namespace App\Core;

class Router
{
    // Chaque route : [méthode HTTP, motif du chemin, [classe du contrôleur, méthode à appeler]]
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $requete): void
    {
        $cheminConnu = false;

        foreach ($this->routes as [$methode, $motif, [$classe, $action]]) {
            if (preg_match($motif, $requete->chemin(), $trouve) !== 1) {
                continue;
            }
            $cheminConnu = true;

            if ($methode !== $requete->methode()) {
                continue;
            }

            array_shift($trouve);
            $controleur = new $classe($requete);
            $controleur->$action(...array_map('intval', $trouve));
            return;
        }

        $controleur = new Controller($requete);
        if ($cheminConnu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        $controleur->erreur(404, 'Page introuvable.');
    }
}
