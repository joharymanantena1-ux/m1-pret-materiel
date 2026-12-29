<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'emprunteur'  => '',
            'email'       => '',
            // filter_var renvoie false pour une valeur invalide, donc 0 après (int)
            'equipement'  => (int) filter_var($this->requete->get('equipement'), FILTER_VALIDATE_INT),
            'date_sortie' => aujourdhui(),
            'date_retour' => '',
            'remarques'   => '',
        ]);
    }

    public function enregistrer(): void
    {
        $saisie = [
            'emprunteur'  => $this->requete->post('emprunteur'),
            'email'       => $this->requete->post('email'),
            'equipement'  => (int) $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques'   => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($saisie);
        if (!$erreurs) {
            if (Pret::enregistrer($saisie)) {
                $this->rediriger('/equipements/' . $saisie['equipement']);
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
            $this->erreur(404, 'Prêt introuvable.');
        }

        if (!Pret::rendre($id)) {
            $this->erreur(409, 'Ce prêt est déjà rendu.');
        }

        $this->rediriger('/equipements/' . (int) $pret['equipement_id']);
    }

    // Formulaire vide en GET, ré-affiché avec la saisie et les messages après un POST refusé
    private function afficherFormulaire(array $saisie, array $erreurs = []): void
    {
        $this->vue('formulaire', [
            'saisie'      => $saisie,
            'erreurs'     => $erreurs,
            'disponibles' => Equipement::disponibles(),
        ], 'Nouveau prêt');
    }
}
