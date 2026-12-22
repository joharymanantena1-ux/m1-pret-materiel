# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 22/12/2026 |
| **Durée réelle** | 1 h 09 (13:17 → 14:26, du début de la mise en place au dernier commit de code) |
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
| 13:18 → 13:23 | 1 | Trous de l'énoncé remplis : `seance-02/schema.sql` (PRIMARY, UNIQUE, NOT, 'Disponible', REFERENCES), `seance-02/inc/db.php` (sqlite, ERRMODE_EXCEPTION, FETCH_ASSOC), `seance-02/init.php` (exec, fetchColumn). `php init.php` → « Base créée : 4 équipements ». Schéma vérifié avec `sqlite3 data/pret.sqlite '.schema'` : 2 tables + table interne `sqlite_sequence` ; 4 équipements, 3 prêts. Seconde exécution : même message, ni erreur ni doublon ; tables supprimées (`DROP TABLE IF EXISTS`) puis recréées, id repartis de 1 ; une donnée ajoutée entre-temps serait perdue. `data/pret.sqlite` créé, absent de `git status` (règle `data/*.sqlite` de `seance-02/.gitignore`). | Aucune erreur PHP ou SQL. Point d'attention : la table `sqlite_sequence` apparaît dans `.schema` alors qu'elle n'est pas dans `schema.sql`. | C'est la table interne de SQLite pour `AUTOINCREMENT`. |
| 13:23 → 13:33 | 2 | Point de départ : interface améliorée pour l'accueil et la liste ; formulaire et fiche repris de la séance 1. `liste.php` : code de l'énoncé, trous remplis (query, fetchAll, e, e, etat) ; colonnes Référence, Désignation, État (pastille), Action (Voir → `detail.php?id=N` avec `(int)`) ; pastille choisie par un `match` sur l'état (Disponible → vert, Prêté → jaune, En panne → rouge, sinon gris) ; ligne « Aucun équipement » si la liste est vide ; compteur réel (4 équipements). `index.php` : indicateurs Total, Disponibles, Prêtés, En panne en une requête (`COUNT` et `SUM`), affichés 4/2/1/1 ; « Prêts en cours » par jointure `prets`/`equipements` avec `date_retour_effective IS NULL` → Hery, PC-014 Ordinateur portable, retour prévu 20/12/2026, badge « En retard » ; date du jour prise dans SQLite (`date('now','localtime')`) car PHP est réglé sur UTC alors que le système est en UTC+3 ; dates affichées JJ/MM/AAAA par une petite fonction `dateFr()` dans la page. Retirés car absents de la base : dans `liste.php`, texte « Inventaire du service informatique », barre d'outils (recherche, select État, boutons de filtre), colonnes Emplacement et Retour prévu, catégories, 8 lignes statiques avec marques et modèles inventés ; dans `index.php`, date figée, indicateurs figés 8/4/3/1, 3 prêts fictifs (noms, marques). Captures (`journal/seance-02/captures/`) : `liste-360.png`, `liste-1280.png`, `liste-sombre-1280.png`. | Le relecteur a relevé 8 affichages `<?= … ?>` sans `e()` ni `(int)` (compteurs, classe de la pastille, dates formatées, accords singulier/pluriel). Autre point : le formateur de l'éditeur a réindenté le bloc PHP d'en-tête et ajouté une ligne vide après `?>`, d'où un saut de ligne avant `<!DOCTYPE html>` dans le HTML produit. | Ajout de `(int)` ou `e()` sur les 8 ; contrôle par une liste de tous les `<?=` (23, tous protégés). Le saut de ligne est sans effet (vnu : 0 erreur), mais `header()` devra rester avant toute sortie en partie 3. |
| 13:33 → 13:47 | 3 | Point de départ : formulaire de la séance 1. Style repris de l'accueil et de la liste : en-tête, card en `col-lg-8`, titres de fieldset en petites capitales grises, astérisque sur les champs requis et mention « * champ obligatoire ». Mêmes `name`/`id` qu'en séance 1. `formulaire.php` : même page pour GET (affichage) et POST (traitement), tout le traitement dans le bloc PHP du haut avant toute sortie ; liste déroulante = équipements « Disponible » lus en base (« RÉF · Désignation ») ; présélection par `?equipement=N` (lu avec `filter_var` et `FILTER_VALIDATE_INT`, ignoré si l'équipement n'est pas disponible) ; validation serveur : nom obligatoire, e-mail (`FILTER_VALIDATE_EMAIL`), deux dates obligatoires et existantes au format AAAA-MM-JJ (`DateTime::createFromFormat`), retour non antérieur à la sortie, équipement relu en base avec `etat = 'Disponible'` ; alerte listant toutes les erreurs, saisie conservée, champs en `is-invalid` ; transaction : `INSERT` du prêt + `UPDATE` de l'état en « Prêté » (`WHERE id = ? AND etat = 'Disponible'`), `rollBack` si `rowCount()` ≠ 1 ou exception ; requêtes préparées ; 15 `<?=`, tous via `e()` ou `(int)` ; redirection `header('Location: liste.php')` puis `exit`. Date de sortie préremplie avec la date du jour en GET (choix d'ergonomie, pas une règle). Retirés car absents de la base ou inventés : les 4 options statiques de la séance 1 (VP-001, PC-001, AP-001, EN-001), l'adresse inventée `rakoto.andry@exemple.mg` dans l'aide de l'e-mail ; l'encadré « Rappel des règles de prêt » n'existait pas dans cette source (rien à retirer). Tests de la section 3 faits sur le serveur réel, puis base remise à zéro avec `php init.php` (« Base créée : 4 équipements », 3 prêts). Captures (`journal/seance-02/captures/`) : `formulaire-erreurs-1280.png` (formulaire envoyé vide, validation du navigateur désactivée par script, erreurs renvoyées par le serveur), `formulaire-360.png`. | vnu refusait le HTML renvoyé après un POST avec des dates mal formées : « Day out of range » pour 2026-02-30 (ligne 84), format non respecté pour 22/12/2026 (ligne 89). Messages exacts en section 6. | Une date invalide n'est plus réaffichée : champ vidé, en `is-invalid`, erreur dans la liste. |
| 13:47 → 13:56 | 4 | Point de départ : fiche de la séance 1. Style repris de l'accueil et de la liste : titres de section, table compacte dans une card. `detail.php` : id lu dans l'URL avec `filter_var(…, FILTER_VALIDATE_INT)` et `min_range` 1 ; fiche = référence, désignation, état (pastille) ; historique de l'équipement par requête préparée, plus récent en premier (`ORDER BY date_sortie DESC, id DESC`) : emprunteur, sortie, retour prévu, retour effectif ou pastille « En cours », remarques (e-mail ni lu ni affiché) ; « Aucun prêt enregistré » si l'historique est vide ; id invalide ou inexistant → `http_response_code(404)` avant toute sortie, alerte « Équipement introuvable » et lien vers la liste ; bouton « Emprunter » seulement si l'état est « Disponible », vers `formulaire.php?equipement=N` ; 17 `<?=`, tous via `e()` ou `(int)` ; sur mobile, retour prévu et remarques masqués en colonnes et rappelés sous le nom. `formulaire.php` : redirection après succès modifiée vers la fiche (`header('Location: detail.php?id=' . (int) $saisie['equipement'])`). Retirés car absents de la base : titre, référence et pastille codés en dur (VP-001 Vidéoprojecteur Disponible), bloc Emplacement « Salle B12 » et Achat « acheté en 2023 », bouton Emprunter toujours visible sans id, historique statique (Rakoto 12/11 → 14/11, Rasoa 03/11 → 05/11, dates sans année). Captures (`journal/seance-02/captures/`) : `detail-1280.png` (VP-001, historique de 2 prêts, bouton Emprunter), `detail-404-1280.png` (`detail.php?id=999`). | Le script de contrôle du rendu signalait la page 404 en échec (« Failed to load resource: the server responded with a status of 404 (Not Found) ») alors que la page s'affiche correctement : c'est le code 404 voulu de la page elle-même, Bootstrap et `style.css` étant bien chargés. | Variante du script qui n'ignore que l'erreur 404 de la page testée (vérifiée par `diff`) : 6 cas sur 6 corrects. |
| 13:56 → 14:06 | 5 | Mesure avant la factorisation : en-tête (de `<!DOCTYPE html>` à `<main>`) de 32 lignes par page, dont 28 identiques dans les 4 pages ; les 4 autres ne différaient que par le titre (`<title>`) et le lien actif (3 liens ; `detail.php` avait `aria-current="true"` au lieu de `"page"`) ; pied (de `</main>` à la fin) de 11 lignes, toutes identiques. Soit 39 lignes strictement identiques par page (156 cumulées sur les 4 pages) et 43 lignes de squelette commun par page (172 au total). Méthode : extraction avec `sed -n '/<!DOCTYPE html>/,/<main /p'` et `sed -n '/<\/main>/,$p'`, comparaison avec `diff`, comptage avec `awk` des lignes identiques à la même position dans les 4 pages. Création de `seance-02/inc/header.php` (de `<!DOCTYPE html>` à l'ouverture de `<main>`) et `seance-02/inc/footer.php` (de `</main>` à `</html>`, scripts compris). Variables définies par chaque page avant l'inclusion : `$titre` (échappé avec `e()` dans `header.php`), `$pageActive` ('accueil', 'equipements', 'formulaire') et, facultative, `$ariaCurrent` ('page' par défaut, 'true' pour `detail.php`, sous-page de la rubrique Équipements). Les 4 pages utilisent `require __DIR__ . '/inc/header.php'` et `'/inc/footer.php'` ; `header()` et `http_response_code(404)` restent avant l'inclusion. Pages raccourcies : index 167 → 128 lignes, liste 97 → 58, formulaire 252 → 213, detail 159 → 122. HTML produit comparé avant/après (`curl`, `diff`) : identique octet pour octet pour formulaire, `formulaire.php?equipement=3`, detail id=1, id=2, id=999 (404 conservé) ; pour index et liste, seule différence : la ligne vide qui précédait `<!DOCTYPE html>` (ajoutée par le formateur de l'éditeur) a disparu. Aucune capture pour cette partie. | Dans le script de transformation utilisé pour déplacer le HTML commun, un `?>` écrit dans un commentaire `//` a fermé le bloc PHP : erreur fatale (message exact en section 6). Le script s'est arrêté avant toute écriture (pages vérifiées identiques avec `cmp`). | Commentaire corrigé (pas de `?>` dans un commentaire `//`), puis nouvelle exécution. |
| 14:06 → 14:16 | 6 | Recherche GET sur la désignation ajoutée dans `liste.php` (formulaire `role="search"`, champ `q` conservé avec `e()`, compteur « N résultat(s) pour « … » », lien « Effacer »). Deux failles reproduites en local uniquement ; le code vulnérable n'a jamais été commité. Expérience A (injection SQL) : requête concaténée temporaire dans `liste.php` ; `' OR '1'='1` → les 4 équipements ; `'` seul → erreur fatale ; correction par requête préparée → 0 résultat, aucune erreur. Expérience B (XSS) : `e()` retiré temporairement sur le nom de l'emprunteur dans `detail.php`, prêt enregistré par le formulaire avec le nom `<script>alert('XSS')</script>` → boîte alert « XSS » à l'ouverture de la fiche ; `e()` remis (fichier identique à la version commitée, vérifié avec `cmp`) → texte affiché littéralement. Détails en section 4. Base nettoyée ensuite avec `php init.php` (« Base créée : 4 équipements », 3 prêts). Captures (`journal/seance-02/captures/`) : `injection-avant-1280.png`, `injection-apres-1280.png`, `xss-avant-1280.png`, `xss-apres-1280.png`. | La boîte de dialogue alert n'apparaît pas sur une capture automatique. La recherche `'` seule dans la version vulnérable a provoqué une erreur fatale (section 6). | Alerte relevée par le script Playwright et décrite en texte ; `xss-avant-1280.png` montre la cellule vide. Erreur fatale supprimée par la requête préparée. |
| 14:16 → 14:26 | 7 | Défi C (tri et pagination) dans `liste.php`, choisi par l'étudiant. Tri par `?tri=…&ordre=…` avec liste blanche `$colonnesTri` (reference, designation, etat ; valeur inconnue → référence), sens limité à asc ou desc, `ORDER BY` construit uniquement avec les textes de la liste blanche, tri secondaire par référence puis id. Pagination par 10 : total par `COUNT(*)` préparé avec le même filtre `LIKE`, page bornée entre 1 et la dernière page, `LIMIT ? OFFSET ?` liés avec `bindValue(…, PDO::PARAM_INT)`. Liens construits par `urlListe()` (`http_build_query`, `q` conservé) et échappés avec `e()` ; en-têtes cliquables avec `aria-sort` et flèche ↑/↓ ; pagination Bootstrap affichée seulement s'il y a plus d'une page ; compteur « page X sur Y ». 28 `<?=`, tous via `e()` ou `(int)`. Test avec 21 lignes temporaires (TS-001 à TS-021, 25 équipements) ajoutées par `sqlite3` dans la base locale, puis base remise à zéro avec `php init.php` (« Base créée : 4 équipements »). Démarche, tests et limites détaillés en section 7. Captures (`journal/seance-02/captures/`) : `defi-avant-1280.png`, `defi-apres-1280.png`. | Sur l'URL prévue pour la capture (`…&page=2`), la pagination dépassait de 2 px la fenêtre de 800 px. | Capture prise sur `liste.php?tri=designation&ordre=desc&page=3`, où tri et pagination sont visibles. |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La première fois, `init.php` crée `data/pret.sqlite` et affiche « Base créée : 4 équipements ». La deuxième fois, même message, sans erreur ni doublon : `schema.sql` commence par `DROP TABLE IF EXISTS`, donc les tables sont supprimées puis recréées et les id repartent de 1 ; tout ce qui a été ajouté entre-temps est perdu. `ERRMODE_EXCEPTION` fait lever une `PDOException` dès qu'une requête échoue au lieu de renvoyer `false` sans rien dire : on voit l'erreur tout de suite. Le `.sqlite` n'est pas versionné parce que c'est une donnée générée (`init.php` la recrée) qui change à chaque test ; la mettre dans git mélangerait mes données locales au dépôt.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= … ?>` est le raccourci de `<?php echo … ?>` : même résultat, plus court dans le HTML. `(int)` force l'id en nombre entier : seul un nombre peut se retrouver dans l'URL du lien `detail.php?id=`.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après l'enregistrement, on est redirigé vers une page en GET ; F5 recharge seulement cette page, le prêt n'est pas renvoyé (4 prêts avant et après). Sans redirection, F5 renverrait le POST : ici on aurait eu « L'équipement choisi n'est pas disponible » alors que le prêt était bien enregistré, et avec un autre formulaire, un doublon.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 39 lignes strictement identiques par page (28 dans l'en-tête, 11 dans le pied), soit 156 sur les 4 pages ; 4 autres lignes ne changeaient que par le titre ou le lien actif. Si le fichier manque, `require` arrête le script avec une erreur fatale, `include` affiche un warning et continue. Fragile : `header.php` utilise `$titre` et `$pageActive` sans qu'on voie d'où elles viennent ; si une page oublie de les définir, on a un warning ou un mauvais titre. En plus, `<main>` est ouvert dans un fichier et fermé dans un autre.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non. La requête préparée protège seulement la requête SQL : dans l'expérience B, le nom `<script>…` a été enregistré tel quel par une requête préparée, puis exécuté à l'affichage. `e()` protège l'affichage, pas la requête. Les deux ne sont pas interchangeables : il faut les deux, la requête préparée pour la base et l'échappement pour la page.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Base avant les tests : 3 prêts ; VP-001 Disponible, PC-014 Prêté, RP-003 Disponible, CA-007 En panne. Validation HTML désactivée, comme dans les outils de développement. Réponse 200, on reste sur `formulaire.php`. Alerte « Le prêt n'a pas été enregistré : » avec 5 erreurs : « Le nom de l'emprunteur est obligatoire. », « L'adresse e-mail est obligatoire. », « Choisissez un équipement. », « La date de sortie est obligatoire. », « La date de retour prévue est obligatoire. ». 5 champs en rouge. Base inchangée (3 prêts). | Oui |
| E-mail invalide | Essais avec « rakoto@ » puis « rakoto.exemple.mg ». Réponse 200, seule erreur : « L'adresse e-mail n'est pas valide. ». Saisie conservée (nom, équipement, dates, remarque échappée). Base inchangée. | Oui |
| Retour antérieur à la sortie | Retour le 20/12/2026 pour une sortie le 22/12/2026. Réponse 200, erreur « Le retour prévu ne peut pas être antérieur à la date de sortie. ». Dates et saisie conservées. Base inchangée. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Rabe, `rabe@example.com`, RP-003, du 22/12/2026 au 25/12/2026. POST → 302 vers `liste.php`. Dans la liste, RP-003 passe à « Prêté ». En base : nouveau prêt id 4 (retour effectif NULL), 4 prêts. | Oui |
| Actualisation (F5) après enregistrement | F5 (`page.reload()`) : seul un GET de `liste.php` est renvoyé ; 4 prêts avant et après, pas de doublon. Même POST renvoyé par `curl` (cas sans redirection) : réponse 200 sans redirection, « L'équipement choisi n'est pas disponible. », toujours 4 prêts. | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Valeur d'une option changée en 2 (PC-014, Prêté) dans le navigateur. Réponse 200, « L'équipement choisi n'est pas disponible. ». Liste remise sur « Choisir un équipement », autres champs conservés. Base inchangée. | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `liste.php`, lignes 10-11, version temporaire : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";` puis `$equipements = $pdo->query($sql)->fetchAll();`
- **Recherche normale** (valeur saisie et résultat) : `Rasp` → requête `SELECT * FROM equipements WHERE designation LIKE '%Rasp%' ORDER BY reference` ; 1 résultat (RP-003 Raspberry Pi 4).
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : Requête obtenue (calculée avec la même ligne de concaténation) : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Affichage « 4 résultats pour « ' OR '1'='1 » », avec les 4 équipements (CA-007, PC-014, RP-003, VP-001). Explication : l'apostrophe saisie ferme la chaîne SQL après `%` ; le reste de la saisie devient du code SQL et change la structure de la requête. Ici la condition est vraie pour toutes les lignes à cause de `designation LIKE '%'` ; le `'1'='1%'` reconstitué avec le `%'` ajouté par le code est faux (vérifié dans SQLite). Essais complémentaires : `zzz' OR 1=1 --` → 4 résultats dans l'ordre des id (le `--` met en commentaire la fin de la requête, `ORDER BY` compris) ; `'` seul → page en erreur fatale (`PDOException`, message en section 6), qui révèle aussi un morceau du SQL.
- **Correction appliquée** (copiez la ligne de code) : `liste.php`, lignes 11-12 : `$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');` puis `$requete->execute(['%' . $q . '%']);`
- **Résultat après correction** : `Rasp` → 1 résultat (RP-003). `' OR '1'='1` → « 0 résultat pour « ' OR '1'='1 » », ligne « Aucun équipement » : la saisie est cherchée comme texte. `'` et `zzz' OR 1=1 --` → 0 résultat, aucune erreur. Limite notée : `%` et `_` saisis gardent leur rôle de joker `LIKE` (pas une faille, la valeur reste liée en paramètre). Captures : `injection-avant-1280.png` (saisie visible, 4 résultats), `injection-apres-1280.png` (0 résultat).

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `detail.php`, ligne 86 (cellule du nom dans l'historique), version temporaire : `<?= $pret['emprunteur'] ?>` au lieu de `<?= e($pret['emprunteur']) ?>`.
- **Valeur enregistrée** : emprunteur `<script>alert('XSS')</script>`, `xss@example.com`, RP-003, du 22/12/2026 au 24/12/2026, saisi dans le formulaire réel (POST → 302 vers `detail.php?id=3`). Nom stocké tel quel en base : la requête préparée protège le SQL, pas l'affichage.
- **Comportement observé dans la page** : à l'ouverture de `detail.php?id=3` (Playwright), boîte de dialogue de type alert avec le message « XSS ». La cellule Emprunteur apparaît vide. Le HTML produit contient la balise brute `<script>alert('XSS')</script>` dans la cellule. Capture : `xss-avant-1280.png` (cellule vide ; la boîte de dialogue n'apparaît pas sur une capture automatique).
- **Explication** : le texte saisi est inséré sans transformation dans le HTML. Le navigateur le lit comme une balise `script` et exécute son contenu. N'importe quel visiteur de la fiche exécuterait ce code.
- **Correction appliquée et résultat** : `e()` remis : `<?= e($pret['emprunteur']) ?>` (`detail.php` redevenu identique à la version commitée, vérifié avec `cmp`). Au rechargement, aucune boîte de dialogue ; la cellule affiche le texte littéral `<script>alert('XSS')</script>` ; HTML produit : `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;`. Capture : `xss-apres-1280.png` (texte littéral). Base nettoyée ensuite avec `php init.php` (« Base créée : 4 équipements », 3 prêts).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 · niveau 1 (guidé)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Compléter les trous de `seance-02/schema.sql`, `seance-02/inc/db.php` et `seance-02/init.php` selon les blocs de l'énoncé, lancer `php init.php` deux fois, puis vérifier le schéma réel de la base.
- **Réponse retenue** (résumé) : Les trois fichiers complétés avec les mots attendus (`schema.sql` : PRIMARY, UNIQUE, NOT, 'Disponible', REFERENCES ; `db.php` : sqlite, ERRMODE_EXCEPTION, FETCH_ASSOC ; `init.php` : exec, fetchColumn). Base créée avec 4 équipements et 3 prêts. Seconde exécution sans erreur ni doublon.
- **Réponse rejetée ou modifiée**, avec la raison : Aucune, code conforme dès la première version.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : Comparaison ligne à ligne avec les blocs de l'énoncé (`diff`). `php -l` sur `db.php` et `init.php`. `php init.php` lancé deux fois dans une copie du dossier. Contrôle du schéma et des contraintes par PDO : violations du CHECK sur `etat`, du UNIQUE sur `reference`, d'un NOT NULL et de la clé étrangère toutes refusées, dans une transaction annulée. Lecture de `.gitignore`. `git check-ignore` sur `data/pret.sqlite` : règle `seance-02/.gitignore:1` (`data/*.sqlite`). Aucun écart.
- **Apprentissage** (une phrase, avec vos mots) : Grâce au `DROP TABLE IF EXISTS`, `init.php` remet toujours la base dans le même état, mais je perds mes données de test.

