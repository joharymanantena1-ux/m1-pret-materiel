<?php
// Titre et explication selon le code ; seule la page 500 est en rouge
[$titreErreur, $explication] = match ($code) {
    404     => ['Page introuvable', "Vérifiez l'adresse, ou reprenez depuis l'une des pages ci-dessous."],
    405     => ['Action non autorisée', 'Passez par les boutons et les formulaires du site.'],
    409     => ['Action impossible', "Aucune modification n'a été enregistrée."],
    default => ['Une erreur est survenue', 'Le problème vient du site. Réessayez plus tard.'],
};
$couleur = $code === 500 ? 'text-danger-emphasis bg-danger-subtle' : 'text-warning-emphasis bg-warning-subtle';
// Le message n'est pas affiché s'il répète le titre
$messageUtile = $code !== 500 && rtrim($message, '.') !== $titreErreur;
?>
    <div class="row justify-content-center">
      <section class="col-md-8 col-lg-6" aria-labelledby="titre-erreur">
        <div class="card">
          <div class="card-body text-center p-4">
            <span class="d-inline-flex rounded-circle p-3 mb-3 <?= e($couleur) ?>">
              <svg aria-hidden="true" focusable="false" width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/></svg>
            </span>
            <p class="small text-body-secondary mb-1">Erreur <?= (int) $code ?></p>
            <h2 id="titre-erreur" class="h4 mb-2"><?= e($titreErreur) ?></h2>
            <?php if ($messageUtile): ?>
              <p class="mb-1"><?= e($message) ?></p>
            <?php endif; ?>
            <p class="text-body-secondary mb-4"><?= e($explication) ?></p>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
              <a class="btn btn-primary" href="<?= e(url('/')) ?>">Revenir à l'accueil</a>
              <a class="btn btn-outline-primary" href="<?= e(url('/equipements')) ?>">Voir les équipements</a>
            </div>
          </div>
        </div>
      </section>
    </div>
