<?php
  require __DIR__ . '/inc/db.php';

  const PAR_PAGE = 10;

  // Adresse de la liste avec ces paramètres ; une valeur vide (q = '') n'est pas mise dans l'URL
  function urlListe(array $parametres): string
  {
      $parametres = array_filter($parametres, fn ($valeur) => $valeur !== '');
      return $parametres ? 'liste.php?' . http_build_query($parametres) : 'liste.php';
  }

  $pdo = connecter();

  // Texte cherché dans la désignation : chaîne sans espaces superflus, '' si absent ou non textuel
  $q = $_GET['q'] ?? '';
  $q = is_string($q) ? trim($q) : '';

  // Liste blanche du tri : valeur acceptée dans l'URL => colonne SQL ; toute autre valeur => référence
  $colonnesTri = ['reference' => 'reference', 'designation' => 'designation', 'etat' => 'etat'];
  $tri = $_GET['tri'] ?? '';
  $tri = is_string($tri) && array_key_exists($tri, $colonnesTri) ? $tri : 'reference';
  $ordre = ($_GET['ordre'] ?? '') === 'desc' ? 'desc' : 'asc';

  // Un paramètre lié (?) ne remplace qu'une valeur, jamais un nom de colonne ni ASC/DESC : ORDER BY ne
  // peut donc pas être lié. Il est construit uniquement avec des textes de la liste blanche, pas avec la saisie.
  // Référence puis id en second critère : l'ordre reste le même d'une page à l'autre quand des valeurs sont égales.
  $orderBy = $colonnesTri[$tri] . ($ordre === 'desc' ? ' DESC' : ' ASC') . ', reference, id';

  $filtre = '%' . $q . '%';
  $requete = $pdo->prepare('SELECT COUNT(*) FROM equipements WHERE designation LIKE ?');
  $requete->execute([$filtre]);
  $total = (int) $requete->fetchColumn();

  // Page entière ramenée entre 1 et la dernière page (valeur invalide => 1, aucun résultat => 1)
  $nbPages = max(1, (int) ceil($total / PAR_PAGE));
  $page = (int) filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
  $page = min(max($page, 1), $nbPages);

  $requete = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY $orderBy LIMIT ? OFFSET ?");
  $requete->bindValue(1, $filtre);
  $requete->bindValue(2, PAR_PAGE, PDO::PARAM_INT);
  $requete->bindValue(3, ($page - 1) * PAR_PAGE, PDO::PARAM_INT);
  $requete->execute();
  $equipements = $requete->fetchAll();

  // Liens des en-têtes : la colonne active inverse son sens, une autre colonne commence en croissant (page 1)
  $liensTri = [];
  foreach (array_keys($colonnesTri) as $colonne) {
      $sens = ($colonne === $tri && $ordre === 'asc') ? 'desc' : 'asc';
      $liensTri[$colonne] = urlListe(['q' => $q, 'tri' => $colonne, 'ordre' => $sens]);
  }
  // Paramètres repris par les liens de pagination
  $parametres = ['q' => $q, 'tri' => $tri, 'ordre' => $ordre];

  $titre = 'Équipements';
  $pageActive = 'equipements';
  require __DIR__ . '/inc/header.php';
?>
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
      <div>
        <h2 class="mb-1">Équipements</h2>
        <p class="text-body-secondary mb-0"><?php if ($q === ''): ?><?= (int) $total ?>&nbsp;<?= e($total > 1 ? 'équipements' : 'équipement') ?><?php else: ?><?= (int) $total ?>&nbsp;<?= e($total > 1 ? 'résultats' : 'résultat') ?> pour «&nbsp;<?= e($q) ?>&nbsp;»<?php endif; ?><?php if ($nbPages > 1): ?> · page <?= (int) $page ?> sur <?= (int) $nbPages ?><?php endif; ?></p>
      </div>
      <a class="btn btn-primary" href="formulaire.php">Nouveau prêt</a>
    </div>

    <form class="d-flex flex-wrap gap-2 mb-3" action="liste.php" method="get" role="search">
      <label for="recherche" class="visually-hidden">Rechercher par désignation</label>
      <input type="search" class="form-control w-auto" id="recherche" name="q" value="<?= e($q) ?>" placeholder="Désignation">
      <?php /* Une nouvelle recherche repart page 1 en gardant le tri choisi */ ?>
      <input type="hidden" name="tri" value="<?= e($tri) ?>">
      <input type="hidden" name="ordre" value="<?= e($ordre) ?>">
      <button type="submit" class="btn btn-outline-primary">Rechercher</button>
      <?php if ($q !== ''): ?>
        <a class="btn btn-link" href="<?= e(urlListe(['tri' => $tri, 'ordre' => $ordre])) ?>">Effacer</a>
      <?php endif; ?>
    </form>

    <div class="card overflow-hidden">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
          <thead>
            <tr>
              <?php foreach (['reference' => 'Référence', 'designation' => 'Désignation', 'etat' => 'État'] as $colonne => $libelle): ?>
                <th scope="col"<?php if ($colonne === 'reference'): ?> class="d-none d-sm-table-cell"<?php endif; ?><?php if ($colonne === $tri): ?> aria-sort="<?= e($ordre === 'asc' ? 'ascending' : 'descending') ?>"<?php endif; ?>>
                  <a class="link-body-emphasis link-underline-opacity-25 link-underline-opacity-100-hover" href="<?= e($liensTri[$colonne]) ?>"><?= e($libelle) ?></a><?php if ($colonne === $tri): ?> <span aria-hidden="true"><?= e($ordre === 'asc' ? '↑' : '↓') ?></span><?php endif; ?>
                </th>
              <?php endforeach; ?>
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

    <?php if ($nbPages > 1): ?>
      <nav class="mt-3" aria-label="Pagination">
        <ul class="pagination flex-wrap justify-content-center mb-0">
          <?php if ($page > 1): ?>
            <li class="page-item"><a class="page-link" href="<?= e(urlListe([...$parametres, 'page' => $page - 1])) ?>">Précédent</a></li>
          <?php else: ?>
            <li class="page-item disabled"><span class="page-link">Précédent</span></li>
          <?php endif; ?>
          <?php for ($numero = 1; $numero <= $nbPages; $numero++): ?>
            <?php if ($numero === $page): ?>
              <li class="page-item active"><a class="page-link" href="<?= e(urlListe([...$parametres, 'page' => $numero])) ?>" aria-current="page"><?= (int) $numero ?></a></li>
            <?php else: ?>
              <li class="page-item"><a class="page-link" href="<?= e(urlListe([...$parametres, 'page' => $numero])) ?>"><?= (int) $numero ?></a></li>
            <?php endif; ?>
          <?php endfor; ?>
          <?php if ($page < $nbPages): ?>
            <li class="page-item"><a class="page-link" href="<?= e(urlListe([...$parametres, 'page' => $page + 1])) ?>">Suivant</a></li>
          <?php else: ?>
            <li class="page-item disabled"><span class="page-link">Suivant</span></li>
          <?php endif; ?>
        </ul>
      </nav>
    <?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>