### Échange n° 2

- **Partie / niveau** : Partie 2 · niveau 1 (guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Compléter `liste.php` avec le code de l'énoncé et relier `index.php` à la base, en partant de l'interface améliorée de la séance 1 pour l'accueil et la liste, sans contenu inventé : retirer tout ce qui n'existe pas dans la base.
- **Réponse retenue** : `liste.php` avec les trous remplis (query, fetchAll, e, e, etat), pastille d'état choisie par `match`, lien Voir avec `(int)`, ligne « Aucun équipement » et compteur réel. `index.php` avec les indicateurs en une requête (`COUNT`, `SUM`), les prêts en cours par jointure `prets`/`equipements`, la date du jour prise dans SQLite et les dates au format JJ/MM/AAAA via `dateFr()`. Éléments inventés de l'interface améliorée retirés.
- **Réponse rejetée ou modifiée** : 8 affichages `<?= … ?>` sans `e()` ni `(int)` (compteurs, classe de la pastille, dates formatées, accords singulier/pluriel), relevés à la relecture. Corrigés par ajout de `(int)` ou `e()`.
- **Vérification effectuée** : `php -l` des 2 pages. HTML produit récupéré par `curl` et validé par vnu (0 erreur). Script Playwright de rendu clair/sombre à 360, 768 et 1280 px : aucun débordement, contraste minimal 4,5:1. Comparaison de tout le texte affiché avec le contenu réel de la base. Recherche de concaténation de `$_GET`/`$_POST` dans du SQL : aucune. Revue de chaque `<?=` : 23, tous protégés.
- **Apprentissage** : Tout ce qui est affiché doit passer par `e()` ou `(int)`, même un compteur ou une date qui semble sans danger.

### Échange n° 3

- **Partie / niveau** : Partie 3 · niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Écrire `formulaire.php` selon le cahier des charges de la partie 3 : même page pour l'affichage et le traitement, liste des équipements disponibles lue en base, validation côté serveur (nom, e-mail, dates, retour non antérieur à la sortie, équipement disponible), erreurs affichées avec saisie conservée, enregistrement du prêt et passage de l'équipement en « Prêté », redirection après succès. Partir du formulaire de la séance 1 avec le style de l'accueil et de la liste, sans contenu inventé.
- **Réponse retenue** : `formulaire.php` avec tout le traitement dans le bloc PHP du haut, liste des équipements « Disponible » lue en base, présélection par `?equipement=N`, validation serveur (`FILTER_VALIDATE_EMAIL`, `DateTime::createFromFormat`, équipement relu en base), alerte avec toutes les erreurs et saisie conservée, transaction `INSERT` + `UPDATE` avec `rollBack`, requêtes préparées, 15 `<?=` protégés, redirection `header('Location: liste.php')` puis `exit`. Options statiques et adresse d'exemple inventée retirées.
- **Réponse rejetée ou modifiée** : Réaffichage des dates invalides abandonné après l'erreur vnu (section 6) : une date mal formée n'est plus réinjectée dans `value`, le champ est vidé et marqué `is-invalid`.
- **Vérification effectuée** : `php -l`. vnu : 0 erreur sur `formulaire.php`, `formulaire.php?equipement=3` et les pages d'erreur après POST. Rendu Playwright clair/sombre à 360, 768 et 1280 px : aucun débordement, contraste minimal 4,5:1. Revue des 9 points du cahier des charges. Revue des 15 `<?=`. 6 tests réels avec Playwright et `curl` (section 3).
- **Apprentissage** : La validation côté serveur est indispensable : le navigateur se contourne, comme avec l'option modifiée en id 2.

### Échange n° 4

- **Partie / niveau** : Partie 4 · niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Écrire `detail.php` selon le cahier des charges de la partie 4 : id lu dans l'URL et validé, fiche de l'équipement, historique de ses prêts lu par requête préparée, réponse 404 avec message si l'id est invalide ou inexistant, bouton « Emprunter » vers le formulaire seulement si l'équipement est disponible. Partir de la fiche de la séance 1 avec le style de l'accueil et de la liste, sans contenu inventé.
- **Réponse retenue** : `detail.php` avec l'id validé par `filter_var` (`FILTER_VALIDATE_INT`, `min_range` 1), fiche (référence, désignation, pastille d'état), historique par requête préparée du plus récent au plus ancien, pastille « En cours » sans retour effectif, « Aucun prêt enregistré » si vide, `http_response_code(404)` avant toute sortie avec alerte « Équipement introuvable », bouton « Emprunter » seulement si « Disponible », 17 `<?=` protégés. Redirection de `formulaire.php` après succès modifiée vers `detail.php?id=N`. Contenu codé en dur de la séance 1 retiré.
- **Réponse rejetée ou modifiée** : Aucune, pas d'écart à la relecture.
- **Vérification effectuée** : `php -l`. Codes HTTP avec `curl -i` : id=1 à 4 → 200 ; id=999, abc, id[]=1, sans id, 0, -1, 1.5 → 404. vnu : 0 erreur sur id=1, 2, 3 et 999. Rendu Playwright clair/sombre à 360, 768 et 1280 px : aucun débordement. Contrôle des 5 points du cahier des charges. Comparaison du texte affiché avec la base. Revue des 17 `<?=`. Redirection testée sur une copie : POST valide → 302 `Location: detail.php?id=3`, fiche avec le nouveau prêt en tête « En cours » et sans bouton Emprunter.
- **Apprentissage** : Un id venant de l'URL doit être validé, et un équipement introuvable doit renvoyer un vrai code 404, pas seulement un message.

