# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | 2404 |
| **Système** (Windows, macOS, Linux et version) | macOS 26.7.3 (build 25G342), Mac Intel x86_64 |
| **Méthode d'installation** | Homebrew (`brew install php`, paquet précompilé) : PHP 8.5.7 était déjà installé sur la machine (depuis le 11/06/2026), aucune installation ni méthode abandonnée le 22/12/2026 |
| **Durée de l'installation** | Aucune installation nécessaire ; état des lieux et 4 tests le 22/12/2026 de 09:46 à 09:46 (moins d'une minute) |

## Résultats des tests

**Test 1, `php -v` :**

```
PHP 8.5.7 (cli) (built: Jun  2 2026 20:59:56) (NTS)
Copyright (c) The PHP Group
Built by Homebrew
Zend Engine v4.5.7, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.7, Copyright (c), by Zend Technologies
```

**Test 2, extensions :**

```
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```
PHP 8.5.7 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : oui. `php -S localhost:8000` lancé dans `~/Dev/test-php`, page lue avec `curl -s http://localhost:8000` au lieu du navigateur, puis serveur arrêté :

```
<h1>Bonjour depuis PHP 8.5.7</h1>
```

Journal du serveur :

```
[Tue Dec 22 09:46:32 2026] PHP 8.5.7 Development Server (http://localhost:8000) started
[Tue Dec 22 09:46:33 2026] [::1]:50545 Accepted
[Tue Dec 22 09:46:33 2026] [::1]:50545 [200]: GET /
[Tue Dec 22 09:46:33 2026] [::1]:50545 Closing
```

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| Aucun | PHP 8.5.7 déjà installé avec Homebrew, avec `mbstring`, `pdo_sqlite` et `sqlite3` | Aucune : installation (étape 2 du guide) sautée |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :

- **Prompt envoyé** (résumé) : préparation de la séance 2 avec Claude Code : état des lieux (`uname -m`, `sw_vers`, `php -v`, `php --ini`, `brew --version`), installation seulement si PHP 8.2 ou plus avec les 3 extensions est absent, les 4 tests du guide dans un nouveau shell, puis ce compte rendu.
- **Réponse retenue** : l'état des lieux et les tests ont été réalisés par Claude Code. PHP 8.5.7 (Homebrew) était déjà présent avec les 3 extensions, donc rien n'a été installé. Les scripts `test.php` et `index.php` du guide ont été recopiés à l'identique dans `~/Dev/test-php`, hors du dépôt.
- **Vérification effectuée** : sorties exactes des 4 tests ci-dessus, obtenues dans un nouveau shell (`zsh -l -c`). Serveur intégré interrogé avec `curl` (réponse 200 dans le journal du serveur), puis arrêté ; port 8000 de nouveau libre après l'arrêt.
