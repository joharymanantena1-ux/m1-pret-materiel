# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 23/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | macOS 26.7.3 (25G342) · PHP 8.5.7 (cli) (NTS), installé avec Homebrew |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☑ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☑ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☑ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

1. SQL au milieu des pages : toujours présent au départ, les 4 pages copiées dans `seance-03/` contiennent leurs propres requêtes.
2. Logique recopiée : toujours présente, `dateFr()` reste définie dans `index.php` et `detail.php`, le `match` des pastilles dans `liste.php` et `detail.php`.
3. Liens écrits à la main : toujours présents, `inc/header.php` contient encore `index.php`, `liste.php` et `formulaire.php` en dur.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:54 → 22:55 | 0 | Copie de `seance-02/` dans `seance-03/`, arborescence créée, `css/` et `js/` placés dans `public/`. | `css/` et `js/` absents du schéma de l'énoncé. | Les placer dans `public/`, seul dossier servi au navigateur. |
| 22:59 → 23:01 | 1 | Observation de la requête sur 4 adresses, écriture de `chemin_courant()`, de `config.php` et de `db.php`. | Sans `rtrim`, `/equipements/` et `/equipements` donnaient deux chemins différents. | `rtrim` retire la barre finale, sauf pour `/`. |
| 23:09 → 23:11 | 2 | Écriture de la table des routes, du routeur, de six actions provisoires, et `index.php` réduit à l'appel de `repartir()`. | Dans `repartir()`, `erreur(405)` est suivie de `erreur(404)`. | `erreur()` arrête le script avec `exit`, avec le type `never`. |
| 23:19 → 23:25 | 3 | Écriture de `helpers.php`, de `actions.php` et des gabarits, ajout du retour d'un prêt, puis suppression des anciennes pages. | Le gabarit doit être affiché à l'intérieur de la mise en page commune. | `vue()` capture le gabarit avec `ob_start()` et `ob_get_clean()` dans `$contenu`, puis `layout.php` l'affiche. |
| 23:39 → 23:41 | 4 | Les 9 requêtes de l'énoncé testées avec `curl -i`, puis base remise à zéro avec `php init.php`. | Le prêt 3 était en cours, il fallait d'abord le rendre pour tester « déjà rendu ». | Un premier POST l'a rendu (302), puis le second a répondu 409. |
| 23:46 → 23:48 | 5 | Base déplacée dans `public/`, téléchargement constaté, puis base remise dans `data/`. | Le serveur devait être arrêté avant de déplacer la base. | Arrêt du serveur, déplacement, `DB_FILE` adapté, puis relance, et l'inverse à la fin. |
| 23:53 → 23:56 | 6 | Défi C : journal d'accès dans `data/acces.log`, testé avec le même scénario de 9 requêtes avant et après. | `erreur()` et `rediriger()` font `exit`, donc une ligne écrite après `repartir()` ne serait pas toujours exécutée. | `register_shutdown_function` s'exécute même après `exit`. |

