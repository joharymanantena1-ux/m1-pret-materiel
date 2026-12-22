<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tableau de bord | Prêt de matériel</title>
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
          <a class="nav-link active fw-semibold" aria-current="page" href="index.php">Accueil</a>
          <a class="nav-link" href="liste.php">Équipements</a>
          <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
        </div>
      </nav>
    </div>
  </header>

  <main class="container my-4">
    <div class="mb-4">
      <h2 class="mb-1">Tableau de bord</h2>
      <p class="text-body-secondary mb-0">Situation au <time datetime="2026-12-22">22/12/2026</time> · 3 prêts en cours, dont 1 en retard</p>
    </div>

    <section class="mb-4" aria-labelledby="titre-indicateurs">
      <h3 id="titre-indicateurs" class="visually-hidden">Indicateurs du parc</h3>
      <div class="row row-cols-2 row-cols-md-4 g-3">
        <div class="col">
          <div class="card h-100">
            <div class="card-body py-3">
              <p class="small text-body-secondary mb-1">Total</p>
              <p class="fs-3 fw-semibold mb-0">8</p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100">
            <div class="card-body py-3">
              <p class="small text-body-secondary mb-1">Disponibles</p>
              <p class="fs-3 fw-semibold mb-0">4</p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100">
            <div class="card-body py-3">
              <p class="small text-body-secondary mb-1">Prêtés</p>
              <p class="fs-3 fw-semibold mb-0">3</p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100">
            <div class="card-body py-3">
              <p class="small text-body-secondary mb-1">En panne</p>
              <p class="fs-3 fw-semibold mb-0">1</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="row g-4">
      <section class="col-lg-8" aria-labelledby="titre-prets">
        <h3 id="titre-prets" class="small text-uppercase fw-semibold text-body-secondary mb-2">Prêts en cours</h3>
        <div class="card">
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th scope="col" class="ps-2 ps-sm-3">Emprunteur</th>
                  <th scope="col">Équipement</th>
                  <th scope="col" class="pe-2 pe-sm-3">Retour prévu</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="ps-2 ps-sm-3">Rakoto Andriamanana</td>
                  <td><span class="font-monospace">PC-001</span><div class="small text-body-secondary">Lenovo ThinkPad E14</div></td>
                  <td class="pe-2 pe-sm-3"><time datetime="2026-12-18">18/12/2026</time> <span class="badge rounded-pill text-danger-emphasis bg-danger-subtle border border-danger-subtle">En retard</span></td>
                </tr>
                <tr>
                  <td class="ps-2 ps-sm-3">Rasoa Rabemananjara</td>
                  <td><span class="font-monospace">VP-002</span><div class="small text-body-secondary">BenQ MW560</div></td>
                  <td class="pe-2 pe-sm-3"><time datetime="2026-12-23">23/12/2026</time></td>
                </tr>
                <tr>
                  <td class="ps-2 ps-sm-3">Andry Razafindrakoto</td>
                  <td><span class="font-monospace">RS-001</span><div class="small text-body-secondary">Cisco Catalyst 2960-X</div></td>
                  <td class="pe-2 pe-sm-3"><time datetime="2027-01-02">02/01/2027</time></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="col-lg-4" aria-labelledby="titre-actions">
        <h3 id="titre-actions" class="small text-uppercase fw-semibold text-body-secondary mb-2">Actions rapides</h3>
        <div class="card">
          <div class="card-body d-grid gap-2">
            <a class="btn btn-primary" href="formulaire.php">Enregistrer un prêt</a>
            <a class="btn btn-outline-primary" href="liste.php">Consulter l'inventaire</a>
          </div>
        </div>
      </section>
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
