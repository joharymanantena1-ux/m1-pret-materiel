<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();
  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
  $nb = count($equipements);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header class="navbar navbar-expand-md bg-body-tertiary border-bottom">
    <div class="container">
      <h1 class="h5 mb-0"><a class="navbar-brand" href="index.php">Prêt de matériel</a></h1>
      <button type="button" class="btn btn-sm btn-outline-primary ms-auto me-2 order-md-last ms-md-2 me-md-0" id="bouton-theme" aria-pressed="false">
        <svg class="icone-lune" aria-hidden="true" focusable="false" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M6 .278a.77.77 0 0 1 .08.858 7.2 7.2 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277q.792-.001 1.533-.16a.79.79 0 0 1 .81.316.73.73 0 0 1-.031.893A8.35 8.35 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.75.75 0 0 1 6 .278"/></svg>
        <svg class="icone-soleil d-none" aria-hidden="true" focusable="false" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8M8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0m0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13m8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5M3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8m10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0m-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0m9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707M4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708"/></svg>
        <span class="visually-hidden">Mode sombre</span>
      </button>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Afficher ou masquer la navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <nav class="collapse navbar-collapse" id="navigation" aria-label="Navigation principale">
        <div class="navbar-nav">
          <a class="nav-link" href="index.php">Accueil</a>
          <a class="nav-link active fw-semibold" aria-current="page" href="liste.php">Équipements</a>
          <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
        </div>
      </nav>
    </div>
  </header>

  <main class="container my-4">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
      <div>
        <h2 class="mb-1">Équipements</h2>
        <p class="text-body-secondary mb-0"><?= (int) $nb ?>&nbsp;<?= e($nb > 1 ? 'équipements' : 'équipement') ?></p>
      </div>
      <a class="btn btn-primary" href="formulaire.php">Nouveau prêt</a>
    </div>

    <div class="card overflow-hidden">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
          <thead>
            <tr>
              <th scope="col" class="d-none d-sm-table-cell">Référence</th>
              <th scope="col">Désignation</th>
              <th scope="col">État</th>
              <th scope="col" class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($equipements as $eq): ?>
              <?php
              // Classe choisie dans une liste fermée : un état inattendu garde une pastille neutre
              $classe = match ($eq['etat']) {
                  'Disponible' => 'text-bg-success',
                  'Prêté'      => 'text-bg-warning',
                  'En panne'   => 'text-bg-danger',
                  default      => 'text-bg-secondary',
              };
              ?>
              <tr>
                <td class="font-monospace d-none d-sm-table-cell"><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?><div class="small text-body-secondary font-monospace d-sm-none"><?= e($eq['reference']) ?></div></td>
                <td><span class="badge rounded-pill <?= e($classe) ?>"><?= e($eq['etat']) ?></span></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir<span class="visually-hidden"> <?= e($eq['reference']) ?></span></a></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$equipements): ?>
              <tr>
                <td colspan="4" class="text-center text-body-secondary py-4">Aucun équipement</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <footer class="mt-auto border-top py-3 text-center text-body-secondary small">
    <div class="container">
      <p class="mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
