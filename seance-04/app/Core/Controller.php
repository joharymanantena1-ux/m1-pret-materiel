<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    // Exécute la vue avec ses données, capture son affichage puis l'insère dans la mise en page
    protected function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
    {
        // EXTR_SKIP : une donnée ne peut pas écraser $gabarit ni $titre
        extract($donnees, EXTR_SKIP);
        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();
        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): never
    {
        header('Location: ' . url($chemin));
        exit;
    }

    // Envoie le code HTTP puis affiche la page d'erreur dans la mise en page
    public function erreur(int $code, string $message): never
    {
        http_response_code($code);
        $this->vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
        exit;
    }
}
