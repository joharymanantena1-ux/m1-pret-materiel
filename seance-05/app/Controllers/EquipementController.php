<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController extends Controller
{
    private const PAR_PAGE = 10;

    public function liste(): void
    {
        $q = texte(Flight::request()->query->q);
        $tri = $this->requete->get('tri');
        $tri = array_key_exists($tri, Equipement::COLONNES_TRI) ? $tri : 'reference';
        $ordre = $this->requete->get('ordre') === 'desc' ? 'desc' : 'asc';

        // Page entière ramenée entre 1 et la dernière page (valeur invalide => 1, aucun résultat => 1)
        $total = Equipement::compter($q);
        $nbPages = max(1, (int) ceil($total / self::PAR_PAGE));
        $page = (int) filter_var($this->requete->get('page'), FILTER_VALIDATE_INT);
        $page = min(max($page, 1), $nbPages);

        $this->vue('liste', [
            'q'           => $q,
            'tri'         => $tri,
            'ordre'       => $ordre,
            'total'       => $total,
            'page'        => $page,
            'nbPages'     => $nbPages,
            'equipements' => Equipement::page($q, $tri, $ordre, self::PAR_PAGE, ($page - 1) * self::PAR_PAGE),
            'liensTri'    => $this->liensTri($q, $tri, $ordre),
            // Paramètres repris par les liens de pagination
            'parametres'  => ['q' => $q, 'tri' => $tri, 'ordre' => $ordre],
        ], 'Équipements');
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if ($equipement === false) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $this->vue('detail', [
            'equipement' => $equipement,
            'historique' => Pret::deEquipement($id),
        ], $equipement['reference'] . ' ' . $equipement['designation']);
    }

    public function api(): void
    {
        $this->json(Equipement::tous(texte(Flight::request()->query->q)));
    }

    // Liens des en-têtes : la colonne active inverse son sens, une autre colonne commence en croissant (page 1)
    private function liensTri(string $q, string $tri, string $ordre): array
    {
        $liens = [];
        foreach (array_keys(Equipement::COLONNES_TRI) as $colonne) {
            $sens = ($colonne === $tri && $ordre === 'asc') ? 'desc' : 'asc';
            $liens[$colonne] = url('/equipements', ['q' => $q, 'tri' => $colonne, 'ordre' => $sens]);
        }
        return $liens;
    }
}
