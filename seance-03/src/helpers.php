<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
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

// Date du jour en heure locale, seule référence pour l'affichage et le calcul des retards
function aujourdhui(): string
{
    return connecter()->query("SELECT date('now', 'localtime')")->fetchColumn();
}

// Adresse interne avec ses paramètres ; une valeur vide (q = '') n'est pas mise dans l'URL
function url(string $chemin, array $parametres = []): string
{
    $parametres = array_filter($parametres, fn ($valeur) => $valeur !== '');
    return $parametres ? $chemin . '?' . http_build_query($parametres) : $chemin;
}

// Exécute le gabarit avec ses données, capture son affichage puis l'insère dans la mise en page
function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    // EXTR_SKIP : une donnée ne peut pas écraser $gabarit ni $titre
    extract($donnees, EXTR_SKIP);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

// Envoie le code HTTP puis affiche la page d'erreur dans la mise en page
function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}
