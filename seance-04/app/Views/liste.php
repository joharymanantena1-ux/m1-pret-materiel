    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
      <div>
        <h2 class="mb-1">Équipements</h2>
        <p class="text-body-secondary mb-0"><?php if ($q === ''): ?><?= (int) $total ?>&nbsp;<?= e($total > 1 ? 'équipements' : 'équipement') ?><?php else: ?><?= (int) $total ?>&nbsp;<?= e($total > 1 ? 'résultats' : 'résultat') ?> pour «&nbsp;<?= e($q) ?>&nbsp;»<?php endif; ?><?php if ($nbPages > 1): ?> · page <?= (int) $page ?> sur <?= (int) $nbPages ?><?php endif; ?></p>
      </div>
      <a class="btn btn-primary" href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
    </div>

    <form class="d-flex flex-wrap gap-2 mb-3" action="<?= e(url('/equipements')) ?>" method="get" role="search">
      <label for="recherche" class="visually-hidden">Rechercher par désignation</label>
      <input type="search" class="form-control w-auto" id="recherche" name="q" value="<?= e($q) ?>" placeholder="Désignation">
      <?php /* Une nouvelle recherche repart page 1 en gardant le tri choisi */ ?>
      <input type="hidden" name="tri" value="<?= e($tri) ?>">
      <input type="hidden" name="ordre" value="<?= e($ordre) ?>">
      <button type="submit" class="btn btn-outline-primary">Rechercher</button>
      <?php if ($q !== ''): ?>
        <a class="btn btn-link" href="<?= e(url('/equipements', ['tri' => $tri, 'ordre' => $ordre])) ?>">Effacer</a>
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
              <tr>
                <td class="font-monospace d-none d-sm-table-cell"><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?><div class="small text-body-secondary font-monospace d-sm-none"><?= e($eq['reference']) ?></div></td>
                <td><span class="badge rounded-pill <?= e(classe_etat($eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir<span class="visually-hidden"> <?= e($eq['reference']) ?></span></a></td>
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
            <li class="page-item"><a class="page-link" href="<?= e(url('/equipements', [...$parametres, 'page' => $page - 1])) ?>">Précédent</a></li>
          <?php else: ?>
            <li class="page-item disabled"><span class="page-link">Précédent</span></li>
          <?php endif; ?>
          <?php for ($numero = 1; $numero <= $nbPages; $numero++): ?>
            <?php if ($numero === $page): ?>
              <li class="page-item active"><a class="page-link" href="<?= e(url('/equipements', [...$parametres, 'page' => $numero])) ?>" aria-current="page"><?= (int) $numero ?></a></li>
            <?php else: ?>
              <li class="page-item"><a class="page-link" href="<?= e(url('/equipements', [...$parametres, 'page' => $numero])) ?>"><?= (int) $numero ?></a></li>
            <?php endif; ?>
          <?php endfor; ?>
          <?php if ($page < $nbPages): ?>
            <li class="page-item"><a class="page-link" href="<?= e(url('/equipements', [...$parametres, 'page' => $page + 1])) ?>">Suivant</a></li>
          <?php else: ?>
            <li class="page-item disabled"><span class="page-link">Suivant</span></li>
          <?php endif; ?>
        </ul>
      </nav>
    <?php endif; ?>
