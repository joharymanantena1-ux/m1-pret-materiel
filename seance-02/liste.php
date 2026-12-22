<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();

  // Texte cherché dans la désignation : chaîne sans espaces superflus, '' si absent ou non textuel
  $q = $_GET['q'] ?? '';
  $q = is_string($q) ? trim($q) : '';

  // Requête préparée : $q est transmis comme une valeur, il ne peut pas modifier la requête
  $requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
  $requete->execute(['%' . $q . '%']);
  $equipements = $requete->fetchAll();
  $nb = count($equipements);

  $titre = 'Équipements';
  $pageActive = 'equipements';
  require __DIR__ . '/inc/header.php';
?>
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
      <div>
        <h2 class="mb-1">Équipements</h2>
        <p class="text-body-secondary mb-0"><?php if ($q === ''): ?><?= (int) $nb ?>&nbsp;<?= e($nb > 1 ? 'équipements' : 'équipement') ?><?php else: ?><?= (int) $nb ?>&nbsp;<?= e($nb > 1 ? 'résultats' : 'résultat') ?> pour «&nbsp;<?= e($q) ?>&nbsp;»<?php endif; ?></p>
      </div>
      <a class="btn btn-primary" href="formulaire.php">Nouveau prêt</a>
    </div>

    <form class="d-flex flex-wrap gap-2 mb-3" action="liste.php" method="get" role="search">
      <label for="recherche" class="visually-hidden">Rechercher par désignation</label>
      <input type="search" class="form-control w-auto" id="recherche" name="q" value="<?= e($q) ?>" placeholder="Désignation">
      <button type="submit" class="btn btn-outline-primary">Rechercher</button>
      <?php if ($q !== ''): ?>
        <a class="btn btn-link" href="liste.php">Effacer</a>
      <?php endif; ?>
    </form>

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
<?php require __DIR__ . '/inc/footer.php'; ?>
