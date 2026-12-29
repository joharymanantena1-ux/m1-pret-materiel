# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** |  |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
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
| | Mise en place | Sources de la séance 4 copiées dans `seance-05/`, Flight 3.19.6 installé avec Composer, `vendor/` ajouté au `.gitignore` et codes HTTP de référence relevés sur la séance 4. | Aucune | — |
| | 1 | Section `autoload` ajoutée dans `composer.json`, chargeur régénéré, `app/autoload.php` supprimé et son inclusion remplacée dans `index.php`, `init.php` et `tests/modeles.php`. | `composer validate` signale l'absence de description et de licence. | Vérification refaite avec `--no-check-publish`, car le projet n'est pas publié sur Packagist : le fichier est valide, avec un avertissement sur la licence. |
| | 2 | Écriture du point d'entrée et des sept routes avec Flight, puis lecture du paramètre `q` avec l'objet de requête. | Les contrôleurs héritent encore de la classe `Controller`, supprimée seulement en partie 3. | État intermédiaire : `Controller` crée lui-même sa requête, et les pages 404 et 405 passent encore par sa méthode `erreur()`. |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse :

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse :

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/2` | | |
| `GET /equipements/abc` | | |
| `GET /equipements/999` | | |
| `POST /prets/nouveau` avec des données invalides | | |
| `POST /prets/nouveau` avec des données valides (code de redirection) | | |
| `GET /prets/3/retour` (route déclarée en POST seulement) | | |
| `php tests/modeles.php` | | |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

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

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Array to string conversion` dans `app/Controllers/EquipementController.php`, ligne 15 (page 500 pour `GET /equipements?q[]=a`) | Avec `?q[]=a`, `q` est un tableau que la ligne de l'énoncé convertit en texte : PHP émet un avertissement et Flight le transforme en exception. | Fonction `texte()` dans `app/helpers.php`, qui renvoie une valeur vide si `q` n'est pas un texte. | Vérifier le type d'une valeur reçue dans l'adresse avant de la convertir. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
