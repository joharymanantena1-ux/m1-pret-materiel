    <div class="alert alert-danger" role="alert">
      <h2 class="h5 alert-heading">Erreur <?= (int) $code ?></h2>
      <p class="mb-0"><?= e($message) ?> <a class="alert-link" href="<?= e(url('/')) ?>">Revenir à l'accueil</a></p>
    </div>
