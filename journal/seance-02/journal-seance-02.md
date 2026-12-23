# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 22/12/2026 |
| **Durée réelle** | 1 h 09 (13:17 → 14:26, du début de la mise en place au dernier commit de code) + 33 min de mise en forme des journaux 1 et 2 |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | ac16b00 (Trier et paginer la liste des équipements (défi C), dernier commit de code) |
| **Système et version de PHP** | macOS 26.7.3 (25G342) · PHP 8.5.7 (cli) (NTS), installé avec Homebrew |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☑ |
| Connexion et requêtes avec PDO | ☐ | ☑ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☑ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☑ | ☐ |
| Échappement et failles XSS | ☐ | ☑ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13:18 → 13:23 | 1 | Trous de `seance-02/schema.sql`, `seance-02/inc/db.php` et `seance-02/init.php` remplis, puis `php init.php` lancé deux fois (« Base créée : 4 équipements », 4 équipements et 3 prêts, ni erreur ni doublon car les tables sont supprimées puis recréées), schéma vérifié avec `sqlite3 data/pret.sqlite '.schema'` (2 tables + table interne) et `data/pret.sqlite` absent de `git status` grâce à la règle `data/*.sqlite` de `seance-02/.gitignore`. | Aucune erreur PHP ou SQL, mais la table `sqlite_sequence` apparaît dans `.schema` alors qu'elle n'est pas dans `schema.sql`. | C'est la table interne de SQLite pour `AUTOINCREMENT`. |
| 13:23 → 13:33 | 2 | `liste.php` (trous remplis, pastille d'état par `match`, lien « Voir » vers `detail.php?id=N` avec `(int)`, compteur réel de 4 équipements) et `index.php` (indicateurs 4/2/1/1 en une requête, prêt en cours de Hery sur PC-014 « En retard », retour prévu 20/12/2026, date du jour lue dans SQLite avec `date('now','localtime')` car PHP est en UTC et le système en UTC+3) reliés à la base en partant de l'interface améliorée, dont tout le contenu inventé a été retiré (8 lignes statiques, indicateurs figés 8/4/3/1, 3 prêts fictifs), avec les captures `liste-360.png`, `liste-1280.png` et `liste-sombre-1280.png`. | Le relecteur a relevé 8 affichages `<?= … ?>` sans `e()` ni `(int)`, et le formateur de l'éditeur a ajouté une ligne vide après `?>`, d'où un saut de ligne avant `<!DOCTYPE html>`. | `(int)` ou `e()` ajouté aux 8 (23 `<?=` contrôlés, tous protégés), et saut de ligne sans effet (vnu : 0 erreur), mais `header()` devra rester avant toute sortie en partie 3. |
| 13:33 → 13:47 | 3 | `formulaire.php` écrit à partir du formulaire de la séance 1 (mêmes `name`/`id`, style de l'accueil et de la liste) avec la liste des équipements « Disponible » lue en base, la validation côté serveur (e-mail, dates, retour non antérieur à la sortie, équipement relu avec `etat = 'Disponible'`), les erreurs listées avec la saisie conservée, l'enregistrement en transaction (`UPDATE` avec `WHERE id = ? AND etat = 'Disponible'`, `rollBack` si `rowCount()` ≠ 1), 15 `<?=` protégés et la redirection, puis tests de la section 3, base remise à zéro avec `php init.php` (« Base créée : 4 équipements », 3 prêts) et captures `formulaire-erreurs-1280.png` (erreurs renvoyées par le serveur) et `formulaire-360.png`. | vnu refusait le HTML renvoyé après un POST avec des dates mal formées : « Day out of range » pour 2026-02-30 (ligne 84) et format non respecté pour 22/12/2026 (ligne 89), messages exacts en section 6. | Une date invalide n'est plus réaffichée : champ vidé, en `is-invalid`, erreur dans la liste. |
| 13:47 → 13:56 | 4 | `detail.php` écrit à partir de la fiche de la séance 1 avec l'id de l'URL validé (`filter_var(…, FILTER_VALIDATE_INT)`, `min_range` 1), la fiche et l'historique lus en base du plus récent au plus ancien (`ORDER BY date_sortie DESC, id DESC`), `http_response_code(404)` si l'id est invalide ou inexistant, le bouton « Emprunter » vers `formulaire.php?equipement=N` seulement si l'équipement est disponible et 17 `<?=` protégés, plus la redirection du formulaire changée en `header('Location: detail.php?id=' . (int) $saisie['equipement'])`, le contenu codé en dur retiré (VP-001, Salle B12, acheté en 2023, historique Rakoto 12/11 → 14/11 et Rasoa 03/11 → 05/11) et les captures `detail-1280.png` et `detail-404-1280.png` (`detail.php?id=999`). | Le script de contrôle signalait la page 404 en échec (« Failed to load resource: the server responded with a status of 404 (Not Found) ») alors que c'était le code 404 voulu, avec Bootstrap et `style.css` bien chargés. | Variante du script qui n'ignore que l'erreur 404 de la page testée (vérifiée par `diff`) : 6 cas sur 6 corrects. |
| 13:56 → 14:06 | 5 | Lignes communes comptées avant la factorisation avec `sed -n '/<!DOCTYPE html>/,/<main /p'`, `sed -n '/<\/main>/,$p'`, `diff` et `awk` (en-tête de 32 lignes dont 28 identiques dans les 4 pages, pied de 11 lignes identiques, soit 39 lignes strictement identiques par page, 156 au total, et 43 lignes de squelette commun par page, 172 au total), puis en-tête et pied déplacés dans `seance-02/inc/header.php` et `seance-02/inc/footer.php`, ce qui raccourcit les pages (index 167 → 128 lignes, liste 97 → 58, formulaire 252 → 213, detail 159 → 122) avec un HTML produit identique (`curl`, `diff`), sauf la ligne vide avant `<!DOCTYPE html>` disparue pour index et liste, sans capture. | Dans le script de transformation, un `?>` écrit dans un commentaire `//` a fermé le bloc PHP et provoqué une erreur fatale (section 6), avant toute écriture (pages vérifiées identiques avec `cmp`). | Commentaire corrigé (pas de `?>` dans un commentaire `//`), puis nouvelle exécution. |
| 14:06 → 14:16 | 6 | Recherche par désignation ajoutée dans `liste.php` (champ `q` conservé avec `e()`), puis injection SQL et faille XSS reproduites en local seulement, sans jamais commiter le code vulnérable : `' OR '1'='1` affichait les 4 équipements avec la requête concaténée et 0 avec la requête préparée, et le nom `<script>alert('XSS')</script>` ouvrait une alerte « XSS » sans `e()` puis s'affichait en texte une fois `e()` remis, avant le nettoyage de la base par `php init.php` (« Base créée : 4 équipements », 3 prêts) et 4 captures (détails en section 4). | La boîte alert n'apparaît pas sur une capture automatique, et la recherche `'` seule faisait planter la version vulnérable (erreur fatale, section 6). | Alerte relevée par le script Playwright et décrite en texte (`xss-avant-1280.png` montre la cellule vide), erreur fatale supprimée par la requête préparée. |
| 14:16 → 14:26 | 7 | Défi C (tri et pagination) choisi par l'étudiant et ajouté dans `liste.php` : tri par `?tri=…&ordre=…` (en-têtes cliquables) avec la liste blanche `$colonnesTri`, pagination par 10 avec `LIMIT ? OFFSET ?` liés en entiers, 28 `<?=` protégés, test avec 21 lignes temporaires (TS-001 à TS-021, 25 équipements) ajoutées par `sqlite3` puis base remise à zéro avec `php init.php` (« Base créée : 4 équipements »), captures `defi-avant-1280.png` et `defi-apres-1280.png` (détails en section 7). | Sur l'URL prévue pour la capture (`…&page=2`), la pagination dépassait de 2 px la fenêtre de 800 px. | Capture prise sur `liste.php?tri=designation&ordre=desc&page=3`, où tri et pagination sont visibles. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La première fois, `init.php` crée `data/pret.sqlite` et affiche « Base créée : 4 équipements » ; la deuxième fois, même message sans erreur ni doublon, car `schema.sql` commence par `DROP TABLE IF EXISTS` : les tables sont recréées, les id repartent de 1 et tout ce qui a été ajouté entre-temps est perdu. `ERRMODE_EXCEPTION` fait lever une `PDOException` dès qu'une requête échoue, au lieu de renvoyer `false` sans rien dire. Le `.sqlite` n'est pas versionné car c'est une donnée générée (`init.php` la recrée) qui change à chaque test, et la mettre dans git mélangerait mes données locales au dépôt.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= … ?>` est le raccourci de `<?php echo … ?>` : même résultat, plus court dans le HTML. `(int)` force l'id en nombre entier : seul un nombre peut se retrouver dans l'URL du lien `detail.php?id=`.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après l'enregistrement, on est redirigé vers une page en GET ; F5 recharge seulement cette page, le prêt n'est pas renvoyé (4 prêts avant et après). Sans redirection, F5 renverrait le POST : ici on aurait eu « L'équipement choisi n'est pas disponible » alors que le prêt était bien enregistré, et avec un autre formulaire, un doublon.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 39 lignes strictement identiques par page (28 dans l'en-tête, 11 dans le pied), soit 156 sur les 4 pages, plus 4 lignes qui ne changeaient que par le titre ou le lien actif. Si le fichier manque, `require` arrête le script avec une erreur fatale, alors qu'`include` affiche un warning et continue. Fragile : `header.php` utilise `$titre` et `$pageActive` sans qu'on voie d'où elles viennent (si une page oublie de les définir, on a un warning ou un mauvais titre), et `<main>` est ouvert dans un fichier et fermé dans un autre.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non : la requête préparée protège seulement la requête SQL, et dans l'expérience B le nom `<script>…` a été enregistré tel quel par une requête préparée, puis exécuté à l'affichage. `e()` protège l'affichage, pas la requête. Les deux ne sont pas interchangeables : il faut la requête préparée pour la base et l'échappement pour la page.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Avec la validation HTML désactivée comme dans les outils de développement (base de départ : 3 prêts, VP-001 et RP-003 Disponible, PC-014 Prêté, CA-007 En panne), réponse 200 sur `formulaire.php` avec l'alerte « Le prêt n'a pas été enregistré : », 5 erreurs (« Le nom de l'emprunteur est obligatoire. », « L'adresse e-mail est obligatoire. », « Choisissez un équipement. », « La date de sortie est obligatoire. », « La date de retour prévue est obligatoire. »), 5 champs en rouge et base inchangée (3 prêts). | Oui |
| E-mail invalide | Avec « rakoto@ » puis « rakoto.exemple.mg », réponse 200 avec la seule erreur « L'adresse e-mail n'est pas valide. », saisie conservée (nom, équipement, dates, remarque échappée) et base inchangée. | Oui |
| Retour antérieur à la sortie | Retour le 20/12/2026 pour une sortie le 22/12/2026 : réponse 200 avec l'erreur « Le retour prévu ne peut pas être antérieur à la date de sortie. », dates et saisie conservées, base inchangée. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Rabe, `rabe@example.com`, RP-003, du 22/12/2026 au 25/12/2026 : POST → 302 vers `liste.php`, RP-003 passe à « Prêté » dans la liste et la base compte 4 prêts, dont le nouveau prêt id 4 (retour effectif NULL). | Oui |
| Actualisation (F5) après enregistrement | F5 (`page.reload()`) ne renvoie qu'un GET de `liste.php` (4 prêts avant et après, pas de doublon), alors que le même POST renvoyé par `curl` (cas sans redirection) donne une réponse 200 sans redirection, « L'équipement choisi n'est pas disponible. » et toujours 4 prêts. | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Valeur d'une option changée en 2 (PC-014, Prêté) dans le navigateur : réponse 200 avec « L'équipement choisi n'est pas disponible. », liste remise sur « Choisir un équipement », autres champs conservés et base inchangée. | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `liste.php`, lignes 10-11, version temporaire : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";` puis `$equipements = $pdo->query($sql)->fetchAll();`
- **Recherche normale** (valeur saisie et résultat) : `Rasp` → requête `SELECT * FROM equipements WHERE designation LIKE '%Rasp%' ORDER BY reference` ; 1 résultat (RP-003 Raspberry Pi 4).
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : Requête obtenue (calculée avec la même ligne de concaténation) : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Affichage « 4 résultats pour « ' OR '1'='1 » » avec les 4 équipements (CA-007, PC-014, RP-003, VP-001). Explication : l'apostrophe saisie ferme la chaîne SQL après `%`, donc le reste devient du code SQL, et `designation LIKE '%'` rend la condition vraie pour toutes les lignes (le `'1'='1%'` reconstitué avec le `%'` ajouté par le code est faux, vérifié dans SQLite). Essais complémentaires : `zzz' OR 1=1 --` → 4 résultats dans l'ordre des id (`--` met en commentaire la fin de la requête, `ORDER BY` compris) ; `'` seul → erreur fatale (`PDOException`, message en section 6) qui révèle un morceau du SQL.
- **Correction appliquée** (copiez la ligne de code) : `liste.php`, lignes 11-12 : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$requete->execute(['%' . $q . '%']);`
- **Résultat après correction** : `Rasp` → 1 résultat (RP-003) ; `' OR '1'='1` → « 0 résultat pour « ' OR '1'='1 » » et ligne « Aucun équipement », car la saisie est cherchée comme texte ; `'` et `zzz' OR 1=1 --` → 0 résultat, aucune erreur. Limite notée : `%` et `_` saisis gardent leur rôle de joker `LIKE` (pas une faille, la valeur reste liée en paramètre). Captures : `injection-avant-1280.png` (saisie visible, 4 résultats), `injection-apres-1280.png` (0 résultat).

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `detail.php`, ligne 86 (cellule du nom dans l'historique), version temporaire : `<?= $pret['emprunteur'] ?>` au lieu de `<?= e($pret['emprunteur']) ?>`.
- **Valeur enregistrée** : emprunteur `<script>alert('XSS')</script>`, `xss@example.com`, RP-003, du 22/12/2026 au 24/12/2026, saisi dans le formulaire réel (POST → 302 vers `detail.php?id=3`), et nom stocké tel quel en base, car la requête préparée protège le SQL, pas l'affichage.
- **Comportement observé dans la page** : à l'ouverture de `detail.php?id=3` (Playwright), boîte de dialogue alert avec le message « XSS », cellule Emprunteur vide et, dans le HTML produit, la balise brute `<script>alert('XSS')</script>` dans la cellule. Capture : `xss-avant-1280.png` (cellule vide ; la boîte de dialogue n'apparaît pas sur une capture automatique).
- **Explication** : le texte saisi est inséré sans transformation dans le HTML, donc le navigateur le lit comme une balise `script` et exécute son contenu. N'importe quel visiteur de la fiche exécuterait ce code.
- **Correction appliquée et résultat** : `e()` remis : `<?= e($pret['emprunteur']) ?>` (`detail.php` redevenu identique à la version commitée, vérifié avec `cmp`) ; au rechargement, aucune boîte de dialogue, la cellule affiche le texte littéral `<script>alert('XSS')</script>` et le HTML produit contient `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;`. Capture : `xss-apres-1280.png` (texte littéral) ; base nettoyée ensuite avec `php init.php` (« Base créée : 4 équipements », 3 prêts).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 · niveau 1 (guidé)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Peux-tu compléter les trous de `seance-02/schema.sql`, `seance-02/inc/db.php` et `seance-02/init.php` comme dans l'énoncé, lancer `php init.php` deux fois et vérifier que la base est bien créée ?
- **Réponse retenue** (résumé) : Les trois fichiers complétés avec les mots attendus (`schema.sql` : PRIMARY, UNIQUE, NOT, 'Disponible', REFERENCES ; `db.php` : sqlite, ERRMODE_EXCEPTION, FETCH_ASSOC ; `init.php` : exec, fetchColumn), base créée avec 4 équipements et 3 prêts, seconde exécution sans erreur ni doublon.
- **Réponse rejetée ou modifiée**, avec la raison : Aucune, code conforme dès la première version.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Comparaison ligne à ligne avec les blocs de l'énoncé (`diff`), `php -l` sur `db.php` et `init.php`, `php init.php` lancé deux fois dans une copie du dossier, et contraintes contrôlées par PDO dans une transaction annulée (violations du CHECK sur `etat`, du UNIQUE sur `reference`, d'un NOT NULL et de la clé étrangère toutes refusées). Lecture de `.gitignore` et `git check-ignore` sur `data/pret.sqlite` (règle `seance-02/.gitignore:1`, `data/*.sqlite`) : aucun écart.
- **Apprentissage** (une phrase, avec vos mots) : Grâce au `DROP TABLE IF EXISTS`, `init.php` remet toujours la base dans le même état, mais je perds mes données de test.

### Échange n° 2

- **Partie / niveau** : Partie 2 · niveau 1 (guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Peux-tu compléter `liste.php` avec le code de l'énoncé et brancher `index.php` sur la base, en partant de l'interface améliorée de la séance 1 pour l'accueil et la liste, mais en enlevant tout ce qui n'existe pas dans la base ?
- **Réponse retenue** : `liste.php` avec les trous remplis (query, fetchAll, e, e, etat), pastille d'état choisie par `match`, lien Voir avec `(int)`, ligne « Aucun équipement » et compteur réel, puis `index.php` avec les indicateurs en une requête (`COUNT`, `SUM`), les prêts en cours par jointure `prets`/`equipements` (`date_retour_effective IS NULL`), la date du jour prise dans SQLite et les dates au format JJ/MM/AAAA via `dateFr()`, éléments inventés de l'interface améliorée retirés.
- **Réponse rejetée ou modifiée** : 8 affichages `<?= … ?>` sans `e()` ni `(int)` (compteurs, classe de la pastille, dates formatées, accords singulier/pluriel), relevés à la relecture et corrigés par ajout de `(int)` ou `e()`.
- **Vérification effectuée** : `php -l` des 2 pages, HTML produit récupéré par `curl` et validé par vnu (0 erreur), et script Playwright de rendu clair/sombre à 360, 768 et 1280 px (aucun débordement, contraste minimal 4,5:1). Texte affiché comparé au contenu réel de la base, aucune concaténation de `$_GET`/`$_POST` dans du SQL, et revue de chaque `<?=` : 23, tous protégés.
- **Apprentissage** : Tout ce qui est affiché doit passer par `e()` ou `(int)`, même un compteur ou une date qui semble sans danger.

### Échange n° 3

- **Partie / niveau** : Partie 3 · niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Peux-tu faire `formulaire.php` selon le cahier des charges de la partie 3 (une seule page qui affiche et traite le formulaire, les équipements disponibles pris dans la base, une vérification côté serveur du nom, de l'e-mail, des dates, du retour pas avant la sortie et de l'équipement disponible, les erreurs affichées sans perdre la saisie, le prêt enregistré avec l'équipement qui passe en « Prêté », puis une redirection), en partant du formulaire de la séance 1 avec le style de l'accueil et de la liste, sans rien inventer ?
- **Réponse retenue** : `formulaire.php` avec tout le traitement dans le bloc PHP du haut, liste des équipements « Disponible » lue en base, présélection par `?equipement=N`, validation serveur (`FILTER_VALIDATE_EMAIL`, `DateTime::createFromFormat`, équipement relu en base), alerte avec toutes les erreurs et saisie conservée, transaction `INSERT` + `UPDATE` avec `rollBack`, requêtes préparées, 15 `<?=` protégés, redirection `header('Location: liste.php')` puis `exit`, options statiques et adresse d'exemple inventée retirées.
- **Réponse rejetée ou modifiée** : Réaffichage des dates invalides abandonné après l'erreur vnu (section 6) : une date mal formée n'est plus réinjectée dans `value`, le champ est vidé et marqué `is-invalid`.
- **Vérification effectuée** : `php -l`, vnu (0 erreur sur `formulaire.php`, `formulaire.php?equipement=3` et les pages d'erreur après POST) et rendu Playwright clair/sombre à 360, 768 et 1280 px (aucun débordement, contraste minimal 4,5:1). Revue des 9 points du cahier des charges et des 15 `<?=`, et 6 tests réels avec Playwright et `curl` (section 3).
- **Apprentissage** : La validation côté serveur est indispensable : le navigateur se contourne, comme avec l'option modifiée en id 2.

### Échange n° 4

- **Partie / niveau** : Partie 4 · niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Peux-tu faire `detail.php` selon le cahier des charges de la partie 4 (vérifier l'id de l'URL, afficher la fiche et l'historique des prêts avec une requête préparée, renvoyer une 404 avec un message si l'id est faux ou n'existe pas, et n'afficher le bouton « Emprunter » que si l'équipement est disponible), en partant de la fiche de la séance 1 avec le style de l'accueil et de la liste, sans rien inventer ?
- **Réponse retenue** : `detail.php` avec l'id validé par `filter_var` (`FILTER_VALIDATE_INT`, `min_range` 1), fiche (référence, désignation, pastille d'état), historique par requête préparée du plus récent au plus ancien, pastille « En cours » sans retour effectif, « Aucun prêt enregistré » si vide, `http_response_code(404)` avant toute sortie avec alerte « Équipement introuvable », bouton « Emprunter » seulement si « Disponible », 17 `<?=` protégés, plus la redirection de `formulaire.php` après succès modifiée vers `detail.php?id=N` et le contenu codé en dur de la séance 1 retiré.
- **Réponse rejetée ou modifiée** : Aucune, pas d'écart à la relecture.
- **Vérification effectuée** : `php -l`, codes HTTP avec `curl -i` (id=1 à 4 → 200 ; id=999, abc, id[]=1, sans id, 0, -1, 1.5 → 404), vnu (0 erreur sur id=1, 2, 3 et 999) et rendu Playwright clair/sombre à 360, 768 et 1280 px sans débordement. Contrôle des 5 points du cahier des charges, texte affiché comparé à la base, revue des 17 `<?=` et redirection testée sur une copie (POST valide → 302 `Location: detail.php?id=3`, fiche avec le nouveau prêt en tête « En cours » et sans bouton Emprunter).
- **Apprentissage** : Un id venant de l'URL doit être validé, et un équipement introuvable doit renvoyer un vrai code 404, pas seulement un message.

### Échange n° 5

- **Partie / niveau** : Partie 5 · niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Peux-tu compter les lignes qui se répètent dans les 4 pages, puis mettre l'en-tête et le pied communs dans `inc/header.php` et `inc/footer.php`, inclus dans chaque page, avec le titre et le lien actif passés par des variables ?
- **Réponse retenue** : `inc/header.php` et `inc/footer.php` créés et inclus dans les 4 pages par `require __DIR__ . '/inc/header.php'` et `'/inc/footer.php'`, avec `$titre` (échappé avec `e()`), `$pageActive` et `$ariaCurrent` (facultative) définies par chaque page avant l'inclusion, `header()` et `http_response_code(404)` gardés avant, et des pages raccourcies (index 167 → 128 lignes, liste 97 → 58, formulaire 252 → 213, detail 159 → 122).
- **Réponse rejetée ou modifiée** : Aucune, pas d'écart à la relecture.
- **Vérification effectuée** : `php -l` des 6 fichiers, HTML produit comparé avant/après (`diff`), vnu (0 erreur sur les 5 URL) et rendu Playwright clair/sombre à 360, 768 et 1280 px sur les 4 pages, tout correct. Plus aucun HTML commun dupliqué dans les pages, liens actifs et titres vérifiés sur chaque page, 7 `<?=` de `header.php` tous via `e()` et redirection POST testée sur une copie (302 vers `detail.php?id=3`).
- **Apprentissage** : `require` évite de recopier 39 lignes par page, mais les variables partagées créent une dépendance cachée entre les fichiers.

### Échange n° 6

- **Partie / niveau** : Partie 6 · niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Peux-tu ajouter une recherche par désignation dans `liste.php`, puis me montrer en local l'injection SQL (requête concaténée, puis requête préparée) et la faille XSS (nom de l'emprunteur sans échappement dans `detail.php`, puis corrigé), en notant les vraies requêtes et les vrais résultats, sans commiter le code vulnérable ?
- **Réponse retenue** : Recherche GET dans `liste.php` (formulaire `role="search"`, champ `q` conservé avec `e()`, compteur de résultats, lien « Effacer ») avec requête préparée `LIKE ?` et valeur `'%' . $q . '%'`, et échappement `e()` conservé sur le nom de l'emprunteur dans `detail.php`.
- **Réponse rejetée ou modifiée** : Versions vulnérables volontairement temporaires (requête concaténée dans `liste.php`, `<?= $pret['emprunteur'] ?>` sans `e()` dans `detail.php`), remplacées par les corrections après les expériences et jamais commitées.
- **Vérification effectuée** : `php -l` des 8 fichiers, aucune concaténation de `$q`, `$_GET` ou `$_POST` dans du SQL ni code vulnérable résiduel, `detail.php` identique à la sauvegarde, et tests réels de la recherche (`Rasp`, `' OR '1'='1`, `'`, `q[]=x`, sans `q`, `<b>x</b>` échappé). vnu (0 erreur), rendu Playwright clair/sombre à 360, 768 et 1280 px tout correct, 13 `<?=` de `liste.php` protégés et lecture des 4 captures.
- **Apprentissage** : La requête préparée protège la base, `e()` protège la page : ce sont deux protections différentes.

### Échange n° 7

- **Partie / niveau** : Partie 7 · niveau 3 (défi C)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Pour le défi C, peux-tu ajouter dans `liste.php` le tri par `?tri=…&ordre=asc|desc` avec une liste blanche (reference, designation, etat, sinon tri par référence), la pagination par 10 avec `LIMIT`/`OFFSET` liés en entiers (page hors limites ramenée à la page 1 ou à la dernière), des liens qui gardent la recherche `?q=` (faits avec `http_build_query` et échappés), puis tester avec des lignes temporaires et remettre la base à zéro avec `php init.php` ?
- **Réponse retenue** : Liste blanche `$colonnesTri`, sens `asc`/`desc` contrôlé, `ORDER BY` construit uniquement avec les textes de la liste blanche, `COUNT(*)` préparé avec le même filtre, page bornée, `LIMIT ? OFFSET ?` liés avec `PDO::PARAM_INT`, `urlListe()` avec `http_build_query` et URL échappées, en-têtes de tri cliquables avec `aria-sort`, pagination Bootstrap, 28 `<?=` protégés.
- **Réponse rejetée ou modifiée** : URL de capture changée : page 3 au lieu de page 2, car sur `…&page=2` la pagination dépassait de 2 px la fenêtre de 800 px.
- **Vérification effectuée** : `php -l`, revue du code (liste blanche, `bindValue` entiers, `COUNT` préparé, bornage, URL échappées, 28 `<?=`) et tests réels par `curl` et parcours Playwright (recherche, Suivant, clic sur un en-tête, Effacer). vnu (0 erreur), rendu clair/sombre à 360, 768 et 1280 px tout correct, non-régression des autres pages, structure de `seance-02` conforme (pas de `retour.php`) et lecture des 2 captures.
- **Apprentissage** : On ne peut pas lier un nom de colonne dans ORDER BY, d'où la liste blanche, alors que LIMIT et OFFSET se lient comme des entiers.

### Échange n° 8

- **Partie / niveau** : Rédaction du journal (questions du TP, apprentissages, sections 8 et 9)
- **Essai seul avant le prompt** : Aucun, brouillons générés directement par Claude Code.
- **Prompt envoyé** : (résumé) Peux-tu me proposer des brouillons courts, avec un ton d'étudiant, pour les 5 questions du TP, l'« Apprentissage » de chaque échange et les sections 8 et 9, à partir de ce qui s'est vraiment passé pendant la séance (journal, code, captures) ?
- **Réponse retenue** : Brouillons des questions du TP, des apprentissages et de la section 9 ; une seule ligne « que je ne saurais pas expliquer » gardée (candidate n° 1, `seance-02/liste.php`, ligne 9).
- **Réponse rejetée ou modifiée** : Réponses de la section 8 remplacées par ma propre rédaction ; candidates n° 2 et 3 de la ligne non expliquée écartées ; « Écrire du SQL » mis en colonne 4 dans le niveau perçu après la séance.
- **Vérification effectuée** : Relecture par moi et comparaison avec ce qui s'est réellement passé pendant la séance (tests de la section 3, expériences de la section 4, code de `seance-02/`).
- **Apprentissage** : L'IA m'aide à démarrer un brouillon, mais c'est à moi de vérifier qu'il colle à ce qui s'est passé, et parfois de réécrire ma réponse.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Bad value “2026-02-30” for attribute “value” on element “input”: Day out of range.` ; `Bad value “22/12/2026” for attribute “value” on element “input”: The literal did not satisfy the date format.` (validateur vnu, HTML produit par `formulaire.php` après POST, lignes 84 et 89) | Une valeur hors format AAAA-MM-JJ réinjectée dans `value` d'un `input type="date"`. | Une date invalide n'est plus réaffichée : champ vidé, en `is-invalid`, erreur dans la liste des erreurs. | Ne réafficher que des dates validées. |
| `PHP Fatal error:  Uncaught Error: Failed opening required '…/scratchpad/inc/footer.php' (include_path='.:/usr/local/Cellar/php/8.5.7/share/php/pear') in …/scratchpad/factoriser-p5.php:23`, précédé de `PHP Warning:  require(…/scratchpad/inc/footer.php): Failed to open stream: No such file or directory in …/scratchpad/factoriser-p5.php on line 23` (chemin du dossier temporaire abrégé en « … ») (fichier `factoriser-p5.php`, ligne 23 : script de transformation hors dépôt) | Le `?>` écrit dans le commentaire `//` de la ligne 15 a fait sortir PHP du mode code (lignes suivantes affichées comme du texte), puis le `<?php` de la chaîne `"<?php require __DIR__ . '/inc/footer.php'; ?>"` de la ligne 23 l'a fait rentrer, si bien que le script a exécuté lui-même ce `require` avec `__DIR__` = dossier du script (`…/scratchpad`), où `inc/footer.php` n'existe pas, d'où le warning « Failed to open stream » puis l'erreur fatale « Failed opening required ». | Commentaire corrigé (sans `?>`) puis script relancé, sachant qu'il s'était arrêté avant toute écriture (pages vérifiées identiques avec `cmp`). | Ne jamais écrire `?>` dans un commentaire d'une ligne ; préférer `/* */` ou omettre la balise fermante. |
| `Uncaught PDOException: SQLSTATE[HY000]: General error: 1 unrecognized token: "' ORDER BY reference" in …/seance-02/liste.php:11` (chemin abrégé ; `liste.php`, ligne 11, version vulnérable ; erreur provoquée pendant l'expérience A par la recherche `'` seule) | L'apostrophe seule casse la requête concaténée : elle laisse une chaîne SQL non terminée (`' ORDER BY reference`). | Requête préparée (`prepare` avec `LIKE ?`, puis `execute(['%' . $q . '%'])`), avec laquelle la recherche `'` donne 0 résultat, sans erreur. | Ne jamais concaténer une saisie dans du SQL. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C (tri et pagination de la liste). Choix de l'étudiant : défi de difficulté moyenne qui porte sur la sécurité de `ORDER BY` et sur `LIMIT`/`OFFSET`.
- **Démarche suivie** : Tri par `?tri=…&ordre=asc|desc` avec la liste blanche `$colonnesTri` (reference, designation, etat ; contrôle `is_string` + `array_key_exists` ; valeur inconnue → tri par référence) et `$ordre = 'desc'` seulement si la valeur est exactement « desc », sinon `'asc'`, car un paramètre lié ne peut remplacer qu'une valeur, pas un nom de colonne ni `ASC`/`DESC`, avec un tri secondaire `reference` puis `id` pour un ordre stable entre les pages. Pagination par 10 avec `COUNT(*)` préparé sur le même filtre `LIKE`, page lue avec `filter_var` et bornée entre 1 et la dernière page, `LIMIT ? OFFSET ?` liés avec `bindValue(…, PDO::PARAM_INT)`, liens construits par `urlListe()` (`http_build_query`, `q` vide omis) et affichés avec `e()`, en-têtes cliquables avec `aria-sort` et flèche ↑/↓, pagination Bootstrap (page courante en `aria-current="page"`) seulement s'il y a plus d'une page, recherche qui repart page 1 en gardant tri et ordre, et 28 `<?=` tous via `e()` ou `(int)`. Test de la pagination : 21 équipements temporaires (TS-001 à TS-021, 25 au total) ajoutés dans la base locale avec `sqlite3 seance-02/data/pret.sqlite "WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i + 1 FROM n WHERE i < 21) INSERT INTO equipements (reference, designation, etat) SELECT printf('TS-%03d', i), 'Test ' || CASE i % 4 WHEN 0 THEN 'Casque' WHEN 1 THEN 'Clavier' WHEN 2 THEN 'Souris' ELSE 'Écran' END || ' ' || i, CASE i % 3 WHEN 0 THEN 'Disponible' WHEN 1 THEN 'Prêté' ELSE 'En panne' END FROM n;"`, puis base remise à zéro avec `php init.php` (« Base créée : 4 équipements »).
- **Résultat** (captures dans `journal/seance-02/captures/`) : Captures : `defi-avant-1280.png` (liste sans tri ni pagination, 4 équipements) ; `defi-apres-1280.png` (25 équipements avec les lignes temporaires, « Désignation ↓ », page 3 sur 3, pagination visible). Tests réels : sans paramètre → 25 équipements, page 1 sur 3, 10 lignes ; `tri=designation&ordre=desc` → ordre décroissant, ↓ sur Désignation ; `tri=foo` et `ordre=bar` → tri par référence croissant ; `tri=reference; DROP TABLE equipements` → tri par référence, table intacte (25 lignes) ; `tri[]=x`, `page[]=1` → valeurs par défaut sans warning ; `page=3` → 5 lignes ; `page=0`, `-2`, `abc` → page 1 ; `page=99` → page 3 ; `q=Test&page=2` → « 21 résultats pour « Test » · page 2 sur 3 », liens qui gardent `q`, tri et ordre ; `q=' OR '1'='1` → 0 résultat, pas de pagination.
- **Limites constatées** : Tri SQLite octet par octet (collation `BINARY`) : « Test Écran » après « Test Souris », nombres triés comme du texte (« Casque 12 » avant « Casque 4 »). Sous 576 px, la colonne Référence (et son lien de tri) est masquée. Quand `tri=reference`, l'`ORDER BY` contient `reference ASC, reference, id` (redondant, sans effet).

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

> Note : réponses rédigées avec l'aide d'une IA, relues et vérifiées par moi (voir Échange n° 8).

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET envoie les données dans l'URL (visibles, rechargeables) pour lire ou chercher : detail.php?id=1, liste.php?q=Rasp. POST les envoie dans le corps de la requête pour créer ou modifier : l'envoi du formulaire de prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> La requête préparée sépare la structure SQL des données : la saisie reste une simple valeur et ne peut pas modifier la requête. Elle protège de l'injection SQL et évite les erreurs dues aux apostrophes.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> htmlspecialchars convertit < > & " ' en entités HTML : le navigateur affiche le texte au lieu de l'interpréter. Il évite la faille XSS (injection de JavaScript dans la page).

**4. Pourquoi rediriger après un POST réussi ?**

> Après un POST réussi, on redirige vers une page en GET (modèle Post-Redirect-Get) : un F5 ne renvoie pas le formulaire et ne crée pas de doublon.

**5. Différence entre `include` et `require`**

> Si le fichier est introuvable, include affiche un warning et continue, require provoque une erreur fatale et arrête le script. require pour l'indispensable (inc/db.php), include pour l'optionnel.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Mélange des responsabilités : SQL, logique et HTML dans le même fichier (liste.php). Duplication : code répété d'une page à l'autre (dateFr(), pastilles d'état), donc chaque changement oblige à modifier plusieurs pages.

---

## 9. Bilan

- **Une notion maintenant claire** : requête préparée contre concaténation : la même recherche `' OR '1'='1` donnait 4 résultats d'un côté et 0 de l'autre.
- **Une notion encore floue** : à quel moment PHP envoie les en-têtes HTTP : pourquoi une simple ligne vide après `?>` (ajoutée par mon éditeur) peut empêcher `header()` de fonctionner.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-02/liste.php`, ligne 9 : `$parametres = array_filter($parametres, fn ($valeur) => $valeur !== '');`
- **Part du travail assistée par l'IA** (estimation en %) : environ 90 % (code, tests et journal factuel produits avec Claude Code ; mon travail : choix du défi C et de ses règles, relecture et validation de chaque étape).
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. SQL au milieu des pages : 14 appels `prepare`/`query` répartis dans les 4 pages, et `liste.php` enchaîne `COUNT`, requête paginée, construction des liens et HTML dans un seul fichier.
  2. Logique recopiée : `dateFr()` définie deux fois (`index.php:5`, `detail.php:5`), le `match` des pastilles d'état aussi (`liste.php:97`, `detail.php:36`), `SELECT date('now', 'localtime')` dans `index.php:13` et `formulaire.php:119`.
  3. Liens et noms de fichiers écrits à la main un peu partout : `'liste.php'` et `'detail.php?id='` dans `inc/header.php:29`, `detail.php:53` et `:56`, `index.php:123`, `liste.php:10` et `:108`, `formulaire.php:102`, donc renommer une page oblige à tout reprendre, et `header.php` dépend de variables définies ailleurs.
- **Question à poser en début de séance 3** : Comment sortir les requêtes SQL des pages, par exemple dans des fonctions ou des fichiers dédiés, sans tout réécrire ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☑ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☑ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☑ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☑ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
