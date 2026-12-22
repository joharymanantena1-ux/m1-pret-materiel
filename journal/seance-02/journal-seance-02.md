# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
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
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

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
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** : Partie 2 · niveau 1 (guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code.
- **Prompt envoyé** : (résumé) Compléter `liste.php` avec le code de l'énoncé et relier `index.php` à la base, en partant de l'interface améliorée de la séance 1 pour l'accueil et la liste, sans contenu inventé : retirer tout ce qui n'existe pas dans la base.
- **Réponse retenue** : `liste.php` avec les trous remplis (query, fetchAll, e, e, etat), pastille d'état choisie par `match`, lien Voir avec `(int)`, ligne « Aucun équipement » et compteur réel. `index.php` avec les indicateurs en une requête (`COUNT`, `SUM`), les prêts en cours par jointure `prets`/`equipements`, la date du jour prise dans SQLite et les dates au format JJ/MM/AAAA via `dateFr()`. Éléments inventés de l'interface améliorée retirés.
- **Réponse rejetée ou modifiée** : 8 affichages `<?= … ?>` sans `e()` ni `(int)` (compteurs, classe de la pastille, dates formatées, accords singulier/pluriel), relevés à la relecture. Corrigés par ajout de `(int)` ou `e()`.
- **Vérification effectuée** : `php -l` des 2 pages. HTML produit récupéré par `curl` et validé par vnu (0 erreur). Script Playwright de rendu clair/sombre à 360, 768 et 1280 px : aucun débordement, contraste minimal 4,5:1. Comparaison de tout le texte affiché avec le contenu réel de la base. Recherche de concaténation de `$_GET`/`$_POST` dans du SQL : aucune. Revue de chaque `<?=` : 23, tous protégés.
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
