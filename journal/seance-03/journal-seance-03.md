# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 23/12/2026 |
| **Durée réelle** | 1 h 30 (22:54 → 00:24, du début de la mise en place au dernier commit de la séance), dont environ 18 min de génération et de tests par Claude Code, le reste en lecture, rédaction et attente + 22 min de revue personnelle |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 3be1d2d (Journaliser chaque requête dans un fichier d'accès (défi C), dernier commit de code) |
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

Lecture des heures : début du créneau → commit du code. Séance organisée en créneaux de 5, 10, 10, 20, 7, 7 et 10 min : le code a été généré et testé par Claude Code en début de créneau, le reste étant de l'attente avant la partie suivante. J'ai répondu aux questions à partir de 00:03.

**Observation 1.1** : l'URI, le chemin et la requête changent selon l'adresse, mais la méthode reste toujours GET.

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse :
> - Avant `rtrim`, les deux URL sont considérées comme différentes. Après, le slash final est supprimé et elles donnent le même résultat.
> - Pour sécuriser l'application en empêchant l'accès direct aux fichiers internes.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse :
> - L'opérateur `...` permet de transmettre chaque paramètre comme un argument de la fonction.
> - Pour différencier une route inexistante (404) d'une méthode HTTP non autorisée (405).
> - Pour garantir que les paramètres numériques sont bien des entiers avant de les utiliser.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :
> - Un seul fichier PHP est directement accessible : `index.php`.
> - Chaque ancienne page contenait une structure HTML commune, que nous avons centralisée pour éviter la répétition.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers sensibles doivent être placés en dehors du dossier `public/` pour empêcher leur accès direct.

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
- **Règle d'architecture retenue** : Seuls les fichiers nécessaires au fonctionnement public du site doivent être accessibles depuis le navigateur.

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
- **Apprentissage (une phrase, avec vos mots)** : J’ai appris à analyser une requête HTTP avec `chemin_courant()`, à utiliser `config.php` pour la configuration et à centraliser la connexion à la base de données dans `db.php` pour éviter les connexions répétées.

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1 (guidé)
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Complète la table des routes et le routeur, crée des actions provisoires et branche `index.php` dessus. (résumé)
- **Réponse retenue (résumé)** : Les trous sont remplis par `\d+`, `preg_match`, `'intval'`, 405 et 404, et chaque action provisoire affiche son nom et son paramètre.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune, le code de l'énoncé est gardé tel quel, seuls les trous changent.
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` sans erreur et `curl` sur les 6 cas de l'énoncé, avec les codes 200, 404 et 405 attendus.
- **Apprentissage (une phrase, avec vos mots)** : J’ai compris comment fonctionne un routeur PHP avec une table des routes, `preg_match` pour reconnaître les URL et `intval` pour convertir les paramètres, ainsi que la gestion des erreurs 404 (page introuvable) et 405 (méthode non autorisée).

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Déplace les pages de la séance 2 dans les actions et les gabarits, puis ajoute le retour d'un prêt. (résumé)
- **Réponse retenue (résumé)** : Toute la logique et le SQL sont dans `actions.php`, et les gabarits affichent seulement les données reçues par `vue()`.
- **Réponse rejetée ou modifiée, avec la raison** : Le message 404 propre à la fiche de la séance 2 est remplacé par le gabarit d'erreur commun.
- **Vérification effectuée (documentation, test, relecture du code)** : `curl` sur toutes les routes, `vnu` et `php -l` sans erreur, puis captures des pages.
- **Apprentissage (une phrase, avec vos mots)** : J’ai appris à mieux organiser le code en séparant les actions, les gabarits et les vues avec la fonction `vue()`, notamment pour gérer le retour d’un prêt de manière plus claire.

### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Teste les 9 requêtes de l'énoncé avec `curl -i` et dis si chaque code est conforme. (résumé)
- **Réponse retenue (résumé)** : Les 9 codes obtenus sont ceux attendus.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune, il n'y avait aucun écart à corriger.
- **Vérification effectuée (documentation, test, relecture du code)** : Contrôle de la base avec `sqlite3` avant et après les deux POST de retour.
- **Apprentissage (une phrase, avec vos mots)** : J’ai appris à utiliser `curl -i` pour effectuer les 9 tests du routeur, vérifier les réponses HTTP et m’assurer que les routes fonctionnent correctement.

### Échange n° 5

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Fais l'expérience de la base dans `public/` et relève les codes obtenus. (résumé)
- **Réponse retenue (résumé)** : La base placée dans `public/` se télécharge avec un code 200.
- **Réponse rejetée ou modifiée, avec la raison** : Aucune, l'expérience n'est pas gardée dans le code.
- **Vérification effectuée (documentation, test, relecture du code)** : Téléchargement dans un navigateur, lecture du fichier avec `sqlite3`, puis `git diff` vide après la remise en place.
- **Apprentissage (une phrase, avec vos mots)** : J’ai compris les risques de sécurité lorsqu’une base de données est placée dans le dossier `public/`, car elle pourrait être accessible depuis le navigateur. Il est donc préférable de la conserver en dehors de ce dossier.

### Échange n° 6

- **Partie / niveau** : Partie 6 / niveau 3 (défi C)
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Ajoute un journal d'accès qui note la date, la méthode, le chemin et le code de chaque requête dans `data/acces.log`. (résumé)
- **Réponse retenue (résumé)** : `journaliser_acces()` est enregistrée avec `register_shutdown_function` et écrit une ligne par requête, avec le code lu par `http_response_code()`.
- **Réponse rejetée ou modifiée, avec la raison** : Écrire la ligne après `repartir()` a été écarté, car `erreur()` et `rediriger()` font `exit`.
- **Vérification effectuée (documentation, test, relecture du code)** : Même scénario de requêtes avant et après, lecture du fichier, puis comparaison de l'heure avec `date`.
- **Apprentissage (une phrase, avec vos mots)** : J’ai découvert comment utiliser `register_shutdown_function` pour enregistrer les informations d’accès à la fin de chaque requête, ce qui permet de mieux suivre les activités et de faciliter le débogage.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Aucune erreur PHP ou SQL rencontrée pendant la séance. | — | — | — |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, journal d'accès dans `data/acces.log`.
- **Démarche suivie** : `register_shutdown_function` est appelé dans `index.php`, pour journaliser même après un `exit`. Chaque requête ajoute une ligne avec la date, la méthode, le chemin et le code, écrite avec `FILE_APPEND` et `LOCK_EX`. Le fuseau de Madagascar est réglé dans `config.php`, et les caractères de contrôle sont retirés du chemin.
- **Résultat** (captures dans `journal/seance-03/captures/`) : `defi-avant-1280.png` montre le dossier `data/` sans `acces.log`, et `defi-apres-1280.png` montre les 8 lignes du journal avec les codes 200, 404, 405, 302 et 409.
- **Limites constatées** : Les fichiers statiques (`/css`, `/js`) ne sont pas journalisés. Le fichier grossit sans fin, car il n'y a pas de rotation. Ni l'adresse IP ni la durée de la requête ne sont notées.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique est un seul fichier, `public/index.php`, qui reçoit toutes les requêtes et choisit le code à exécuter grâce à la table des routes. Il résout la répétition de la séance 2, où chaque page refaisait la connexion, l'inclusion de l'en-tête et les contrôles.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Tout fichier placé dans `public/` peut être téléchargé par n'importe qui. On n'y met donc que ce que le navigateur doit recevoir (`index.php`, CSS, JS), et le code, les gabarits et la base restent dehors, inaccessibles.

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Il contient l'adresse demandée, avec ses paramètres, par exemple `/equipements/3?q=cam`. On isole le chemin avec `parse_url(..., PHP_URL_PATH)`, qui donne `/equipements/3`, puis `rtrim` enlève la barre finale.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : l'adresse n'existe pas. 405 : l'adresse existe, mais pas avec cette méthode, par exemple un POST sur une page prévue seulement en GET.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` garde en mémoire ce que le gabarit affiche au lieu de l'envoyer tout de suite. `ob_get_clean()` récupère ce texte dans `$contenu` et vide la mémoire, pour l'insérer ensuite dans `layout.php`.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les actions sont des fonctions globales, toutes dans un seul gros fichier `actions.php`. Le SQL est écrit directement dans les actions, mélangé à la logique et à la validation.

---

## 9. Bilan

- **Une notion maintenant claire** : le routeur. Une table associe une méthode et un motif d'adresse à une fonction, avec 404 si l'adresse n'existe pas et 405 si la méthode ne convient pas.
- **Une notion encore floue** : la mise en tampon. Je ne sais pas encore bien à quel moment PHP envoie vraiment le texte au navigateur, ni pourquoi `vue()` doit capturer le gabarit avant la mise en page.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-03/src/helpers.php`, ligne 73 : `$chemin = preg_replace('/[\x00-\x1F\x7F]/', '', $chemin);`
- **Part du travail assistée par l'IA** (estimation en %) : environ 95 % (code, tests, journal factuel et propositions pour les sections 8 et 9 faits avec Claude Code ; mon travail : choix du défi C, réponses aux questions du TP et aux « Apprentissage », relecture et validation).
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Les six actions et les fonctions d'aide sont des fonctions globales, toutes dans `actions.php` (307 lignes).
  2. Les requêtes SQL sont écrites au milieu de la logique des actions, sans fichier ni objet dédié aux équipements et aux prêts.
  3. La validation du formulaire est mélangée au traitement dans `action_enregistrer()`.
- **Question à poser en début de séance 4** : comment regrouper les actions et les requêtes SQL dans des classes sans tout réécrire ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☑ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☑ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
