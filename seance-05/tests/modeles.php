<?php
// Base temporaire définie avant la configuration : la vraie base n'est jamais ouverte
define('DB_FILE', tempnam(sys_get_temp_dir(), 'pret-tests-'));

// Exécutée à la fin du script, même après une exception
register_shutdown_function(function (): void {
    unlink(DB_FILE);
});

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$nbVerifications = 0;
$nbEchecs = 0;

function verifier(bool $condition, string $message): void
{
    global $nbVerifications, $nbEchecs;

    $nbVerifications++;
    if (!$condition) {
        $nbEchecs++;
    }
    echo ($condition ? 'OK' : 'ÉCHEC') . ' ' . $message . PHP_EOL;
}

// Valeurs d'un formulaire correct ; $remplacements modifie seulement les champs utiles au test
function formulaire(array $remplacements = []): array
{
    return array_merge([
        'emprunteur'  => 'Rakoto',
        'email'       => 'rakoto@example.com',
        'equipement'  => 1,
        'date_sortie' => date('Y-m-d'),
        'date_retour' => date('Y-m-d', strtotime('+3 days')),
        'remarques'   => '',
    ], $remplacements);
}

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

// Équipements : 1 et 3 disponibles, 2 prêté, 4 en panne
$references = array_column(Equipement::tous(), 'reference');
verifier($references === ['CA-007', 'PC-014', 'RP-003', 'VP-001'], 'tous() renvoie les 4 équipements triés par référence');
verifier(array_column(Equipement::tous('ordi'), 'reference') === ['PC-014'], "tous('ordi') ne renvoie que l'ordinateur portable");
verifier(Equipement::tous('zzz') === [], "tous('zzz') renvoie un tableau vide");

$equipement = Equipement::trouver(1);
verifier($equipement !== false && $equipement['reference'] === 'VP-001', 'trouver(1) renvoie le vidéoprojecteur');
verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');

verifier(array_column(Equipement::disponibles(), 'reference') === ['RP-003', 'VP-001'], 'disponibles() ne renvoie que les équipements disponibles');
verifier(Equipement::decompte() === ['Disponible' => 2, 'Prêté' => 1, 'En panne' => 1], "decompte() donne le nombre d'équipements par état");

// Validation : seul le champ fautif doit être signalé
verifier(Pret::valider(formulaire()) === [], 'valider() accepte un formulaire correct');
verifier(array_keys(Pret::valider(formulaire(['email' => 'abc']))) === ['email'], 'valider() refuse un e-mail invalide');
verifier(array_keys(Pret::valider(formulaire(['equipement' => 2]))) === ['equipement'], 'valider() refuse un équipement déjà prêté');
verifier(array_keys(Pret::valider(formulaire(['emprunteur' => '']))) === ['emprunteur'], 'valider() refuse un emprunteur vide');
verifier(array_keys(Pret::valider(formulaire(['date_sortie' => '2026-02-30']))) === ['date_sortie'], "valider() refuse une date qui n'existe pas");
verifier(
    array_keys(Pret::valider(formulaire(['date_retour' => date('Y-m-d', strtotime('-1 day'))]))) === ['date_retour'],
    'valider() refuse un retour avant la sortie'
);
verifier(Pret::valider(formulaire(['date_retour' => date('Y-m-d', strtotime('+14 days'))])) === [], 'valider() accepte un prêt de 14 jours');
verifier(
    array_keys(Pret::valider(formulaire(['date_retour' => date('Y-m-d', strtotime('+15 days'))]))) === ['date_retour'],
    'valider() refuse un prêt de 15 jours'
);

// Enregistrement
verifier(Pret::enregistrer(formulaire()) === true, 'enregistrer() enregistre le prêt');
verifier(Equipement::trouver(1)['etat'] === 'Prêté', "après enregistrer(), l'équipement est « Prêté »");

$nbPrets = count(Pret::deEquipement(1));
verifier(Pret::enregistrer(formulaire()) === false, 'enregistrer() refuse un équipement déjà pris');
verifier(count(Pret::deEquipement(1)) === $nbPrets, "le refus n'ajoute aucun prêt");

// Retour du prêt enregistré plus haut, le premier de l'historique
$idPret = Pret::deEquipement(1)[0]['id'];
verifier(Pret::rendre($idPret) === true, 'rendre() enregistre le retour');
verifier(Equipement::trouver(1)['etat'] === 'Disponible', "après rendre(), l'équipement est « Disponible »");
verifier(Pret::rendre($idPret) === false, 'rendre() refuse un prêt déjà rendu');

echo "$nbVerifications vérifications, $nbEchecs échec(s)" . PHP_EOL;
exit($nbEchecs > 0 ? 1 : 0);
