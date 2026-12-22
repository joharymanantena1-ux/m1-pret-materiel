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

  $titre = $equipement ? $equipement['reference'] . ' ' . $equipement['designation'] : 'Équipement introuvable';
  $pageActive = 'equipements';
  // Sous-page de la rubrique Équipements : le lien est marqué aria-current="true" et non "page"
  $ariaCurrent = 'true';
  require __DIR__ . '/inc/header.php';
?>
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
<?php require __DIR__ . '/inc/footer.php'; ?>