### Échange n° 5

- **Partie / niveau** : Partie 5 · niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Compter les lignes identiques entre les 4 pages avant la factorisation, puis déplacer l'en-tête et le pied communs dans `inc/header.php` et `inc/footer.php`, inclus dans chaque page, le titre et le lien actif étant passés par variables.
- **Réponse retenue** : `inc/header.php` et `inc/footer.php` créés. `$titre` (échappé avec `e()`), `$pageActive` et `$ariaCurrent` (facultative) définies par chaque page avant l'inclusion. `require __DIR__ . '/inc/header.php'` et `'/inc/footer.php'` dans les 4 pages ; `header()` et `http_response_code(404)` gardés avant l'inclusion. Pages raccourcies : index 167 → 128 lignes, liste 97 → 58, formulaire 252 → 213, detail 159 → 122.
- **Réponse rejetée ou modifiée** : Aucune, pas d'écart à la relecture.
- **Vérification effectuée** : `php -l` des 6 fichiers. Comparaison du HTML produit avant/après (`diff`). vnu : 0 erreur sur les 5 URL. Rendu Playwright clair/sombre à 360, 768 et 1280 px sur les 4 pages : tout correct. Plus aucun HTML commun dupliqué dans les pages. Liens actifs et titres vérifiés sur chaque page. 7 `<?=` de `header.php`, tous via `e()`. Redirection POST testée sur une copie : 302 vers `detail.php?id=3`.
- **Apprentissage** : `require` évite de recopier 39 lignes par page, mais les variables partagées créent une dépendance cachée entre les fichiers.

