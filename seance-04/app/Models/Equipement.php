<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Equipement
{
    // Liste blanche du tri : valeur acceptée dans l'URL => colonne SQL
    public const COLONNES_TRI = ['reference' => 'reference', 'designation' => 'designation', 'etat' => 'etat'];

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if ($recherche === '') {
            return Database::connexion()->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
        }

        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements WHERE designation LIKE :filtre ORDER BY reference'
        );
        $stmt->execute([':filtre' => '%' . $recherche . '%']);
        return $stmt->fetchAll();
    }

    // Nombre total de résultats, pour calculer le nombre de pages
    public static function compter(string $recherche = ''): int
    {
        $stmt = Database::connexion()->prepare('SELECT COUNT(*) FROM equipements WHERE designation LIKE :filtre');
        $stmt->execute([':filtre' => '%' . $recherche . '%']);
        return (int) $stmt->fetchColumn();
    }

    // Une page de la liste ; un tri ou un ordre inconnu donne la référence, en croissant
    public static function page(string $recherche, string $tri, string $ordre, int $limite, int $decalage): array
    {
        // ORDER BY ne peut pas être lié : il est construit uniquement avec des textes de la liste blanche.
        // Référence puis id en second critère : l'ordre reste le même d'une page à l'autre quand des valeurs sont égales.
        $colonne = self::COLONNES_TRI[$tri] ?? 'reference';
        $orderBy = $colonne . ($ordre === 'desc' ? ' DESC' : ' ASC') . ', reference, id';

        $stmt = Database::connexion()->prepare(
            "SELECT * FROM equipements WHERE designation LIKE :filtre ORDER BY $orderBy LIMIT :limite OFFSET :decalage"
        );
        $stmt->bindValue(':filtre', '%' . $recherche . '%');
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        return Database::connexion()->query(
            "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
        )->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare("SELECT 1 FROM equipements WHERE id = :id AND etat = 'Disponible'");
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() !== false;
    }

    public static function decompte(): array
    {
        // GROUP BY ne renvoie pas les états sans équipement : ils sont présents d'avance, à 0
        $decompte = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];

        $lignes = Database::connexion()->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat');
        foreach ($lignes as $ligne) {
            $decompte[$ligne['etat']] = (int) $ligne['nombre'];
        }

        return $decompte;
    }
}
