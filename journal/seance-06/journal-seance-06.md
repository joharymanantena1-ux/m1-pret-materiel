# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 30/12/2026 |
| **Durée réelle** | 2 h 09 (11:07 → 13:16) |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** | 61f1789 (Construire l'image en deux étapes (défi A)) |
| **Système et version de Docker** | macOS 26.7.5 (25G450) · Docker Desktop · Docker 29.6.1 · Docker Compose v5.3.0 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☑ |
| Lire un `Dockerfile` | ☐ | ☐ | ☑ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☑ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☑ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☑ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

- `docker --version` : `Docker version 29.6.1, build 8900f1d`
- `docker run hello-world` : réussi, avec le message `Hello from Docker!` suivi de `This message shows that your installation appears to be working correctly.`

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 11:13 | Mise en place | Sources de la séance 5 copiées dans `seance-06/` sans `vendor/`, dépendances installées avec Composer, base créée, 22 vérifications réussies et codes de 67 requêtes HTTP relevés sur la séance 5 comme référence. | Aucune | — |
| 11:19 | 1 | Les cinq commandes de l'énoncé exécutées, puis Flight installé et les tests lancés dans des conteneurs, après suppression du dossier `vendor/` local. | Composer affiche l'avertissement `Composer could not detect the root package (etu/pret-materiel) version, defaulting to '1.0.0'.` | Aucune correction, car l'installation suit `composer.lock` et a réussi. |
| 11:32 | 2 | `Dockerfile` complété, deux fichiers fournis, `.dockerignore` et `.gitattributes` créés, image construite en 31 s et application ouverte sur le port 8080. | Apache répond autrement que la séance 5 pour trois requêtes sur 67 : 301 pour `/js`, et 400 pour les deux adresses qui commencent par `/../`. | Aucune correction, car `config/`, `data/` et `composer.json` restent inaccessibles par l'adresse. |
| 11:59 | 3 | `docker-compose.yml` écrit avec le service `web` et le volume `donnees`, `config/config.php` modifié pour lire `DB_FILE` avec `getenv()`, et persistance testée avec un prêt. | Le premier `docker compose up --build` a duré environ 4 min, car Compose a téléchargé son outil de construction et de nouveau les images de base. | Attendre la fin du téléchargement, qui n'a lieu qu'une fois. |
| 12:12 | 4 | Trois cas testés avec un prêt créé par le formulaire : avec le volume, après `docker compose down -v`, puis sans volume. | Le chemin affiché par `docker volume inspect` n'existe pas dans le Finder. | Contenu de la base lu depuis le conteneur, avec `docker compose exec`. |
| 12:37 | 5 | Image reconstruite sans modification, après une ligne ajoutée dans `app/Views/accueil.php`, puis après une description ajoutée dans `composer.json`. | `docker images` affiche 775 Mo, alors que la somme des couches de `docker history` donne environ 579 Mo. | L'écart correspond à la taille compressée de l'image (196 Mo, colonne `CONTENT SIZE`), que Docker garde aussi sur le disque. |
| 13:16 | 6 | Défi A : `Dockerfile` réécrit en deux étapes, image reconstruite et vérifications de la section 3 refaites. | La liste des classes de `app/` est créée par Composer, qui n'est plus dans l'image finale. | Le dossier `app/` est aussi copié dans la première étape, avant `composer dump-autoload`. |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

| Commande | Sortie utile | Interprétation |
|---|---|---|
| `docker run --rm hello-world` | `Hello from Docker!` | Docker a créé un conteneur à partir de l'image `hello-world`, et le conteneur a affiché son message. |
| `docker run --rm php:8.3-cli php -v` | `PHP 8.3.38 (cli) (built: Dec 19 2026 02:27:54) (NTS)` | L'image `php:8.3-cli` contient PHP 8.3.38. |
| `docker run --rm php:8.3-cli php -m` | `PDO`, `pdo_sqlite` | `PDO` et `pdo_sqlite` sont présents, donc SQLite est utilisable sans ajout. |
| `docker images` | `composer:2` : 319MB ; `hello-world:latest` : 25.9kB ; `php:8.3-apache` : 720MB ; `php:8.3-cli` : 750MB | Les quatre images du TP étaient sur la machine, avec leur taille lue dans la colonne `DISK USAGE`. |
| `docker ps -a` | `c4e147aae210`, `hello-world`, `Exited (0) 7 minutes ago` ; `6e3c37a0314c`, `hello-world`, `Exited (0) 22 hours ago` | Pour ce TP, il restait deux conteneurs `hello-world` arrêtés, lancés sans l'option `--rm`. |
| `docker run --rm -v "$(pwd)":/app -w /app composer:2 install` | `Installing flightphp/core (v3.19.6): Extracting archive` | Composer a installé Flight 3.19.6 depuis un conteneur, à partir de `composer.lock`. |
| `docker run --rm -v "$(pwd)":/app -w /app php:8.3-cli php tests/modeles.php` | `22 vérifications, 0 échec(s)` | Les 22 vérifications ont réussi dans le conteneur. |

Les sorties de `docker images` et de `docker ps -a` montrent seulement les lignes de ce TP.

> Réponse : --rm supprime le conteneur dès qu'il s'arrête. -v relie un dossier de ma machine à un dossier du conteneur, donc les fichiers sont partagés entre les deux. La version de PHP peut différer, car le conteneur apporte son propre PHP, isolé de ma machine. Mes tests passent avec PHP 8.3 dans le conteneur et PHP 8.5 sur mon Mac.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

**`docker/apache.conf`**

| Ligne | Explication |
|---|---|
| `<Directory /var/www/html/public>` | Les règles qui suivent s'appliquent au dossier `public/` et à ses sous-dossiers. |
| `AllowOverride None` | Apache ignore les fichiers `.htaccess`. |
| `Require all granted` | Tout le monde peut accéder aux fichiers de ce dossier. |
| `FallbackResource /index.php` | Une adresse qui ne correspond à aucun fichier est envoyée à `index.php`, donc à Flight. |
| `</Directory>` | Fin des règles de ce dossier. |

**`docker/entrypoint.sh`**

| Ligne | Explication |
|---|---|
| `#!/bin/sh` | Le script est exécuté par le programme `sh`. |
| `set -e` | Le script s'arrête à la première commande qui échoue. |
| `cd /var/www/html` | Le script se place dans le dossier de l'application. |
| `if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then` | Teste si le fichier de la base n'existe pas ; le chemin vient de `DB_FILE`, ou de `data/pret.sqlite` si la variable est vide ou absente. |
| `echo "Première exécution : création de la base"` | Affiche un message qui annonce la création de la base. |
| `runuser -u www-data -- php init.php` | Crée la base avec le compte `www-data`, celui d'Apache, pour qu'Apache puisse y écrire. |
| `fi` | Fin du test. |
| `exec "$@"` | Remplace le script par la commande de `CMD` (`apache2-foreground`), qui devient le processus principal du conteneur. |

> Réponse : On copie composer.json et composer.lock en premier pour garder les dépendances en cache : si seul le code change, Flight n'est pas réinstallé. À la deuxième construction sans modification, Docker reprend toutes les couches du cache, donc c'est très rapide. Apache sert public/ pour que les visiteurs ne puissent pas ouvrir la configuration, la base de données ou le code.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : La configuration vient de l'environnement pour utiliser le même code partout sans le modifier. Dans Docker, DB_FILE donne le chemin de la base, et sur mon Mac l'application prend le chemin par défaut. docker compose down supprime le conteneur mais garde le volume, donc les prêts restent. docker compose down -v supprime aussi le volume, donc les prêts sont perdus.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

Extrait de la sortie de `docker volume inspect seance-06_donnees` :

```json
[...]
"Driver": "local",
"Mountpoint": "/var/lib/docker/volumes/seance-06_donnees/_data",
"Name": "seance-06_donnees",
"Scope": "local"
```

> Réponse : Docker stocke le volume dans /var/lib/docker/volumes/seance-06_donnees/_data. Sur mon Mac, ce dossier est dans la machine virtuelle de Docker, donc je ne le vois pas dans le Finder. La base pret.sqlite mérite un volume, car les prêts enregistrés ne peuvent pas être recréés. Les fichiers acces.log et erreurs.log sont aussi utiles à garder. Le code et vendor/ n'en ont pas besoin, car ils sont déjà dans l'image.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : À chaque modification du code, même une seule vue, la couche COPY . . changerait. Toutes les couches suivantes seraient refaites, donc Composer réinstallerait Flight à chaque fois. La construction serait plus longue sans raison, alors qu'aujourd'hui une vue modifiée ne refait que 4 couches et ne réinstalle pas Flight.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | Tableau de bord affiché avec le code 200 (capture `captures/accueil-8080-1280.png`). | Oui |
| Logs du premier démarrage : création de la base | `Première exécution : création de la base`, puis `Base créée : 4 équipements` (capture `captures/premier-demarrage.png`). | Oui |
| Logs d'un second démarrage : pas de recréation | Aucun message de création, Apache démarre directement (capture `captures/second-demarrage.png`). | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Le prêt de Miora sur `VP-001` est toujours présent (capture `captures/volume-pret-present.png`). | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Base recréée avec les 4 équipements et les 3 prêts de départ, et le prêt de Miora a disparu. | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | Les 67 requêtes donnent les mêmes codes que la séance 5. | Oui |
| `php tests/modeles.php` sur la machine hôte | 22 vérifications, 0 échec(s), avec PHP 8.5.7. | Oui |

Autres vérifications et limites relevées :

- **Base protégée au démarrage** : `init.php`, lancé à la main sur une base existante, a effacé le prêt ajouté ; le test de `entrypoint.sh` évite de le relancer à chaque démarrage.
- **`DB_FILE` lue par Apache** : avec `DB_FILE=/var/www/html/data/autre.sqlite`, l'application a créé et utilisé `autre.sqlite`.
- **Page 404 brute** : Apache affiche sa propre page pour `/absent.php`, alors que la séance 5 avec `php -S` (PHP 8.5.7) affichait celle de l'application ; pour `/css/absent.css`, c'est l'inverse. Le code reste 404 : seul l'aspect de la page change.

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** :
  - Avec volume : après `docker compose down` puis `up -d`, le prêt de Miora est présent et les logs ne montrent aucune création.
  - Avec `down -v` : le volume est supprimé, le prêt a disparu et les logs affichent `Première exécution : création de la base`.
  - Sans volume : après un simple `docker compose down` puis `up -d`, le prêt a disparu et la base est recréée.
- **Expérience B : durée de la 2e construction sans modification** : 3,51 s, et les 12 étapes qui suivent `FROM` sont reprises du cache (capture `captures/cache-construction.png`) ; deux répétitions ont donné 6,04 s et 4,69 s.
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** :
  - Après la vue : 4 couches (étapes 10 à 13 : `COPY . .`, `RUN composer dump-autoload`, `COPY docker/entrypoint.sh`, `RUN chmod`), en 5,24 s.
  - Après `composer.json` : 6 couches (étapes 8 à 13, donc aussi `COPY composer.json composer.lock` et `RUN composer install`), en 11,56 s.
- **Expérience B : taille de l'image et couche la plus lourde** : 775 Mo ; la couche la plus lourde fait 365 Mo et vient de l'image de base `php:8.3-apache`, qui y installe des outils de compilation avec `apt-get`.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Pas d'essai seul ; premier essai fait avec l'IA (moins de 1 min) : les sept commandes ont réussi du premier coup.
- **Prompt envoyé** :

  ```text
  P1. PREMIERS CONTENEURS
  - Exécuter les 5 commandes, puis composer install et les tests dans des conteneurs, avec "$(pwd)" entre guillemets (le chemin contient des espaces).
  - Journal : ajouter sous la question de la partie 1 un tableau « Commande | Sortie utile | Interprétation » (absent du modèle).
  - Commit « Exécuter les tests dans un conteneur ».
  ```

- **Réponse retenue** :

  ```text
  - Les cinq commandes de l'énoncé et les deux commandes de test ont réussi du premier coup.
  - `docker run` crée un conteneur à partir d'une image et y exécute une commande.
  - `php -m` montre que `PDO` et `pdo_sqlite` sont déjà dans l'image : la base SQLite fonctionne sans rien ajouter.
  - L'image `composer:2` a installé Flight 3.19.6 dans `seance-06/vendor/`, à partir de `composer.lock`.
  - L'image `php:8.3-cli` a exécuté les tests : 22 vérifications, 0 échec.
  - `"$(pwd)"` est entre guillemets, car le chemin du dossier contient des espaces.
  ```

- **Réponse rejetée ou modifiée, avec la raison** : L'IA avait annoncé 24 fichiers copiés pour la mise en place ; une seconde vérification en a compté 25 sur GitHub, et la copie était bien complète.
- **Vérification effectuée (documentation, test, relecture du code)** : 22 vérifications réussies dans le conteneur, et présence de Flight dans `vendor/` après l'installation (capture `captures/tests-conteneur.png`).
- **Apprentissage (une phrase, avec vos mots)** : Un conteneur apporte son propre PHP, donc je peux lancer mes tests sans dépendre de la version installée sur mon Mac.

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Pas d'essai seul ; premier essai fait avec l'IA (moins de 2 min) : l'image s'est construite du premier coup et l'application a répondu sur le port 8080.
- **Prompt envoyé** :

  ```text
  P2. DOCKERFILE
  - Trous : php, public, application, install, 80, entrypoint.sh. Créer les 2 fichiers fournis sans les modifier.
  - .dockerignore : les exclusions de l'énoncé, plus data/*.log. Ne pas exclure docker/ ni data/.gitkeep.
  - docker build -t pret-materiel . puis docker run --rm -p 8080:80 pret-materiel.
  - Vérifier dans l'image : pas de base, pas de .log, pas de .git ; vendor/ installé par Composer sans dépendances de développement.
  - Comparer les codes HTTP avec la référence. Écarts attendus avec Apache : /js (301) et /../data/pret.sqlite (400). Vérifier que config/, data/ et composer.json ne sont pas accessibles par l'adresse.
  [...]
  ```

- **Réponse retenue** :

  ```text
  - Les six trous sont remplis et les deux fichiers fournis sont identiques à l'énoncé.
  - L'image se construit en 31 s et pèse 775 Mo.
  - Au démarrage, `entrypoint.sh` crée la base, puis lance Apache.
  - L'image ne contient ni base, ni journal `.log`, ni dossier `.git`.
  - Composer a installé Flight 3.19.6 dans l'image, sans dépendances de développement.
  - `.dockerignore` exclut aussi `data/*.log`, et `.gitattributes` garde des fins de ligne correctes pour `entrypoint.sh`.
  - 64 requêtes sur 67 donnent le même code que la séance 5.
  - `config/`, `data/` et `composer.json` répondent 404 : ils ne sont pas accessibles par l'adresse.
  ```

- **Réponse rejetée ou modifiée, avec la raison** : Ajouter `ServerName` dans `apache.conf` pour supprimer l'avertissement `AH00558` d'Apache a été écarté, car les fichiers fournis ne doivent pas être modifiés.
- **Vérification effectuée (documentation, test, relecture du code)** : 67 requêtes comparées à la séance 5, et contenu de l'image listé avec `find` et `composer show`.
- **Apprentissage (une phrase, avec vos mots)** : On copie composer.json en premier pour garder Flight en cache quand seul le code change.

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Pas d'essai seul ; premier essai fait avec l'IA (5 min) : `docker compose up --build` a démarré l'application, après environ 4 min de téléchargement et de construction.
- **Prompt envoyé** :

  ```text
  P3. COMPOSE ET CONFIGURATION
  - docker-compose.yml : service web (build ., image pret-materiel, "8080:80", DB_FILE=/var/www/html/data/pret.sqlite, volume donnees sur /var/www/html/data), volume donnees déclaré.
  - config/config.php : garder « if (!defined('DB_FILE')) », puis getenv('DB_FILE') avec le chemin de la séance 05 par défaut. Les tests continuent de définir DB_FILE avant la configuration.
  - Vérifier les 4 exigences : aucun chemin de ma machine, php -S, tests sur l'hôte, création de la base dans les logs au premier démarrage seulement.
  - init.php supprime les tables avant de les recréer : montrer que le test de entrypoint.sh évite de perdre les données.
  - Créer un prêt, down, up : vérifier qu'il est présent. Remplir la section 3.
  [...]
  ```

- **Réponse retenue** :

  ```text
  - `docker-compose.yml` décrit le service `web`, son port, la variable `DB_FILE` et le volume `donnees`.
  - `config/config.php` lit `DB_FILE` dans l'environnement ; si elle est absente ou vide, il garde le chemin de la séance 5.
  - `docker compose up --build` suffit : la base est créée au premier démarrage, pas au second.
  - Le prêt créé avec le formulaire est toujours là après `docker compose down` puis `up`.
  - `init.php` lancé à la main efface ce prêt : le test de `entrypoint.sh` protège donc la base.
  - Sans Docker, les 67 requêtes donnent les mêmes codes que la séance 5.
  - Les 22 vérifications passent sur ma machine, et aucun chemin local n'est dans les fichiers.
  ```

- **Réponse rejetée ou modifiée, avec la raison** : Ajouter un réglage pour accélérer cette première construction a été écarté, car l'énoncé demande que `docker compose up --build` suffise.
- **Vérification effectuée (documentation, test, relecture du code)** : Prêt créé avec le vrai formulaire, puis relu dans la base après chaque redémarrage, et logs comparés entre les deux démarrages.
- **Apprentissage (une phrase, avec vos mots)** : Avec DB_FILE, le même code marche dans Docker et sur mon Mac.

### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Pas d'essai seul ; premier essai fait avec l'IA (9 s) : le cas avec volume a gardé le prêt de Miora.
- **Prompt envoyé** :

  ```text
  P4. EXPÉRIENCE A
  - Les 3 cas de l'énoncé, observations réelles, puis rétablir le volume : git diff vide sur docker-compose.yml.
  - docker volume inspect. Rappel : sur macOS, ce chemin est dans la machine virtuelle de Docker, pas dans le Finder.
  - Commit « Décrire l'expérience de persistance des données ».
  ```

- **Réponse retenue** :

  ```text
  - Avec le volume, le prêt de Miora est toujours là après `docker compose down` puis `up -d`.
  - Après `docker compose down -v`, le volume n'existe plus et la base est recréée sans ce prêt.
  - Sans volume, un simple `docker compose down` suffit à perdre le prêt.
  - Le volume est rétabli : `git diff` est vide sur `docker-compose.yml`.
  ```

- **Réponse rejetée ou modifiée, avec la raison** : Commenter seulement les lignes `volumes` du service a été écarté, car l'énoncé demande de commenter les lignes `volumes` du fichier.
- **Vérification effectuée (documentation, test, relecture du code)** : Prêts relus dans la base et logs filtrés après chaque démarrage, puis `git diff` vide sur `docker-compose.yml`.
- **Apprentissage (une phrase, avec vos mots)** : Sans volume, les prêts disparaissent avec le conteneur.

### Échange n° 5

- **Partie / niveau** : Partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : Pas d'essai seul ; premier essai fait avec l'IA (moins de 1 min) : la 2e construction a duré 3,51 s et a tout repris du cache.
- **Prompt envoyé** :

  ```text
  P5. EXPÉRIENCE B
  - Mesurer la 2e construction, puis les couches recalculées après une vue et après composer.json. Annuler chaque modification : git diff vide.
  - docker history et docker images : taille et couche la plus lourde. Noter les valeurs mesurées, jamais une estimation.
  - Commit « Mesurer le cache de construction ».
  ```

- **Réponse retenue** :

  ```text
  - Sans modification, la construction dure 3,51 s et toutes les étapes viennent du cache.
  - La durée varie d'une fois à l'autre (de 3,51 s à 6,04 s) : le nombre de couches recalculées est plus fiable.
  - Après une vue modifiée, 4 couches sont recalculées, à partir de `COPY . .` : 5,24 s.
  - Après `composer.json` modifié, 6 couches sont recalculées, dont `composer install` : 11,56 s.
  - L'image occupe 775 Mo, et sa couche la plus lourde fait 365 Mo.
  - Cette couche vient de l'image de base `php:8.3-apache`, pas de notre `Dockerfile`.
  - Dans notre `Dockerfile`, la couche la plus lourde est l'installation de Git et unzip : 38 Mo.
  ```

- **Réponse rejetée ou modifiée, avec la raison** : Mesurer avec `docker compose build` a été écarté, car Compose utilise ici un autre cache que `docker build`.
- **Vérification effectuée (documentation, test, relecture du code)** : État `CACHED` ou `DONE` de chaque étape lu dans la sortie de `docker build --progress=plain`, puis `git diff` vide après chaque essai.
- **Apprentissage (une phrase, avec vos mots)** : Quand une couche change, toutes les couches suivantes sont refaites.

### Échange n° 6

- **Partie / niveau** : Partie 6 / niveau 3 (défi A)
- **Essai seul avant le prompt (durée, résultat)** : Pas d'essai seul ; premier essai fait avec l'IA (2 min) : l'image en deux étapes s'est construite du premier coup, en 24 s.
- **Prompt envoyé** :

  ```text
  P6. DÉFI CHOISI (dernier commit de code)
  - Implémenter, tester, capture defi, section 7 (démarche en 3 phrases, 3 limites maximum), journal IA et mon apprentissage.
  - Si A : une étape pour les dépendances avec composer:2, une étape finale php:8.3-apache sans Composer ni Git. Comparer la taille avant et après, et prouver l'absence des deux outils. Refaire toutes les vérifications de la section 3.
  [...]
  - Commit à l'infinitif avec la mention (défi X).
  ```

- **Réponse retenue** :

  ```text
  - La première étape installe Flight avec `composer:2` ; l'étape finale copie seulement le dossier `vendor/`.
  - L'image finale ne contient ni Composer, ni Git, ni unzip.
  - Elle passe de 775 Mo à 713 Mo, soit 62 Mo de moins.
  - Les 40 fichiers de `vendor/` sont identiques à ceux d'avant.
  - Les 67 requêtes donnent les mêmes codes et les mêmes pages qu'avant le défi.
  - Les vérifications de la section 3 sont toutes conformes.
  ```

- **Réponse rejetée ou modifiée, avec la raison** : Remplacer l'image de base par une version plus légère a été écarté, car l'énoncé impose `php:8.3-apache`.
- **Vérification effectuée (documentation, test, relecture du code)** : `command -v` pour les trois outils dans les deux images, empreintes des fichiers de `vendor/` comparées, et section 3 refaite.
- **Apprentissage (une phrase, avec vos mots)** : Composer sert à préparer l'application, pas à la faire tourner, donc on copie seulement vendor/ dans une image finale plus légère et plus sûre.

### Échange n° 7

Aide d'une IA pour rédiger les réponses (peaufinage des réponses texte) du TP, les apprentissages, les causes des erreurs et le bilan. J'ai relu et validé ces textes, et les niveaux sont les miens.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `ERROR: failed to build: failed to solve: failed to compute cache key: failed to calculate checksum of ref s5tphtx50uerzc3gajglctknz::mh335n38brxovwrwbn5zc1d9e: "/docker/apach.conf": not found` (`Dockerfile`, ligne 5) | Erreur provoquée volontairement : le COPY demande `docker/apach.conf`, mais le fichier s'appelle `docker/apache.conf`. | Remettre `docker/apache.conf`. | Comparer avec le contenu du dossier docker/ et relancer docker build après chaque changement. |
| `docker: Error response from daemon: failed to create task for container: failed to create shim task: OCI runtime create failed: runc create failed: unable to start container process: error during container init: exec: "entrypoints.sh": executable file not found in $PATH` (`Dockerfile`, ligne 27) | Erreur provoquée volontairement : ENTRYPOINT appelle `entrypoints.sh`, mais le script copié s'appelle `entrypoint.sh`, donc l'image se construit mais le conteneur ne démarre pas. | Remettre "entrypoint.sh". | Lancer le conteneur après la construction, car docker build ne détecte pas cette erreur. |
| `validating …/seance-06/docker-compose.yml: services.web additional properties 'port' not allowed` (`docker-compose.yml`, ligne 5) | Erreur provoquée volontairement : la clé s'appelle `port`, alors que Docker Compose attend `ports`. | Remettre `ports`. | Lancer docker compose config, qui vérifie le fichier. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, construction en deux étapes.
- **Démarche suivie** :
  - Une première étape, basée sur `composer:2`, installe Flight et crée le chargeur de classes.
  - L'étape finale, basée sur `php:8.3-apache`, copie le code et le dossier `vendor/` de la première étape.
  - L'image a été comparée avec l'ancienne, puis toutes les vérifications de la section 3 ont été refaites.
- **Résultat** (captures dans `journal/seance-06/captures/`) : L'image passe de 775 Mo à 713 Mo, sans Composer, Git ni unzip, et l'application donne les mêmes réponses aux 67 requêtes (capture `captures/defi.png`).
- **Taille comparée à l'image de base** : les 720 Mo de `php:8.3-apache` comptent environ 7 Mo d'informations jointes au téléchargement ; sans elles, l'image de base fait aussi 713 Mo, et nos couches ajoutent seulement 0,8 Mo (`docker history`).
- **Limites constatées** :
  - Composer vérifie les versions avec le PHP 8.5 de son image, et non avec le PHP 8.3 de l'image finale.
  - Le gain est limité, car la couche la plus lourde (365 Mo) vient de l'image de base.
  - Les mesures de la section 4 et les numéros de ligne de la section 6 concernent le `Dockerfile` d'avant le défi.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> * **Image :** Le modèle statique en lecture seule (le « plan » ou la recette) qui contient le code, les bibliothèques et les dépendances.
> * **Conteneur :** L'instance vivante et isolée en cours d'exécution, créée à partir de cette image.
>
> En résumé : on peut lancer plusieurs **conteneurs** à partir d'une seule **image**.

**2. Rôle d'un volume et exemple de donnée à y placer**

> * **Rôle :** Rendre les données **persistantes** en dehors du conteneur (pour ne pas les perdre s'il redémarre ou est supprimé) et permettre de les partager entre plusieurs conteneurs.
> * **Exemples de données :** Les données d'une base de données (MySQL, PostgreSQL), les fichiers uploadés par les utilisateurs (images, PDF) ou les fichiers de logs.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> * **Système de cache par couches :** Chaque instruction crée une couche mise en cache. Si une ligne change, Docker invalide le cache et doit reconstruire cette couche **ainsi que toutes celles qui suivent**.
> * **Bonne pratique :** Placer ce qui change rarement en **haut** (ex. installation des dépendances) et ce qui change souvent en **bas** (ex. copie du code source) pour réutiliser le cache au maximum.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> * **Portabilité :** Utiliser exactement la **même image** dans différents environnements (dev, test, prod) sans modifier le code ni reconstruire l'image.
> * **Sécurité :** Éviter d'écrire des données sensibles (mots de passe, clés API) en dur dans le code source ou dans l'image.

**5. À quoi sert un fichier `.dockerignore` ?**

> * **Rôle :** Exclure certains fichiers et dossiers lors de la construction de l'image (comme `.gitignore` pour Git).
> * **Avantages :** Accélérer le build, réduire la taille de l'image et éviter d'y copier des fichiers inutiles ou sensibles (ex. `.git`, `node_modules`, `.env`).

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> * **Avantage :** Garantir exactement le même environnement de travail sur tous les PC du groupe et chez le correcteur (fini le « ça marche sur ma machine »).
> * **Limite :** La courbe d'apprentissage et le temps de configuration initiale, qui peuvent ralentir un petit projet à rendre rapidement (en plus de consommer pas mal de RAM sur un PC modeste).

---

## 9. Bilan

- **Une notion maintenant claire** : la différence entre docker compose down et down -v.
- **Une notion encore floue** : les étapes de démarrage du conteneur, entre ENTRYPOINT et CMD.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-06/docker/entrypoint.sh`, ligne 11 : `exec "$@"`
- **Part du travail assistée par l'IA** (estimation en %) : environ 90 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite est un simple fichier, alors qu'un serveur est un programme qui tourne en permanence.
  2. On ouvre SQLite avec un chemin, alors qu'un serveur demande une adresse, un utilisateur et un mot de passe.
  3. Un serveur gère mieux plusieurs personnes qui écrivent en même temps.
- **Question à poser en début de séance 7** : comment l'application attend-elle que PostgreSQL soit prêt avant de se connecter ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | ☑ |
| Lire un `Dockerfile` | ☐ | ☐ | ☐ | ☑ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ☑ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☑ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☑ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [ ] Tag `seance-06` créé et poussé
