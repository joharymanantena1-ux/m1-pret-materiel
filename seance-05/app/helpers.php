<?php
function chemin_courant(): string
{
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Une valeur absente ou non textuelle (?q[]=a) vaut ''
function texte(mixed $valeur): string
{
    return is_string($valeur) ? trim($valeur) : '';
}

// Rend la vue dans la variable $contenu, puis la mise en page qui l'affiche
function afficher(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

// La page est capturée, pas affichée : le code HTTP doit partir avant elle
function erreur(int $code, string $message): never
{
    ob_start();
    afficher('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    $page = ob_get_clean();

    Flight::halt($code, $page);
    exit;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Classe de la pastille d'état, choisie dans une liste fermée : un état inattendu garde une pastille neutre
function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté'      => 'text-bg-warning',
        'En panne'   => 'text-bg-danger',
        default      => 'text-bg-secondary',
    };
}

// Les dates sont stockées en AAAA-MM-JJ et affichées en JJ/MM/AAAA
function date_fr(string $iso): string
{
    return date('d/m/Y', strtotime($iso));
}

// Date du jour en heure locale (fuseau réglé dans config.php)
function aujourdhui(): string
{
    return date('Y-m-d');
}

// Adresse interne avec ses paramètres ; une valeur vide (q = '') n'est pas mise dans l'URL
function url(string $chemin, array $parametres = []): string
{
    $parametres = array_filter($parametres, fn ($valeur) => $valeur !== '');
    return $parametres ? $chemin . '?' . http_build_query($parametres) : $chemin;
}

// Ajoute au journal d'accès une ligne « date méthode chemin code » pour la requête terminée
function journaliser_acces(string $methode, string $chemin): void
{
    // Sans caractères de contrôle, une requête ne peut pas ajouter une fausse ligne au journal
    $chemin = preg_replace('/[\x00-\x1F\x7F]/', '', $chemin);
    $ligne = date('Y-m-d H:i:s') . ' ' . $methode . ' ' . $chemin . ' ' . http_response_code() . PHP_EOL;
    file_put_contents(FICHIER_ACCES, $ligne, FILE_APPEND | LOCK_EX);
}

// Ajoute au journal des erreurs le détail technique, qui n'est jamais affiché au visiteur
function journaliser_erreur(Throwable $e): void
{
    $chemin = preg_replace('/[\x00-\x1F\x7F]/', '', chemin_courant());
    $message = preg_replace('/[\x00-\x1F\x7F]/', '', $e->getMessage());
    $texte = date('Y-m-d H:i:s') . ' ' . Flight::request()->method . ' ' . $chemin . ' '
        . get_class($e) . ' : ' . $message . ' (' . $e->getFile() . ':' . $e->getLine() . ')' . PHP_EOL
        . $e->getTraceAsString() . PHP_EOL;
    // @ : si le journal n'est pas inscriptible, la page 500 doit quand même s'afficher
    @file_put_contents(FICHIER_ERREURS, $texte, FILE_APPEND | LOCK_EX);
}
