<?php
// Une fonction par route : lecture de la requête, accès à la base, puis vue(), rediriger() ou erreur()

const PAR_PAGE = 10;

function action_accueil(): void
{
    $pdo = connecter();
    $aujourdhui = aujourdhui();

    $stats = $pdo->query(
        "SELECT COUNT(*) AS total,
                SUM(etat = 'Disponible') AS disponibles,
                SUM(etat = 'Prêté') AS pretes,
                SUM(etat = 'En panne') AS en_panne
        FROM equipements"
    )->fetch();

    $pretsEnCours = $pdo->query(
        'SELECT p.emprunteur, p.date_retour_prevue, e.reference, e.designation
        FROM prets p
        JOIN equipements e ON e.id = p.equipement_id
        WHERE p.date_retour_effective IS NULL
        ORDER BY p.date_retour_prevue'
    )->fetchAll();

    $nbPrets = count($pretsEnCours);
    $nbRetards = 0;
    foreach ($pretsEnCours as $pret) {
        if ($pret['date_retour_prevue'] < $aujourdhui) {
            $nbRetards++;
        }
    }

    vue('accueil', [
        'aujourdhui'   => $aujourdhui,
        'stats'        => $stats,
        'pretsEnCours' => $pretsEnCours,
        'nbPrets'      => $nbPrets,
        'nbRetards'    => $nbRetards,
    ], 'Tableau de bord');
}

function action_liste(): void
{
    $pdo = connecter();

    // Texte cherché dans la désignation : chaîne sans espaces superflus, '' si absent ou non textuel
    $q = $_GET['q'] ?? '';
    $q = is_string($q) ? trim($q) : '';

    // Liste blanche du tri : valeur acceptée dans l'URL => colonne SQL ; toute autre valeur => référence
    $colonnesTri = ['reference' => 'reference', 'designation' => 'designation', 'etat' => 'etat'];
    $tri = $_GET['tri'] ?? '';
    $tri = is_string($tri) && array_key_exists($tri, $colonnesTri) ? $tri : 'reference';
    $ordre = ($_GET['ordre'] ?? '') === 'desc' ? 'desc' : 'asc';

    // ORDER BY ne peut pas être lié : il est construit uniquement avec des textes de la liste blanche.
    // Référence puis id en second critère : l'ordre reste le même d'une page à l'autre quand des valeurs sont égales.
    $orderBy = $colonnesTri[$tri] . ($ordre === 'desc' ? ' DESC' : ' ASC') . ', reference, id';

    $filtre = '%' . $q . '%';
    $requete = $pdo->prepare('SELECT COUNT(*) FROM equipements WHERE designation LIKE ?');
    $requete->execute([$filtre]);
    $total = (int) $requete->fetchColumn();

    // Page entière ramenée entre 1 et la dernière page (valeur invalide => 1, aucun résultat => 1)
    $nbPages = max(1, (int) ceil($total / PAR_PAGE));
    $page = (int) filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
    $page = min(max($page, 1), $nbPages);

    $requete = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY $orderBy LIMIT ? OFFSET ?");
    $requete->bindValue(1, $filtre);
    $requete->bindValue(2, PAR_PAGE, PDO::PARAM_INT);
    $requete->bindValue(3, ($page - 1) * PAR_PAGE, PDO::PARAM_INT);
    $requete->execute();
    $equipements = $requete->fetchAll();

    // Liens des en-têtes : la colonne active inverse son sens, une autre colonne commence en croissant (page 1)
    $liensTri = [];
    foreach (array_keys($colonnesTri) as $colonne) {
        $sens = ($colonne === $tri && $ordre === 'asc') ? 'desc' : 'asc';
        $liensTri[$colonne] = url('/equipements', ['q' => $q, 'tri' => $colonne, 'ordre' => $sens]);
    }

    vue('liste', [
        'q'           => $q,
        'tri'         => $tri,
        'ordre'       => $ordre,
        'total'       => $total,
        'page'        => $page,
        'nbPages'     => $nbPages,
        'equipements' => $equipements,
        'liensTri'    => $liensTri,
        // Paramètres repris par les liens de pagination
        'parametres'  => ['q' => $q, 'tri' => $tri, 'ordre' => $ordre],
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }

    $requete = $pdo->prepare(
        'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective, remarques
        FROM prets
        WHERE equipement_id = ?
        ORDER BY date_sortie DESC, id DESC'
    );
    $requete->execute([$equipement['id']]);
    $historique = $requete->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'historique' => $historique,
    ], $equipement['reference'] . ' ' . $equipement['designation']);
}

// Lit un champ envoyé en POST ; absent ou non textuel, il vaut ''
function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// Vrai si la chaîne est une date qui existe, au format AAAA-MM-JJ (refuse 2026-02-30)
function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

