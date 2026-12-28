<?php
namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    // Chemin sans paramètres ni barre finale
    public function chemin(): string
    {
        return chemin_courant();
    }

    public function get(string $cle): string
    {
        return $this->texte($_GET, $cle);
    }

    public function post(string $cle): string
    {
        return $this->texte($_POST, $cle);
    }

    // Une valeur absente ou non textuelle (?q[]=a) vaut ''
    private function texte(array $source, string $cle): string
    {
        $valeur = $source[$cle] ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }
}
