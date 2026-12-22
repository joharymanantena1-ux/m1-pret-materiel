<?php
  require __DIR__ . '/inc/db.php';

  // Les dates sont stockées en AAAA-MM-JJ et affichées en JJ/MM/AAAA
  function dateFr(string $iso): string
  {
      return date('d/m/Y', strtotime($iso));
  }

  $pdo = connecter();

  // Entier strictement positif, sinon false (« abc », tableau, id absent)
  $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

  $equipement = false;
  if ($id !== false) {
      $requete = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = ?');
      $requete->execute([$id]);
      $equipement = $requete->fetch();
  }

  $historique = [];
  if ($equipement === false) {
      http_response_code(404);
  } else {
      $requete = $pdo->prepare(
          'SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective, remarques
          FROM prets
          WHERE equipement_id = ?
          ORDER BY date_sortie DESC, id DESC'
      );
      $requete->execute([$equipement['id']]);
      $historique = $requete->fetchAll();

      // Même pastille que la liste ; un état inattendu garde une pastille neutre
      $classeEtat = match ($equipement['etat']) {
          'Disponible' => 'text-bg-success',
          'Prêté'      => 'text-bg-warning',
          'En panne'   => 'text-bg-danger',
          default      => 'text-bg-secondary',
      };
  }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($equipement ? $equipement['reference'] . ' ' . $equipement['designation'] : 'Équipement introuvable') ?> | Prêt de matériel</title>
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
          <a class="nav-link active fw-semibold" aria-current="true" href="liste.php">Équipements</a>
          <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
        </div>
      </nav>
    </div>
  </header>

  <main class="container my-4">
    <?php if ($equipement === false): ?>
      <div class="alert alert-danger" role="alert">
        <h2 class="h5 alert-heading">Équipement introuvable</h2>
        <p class="mb-0">Aucun équipement ne correspond à cette adresse. <a class="alert-link" href="liste.php">Revenir à la liste des équipements</a></p>
      </div>
    <?php else: ?>
      <p class="mb-3"><a href="liste.php"><span aria-hidden="true">←</span> Retour à la liste</a></p>

      <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
          <h2 class="mb-1"><span class="font-monospace"><?= e($equipement['reference']) ?></span> · <?= e($equipement['designation']) ?></h2>
          <p class="text-body-secondary mb-0">État : <span class="badge rounded-pill <?= e($classeEtat) ?>"><?= e($equipement['etat']) ?></span></p>
        </div>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
        <?php endif; ?>
      </div>

      <section aria-labelledby="titre-historique">
        <h3 id="titre-historique" class="small text-uppercase fw-semibold text-body-secondary mb-2">Historique des prêts</h3>
        <div class="card">
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th scope="col" class="ps-2 ps-sm-3">Emprunteur</th>
                  <th scope="col">Sortie</th>
                  <th scope="col" class="d-none d-md-table-cell">Retour prévu</th>
                  <th scope="col" class="pe-2 pe-sm-3 pe-md-1">Retour effectif</th>
                  <th scope="col" class="d-none d-md-table-cell pe-3">Remarques</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($historique as $pret): ?>
                  <tr>
                    <td class="ps-2 ps-sm-3">
                      <?= e($pret['emprunteur']) ?>
                      <?php /* Sur mobile, les colonnes masquées sont rappelées sous le nom */ ?>
                      <div class="small text-body-secondary d-md-none">Retour prévu le <time datetime="<?= e($pret['date_retour_prevue']) ?>"><?= e(dateFr($pret['date_retour_prevue'])) ?></time></div>
                      <?php if (($pret['remarques'] ?? '') !== ''): ?>
                        <div class="small text-body-secondary text-break d-md-none"><?= e($pret['remarques']) ?></div>
                      <?php endif; ?>
                    </td>
                    <td><time datetime="<?= e($pret['date_sortie']) ?>"><?= e(dateFr($pret['date_sortie'])) ?></time></td>
                    <td class="d-none d-md-table-cell"><time datetime="<?= e($pret['date_retour_prevue']) ?>"><?= e(dateFr($pret['date_retour_prevue'])) ?></time></td>
                    <td class="pe-2 pe-sm-3 pe-md-1">
                      <?php if ($pret['date_retour_effective'] === null): ?>
                        <span class="badge rounded-pill text-warning-emphasis bg-warning-subtle border border-warning-subtle">En cours</span>
                      <?php else: ?>
                        <time datetime="<?= e($pret['date_retour_effective']) ?>"><?= e(dateFr($pret['date_retour_effective'])) ?></time>
                      <?php endif; ?>
                    </td>
                    <td class="d-none d-md-table-cell pe-3 text-break">
                      <?php if (($pret['remarques'] ?? '') !== ''): ?>
                        <?= e($pret['remarques']) ?>
                      <?php else: ?>
                        <span class="text-body-secondary"><span aria-hidden="true">—</span><span class="visually-hidden">Aucune</span></span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <?php if (!$historique): ?>
                  <tr>
                    <td colspan="5" class="text-center text-body-secondary py-3">Aucun prêt enregistré</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    <?php endif; ?>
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
