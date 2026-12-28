# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 28/12/2026 |
| **Durée réelle** | 1 h 50 (13:16 → 15:06, du début de la mise en place au dernier commit de la séance), dont environ 17 min de génération et de tests par Claude Code et 32 min pour mes réponses et mes corrections, le reste en lecture et attente |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 4fe7df0 (Ajouter une réponse JSON pour les équipements (défi C), dernier commit de code) |
| **Système et version de PHP** | macOS 26.7.3 (25G342) · PHP 8.5.7 (cli) (NTS), installé avec Homebrew |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☑ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☑ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☑ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

1. Actions et fonctions d'aide globales dans `actions.php` : traitée, la partie 3 les répartit dans trois contrôleurs.
2. Requêtes SQL au milieu des actions : traitée, les parties 1 et 3 les déplacent dans les modèles `Equipement` et `Pret`.
3. Validation mélangée au traitement dans `action_enregistrer()` : traitée, la partie 3 la place dans `Pret::valider()`.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 13:16 → 13:17 | Mise en place | Sources de la séance 3 copiées dans `seance-04/`, journal créé et codes HTTP de référence relevés | Aucune | — |
| 13:21 → 13:23 | 1 | Écriture de la classe `Database` et du modèle `Equipement` avec les 5 méthodes de l'énoncé, plus `compter()` et `page()` pour la pagination. | La signature `tous($recherche)` ne permet ni tri ni pagination. | Deux méthodes séparées, avec la liste blanche du tri dans le modèle. |
| 13:33 → 13:34 | 2 | Écriture du chargeur `app/autoload.php`, `config.php` déplacé dans `config/` et `helpers.php` dans `app/`, puis `essai.php` lancé (4 équipements affichés) et supprimé. | `Router` et `Request` n'existent qu'en partie 3. | État intermédiaire : `index.php` garde l'ancien routeur de `src/` jusqu'à la partie 3. |
| 13:41 → 13:48 | 3 | Écriture des classes `Request`, `Controller` et `Router`, des trois contrôleurs et du modèle `Pret`, vues déplacées sans changement dans `app/Views/`, puis `src/` et `templates/` supprimés. | `aujourdhui()`, dans les fonctions d'aide, lisait la date dans la base, ce que les règles interdisent. | `date('Y-m-d')`, avec le fuseau horaire réglé dans `config.php`. |
| 14:03 → 14:06 | 4 | Écriture de `tests/modeles.php`, avec 20 vérifications réussies sur une base temporaire. | S'assurer que la vraie base n'est jamais touchée. | `DB_FILE` défini avant la configuration, et empreinte `shasum` de la vraie base identique avant et après. |
| 14:13 → 14:14 | 5 | Règle des 14 jours ajoutée dans `Pret::valider()` avec deux tests (14 jours acceptés, 15 refusés), puis dépendances auditées avec `grep`. | La 3e commande `grep` de l'énoncé ne peut rien trouver, car `$` y est lu comme une fin de ligne. | Commande relancée avec `'\$_(GET\|POST)'`, qui n'affiche rien non plus dans les modèles et les vues. |
| 14:21 → 14:23 | 6 | Défi C : méthode `json()` ajoutée au contrôleur de base et route `/api/equipements` ajoutée. | Par défaut, `json_encode()` écrit les accents sous la forme `\u00e9`. | Option `JSON_UNESCAPED_UNICODE`. |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : Une méthode `static` appartient à la classe et se lance sans créer d’objet, on garde la connexion en propriété statique pour la réutiliser au lieu de la rouvrir à chaque fois, et `self::` vise la classe alors que `$this->` vise l’instance créée avec `new`.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle l’autoload **au premier usage d’une classe non chargée** ; si le nom du fichier ne correspond pas, **il ne la trouve pas et lève une erreur fatale `Class not found`**.

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : erreur() est publique parce que le routeur l'appelle depuis l'extérieur, pour les erreurs 404 et 405, et qu'il n'hérite pas de Controller. Les contrôleurs enfants, eux, pourraient l'appeler même si elle était protégée. Regrouper la validation dans le modèle met les règles à un seul endroit et permet de les tester.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Le script ne teste que les modèles. Il ne vérifie ni le routeur, ni les contrôleurs, ni les vues, car ils dépendent d'une vraie requête HTTP ($_SERVER, $_GET, $_POST), envoient des en-têtes ou du HTML, et rediriger() et erreur() arrêtent le script avec exit.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Concrètement, la règle n'a touché que deux fichiers de code — `app/Models/Pret.php` pour la poser et `tests/modeles.php` pour la vérifier — sans toucher ni aux contrôleurs ni aux vues. À la séance 2, ça aurait tenu dans un seul fichier (`formulaire.php`), mais comme il mélange validation, SQL et HTML, la règle est plus dure à repérer, le risque de régression est plus élevé et on ne peut pas la tester sans passer par la page. Au final, l'effort se vaut en volume, mais le changement est nettement plus propre et plus sûr en séance 4.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 22 écrites, 22 réussies | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune ligne affichée | Oui |
| `grep -rnE "echo\|<html\|<div" app/Models` | Aucune ligne affichée | Oui |
| `grep -rnE "\$_GET\|\$_POST" app/Models app/Views` | Aucune ligne affichée ; même résultat avec `grep -rnE '\$_(GET\|POST)' app/Models app/Views`, la commande corrigée | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | 34 requêtes rejouées : mêmes codes 200, 302, 404, 405 et 409 qu'en séance 3 | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : La règle est dans `app/Models/Pret.php` (constante `DUREE_MAX`), soit 1 fichier de code modifié, plus `tests/modeles.php` pour les deux tests.
- **Même modification dans la séance 2 : fichiers concernés** : `formulaire.php` seulement, qui contient dans ses 213 lignes la validation, le SQL et le HTML.
- **Conclusion sur la séparation des responsabilités** : Quand chaque partie a un seul rôle, une règle de gestion se modifie à un seul endroit. Pour la limite de 14 jours, seul le modèle Pret a changé, sans toucher aux contrôleurs ni aux vues, et des tests ont vérifié la règle sans navigateur. En séance 2, la même règle aurait été ajoutée au milieu du SQL et du HTML de formulaire.php.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Complète `Database` et `Equipement` selon l'énoncé, avec le tri et la pagination dans des méthodes séparées. (résumé)
- **Réponse retenue (résumé)** : Les deux classes, avec la liste blanche `COLONNES_TRI` dans le modèle, et `LIMIT` et `OFFSET` liés en entiers.
- **Réponse rejetée ou modifiée, avec la raison** : Ajouter le tri et la page comme paramètres de `tous()` a été écarté, car l'énoncé fixe la signature.
- **Vérification effectuée (documentation, test, relecture du code)** : `php -l` et un script temporaire sur une base temporaire (recherche avec apostrophe, tri injecté, identifiant inexistant).
- **Apprentissage (une phrase, avec vos mots)** : J'ai compris que Database ouvre une seule connexion, et que ranger le SQL dans le modèle Equipement évite de l'éparpiller dans les pages.

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Écris le chargeur et le point d'entrée selon l'énoncé, sans casser l'application. (résumé)
- **Réponse retenue (résumé)** : Le chargeur de l'énoncé, et `DB_FILE` défini seulement s'il ne l'est pas déjà, pour les tests de la partie 4.
- **Réponse rejetée ou modifiée, avec la raison** : Mettre tout de suite l'`index.php` final de l'énoncé a été écarté, car l'application n'aurait plus fonctionné.
- **Vérification effectuée (documentation, test, relecture du code)** : `php essai.php` et 34 requêtes comparées à la séance 3, toutes identiques.
- **Apprentissage (une phrase, avec vos mots)** : Avec le chargeur automatique, je n'ai plus besoin d'écrire des require manuels partout, à condition que le nom du fichier et le chemin correspondent exactement au nom de la classe.

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Écris les classes dans l'ordre de l'énoncé, en testant chaque route avant la suivante. (résumé)
- **Réponse retenue (résumé)** : Des contrôleurs courts, avec `Pret::enregistrer()` et `Pret::rendre()` en transaction, qui renvoient vrai ou faux.
- **Réponse rejetée ou modifiée, avec la raison** : Les statistiques de l'accueil sont préparées par le contrôleur à partir de `decompte()`, pour ne pas changer la vue.
- **Vérification effectuée (documentation, test, relecture du code)** : 34 requêtes comparées à la séance 3 : codes, pages et base identiques.
- **Apprentissage (une phrase, avec vos mots)** : Un contrôleur doit rester court : il se contente de lire la requête, appeler le modèle et renvoyer la bonne réponse ou vue.

### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Écris un script de tests des modèles selon l'énoncé, sur une base temporaire. (résumé)
- **Réponse retenue (résumé)** : La fonction `verifier()`, 20 vérifications, et une base temporaire supprimée même en cas d'erreur.
- **Réponse rejetée ou modifiée, avec la raison** : Comparer le texte exact des messages d'erreur a été écarté : seul le champ fautif est vérifié, pour ne pas casser les tests quand un message change.
- **Vérification effectuée (documentation, test, relecture du code)** : Un échec provoqué sur une copie donne bien le code de sortie 1.
- **Apprentissage (une phrase, avec vos mots)** : Tester un modèle avec un script m'a montré que l'on peut vérifier la logique métier rapidement sans passer par le navigateur ni toucher aux données réelles.

### Échange n° 5

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Ajoute la règle des 14 jours dans le modèle, avec un test pour chaque borne. (résumé)
- **Réponse retenue (résumé)** : La constante `DUREE_MAX`, et le nombre de jours calculé entre les deux dates.
- **Réponse rejetée ou modifiée, avec la raison** : Calculer la durée en secondes a été écarté, car un changement d'heure peut fausser le résultat.
- **Vérification effectuée (documentation, test, relecture du code)** : 14 jours acceptés et 15 refusés, y compris au changement d'année.
- **Apprentissage (une phrase, avec vos mots)** : En ajoutant la règle des 14 jours, j'ai vu que la modification restait localisée et plus sûre que dans l'ancienne structure mélangée.