### Échange n° 6

- **Partie / niveau** : Partie 6 · niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Ajouter une recherche par désignation dans `liste.php`, puis reproduire en local les deux expériences de la partie 6 : injection SQL avec une requête concaténée, puis correction par requête préparée ; faille XSS en retirant l'échappement du nom de l'emprunteur dans `detail.php`, puis correction. Relever les requêtes et les résultats réels, sans commiter le code vulnérable.
- **Réponse retenue** : Recherche GET dans `liste.php` (formulaire `role="search"`, champ `q` conservé avec `e()`, compteur de résultats, lien « Effacer ») avec requête préparée `LIKE ?` et valeur `'%' . $q . '%'`. Échappement `e()` conservé sur le nom de l'emprunteur dans `detail.php`.
- **Réponse rejetée ou modifiée** : Versions vulnérables volontairement temporaires (requête concaténée dans `liste.php`, `<?= $pret['emprunteur'] ?>` sans `e()` dans `detail.php`), remplacées par les corrections après les expériences ; jamais commitées.
- **Vérification effectuée** : `php -l` des 8 fichiers. Recherche de toute concaténation de `$q`, `$_GET` ou `$_POST` dans du SQL : aucune ; code vulnérable résiduel : aucun. `detail.php` comparé à la sauvegarde : identique. Tests réels de la recherche : `Rasp`, `' OR '1'='1`, `'`, `q[]=x`, sans `q`, `<b>x</b>` échappé. vnu : 0 erreur. Rendu Playwright clair/sombre à 360, 768 et 1280 px : tout correct. 13 `<?=` de `liste.php` protégés. Lecture des 4 captures.
- **Apprentissage** : La requête préparée protège la base, `e()` protège la page : ce sont deux protections différentes.

