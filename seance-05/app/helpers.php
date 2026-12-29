<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Une valeur absente ou non textuelle (?q[]=a) vaut ''
function texte(mixed $valeur): string
{
    return is_string($valeur) ? trim($valeur) : '';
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
