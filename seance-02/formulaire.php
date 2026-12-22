<?php
require __DIR__ . '/inc/db.php';

// Lit un champ envoyé en POST ; absent ou non textuel, il vaut ''
function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

// Vrai si la chaîne est une date qui existe, au format AAAA-MM-JJ (refuse 2026-02-30)
function dateValide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

$pdo = connecter();
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saisie = [
        'emprunteur'  => champ('emprunteur'),
        'email'       => champ('email'),
        'equipement'  => (int) champ('equipement'),
        'date_sortie' => champ('date_sortie'),
        'date_retour' => champ('date_retour'),
        'remarques'   => champ('remarques'),
    ];

    if ($saisie['emprunteur'] === '') {
        $erreurs['emprunteur'] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($saisie['email'] === '') {
        $erreurs['email'] = "L'adresse e-mail est obligatoire.";
    } elseif (filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
    }

    if ($saisie['equipement'] <= 0) {
        $erreurs['equipement'] = 'Choisissez un équipement.';
    } else {
        $requete = $pdo->prepare("SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'");
        $requete->execute([$saisie['equipement']]);
        if ($requete->fetch() === false) {
            $erreurs['equipement'] = "L'équipement choisi n'est pas disponible.";
        }
    }

    if ($saisie['date_sortie'] === '') {
        $erreurs['date_sortie'] = 'La date de sortie est obligatoire.';
    } elseif (!dateValide($saisie['date_sortie'])) {
        $erreurs['date_sortie'] = "La date de sortie n'est pas une date valide.";
    }

    if ($saisie['date_retour'] === '') {
        $erreurs['date_retour'] = 'La date de retour prévue est obligatoire.';
    } elseif (!dateValide($saisie['date_retour'])) {
        $erreurs['date_retour'] = "La date de retour prévue n'est pas une date valide.";
    } elseif (!isset($erreurs['date_sortie']) && $saisie['date_retour'] < $saisie['date_sortie']) {
        // Comparaison de chaînes possible : le format AAAA-MM-JJ suit l'ordre chronologique
        $erreurs['date_retour'] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
    }

    if (!$erreurs) {
        // Le prêt et le changement d'état sont enregistrés ensemble, ou pas du tout
        try {
            $pdo->beginTransaction();

            $ajout = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $ajout->execute([
                $saisie['equipement'],
                $saisie['emprunteur'],
                $saisie['email'],
                $saisie['date_sortie'],
                $saisie['date_retour'],
                $saisie['remarques'] === '' ? null : $saisie['remarques'],
            ]);

            // La condition sur l'état évite de prêter un équipement pris entre-temps
            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $maj->execute([$saisie['equipement']]);

            if ($maj->rowCount() === 1) {
                $pdo->commit();
            } else {
                $pdo->rollBack();
                $erreurs['equipement'] = "L'équipement n'est plus disponible : le prêt n'a pas été enregistré.";
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }

        if (!$erreurs) {
            header('Location: detail.php?id=' . (int) $saisie['equipement']);
            exit;
        }
    }

    // Un champ type="date" n'accepte qu'une date AAAA-MM-JJ valide : une saisie erronée n'est pas réaffichée
    foreach (['date_sortie', 'date_retour'] as $nom) {
        if (!dateValide($saisie[$nom])) {
            $saisie[$nom] = '';
        }
    }
} else {
    $saisie = [
        'emprunteur'  => '',
        'email'       => '',
        // filter_var renvoie false pour un tableau (?equipement[]=…), donc 0 après (int)
        'equipement'  => (int) filter_var($_GET['equipement'] ?? 0, FILTER_VALIDATE_INT),
        'date_sortie' => $pdo->query("SELECT date('now', 'localtime')")->fetchColumn(),
        'date_retour' => '',
        'remarques'   => '',
    ];
}

$disponibles = $pdo->query(
    "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();

$titre = 'Nouveau prêt';
$pageActive = 'formulaire';
require __DIR__ . '/inc/header.php';
?>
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
            <form action="formulaire.php" method="post">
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
<?php require __DIR__ . '/inc/footer.php'; ?>