// Affiche le formulaire (vide en GET, ré-affiché avec la saisie et les messages après un POST refusé)
function afficher_formulaire(array $saisie, array $erreurs): void
{
    $disponibles = connecter()->query(
        "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    vue('formulaire', [
        'saisie'      => $saisie,
        'erreurs'     => $erreurs,
        'disponibles' => $disponibles,
    ], 'Nouveau prêt');
}

function action_formulaire(): void
{
    afficher_formulaire([
        'emprunteur'  => '',
        'email'       => '',
        // filter_var renvoie false pour un tableau (?equipement[]=…), donc 0 après (int)
        'equipement'  => (int) filter_var($_GET['equipement'] ?? 0, FILTER_VALIDATE_INT),
        'date_sortie' => aujourdhui(),
        'date_retour' => '',
        'remarques'   => '',
    ], []);
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $erreurs = [];

    $saisie = [
        'emprunteur'  => champ('emprunteur'),
        'email'       => champ('email'),
        'equipement'  => (int) champ('equipement'),
        'date_sortie' => champ('date_sortie'),
        'date_retour' => champ('date_retour'),
        'remarques'   => champ('remarques'),
    ];

    if ($saisie['emprunteur'] === '') {
        $erreurs['emprunteur'] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($saisie['email'] === '') {
        $erreurs['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
    }

    if ($saisie['equipement'] <= 0) {
        $erreurs['equipement'] = 'Choisissez un équipement.';
    } else {
        $requete = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
        $requete->execute([$saisie['equipement']]);
        if ($requete->fetch() === false) {
            $erreurs['equipement'] = "L'équipement choisi n'est pas disponible.";
        }
    }

    if ($saisie['date_sortie'] === '') {
        $erreurs['date_sortie'] = 'La date de sortie est obligatoire.';
    } elseif (!date_valide($saisie['date_sortie'])) {
        $erreurs['date_sortie'] = "La date de sortie n'est pas une date valide.";
    }

    if ($saisie['date_retour'] === '') {
        $erreurs['date_retour'] = 'La date de retour prévue est obligatoire.';
    } elseif (!date_valide($saisie['date_retour'])) {
        $erreurs['date_retour'] = "La date de retour prévue n'est pas une date valide.";
    } elseif (!isset($erreurs['date_sortie']) && $saisie['date_retour'] < $saisie['date_sortie']) {
        // Comparaison de chaînes possible : le format AAAA-MM-JJ suit l'ordre chronologique
        $erreurs['date_retour'] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
    }

    if (!$erreurs) {
        // Le prêt et le changement d'état sont enregistrés ensemble, ou pas du tout
        try {
            $pdo->beginTransaction();

            $ajout = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $ajout->execute([
                $saisie['equipement'],
                $saisie['emprunteur'],
                $saisie['email'],
                $saisie['date_sortie'],
                $saisie['date_retour'],
                $saisie['remarques'] === '' ? null : $saisie['remarques'],
            ]);

            // La condition sur l'état évite de prêter un équipement pris entre-temps
            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $maj->execute([$saisie['equipement']]);

            if ($maj->rowCount() === 1) {
                $pdo->commit();
            } else {
                $pdo->rollBack();
                $erreurs['equipement'] = "L'équipement n'est plus disponible : le prêt n'a pas été enregistré.";
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }

        if (!$erreurs) {
            rediriger('/equipements/' . $saisie['equipement']);
        }
    }

    // Un champ type="date" n'accepte qu'une date AAAA-MM-JJ valide : une saisie erronée n'est pas réaffichée
    foreach (['date_sortie', 'date_retour'] as $nom) {
        if (!date_valide($saisie[$nom])) {
            $saisie[$nom] = '';
        }
    }

    afficher_formulaire($saisie, $erreurs);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT id, equipement_id FROM prets WHERE id = ?');
    $requete->execute([$id]);
    $pret = $requete->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }

    // Le retour du prêt et la remise à disposition sont enregistrés ensemble, ou pas du tout
    try {
        $pdo->beginTransaction();

        // La condition IS NULL empêche de rendre deux fois le même prêt
        $retour = $pdo->prepare(
            "UPDATE prets SET date_retour_effective = date('now', 'localtime')
             WHERE id = ? AND date_retour_effective IS NULL"
        );
        $retour->execute([$id]);

        if ($retour->rowCount() === 0) {
            $pdo->rollBack();
            erreur(409, 'Ce prêt est déjà rendu.');
        }

        $maj = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ? AND etat = 'Prêté'");
        $maj->execute([$pret['equipement_id']]);

        $pdo->commit();
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }

    rediriger('/equipements/' . (int) $pret['equipement_id']);
}
