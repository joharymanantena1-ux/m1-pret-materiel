<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'emprunteur'  => '',
            'email'       => '',
            // filter_var renvoie false pour une valeur invalide, donc 0 après (int)
            'equipement'  => (int) filter_var(texte(Flight::request()->query->equipement), FILTER_VALIDATE_INT),
            'date_sortie' => aujourdhui(),
            'date_retour' => '',
            'remarques'   => '',
        ]);
    }

    public function enregistrer(): void
    {
        $saisie = [
            'emprunteur'  => texte(Flight::request()->data->emprunteur),
            'email'       => texte(Flight::request()->data->email),
            'equipement'  => (int) texte(Flight::request()->data->equipement),
            'date_sortie' => texte(Flight::request()->data->date_sortie),
            'date_retour' => texte(Flight::request()->data->date_retour),
            'remarques'   => texte(Flight::request()->data->remarques),
        ];

        $erreurs = Pret::valider($saisie);
        if (!$erreurs) {
            if (Pret::enregistrer($saisie)) {
                Flight::redirect(url('/equipements/' . $saisie['equipement']));
                return;
            }
            $erreurs['equipement'] = "L'équipement n'est plus disponible : le prêt n'a pas été enregistré.";
        }

        // Un champ type="date" n'accepte qu'une date AAAA-MM-JJ valide : une saisie erronée n'est pas réaffichée
        foreach (['date_sortie', 'date_retour'] as $nom) {
            if (!Pret::dateValide($saisie[$nom])) {
                $saisie[$nom] = '';
            }
        }

        $this->afficherFormulaire($saisie, $erreurs);
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        $pret = Pret::trouver($id);
        if ($pret === false) {
            erreur(404, 'Prêt introuvable.');
        }

        if (!Pret::rendre($id)) {
            erreur(409, 'Ce prêt est déjà rendu.');
        }

        Flight::redirect(url('/equipements/' . (int) $pret['equipement_id']));
    }

    // Formulaire vide en GET, ré-affiché avec la saisie et les messages après un POST refusé
    private function afficherFormulaire(array $saisie, array $erreurs = []): void
    {
        afficher('formulaire', [
            'saisie'      => $saisie,
            'erreurs'     => $erreurs,
            'disponibles' => Equipement::disponibles(),
        ], 'Nouveau prêt');
    }
}
