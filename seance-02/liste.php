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
        <p class="text-body-secondary mb-0">Inventaire du service informatique · 8&nbsp;équipements</p>
      </div>
      <a class="btn btn-primary" href="formulaire.php">Nouveau prêt</a>
    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
      <form class="d-flex flex-wrap gap-2" action="liste.php" method="get" role="search" aria-label="Rechercher dans l'inventaire">
        <label for="recherche" class="visually-hidden">Rechercher un équipement</label>
        <input type="search" class="form-control form-control-sm w-auto" id="recherche" name="q" placeholder="Réf., marque, modèle">
        <label for="filtre-etat" class="visually-hidden">État</label>
        <select class="form-select form-select-sm w-auto" id="filtre-etat" name="etat">
          <option value="">Tous les états</option>
          <option value="disponible">Disponible</option>
          <option value="prete">Prêté</option>
          <option value="en-panne">En panne</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary">Filtrer</button>
      </form>
      <div class="btn-group btn-group-sm" role="group" aria-label="Filtres rapides par état">
        <a class="btn btn-outline-primary active" aria-current="page" href="liste.php">Tous</a>
        <a class="btn btn-outline-primary" href="liste.php?etat=disponible">Disponibles</a>
        <a class="btn btn-outline-primary" href="liste.php?etat=prete">Prêtés</a>
        <a class="btn btn-outline-primary" href="liste.php?etat=en-panne">En panne</a>
      </div>
    </div>

    <div class="card overflow-hidden">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
          <thead>
            <tr>
              <th scope="col" class="d-none d-sm-table-cell">Référence</th>
              <th scope="col">Désignation</th>
              <th scope="col" class="d-none d-md-table-cell">Emplacement</th>
              <th scope="col">État</th>
              <th scope="col" class="d-none d-md-table-cell">Retour prévu</th>
              <th scope="col" class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="font-monospace d-none d-sm-table-cell">VP-001</td>
              <td>Vidéoprojecteur Epson EB-W51<div class="small text-body-secondary"><span class="font-monospace d-sm-none">VP-001 · </span>Audiovisuel</div></td>
              <td class="d-none d-md-table-cell">Salle B12</td>
              <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
              <td class="d-none d-md-table-cell text-body-secondary"><span aria-hidden="true">—</span><span class="visually-hidden">Aucun</span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir<span class="visually-hidden"> VP-001</span></a></td>
            </tr>
            <tr>
              <td class="font-monospace d-none d-sm-table-cell">VP-002</td>
              <td>Vidéoprojecteur BenQ MW560<div class="small text-body-secondary"><span class="font-monospace d-sm-none">VP-002 · </span>Audiovisuel</div></td>
              <td class="d-none d-md-table-cell">Salle B14</td>
              <td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
              <td class="d-none d-md-table-cell"><time datetime="2026-12-23">23/12/2026</time></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir<span class="visually-hidden"> VP-002</span></a></td>
            </tr>
            <tr>
              <td class="font-monospace d-none d-sm-table-cell">PC-001</td>
              <td>Ordinateur portable Lenovo ThinkPad E14<div class="small text-body-secondary"><span class="font-monospace d-sm-none">PC-001 · </span>Informatique</div></td>
              <td class="d-none d-md-table-cell">Bureau IT</td>
              <td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
              <td class="d-none d-md-table-cell"><time datetime="2026-12-18">18/12/2026</time> <span class="badge rounded-pill text-danger-emphasis bg-danger-subtle border border-danger-subtle">En retard</span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir<span class="visually-hidden"> PC-001</span></a></td>
            </tr>
            <tr>
              <td class="font-monospace d-none d-sm-table-cell">PC-002</td>
              <td>Ordinateur portable Dell Latitude 5440<div class="small text-body-secondary"><span class="font-monospace d-sm-none">PC-002 · </span>Informatique</div></td>
              <td class="d-none d-md-table-cell">Bureau IT</td>
              <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
              <td class="d-none d-md-table-cell text-body-secondary"><span aria-hidden="true">—</span><span class="visually-hidden">Aucun</span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir<span class="visually-hidden"> PC-002</span></a></td>
            </tr>
            <tr>
              <td class="font-monospace d-none d-sm-table-cell">AP-001</td>
              <td>Appareil photo Canon EOS 250D<div class="small text-body-secondary"><span class="font-monospace d-sm-none">AP-001 · </span>Audiovisuel</div></td>
              <td class="d-none d-md-table-cell">Bureau IT</td>
              <td><span class="badge rounded-pill text-bg-danger">En panne</span></td>
              <td class="d-none d-md-table-cell text-body-secondary"><span aria-hidden="true">—</span><span class="visually-hidden">Aucun</span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir<span class="visually-hidden"> AP-001</span></a></td>
            </tr>
            <tr>
              <td class="font-monospace d-none d-sm-table-cell">EN-001</td>
              <td>Enceinte portable JBL Flip 6<div class="small text-body-secondary"><span class="font-monospace d-sm-none">EN-001 · </span>Audiovisuel</div></td>
              <td class="d-none d-md-table-cell">Salle B14</td>
              <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
              <td class="d-none d-md-table-cell text-body-secondary"><span aria-hidden="true">—</span><span class="visually-hidden">Aucun</span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir<span class="visually-hidden"> EN-001</span></a></td>
            </tr>
            <tr>
              <td class="font-monospace d-none d-sm-table-cell">RS-001</td>
              <td>Switch Cisco Catalyst 2960-X 24 ports<div class="small text-body-secondary"><span class="font-monospace d-sm-none">RS-001 · </span>Réseau</div></td>
              <td class="d-none d-md-table-cell">Labo réseau</td>
              <td><span class="badge rounded-pill text-bg-warning">Prêté</span></td>
              <td class="d-none d-md-table-cell"><time datetime="2027-01-02">02/01/2027</time></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir<span class="visually-hidden"> RS-001</span></a></td>
            </tr>
            <tr>
              <td class="font-monospace d-none d-sm-table-cell">RS-002</td>
              <td>Routeur MikroTik hEX RB750Gr3<div class="small text-body-secondary"><span class="font-monospace d-sm-none">RS-002 · </span>Réseau</div></td>
              <td class="d-none d-md-table-cell">Labo réseau</td>
              <td><span class="badge rounded-pill text-bg-success">Disponible</span></td>
              <td class="d-none d-md-table-cell text-body-secondary"><span aria-hidden="true">—</span><span class="visually-hidden">Aucun</span></td>
              <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir<span class="visually-hidden"> RS-002</span></a></td>
            </tr>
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