### Échange n° 6

- **Partie / niveau** : Partie 6 / niveau 3 (défi C)
- **Essai seul avant le prompt (durée, résultat)** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : Ajoute une réponse JSON de la liste des équipements, avec le bon en-tête. (résumé)
- **Réponse retenue (résumé)** : `json()` dans le contrôleur de base, qui encode les données avant d'envoyer l'en-tête, et `api()` qui réutilise `Equipement::tous()`.
- **Réponse rejetée ou modifiée, avec la raison** : Créer un contrôleur séparé pour l'API a été écarté, car c'est inutile pour une seule route.
- **Vérification effectuée (documentation, test, relecture du code)** : `curl -i` (code 200, `Content-Type: application/json; charset=utf-8`), recherche `?q=ordi`, liste vide `[]` et `POST` refusé avec 405.
- **Apprentissage (une phrase, avec vos mots)** : La réponse JSON utilise le même modèle que la page HTML, seul le format de présentation change.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Aucune erreur PHP ou SQL rencontrée pendant la séance. | — | — | — |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C, réponse JSON.
- **Démarche suivie** : La méthode protégée `json()` est ajoutée au contrôleur de base. La méthode `api()` lit `?q=` et appelle `Equipement::tous()`, sans nouveau SQL. La route est ajoutée dans `config/routes.php`.
- **Résultat** (captures dans `journal/seance-04/captures/`) : `/api/equipements` renvoie les 4 équipements en JSON, comme le montre `defi-1280.png`. Les pages HTML ne changent pas et aucun fichier n'est ajouté.
- **Limites constatées** : Les erreurs 404 et 405 de l'API restent des pages HTML. Il n'y a pas de pagination ni de choix du tri. L'API est publique et en lecture seule.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

> Note : réponses rédigées avec l'aide d'une IA, relues par moi.

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> * **Modèle :** c'est là où je garde les données, les requêtes SQL et les règles du projet (comme la limite de 14 jours), pour ne pas tout mélanger avec l'affichage.
> * **Vue :** elle prend juste ce qu'on lui donne et s'occupe de la présentation (HTML, JSON, etc.).
> * **Contrôleur :** il fait le lien entre ce que demande l'utilisateur, le modèle et la vue, sans faire le boulot à leur place.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> 1. **Le modèle ne dépend ni de la vue ni du contrôleur** : il reste isolé (pas de `$_GET`, pas de HTML/JSON) pour rester réutilisable et testable.
> 2. **La vue ne dépend pas du contrôleur et ne fait pas de logique métier** : elle se contente d'afficher les données qu'on lui passe, sans lancer de requêtes SQL ni modifier l'état.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Il charge les classes automatiquement au moment où tu t’en sers (fini les `require`), en transformant le nom de la classe et son namespace en chemin de fichier (ex. `App\Models\Pret` → `app/Models/Pret.php`).

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Parce que ça va plus vite, ça isole la logique métier (sans HTML, routeur ou sessions) et tu vois tout de suite si la règle est bonne.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> * **`static`** : appartient à la classe, sans `new` (ex. `Database::connect()` pour la connexion partagée).
> * **Instance** : appartient à un objet créé avec `new` et utilise `$this` (ex. valider ou enregistrer un `Pret` précis).

**6. Deux limites de ce MVC fait maison**

> * **Maintenance manuelle** : on doit écrire et maintenir nous-même le routeur, l’autoloader et la sécurité (CSRF, échappement, auth), contrairement à un framework éprouvé.
> * **Fonctionnalités absentes** : pas d’ORM/migrations, pas de cache, pas de validation avancée ni d’injection de dépendances prête à l’emploi.

---

## 9. Bilan

- **Une notion maintenant claire** : la séparation des rôles. Le modèle lit la base et applique les règles, le contrôleur coordonne, la vue affiche. La règle des 14 jours n'a changé que le modèle Pret, plus ses tests.
- **Une notion encore floue** : ce qui rend un code facile ou difficile à tester : j'ai eu du mal à distinguer ce que tests/modeles.php peut vérifier et ce qui demande une vraie requête.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : seance-04/app/Core/Controller.php, ligne 25 : les options JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR, et ce que fait le signe | entre elles.
- **Part du travail assistée par l'IA** (estimation en %) : environ 85 %. Le code, les tests et le journal factuel ont été faits avec Claude Code. Mon travail : choix du défi C, réponses aux questions, relecture et validation.
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. le routeur (app/Core/Router.php) ;
  2. la lecture de la requête (app/Core/Request.php) ;
  3. le chargeur automatique (app/autoload.php), que Composer sait générer.
- **Question à poser en début de séance 5** : avec Composer, que devient notre dossier app/Core/ : on le garde, ou une bibliothèque le remplace entièrement ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☑ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☑ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☑ |
| Écrire un test automatisé simple | ☐ | ☐ | ☑ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☑ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
