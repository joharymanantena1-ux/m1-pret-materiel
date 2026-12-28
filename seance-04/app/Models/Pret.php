<?php
namespace App\Models;

use App\Core\Database;
use DateTime;
use PDOException;

class Pret
{
    // Durée maximale d'un prêt, en jours
    public const DUREE_MAX = 14;

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // Historique d'un équipement, du prêt le plus récent au plus ancien
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective, remarques
            FROM prets
            WHERE equipement_id = :id
            ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    // Prêts non rendus, avec leur équipement
    public static function enCours(): array
    {
        return Database::connexion()->query(
            'SELECT p.emprunteur, p.date_retour_prevue, e.reference, e.designation
            FROM prets p
            JOIN equipements e ON e.id = p.equipement_id
            WHERE p.date_retour_effective IS NULL
            ORDER BY p.date_retour_prevue'
        )->fetchAll();
    }

    public static function nombreRetards(): int
    {
        $stmt = Database::connexion()->prepare(
            'SELECT COUNT(*) FROM prets WHERE date_retour_effective IS NULL AND date_retour_prevue < :aujourdhui'
        );
        $stmt->execute([':aujourdhui' => date('Y-m-d')]);
        return (int) $stmt->fetchColumn();
    }

    // Vrai si la chaîne est une date qui existe, au format AAAA-MM-JJ (refuse 2026-02-30)
    public static function dateValide(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }

    // Nombre de jours du calendrier entre deux dates valides (un changement d'heure ne fausse pas le résultat)
    private static function duree(string $debut, string $fin): int
    {
        return (new DateTime($debut))->diff(new DateTime($fin))->days;
    }

    // Renvoie les erreurs sous la forme champ => message ; tableau vide si les valeurs sont correctes
    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs['emprunteur'] = "Le nom de l'emprunteur est obligatoire.";
        }

        if ($valeurs['email'] === '') {
            $erreurs['email'] = "L'adresse e-mail est obligatoire.";
        } elseif (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
        }

        if ($valeurs['equipement'] <= 0) {
            $erreurs['equipement'] = 'Choisissez un équipement.';
        } elseif (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs['equipement'] = "L'équipement choisi n'est pas disponible.";
        }

        if ($valeurs['date_sortie'] === '') {
            $erreurs['date_sortie'] = 'La date de sortie est obligatoire.';
        } elseif (!self::dateValide($valeurs['date_sortie'])) {
            $erreurs['date_sortie'] = "La date de sortie n'est pas une date valide.";
        }

        if ($valeurs['date_retour'] === '') {
            $erreurs['date_retour'] = 'La date de retour prévue est obligatoire.';
        } elseif (!self::dateValide($valeurs['date_retour'])) {
            $erreurs['date_retour'] = "La date de retour prévue n'est pas une date valide.";
        } elseif (!isset($erreurs['date_sortie']) && $valeurs['date_retour'] < $valeurs['date_sortie']) {
            // Comparaison de chaînes possible : le format AAAA-MM-JJ suit l'ordre chronologique
            $erreurs['date_retour'] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
        } elseif (!isset($erreurs['date_sortie']) && self::duree($valeurs['date_sortie'], $valeurs['date_retour']) > self::DUREE_MAX) {
            $erreurs['date_retour'] = 'Un prêt ne peut pas dépasser ' . self::DUREE_MAX . ' jours.';
        }

        return $erreurs;
    }

    // Le prêt et le changement d'état sont enregistrés ensemble, ou pas du tout.
    // Renvoie false si l'équipement a été pris entre-temps.
    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            $ajout = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement, :emprunteur, :email, :date_sortie, :date_retour, :remarques)'
            );
            $ajout->execute([
                ':equipement'  => $valeurs['equipement'],
                ':emprunteur'  => $valeurs['emprunteur'],
                ':email'       => $valeurs['email'],
                ':date_sortie' => $valeurs['date_sortie'],
                ':date_retour' => $valeurs['date_retour'],
                ':remarques'   => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
            ]);

            // La condition sur l'état évite de prêter un équipement pris entre-temps
            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'");
            $maj->execute([':id' => $valeurs['equipement']]);

            if ($maj->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $pdo->commit();
            return true;
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    // Le retour du prêt et la remise à disposition sont enregistrés ensemble, ou pas du tout.
    // Renvoie false si le prêt est déjà rendu.
    public static function rendre(int $id): bool
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            // La condition IS NULL empêche de rendre deux fois le même prêt
            $retour = $pdo->prepare(
                'UPDATE prets SET date_retour_effective = :aujourdhui
                 WHERE id = :id AND date_retour_effective IS NULL'
            );
            $retour->execute([':aujourdhui' => date('Y-m-d'), ':id' => $id]);

            if ($retour->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $maj = $pdo->prepare(
                "UPDATE equipements SET etat = 'Disponible'
                 WHERE id = (SELECT equipement_id FROM prets WHERE id = :id) AND etat = 'Prêté'"
            );
            $maj->execute([':id' => $id]);

            $pdo->commit();
            return true;
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}
