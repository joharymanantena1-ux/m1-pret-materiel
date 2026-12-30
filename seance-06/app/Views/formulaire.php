    <div class="mb-4">
      <h2 class="mb-1">Nouveau prêt</h2>
      <p class="text-body-secondary mb-0">Enregistrez la sortie d'un équipement et sa date de retour prévue.</p>
    </div>

    <div class="row">
      <div class="col-lg-8">
        <?php if ($erreurs): ?>
          <div class="alert alert-danger" role="alert">
            <p class="fw-semibold mb-2">Le prêt n'a pas été enregistré :</p>
            <ul class="mb-0">
              <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if (!$disponibles): ?>
          <div class="alert alert-info" role="status">Aucun équipement n'est disponible pour le moment : aucun prêt ne peut être enregistré.</div>
        <?php endif; ?>

        <div class="card">
          <div class="card-body">
            <form action="<?= e(url('/prets/nouveau')) ?>" method="post">
              <p class="small text-body-secondary mb-3" aria-hidden="true">* champ obligatoire</p>

              <fieldset class="mb-4">
                <legend class="small text-uppercase fw-semibold text-body-secondary mb-3">Emprunteur</legend>

                <div class="mb-3">
                  <label for="emprunteur" class="form-label">Nom de l'emprunteur <span class="text-body-secondary" aria-hidden="true">*</span></label>
                  <input type="text" class="form-control<?= e(isset($erreurs['emprunteur']) ? ' is-invalid' : '') ?>" id="emprunteur" name="emprunteur" value="<?= e($saisie['emprunteur']) ?>" aria-describedby="emprunteur-aide" required>
                  <div class="form-text" id="emprunteur-aide">Nom et prénom de la personne responsable du matériel.</div>
                </div>

                <div class="mb-3">
                  <label for="email" class="form-label">E-mail <span class="text-body-secondary" aria-hidden="true">*</span></label>
                  <input type="email" class="form-control<?= e(isset($erreurs['email']) ? ' is-invalid' : '') ?>" id="email" name="email" value="<?= e($saisie['email']) ?>" required>
                </div>
              </fieldset>

              <fieldset class="mb-4">
                <legend class="small text-uppercase fw-semibold text-body-secondary mb-3">Prêt</legend>

                <div class="mb-3">
                  <label for="equipement" class="form-label">Équipement <span class="text-body-secondary" aria-hidden="true">*</span></label>
                  <select class="form-select<?= e(isset($erreurs['equipement']) ? ' is-invalid' : '') ?>" id="equipement" name="equipement" required>
                    <option value="">Choisir un équipement</option>
                    <?php foreach ($disponibles as $eq): ?>
                      <option value="<?= (int) $eq['id'] ?>"<?= e((int) $eq['id'] === $saisie['equipement'] ? ' selected' : '') ?>><?= e($eq['reference'] . ' · ' . $eq['designation']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label for="date_sortie" class="form-label">Date de sortie <span class="text-body-secondary" aria-hidden="true">*</span></label>
                    <input type="date" class="form-control<?= e(isset($erreurs['date_sortie']) ? ' is-invalid' : '') ?>" id="date_sortie" name="date_sortie" value="<?= e($saisie['date_sortie']) ?>" required>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label for="date_retour" class="form-label">Retour prévu <span class="text-body-secondary" aria-hidden="true">*</span></label>
                    <input type="date" class="form-control<?= e(isset($erreurs['date_retour']) ? ' is-invalid' : '') ?>" id="date_retour" name="date_retour" value="<?= e($saisie['date_retour']) ?>" aria-describedby="date_retour-aide" required>
                    <div class="form-text" id="date_retour-aide">Date à laquelle le matériel doit être rendu, au plus tôt le jour de la sortie.</div>
                  </div>
                </div>

                <div class="mb-3">
                  <label for="remarques" class="form-label">Remarques</label>
                  <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($saisie['remarques']) ?></textarea>
                </div>
              </fieldset>

              <button type="submit" class="btn btn-primary"<?= e($disponibles ? '' : ' disabled') ?>>Enregistrer le prêt</button>
            </form>
          </div>
        </div>
      </div>
    </div>
