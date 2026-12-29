<?php
// Titre, phrase et bouton selon l'erreur ; la page 500 n'affiche jamais $message
$accueil = ['/', "Revenir à l'accueil"];
$equipements = ['/equipements', 'Voir les équipements'];

[$titreErreur, $phrase, [$adresse, $bouton]] = match (true) {
    $code === 404 && $message === 'Équipement introuvable.' => ['Équipement introuvable', "Il ne figure pas dans l'inventaire.", $equipements],
    $code === 404 && $message === 'Prêt introuvable.'       => ['Prêt introuvable', 'Il ne figure pas dans la liste des prêts.', $equipements],
    $code === 404 => ['Page introuvable', "Vérifiez l'adresse ou revenez à l'accueil.", $accueil],
    $code === 405 => ['Action impossible', 'Utilisez les boutons du site.', $accueil],
    $code === 409 => ['Ce prêt est déjà rendu', "Rien n'a été modifié.", $equipements],
    default       => ['Une erreur est survenue', 'Réessayez dans quelques minutes.', $accueil],
};
?>
    <div class="mb-4">
      <h2 class="mb-1"><?= e($titreErreur) ?></h2>
      <p class="text-body-secondary mb-0"><?= e($phrase) ?></p>
    </div>

    <a class="btn btn-primary" href="<?= e(url($adresse)) ?>"><?= e($bouton) ?></a>
