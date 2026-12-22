<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
          <a class="nav-link" href="liste.php">Équipements</a>
          <a class="nav-link active fw-semibold" aria-current="page" href="formulaire.php">Nouveau prêt</a>
        </div>
      </nav>
    </div>
  </header>

  <main class="container my-4">
    <h2 class="mb-1">Nouveau prêt</h2>
    <p class="text-body-secondary mb-3">Enregistrez la sortie d'un équipement et sa date de retour prévue.</p>
    <div class="card">
      <div class="card-body">
        <form action="#" method="post">

          <fieldset class="mb-4">
            <legend class="h5">Emprunteur</legend>

            <div class="mb-3">
              <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
              <input type="text" class="form-control" id="emprunteur" name="emprunteur" aria-describedby="emprunteur-aide" required>
              <div class="form-text" id="emprunteur-aide">Nom et prénom de la personne responsable du matériel.</div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">E-mail</label>
              <input type="email" class="form-control" id="email" name="email" aria-describedby="email-aide" required>
              <div class="form-text" id="email-aide">Adresse de contact, par exemple rakoto.andry@exemple.mg.</div>
            </div>
          </fieldset>

          <fieldset class="mb-4">
            <legend class="h5">Prêt</legend>

            <div class="mb-3">
              <label for="equipement" class="form-label">Équipement</label>
              <select class="form-select" id="equipement" name="equipement">
                <option value="VP-001">Vidéoprojecteur</option>
                <option value="PC-001">Ordinateur portable Lenovo ThinkPad E14</option>
                <option value="AP-001">Appareil photo Canon EOS 250D</option>
                <option value="EN-001">Enceinte portable JBL Flip 6</option>
              </select>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="date_sortie" class="form-label">Date de sortie</label>
                <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
              </div>

              <div class="col-md-6 mb-3">
                <label for="date_retour" class="form-label">Retour prévu</label>
                <input type="date" class="form-control" id="date_retour" name="date_retour" aria-describedby="date_retour-aide" required>
                <div class="form-text" id="date_retour-aide">Date à laquelle le matériel doit être rendu.</div>
              </div>
            </div>

            <div class="mb-3">
              <label for="remarques" class="form-label">Remarques</label>
              <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
            </div>
          </fieldset>

          <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
        </form>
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