### Échange n° 7

- **Partie / niveau** : Partie 7 · niveau 3 (défi C)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Défi C dans `liste.php` : tri par `?tri=…&ordre=asc|desc` avec liste blanche (reference, designation, etat), valeur inconnue → référence, sens limité à asc/desc ; pagination par 10 avec `LIMIT`/`OFFSET` liés en entiers, page hors limites → page 1 ou dernière page ; liens de tri et de pagination qui conservent `?q=`, construits avec `http_build_query` et échappés ; test avec des lignes temporaires, puis `php init.php`.
- **Réponse retenue** : Liste blanche `$colonnesTri`, sens `asc`/`desc` contrôlé, `ORDER BY` construit uniquement avec les textes de la liste blanche, `COUNT(*)` préparé avec le même filtre, page bornée, `LIMIT ? OFFSET ?` liés avec `PDO::PARAM_INT`, `urlListe()` avec `http_build_query` et URL échappées, en-têtes de tri cliquables avec `aria-sort`, pagination Bootstrap, 28 `<?=` protégés.
- **Réponse rejetée ou modifiée** : URL de capture changée : page 3 au lieu de page 2, car sur `…&page=2` la pagination dépassait de 2 px la fenêtre de 800 px.
- **Vérification effectuée** : `php -l`. Revue du code (liste blanche, `bindValue` entiers, `COUNT` préparé, bornage, URL échappées, 28 `<?=`). Tests réels par `curl` et parcours Playwright (recherche, Suivant, clic sur un en-tête, Effacer). vnu : 0 erreur. Rendu clair/sombre à 360, 768 et 1280 px : tout correct. Non-régression des autres pages. Structure de `seance-02` conforme (pas de `retour.php`). Lecture des 2 captures.
- **Apprentissage** : On ne peut pas lier un nom de colonne dans ORDER BY, d'où la liste blanche, alors que LIMIT et OFFSET se lient comme des entiers.