**Observation 1.1** : l'URI, le chemin et la requête changent selon l'adresse, mais la méthode reste toujours GET.

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, tableau de bord affiché. | Oui, route de l'accueil déclarée en GET. |
| `GET /equipements/` | 200, liste des équipements. | Oui, `chemin_courant()` retire la barre finale avant le routage. |
| `GET /equipements/3?q=x` | 200, fiche RP-003 Raspberry Pi 4. | Oui, le routeur compare seulement le chemin, sans la requête. |
| `GET /equipements/999` | 404, « Équipement introuvable. » dans la mise en page. | Oui, la route existe mais l'équipement n'est pas en base. |
| `GET /equipements/abc` | 404, « Page introuvable. » affiché. | Oui, le motif `\d+` n'accepte que des chiffres. |
| `POST /equipements` | 405, « Méthode non autorisée pour cette adresse. » | Oui, ce chemin existe seulement en GET. |
| `GET /prets/3/retour` | 405, même message. | Oui, ce chemin existe seulement en POST. |
| `POST /prets/3/retour` (prêt déjà rendu) | 302 vers `/equipements/2` au premier envoi, puis 409 « Ce prêt est déjà rendu. » sans modification en base. | Oui, un prêt déjà rendu ne peut pas être rendu une seconde fois. |
| `GET /index.php` | 404, « Page introuvable. » affiché. | Oui, `/index.php` n'est pas une route déclarée. |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` → 200, le navigateur télécharge toute la base (20 480 octets).
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404, 404 et 404 (page « Erreur 404 » de l'application), comme pendant l'expérience.
- **Explication du risque** : Tout fichier placé dans `public/` est envoyé tel quel, donc n'importe qui pouvait télécharger la base et lire les noms et e-mails des emprunteurs.
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Écris le fichier d'observation, complète `chemin_courant()`, puis crée `config.php` et `db.php` avec une seule connexion par requête. (résumé)
- **Réponse retenue (résumé)** : `chemin_courant()` utilise `parse_url` et `rtrim`, et `connecter()` garde la connexion dans une variable `static $pdo`.
- **Réponse rejetée ou modifiée, avec la raison** : Une version provisoire sans `rtrim` a servi seulement à comparer, puis a été remplacée.
- **Vérification effectuée (documentation, test, relecture du code)** : `curl` sur les adresses, test des deux appels à `connecter()` qui renvoient le même objet, et `php -l` sans erreur.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Complète la table des routes et le routeur, crée des actions provisoires et branche `index.php` dessus. (résumé)
- **Réponse retenue (résumé)** : Les trous sont remplis par `\d+`, `preg_match`, `'intval'`, 405 et 404, et chaque action provisoire affiche son nom et son paramètre.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune, le code de l'énoncé est gardé tel quel, seuls les trous changent.
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sans erreur et `curl` sur les 6 cas de l'énoncé, avec les codes 200, 404 et 405 attendus.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Déplace les pages de la séance 2 dans les actions et les gabarits, puis ajoute le retour d'un prêt. (résumé)
- **Réponse retenue (résumé)** : Toute la logique et le SQL sont dans `actions.php`, et les gabarits affichent seulement les données reçues par `vue()`.
- **Réponse rejetée ou modifiée, avec la raison** : Le message 404 propre à la fiche de la séance 2 est remplacé par le gabarit d'erreur commun.
- **Vérification effectuée (documentation, test, relecture du code)** : `curl` sur toutes les routes, `vnu` et `php -l` sans erreur, puis captures des pages.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Teste les 9 requêtes de l'énoncé avec `curl -i` et dis si chaque code est conforme. (résumé)
- **Réponse retenue (résumé)** : Les 9 codes obtenus sont ceux attendus.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune, il n'y avait aucun écart à corriger.
- **Vérification effectuée (documentation, test, relecture du code)** : Contrôle de la base avec `sqlite3` avant et après les deux POST de retour.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 5

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Fais l'expérience de la base dans `public/` et relève les codes obtenus. (résumé)
- **Réponse retenue (résumé)** : La base placée dans `public/` se télécharge avec un code 200.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune, l'expérience n'est pas gardée dans le code.
- **Vérification effectuée (documentation, test, relecture du code)** : Téléchargement dans un navigateur, lecture du fichier avec `sqlite3`, puis `git diff` vide après la remise en place.
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 6

- **Partie / niveau** : Partie 6 / niveau 3 (défi C)
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Ajoute un journal d'accès qui note la date, la méthode, le chemin et le code de chaque requête dans `data/acces.log`. (résumé)
- **Réponse retenue (résumé)** : `journaliser_acces()` est enregistrée avec `register_shutdown_function` et écrit une ligne par requête, avec le code lu par `http_response_code()`.
- **Réponse rejetée ou modifiée, avec la raison** : Écrire la ligne après `repartir()` a été écarté, car `erreur()` et `rediriger()` font `exit`.
- **Vérification effectuée (documentation, test, relecture du code)** : Même scénario de requêtes avant et après, lecture du fichier, puis comparaison de l'heure avec `date`.
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, journal d'accès dans `data/acces.log`.
- **Démarche suivie** : `register_shutdown_function` est appelé dans `index.php`, pour journaliser même après un `exit`. Chaque requête ajoute une ligne avec la date, la méthode, le chemin et le code, écrite avec `FILE_APPEND` et `LOCK_EX`. Le fuseau de Madagascar est réglé dans `config.php`, et les caractères de contrôle sont retirés du chemin.
- **Résultat** (captures dans `journal/seance-03/captures/`) : `defi-avant-1280.png` montre le dossier `data/` sans `acces.log`, et `defi-apres-1280.png` montre les 8 lignes du journal avec les codes 200, 404, 405, 302 et 409.
- **Limites constatées** : Les fichiers statiques (`/css`, `/js`) ne sont pas journalisés. Le fichier grossit sans fin, car il n'y a pas de rotation. Ni l'adresse IP ni la durée de la requête ne sont notées.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
