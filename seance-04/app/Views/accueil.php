    <div class="mb-4">
      <h2 class="mb-1">Tableau de bord</h2>
      <p class="text-body-secondary mb-0">Situation au <time datetime="<?= e($aujourdhui) ?>"><?= e(date_fr($aujourdhui)) ?></time> · <?php if ($nbPrets === 0): ?>aucun prêt en cours<?php else: ?><?= (int) $nbPrets ?>&nbsp;<?= e($nbPrets > 1 ? 'prêts' : 'prêt') ?> en cours, dont <?= (int) $nbRetards ?> en retard<?php endif; ?></p>
    </div>

    <section class="mb-4" aria-labelledby="titre-indicateurs">
      <h3 id="titre-indicateurs" class="visually-hidden">Indicateurs du parc</h3>
      <div class="row row-cols-2 row-cols-md-4 g-3">
        <div class="col">
          <div class="card h-100">
            <div class="card-body py-3">
              <p class="small text-body-secondary mb-1">Total</p>
              <p class="fs-3 fw-semibold mb-0"><?= (int) $stats['total'] ?></p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100">
            <div class="card-body py-3">
              <p class="small text-body-secondary mb-1">Disponibles</p>
              <p class="fs-3 fw-semibold mb-0"><?= (int) $stats['disponibles'] ?></p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100">
            <div class="card-body py-3">
              <p class="small text-body-secondary mb-1">Prêtés</p>
              <p class="fs-3 fw-semibold mb-0"><?= (int) $stats['pretes'] ?></p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100">
            <div class="card-body py-3">
              <p class="small text-body-secondary mb-1">En panne</p>
              <p class="fs-3 fw-semibold mb-0"><?= (int) $stats['en_panne'] ?></p>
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
                <?php foreach ($pretsEnCours as $pret): ?>
                  <tr>
                    <td class="ps-2 ps-sm-3"><?= e($pret['emprunteur']) ?></td>
                    <td><span class="font-monospace"><?= e($pret['reference']) ?></span><div class="small text-body-secondary"><?= e($pret['designation']) ?></div></td>
                    <td class="pe-2 pe-sm-3"><time datetime="<?= e($pret['date_retour_prevue']) ?>"><?= e(date_fr($pret['date_retour_prevue'])) ?></time><?php if ($pret['date_retour_prevue'] < $aujourdhui): ?> <span class="badge rounded-pill text-danger-emphasis bg-danger-subtle border border-danger-subtle">En retard</span><?php endif; ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (!$pretsEnCours): ?>
                  <tr>
                    <td colspan="3" class="text-center text-body-secondary py-3">Aucun prêt en cours</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="col-lg-4" aria-labelledby="titre-actions">
        <h3 id="titre-actions" class="small text-uppercase fw-semibold text-body-secondary mb-2">Actions rapides</h3>
        <div class="card">
          <div class="card-body d-grid gap-2">
            <a class="btn btn-primary" href="<?= e(url('/prets/nouveau')) ?>">Enregistrer un prêt</a>
            <a class="btn btn-outline-primary" href="<?= e(url('/equipements')) ?>">Consulter l'inventaire</a>
          </div>
        </div>
      </section>
    </div>
