# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 29/12/2026 |
| **Durée réelle** | 2 h 05 (13:26 → 15:31) |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | 1201085 (Simplifier les pages d'erreur, suite du défi C) |
| **Système et version de Composer et PHP** | macOS 26.7.5 (25G450) · Composer 2.10.1 · PHP 8.5.7 (cli) (NTS), installé avec Homebrew |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☑ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☑ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☑ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☑ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☑ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

1. Le routeur (`app/Core/Router.php`).
2. La lecture de la requête (`app/Core/Request.php`).
3. Le chargeur automatique (`app/autoload.php`).

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13:27 | Mise en place | Sources de la séance 4 copiées dans `seance-05/`, Flight 3.19.6 installé avec Composer, `vendor/` ajouté au `.gitignore` et codes HTTP de référence relevés sur la séance 4. | Aucune | — |
| 13:41 | 1 | Section `autoload` ajoutée dans `composer.json`, chargeur régénéré, `app/autoload.php` supprimé et son inclusion remplacée dans `index.php`, `init.php` et `tests/modeles.php`. | `composer validate` signale l'absence de description et de licence. | Vérification refaite avec `--no-check-publish`, car le projet n'est pas publié sur Packagist : le fichier est valide, avec un avertissement sur la licence. |
| 13:56 | 2 | Écriture du point d'entrée et des sept routes avec Flight, puis lecture du paramètre `q` avec l'objet de requête. | Les contrôleurs héritent encore de la classe `Controller`, supprimée seulement en partie 3. | État intermédiaire : `Controller` crée lui-même sa requête, et les pages 404 et 405 passent encore par sa méthode `erreur()`. |
| 14:11 | 3 | Contrôleurs réécrits sans héritage, fonctions `afficher()` et `erreur()` ajoutées, pages 404 et 405 gérées avec `Flight::map`, puis `Router`, `Request` et `Controller` supprimés. | Les fonctions `notFound` et `methodNotFound` s'exécutent sans tampon de sortie : une page affichée directement partirait avec le code 200. | `erreur()` capture la page, puis l'envoie avec son code par `Flight::halt()`. |
| 14:35 | 4 | Tableau de comparaison rempli à partir des fichiers des séances 4 et 5. | Une partie du code supprimé a été réécrite dans `app/helpers.php`. | Les lignes de nos fonctions d'aide sont indiquées dans la colonne de la séance 5. |
| 14:42 | 5 | Lecture de `Router.php`, `Route.php` et `Engine.php` de Flight 3.19.6, puis codes 405 et 303 vérifiés avec `curl -i`. | L'énoncé cite `Router.php` et `Route.php`, mais le choix de la 405 n'y est pas. | Recherche de `methodNotFound` dans le code de Flight, trouvé dans `Engine.php`. |
| 14:56 | 6 | Défi C : `Flight::map('error')` affiche une page 500 dans la mise en page et écrit le détail dans `data/erreurs.log`. | Une erreur au milieu d'une vue laisse un morceau de page avant la page 500. | Les tampons de sortie sont vidés avant d'afficher la page 500. |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient la version exacte de Flight et des autres bibliothèques installées. On le versionne pour que tout le monde ait les mêmes versions. composer install installe les versions écrites dans composer.lock. composer update cherche des versions plus récentes et modifie composer.lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet contrôleur, à partir de la classe indiquée dans la route. Avec int $id, la page répond 500 avec ce message : App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in vendor/flightphp/core/flight/core/Dispatcher.php on line 344. Flight envoie l'identifiant sous forme de texte, et son fichier Dispatcher.php active strict_types=1, qui empêche PHP de le convertir en nombre. Il faut donc déclarer string $id, puis convertir avec (int) $id.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `Request::methode()` et `Request::chemin()` | `Flight::request()->method` et `Flight::request()->url` | 9 |
| Correspondance des routes | Boucle avec `preg_match()` dans `Router::repartir()` | `Flight::route()` et `Flight::start()` | 18 |
| Paramètres d'URL | Groupe `(\d+)` du motif, puis `array_shift()` et `intval` dans `Router` | `@id:[0-9]+`, puis `(int) $id` dans le contrôleur | 2 |
| Lecture de GET et POST | `Request::get()`, `post()` et `texte()` | `Flight::request()->query` et `->data`, avec notre fonction `texte()` (5 lignes) | 14 |
| Rendu des vues | `Controller::vue()`, avec `extract()` et `ob_start()` | `Flight::render()`, appelé par notre fonction `afficher()` (6 lignes) | 10 |
| Réponses 404 et 405 | Fin de `Router::repartir()` et `Controller::erreur()` | `Flight::map('notFound')`, `Flight::map('methodNotFound')` et notre fonction `erreur()` (16 lignes en tout) | 12 |
| Redirection | `Controller::rediriger()`, code 302 | `Flight::redirect()`, code 303 | 5 |
| Chargement des classes | `app/autoload.php` | `vendor/autoload.php` et section `autoload` de `composer.json` (5 lignes) | 11 |
| Différence : requêtes HEAD et OPTIONS | Refusées avec le code 405 | Acceptées, avec les codes 200 et 204 | — |
| Différence : formulaire envoyé en JSON | Lu comme vide, donc refusé par la validation | Lu dans `Flight::request()->data`, donc accepté si les données sont valides | — |

Les lignes du tableau sont comptées sans les lignes vides. Au total, lignes vides comprises, quatre fichiers (125 lignes) ont été supprimés, et `helpers.php`, `routes.php` et `index.php` ont gagné 36 lignes.

> Réponse : Flight prend en charge la lecture de la requête, la recherche de la bonne route, les paramètres d'URL, la redirection et le rendu des vues. Composer charge les classes. J'ai donc pu supprimer 4 fichiers, soit 125 lignes. Il me reste à écrire les modèles, la validation des données, les gabarits et les règles de gestion, comme la limite de 14 jours. J'ai aussi gardé de petites fonctions à moi : texte(), afficher() et erreur().

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Flight redirige avec le code 303, alors que mon routeur utilisait 302. Il accepte aussi HEAD et OPTIONS, que mon routeur refusait avec un code 405. La documentation explique comment utiliser Flight. Le code source montre ce qu'il fait vraiment, dans la version installée.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, tableau de bord affiché | Oui |
| `GET /equipements/2` | 200, fiche de l'ordinateur portable `PC-014` | Oui |
| `GET /equipements/abc` | 404, « Page introuvable. » dans la mise en page | Oui |
| `GET /equipements/999` | 404, « Équipement introuvable. » dans la mise en page | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire réaffiché avec la saisie et les messages d'erreur | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers `/equipements/1`, et le prêt est enregistré | Oui, avec 303 au lieu de 302 en séance 4 |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, avec l'en-tête `Allow: POST, OPTIONS` | Oui |
| `php tests/modeles.php` | 22 vérifications, 0 échec(s) | Oui |

Limites relevées en partie 3 :

- **Erreurs 500** : Flight affiche une page nue et n'écrit rien dans un journal, ce que le défi C corrige en partie 6.
- **En-tête `Allow`** : `PUT /prets/nouveau` annonce seulement `POST, OPTIONS`, alors que GET est aussi accepté.
- **Double barre** : `GET //equipements` répond 404, alors que la séance 4 affichait l'accueil.

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, lignes 151 à 162 : la ligne 156 écrit `(?P<id>[0-9]+)`, et la ligne 167 compare l'adresse avec `preg_match()`.
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405, décidé dans `vendor/flightphp/core/flight/Engine.php`, lignes 701 et 702, quand l'adresse correspond à une route mais pas la méthode.
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303, écrit dans `vendor/flightphp/core/flight/Engine.php`, ligne 928 (`int $code = 303`), contre 302 en séance 4.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Remplace le chargeur maison par celui de Composer selon l'énoncé, sans changer le comportement. (résumé)
- **Réponse retenue (résumé)** : L'espace de noms `App\` associé au dossier `app/` dans `composer.json`, et `vendor/autoload.php` inclus dans les trois points d'entrée.
- **Réponse rejetée ou modifiée, avec la raison** : Ajouter une description et une licence à `composer.json` a été écarté, car l'énoncé ne le demande pas.
- **Vérification effectuée (documentation, test, relecture du code)** : 22 vérifications réussies avec `php tests/modeles.php`, et 60 requêtes identiques à la séance 4.
- **Apprentissage (une phrase, avec vos mots)** : Composer trouve le fichier d'une classe à partir de son espace de noms, donc je n'ai plus besoin d'écrire mon propre chargeur.

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Déclare les premières routes avec Flight selon l'énoncé, en gardant toute l'application fonctionnelle. (résumé)
- **Réponse retenue (résumé)** : Les sept routes dans `config/routes.php`, la casse des adresses respectée avec `flight.case_sensitive`, et la surcharge de la méthode HTTP désactivée avec `flight.allow_method_override`.
- **Réponse rejetée ou modifiée, avec la raison** : La ligne de l'énoncé qui lit `q` a été remplacée par une fonction `texte()`, car elle donne une erreur 500 avec `?q[]=a`.
- **Vérification effectuée (documentation, test, relecture du code)** : 60 requêtes comparées à la séance 4 : seuls les codes de `HEAD /` (200) et de `OPTIONS /equipements` (204) changent.
- **Apprentissage (une phrase, avec vos mots)** : La contrainte [0-9]+ fait refuser une adresse comme /equipements/abc par Flight avant même d'appeler mon contrôleur.

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Migre les contrôleurs un par un vers Flight, en testant les routes après chacun. (résumé)
- **Réponse retenue (résumé)** : Des contrôleurs sans héritage, et les fonctions d'aide `afficher()`, `erreur()` et `texte()` dans `app/helpers.php`.
- **Réponse rejetée ou modifiée, avec la raison** : Forcer le code 302 pour les redirections a été écarté, car l'énoncé demande d'observer celui de Flight.
- **Vérification effectuée (documentation, test, relecture du code)** : 59 requêtes comparées à la séance 4 : les pages et la base sont identiques, sauf pour les requêtes HEAD et OPTIONS et le code des redirections.
- **Apprentissage (une phrase, avec vos mots)** : Flight envoie l'identifiant sous forme de texte : je déclare string $id, puis je le convertis moi-même.

### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, tableau rempli directement par Claude Code
- **Prompt envoyé** : Remplis le tableau de comparaison en comptant les lignes supprimées dans les fichiers réels, sans écrire la conclusion. (résumé)
- **Réponse retenue (résumé)** : Un nombre de lignes par fonction, plus deux lignes pour les différences de comportement de Flight.
- **Réponse rejetée ou modifiée, avec la raison** : Compter les lignes par fichier a été écarté, car un même fichier contient plusieurs fonctions du tableau.
- **Vérification effectuée (documentation, test, relecture du code)** : Comptage avec `sed` et `grep` sur les fichiers de la séance 4, et comparaison des deux dossiers avec `git diff --no-index`.
- **Apprentissage (une phrase, avec vos mots)** : Flight m'a fait supprimer 4 fichiers, mais les modèles, la validation et les règles de gestion restent à écrire.

### Échange n° 5

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, lignes recherchées directement par Claude Code
- **Prompt envoyé** : Trouve dans Flight les lignes exactes qui créent l'expression régulière, décident du code 405 et fixent le code de redirection. (résumé)
- **Réponse retenue (résumé)** : `Route.php` ligne 156, `Engine.php` lignes 701 et 702, et `Engine.php` ligne 928.
- **Réponse rejetée ou modifiée, avec la raison** : Citer `Router.php` ligne 287 pour la 405 a été écarté, car cette ligne mémorise seulement la route trouvée.
- **Vérification effectuée (documentation, test, relecture du code)** : `curl -i` sur `GET /prets/3/retour` (405) et `POST /prets/3/retour` (303), et expression régulière affichée avec un script PHP.
- **Apprentissage (une phrase, avec vos mots)** : Le code source montre ce que Flight fait vraiment, dans la version installée.

### Échange n° 6

- **Partie / niveau** : Partie 6 / niveau 3 (défi C)
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Gère les exceptions non attrapées avec une page 500 sans détail technique et un journal des erreurs. (résumé)
- **Réponse retenue (résumé)** : `Flight::map('error')`, qui vide les tampons, écrit dans le journal, puis appelle `erreur(500, ...)`.
- **Réponse rejetée ou modifiée, avec la raison** : Activer `flight.debug` a été écarté, car cette option affiche le détail de l'erreur au visiteur.
- **Vérification effectuée (documentation, test, relecture du code)** : Exceptions provoquées sur une copie (contrôleur, vue, base, formulaire) : code 500, aucun détail dans la page et détail présent dans le journal.
- **Apprentissage (une phrase, avec vos mots)** : La page 500 ne montre aucun détail technique : le détail va dans un journal.

### Échange n° 7

Aide d'une IA pour rédiger les réponses aux questions du TP, les apprentissages et les causes des erreurs provoquées, et pour formuler les réponses 4 à 6 de la section 8.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Array to string conversion` dans `app/Controllers/EquipementController.php`, ligne 15 (page 500 pour `GET /equipements?q[]=a`) | Avec `?q[]=a`, `q` est un tableau que la ligne de l'énoncé convertit en texte : PHP émet un avertissement et Flight le transforme en exception. | Fonction `texte()` dans `app/helpers.php`, qui renvoie une valeur vide si `q` n'est pas un texte. | Vérifier le type d'une valeur reçue dans l'adresse avant de la convertir. |
| `App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given, called in /Users/johary-manantena/Dev/Personnel/Master ITU/Master1/S07/TP Web/seance-05/vendor/flightphp/core/flight/core/Dispatcher.php on line 344` | Erreur provoquée volontairement : Flight envoie l'identifiant sous forme de texte, et son fichier Dispatcher.php active strict_types=1, qui empêche PHP de le convertir en nombre. | Méthode `detail(string $id)` remise, avec la conversion `(int) $id` dans le contrôleur. | Déclarer string $id, puis convertir avec (int) $id. |
| `Class "App\Modeles\Equipement" not found` (/Users/johary-manantena/Dev/Personnel/Master ITU/Master1/S07/TP Web/seance-05/app/Controllers/AccueilController.php:11) | Erreur provoquée volontairement : le « use » demande App\Modeles\Equipement, mais le dossier s'appelle Models, donc cette classe n'existe pas. | Remettre « use App\Models\Equipement; ». | Écrire l'espace de noms comme le nom du dossier, et ouvrir la page après chaque changement. |
| `SQLSTATE[HY000]: General error: 1 no such column: designations` (/Users/johary-manantena/Dev/Personnel/Master ITU/Master1/S07/TP Web/seance-05/app/Models/Equipement.php:35) | Erreur provoquée volontairement : la requête utilise la colonne « designations », alors que la table equipements contient « designation », sans s. | Remettre « designation » dans la requête. | Vérifier le nom des colonnes dans schema.sql et ouvrir la page /equipements. |
| `Template file not found: /Users/johary-manantena/Dev/Personnel/Master ITU/Master1/S07/TP Web/seance-05/app/Views/formulair.php.` (/Users/johary-manantena/Dev/Personnel/Master ITU/Master1/S07/TP Web/seance-05/vendor/flightphp/core/flight/template/View.php:123) | Erreur provoquée volontairement : afficher() demande la vue « formulair », mais le fichier s'appelle formulaire.php. | Remettre afficher('formulaire', ...). | Copier le nom exact du fichier de app/Views/ et ouvrir la page dans le navigateur. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, page d'erreur générale.
- **Démarche suivie** : `Flight::map('error')` remplace la page d'erreur de Flight par notre fonction `erreur()`, avec le code 500. La fonction `journaliser_erreur()` écrit la date, l'adresse, le message, le fichier et la ligne dans `data/erreurs.log`, ignoré par git. `display_errors` est désactivé dans `public/index.php`, pour que les erreurs non attrapées par Flight ne s'affichent pas dans la page.
- **Résultat** (captures dans `journal/seance-05/captures/`) : Une exception provoquée sur une copie de l'application donne une page 500 sans détail technique, comme le montre `defi-1280.png`. Les pages 404, 405, 409 et 500 partagent ensuite une même présentation simple, avec un titre, une phrase et un bouton.
- **Limites constatées** : Une erreur dans `config/routes.php` ou dans `layout.php` donne un code 500, mais pas la page d'erreur mise en forme. L'API renvoie la page 500 en HTML, pas en JSON. Le fichier `data/erreurs.log` grossit sans limite.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer installe, met à jour et charge automatiquement les bibliothèques externes d'un projet PHP tout en garantissant les mêmes versions partout.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> On ne versionne pas `vendor/` pour éviter d'alourdir le dépôt Git avec du code téléchargeable, mais on versionne `composer.lock` pour garantir que tout le monde installe exactement les mêmes versions des dépendances.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight associe une route à une méthode de contrôleur en passant un callable dans `Flight::route()` (comme `[$controller, 'methode']` ou `[Controller::class, 'methode']`) ou en déclarant un groupe de routes REST avec `Flight::resource()`.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight redirige avec le code 303, alors que mon routeur de la séance 4 utilisait le code 302.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les modèles et la validation des données.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Raison de l'utiliser : j'ai pu supprimer 4 fichiers, soit 125 lignes. Raison de s'en passer : il faut parfois lire son code source pour savoir ce qu'il fait vraiment.

---

## 9. Bilan

- **Une notion maintenant claire** : Le chargement des classes : Composer trouve le fichier d'une classe à partir de son espace de noms.
- **Une notion encore floue** : Les tampons de sortie : pourquoi capturer une page avant de l'envoyer.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-05/app/helpers.php, ligne 24 : `ob_start();`
- **Part du travail assistée par l'IA** (estimation en %) : environ 85 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. `docker --version` affiche `Docker version 29.6.1, build 8900f1d`, sur macOS 26.7.5.
  2. `docker run hello-world` affiche « Hello from Docker! » et « This message shows that your installation appears to be working correctly. »
  3. Aucun problème d'installation rencontré.
- **Question à poser en début de séance 6** : Avec Docker, faut-il encore lancer `composer install` et `php init.php` sur chaque machine, ou le conteneur s'en charge-t-il ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☑ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☑ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☑ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☑ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☑ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
