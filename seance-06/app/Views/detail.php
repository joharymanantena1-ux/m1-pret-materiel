    <p class="mb-3"><a href="<?= e(url('/equipements')) ?>"><span aria-hidden="true">←</span> Retour à la liste</a></p>

    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
      <div>
        <h2 class="mb-1"><span class="font-monospace"><?= e($equipement['reference']) ?></span> · <?= e($equipement['designation']) ?></h2>
        <p class="text-body-secondary mb-0">État : <span class="badge rounded-pill <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span></p>
      </div>
      <?php if ($equipement['etat'] === 'Disponible'): ?>
        <a class="btn btn-primary" href="<?= e(url('/prets/nouveau', ['equipement' => (int) $equipement['id']])) ?>">Emprunter</a>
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
                    <div class="small text-body-secondary d-md-none">Retour prévu le <time datetime="<?= e($pret['date_retour_prevue']) ?>"><?= e(date_fr($pret['date_retour_prevue'])) ?></time></div>
                    <?php if (($pret['remarques'] ?? '') !== ''): ?>
                      <div class="small text-body-secondary text-break d-md-none"><?= e($pret['remarques']) ?></div>
                    <?php endif; ?>
                  </td>
                  <td><time datetime="<?= e($pret['date_sortie']) ?>"><?= e(date_fr($pret['date_sortie'])) ?></time></td>
                  <td class="d-none d-md-table-cell"><time datetime="<?= e($pret['date_retour_prevue']) ?>"><?= e(date_fr($pret['date_retour_prevue'])) ?></time></td>
                  <td class="pe-2 pe-sm-3 pe-md-1">
                    <?php if ($pret['date_retour_effective'] === null): ?>
                      <span class="badge rounded-pill text-warning-emphasis bg-warning-subtle border border-warning-subtle">En cours</span>
                    <?php /* Prêt en cours : le retour se fait en POST, jamais par un simple lien */ ?>
                    <form class="d-inline" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" method="post">
                      <button type="submit" class="btn btn-sm btn-outline-primary ms-1">Rendre<span class="visually-hidden"> le prêt de <?= e($pret['emprunteur']) ?></span></button>
                    </form>
                    <?php else: ?>
                      <time datetime="<?= e($pret['date_retour_effective']) ?>"><?= e(date_fr($pret['date_retour_effective'])) ?></time>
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