### Échange n° 8

- **Partie / niveau** : Rédaction du journal (questions du TP, apprentissages, sections 8 et 9)
- **Essai seul avant le prompt** : Aucun, brouillons générés directement par Claude Code.
- **Prompt envoyé** : (résumé) Proposer des brouillons courts, au ton d'étudiant, pour les 5 questions du TP, l'« Apprentissage » de chaque échange, la section 8 et la section 9, à partir de ce qui s'est réellement passé pendant la séance (journal, code, captures).
- **Réponse retenue** : Brouillons des questions du TP, des apprentissages et de la section 9 ; une seule ligne « que je ne saurais pas expliquer » gardée (candidate n° 1, `seance-02/liste.php`, ligne 9).
- **Réponse rejetée ou modifiée** : Réponses de la section 8 remplacées par ma propre rédaction ; candidates n° 2 et 3 de la ligne non expliquée écartées ; « Écrire du SQL » mis en colonne 4 dans le niveau perçu après la séance.
- **Vérification effectuée** : Relecture par moi et comparaison avec ce qui s'est réellement passé pendant la séance (tests de la section 3, expériences de la section 4, code de `seance-02/`).
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Bad value “2026-02-30” for attribute “value” on element “input”: Day out of range.` ; `Bad value “22/12/2026” for attribute “value” on element “input”: The literal did not satisfy the date format.` (validateur vnu, HTML produit par `formulaire.php` après POST, lignes 84 et 89) | Une valeur hors format AAAA-MM-JJ réinjectée dans `value` d'un `input type="date"`. | Une date invalide n'est plus réaffichée : champ vidé, en `is-invalid`, erreur dans la liste des erreurs. | Ne réafficher que des dates validées. |
| `PHP Fatal error:  Uncaught Error: Failed opening required '…/scratchpad/inc/footer.php' (include_path='.:/usr/local/Cellar/php/8.5.7/share/php/pear') in …/scratchpad/factoriser-p5.php:23`, précédé de `PHP Warning:  require(…/scratchpad/inc/footer.php): Failed to open stream: No such file or directory in …/scratchpad/factoriser-p5.php on line 23` (chemin du dossier temporaire abrégé en « … ») (fichier `factoriser-p5.php`, ligne 23 : script de transformation hors dépôt) | Le `?>` écrit dans le commentaire `//` de la ligne 15 a fait sortir PHP du mode code : les lignes suivantes ont été affichées comme du texte jusqu'à la chaîne `"<?php require __DIR__ . '/inc/footer.php'; ?>"` de la ligne 23, prévue pour être écrite dans les pages. Son `<?php` a fait rentrer PHP en mode code : le `require` a été exécuté par le script lui-même, avec `__DIR__` = dossier du script (`…/scratchpad`), où `inc/footer.php` n'existe pas, d'où le warning « Failed to open stream » puis l'erreur fatale « Failed opening required ». | Commentaire corrigé (sans `?>`), puis nouvelle exécution du script. Le script s'était arrêté avant toute écriture (pages vérifiées identiques avec `cmp`). | Ne jamais écrire `?>` dans un commentaire d'une ligne ; préférer `/* */` ou omettre la balise fermante. |
| `Uncaught PDOException: SQLSTATE[HY000]: General error: 1 unrecognized token: "' ORDER BY reference" in …/seance-02/liste.php:11` (chemin abrégé ; `liste.php`, ligne 11, version vulnérable ; erreur provoquée pendant l'expérience A par la recherche `'` seule) | L'apostrophe seule casse la requête concaténée : elle laisse une chaîne SQL non terminée (`' ORDER BY reference`). | Requête préparée : `prepare` avec `LIKE ?`, puis `execute(['%' . $q . '%'])`. La recherche `'` donne alors 0 résultat, sans erreur. | Ne jamais concaténer une saisie dans du SQL. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C (tri et pagination de la liste). Choix de l'étudiant : défi de difficulté moyenne qui porte sur la sécurité de `ORDER BY` et sur `LIMIT`/`OFFSET`.
- **Démarche suivie** : Exigences fixées : tri par `?tri=…&ordre=asc|desc` avec liste blanche (reference, designation, etat), valeur inconnue → tri par référence, sens limité à asc/desc ; pagination par 10 avec `LIMIT`/`OFFSET` liés en entiers ; page hors limites → page 1 ou dernière page ; liens de tri et de pagination qui conservent `?q=`, construits avec `http_build_query` et échappés. Dans `liste.php` : liste blanche `$colonnesTri` (valeur de l'URL → colonne SQL, contrôle `is_string` + `array_key_exists`) ; `$ordre = 'desc'` seulement si la valeur est exactement « desc », sinon `'asc'` ; `ORDER BY` construit uniquement avec les textes de la liste blanche, car un paramètre lié ne peut remplacer qu'une valeur, pas un nom de colonne ni `ASC`/`DESC` ; tri secondaire `reference` puis `id` pour un ordre stable entre les pages ; total par `COUNT(*)` préparé avec le même filtre `LIKE` ; page lue avec `filter_var` et bornée entre 1 et la dernière page ; `LIMIT ? OFFSET ?` liés avec `bindValue(…, PDO::PARAM_INT)` ; fonction `urlListe()` (`http_build_query`, `q` vide omis), chaque URL affichée avec `e()` ; en-têtes Référence, Désignation et État cliquables (la colonne active inverse le sens), `aria-sort` et flèche ↑/↓ ; pagination Bootstrap (Précédent et Suivant désactivés aux extrémités, page courante en `aria-current="page"`) affichée seulement s'il y a plus d'une page ; compteur sur le total avec « page X sur Y » ; formulaire de recherche qui repart page 1 en gardant tri et ordre (champs cachés). 28 `<?=`, tous via `e()` ou `(int)`. Test de la pagination : 21 équipements temporaires (TS-001 à TS-021, 25 au total) ajoutés dans la base locale avec `sqlite3 seance-02/data/pret.sqlite "WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i + 1 FROM n WHERE i < 21) INSERT INTO equipements (reference, designation, etat) SELECT printf('TS-%03d', i), 'Test ' || CASE i % 4 WHEN 0 THEN 'Casque' WHEN 1 THEN 'Clavier' WHEN 2 THEN 'Souris' ELSE 'Écran' END || ' ' || i, CASE i % 3 WHEN 0 THEN 'Disponible' WHEN 1 THEN 'Prêté' ELSE 'En panne' END FROM n;"`, puis base remise à zéro avec `php init.php` (« Base créée : 4 équipements »).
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
  1. SQL au milieu des pages : 14 appels `prepare`/`query` répartis dans les 4 pages ; `liste.php` enchaîne `COUNT`, requête paginée, construction des liens et HTML dans un seul fichier.
  2. Logique recopiée : `dateFr()` définie deux fois (`index.php:5`, `detail.php:5`), le `match` des pastilles d'état aussi (`liste.php:97`, `detail.php:36`), `SELECT date('now', 'localtime')` dans `index.php:13` et `formulaire.php:119`.
  3. Liens et noms de fichiers écrits à la main un peu partout : `'liste.php'` et `'detail.php?id='` dans `inc/header.php:29`, `detail.php:53` et `:56`, `index.php:123`, `liste.php:10` et `:108`, `formulaire.php:102` ; renommer une page oblige à tout reprendre, et `header.php` dépend de variables définies ailleurs.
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
