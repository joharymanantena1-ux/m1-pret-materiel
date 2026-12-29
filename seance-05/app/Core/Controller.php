<?php
namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct()
    {
        $this->requete = new Request();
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

    // Envoie des données en JSON, sans mise en page
    protected function json(mixed $donnees): void
    {
        // Encodé avant l'en-tête : en cas d'échec, la réponse n'est pas annoncée comme du JSON
        $json = json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        header('Content-Type: application/json; charset=utf-8');
        echo $json;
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
