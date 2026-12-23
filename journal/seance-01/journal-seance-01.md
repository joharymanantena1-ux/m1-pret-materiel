# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 21/12/2026 |
| **Durée réelle** | 59 min (16:16 → 17:15, de la mise en place au dernier commit de code) + 33 min de mise en forme des journaux 1 et 2 |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | `0d7f062` « Ajouter le mode sombre (défi A) » (dernier commit de code) |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 16:17 → 16:21 | 1 | Squelette de liste.html complété (`lang="fr"`, `charset="utf-8"`, lien « Voir » → detail.html), 3 équipements ajoutés à côté de VP-001 (PC-001 ordinateur portable Lenovo ThinkPad E14 Prêté, AP-001 appareil photo Canon EOS 250D En panne, EN-001 enceinte JBL Flip 6 Disponible) et index.html créée avec le même head, la même navigation et le même pied de page, sans capture. | Aucune, sauf une remarque de relecture : le squelette imposé n'a ni `<caption>` ni `scope="col"` sur les `<th>`. | Squelette gardé tel quel comme le demande la consigne, vnu : 0 erreur, 0 avertissement. |
| 16:24 → 16:28 | 2 | formulaire.html créée sur le même squelette que liste.html (seul le `<title>` change), avec le formulaire de l'énoncé dans `<main>`, les trous remplis (`name="emprunteur"`, `type="email"`, `type="date"`, `type="submit"`) et les 4 équipements (VP-001, PC-001, AP-001, EN-001) dans la liste déroulante, sans capture. | Rien de bloquant : sans CSS les champs restent sur une seule ligne (normal avant Bootstrap) et le Chromium de test affiche ses messages en anglais. | Formulaire gardé conforme à l'énoncé et mise en forme laissée à la partie 3, vnu : 0 erreur, 0 avertissement. |
| 16:28 → 16:42 | 3 | Bootstrap 5.3.3 ajouté par CDN sur index, liste et formulaire pour la mise en page (navbar, contenu en `container`, pied de page en bas), le tableau de la liste avec pastilles d'état et le formulaire en 2 `fieldset`, chacun dans une `card`, avec uniquement des classes compatibles mode sombre (captures de contrôle hors dépôt). | Navbar du squelette à 3 liens au lieu de « marque + 2 liens », angles de la `card` coupés, texte de « Voir » sous 4,5:1 (4,02 sur ligne rayée en clair, 2,73 à 3,43 en sombre), lien actif reconnu à sa seule teinte et « · » seul en fin de ligne à 360 px. | 3 liens gardés (la marque mène aussi à l'accueil), `overflow-hidden` sur la `card`, une règle dans `style.css` (voir ci-dessous), `fw-semibold` sur le lien actif et sous-titre raccourci avec espace insécable, vnu : 0 erreur sur les 3 pages. |
| 16:42 → 16:49 | 4 | Tableau de liste.html mesuré à 360 px (388,5 px dans un conteneur `table-responsive` de 334 px), colonne Référence masquée sous 576 px avec `d-none d-sm-table-cell` (la référence reste dans le texte `visually-hidden` des boutons « Voir »), puis 9 captures claires d'index, liste et formulaire à 360, 768 et 1280 px dans journal/seance-01/captures/. | `table-responsive` évitait le débordement de la page mais cachait la colonne Action dans un défilement horizontal sans indice visuel. | Colonne Référence masquée sous le palier sm, si bien que le tableau tient dans sa place (334 px dans 334 px à 360 px, 294 px dans 294 px à 320 px), vnu : 0 erreur. |
| 16:49 → 16:58 | 5 | detail.html construite d'après la maquette (lien retour, card « VP-001 · Vidéoprojecteur » avec pastille, « Salle B12 · acheté en 2023 » en `<dl>`, bouton « Emprunter », historique des prêts en `list-group` avec `<time datetime>` : Rakoto · 12/11 → 14/11, Rasoa · 03/11 → 05/11), les 4 liens « Voir » de liste.html y mènent, captures detail à 360, 768 et 1280 px. | Afficher « Salle B12 · acheté en 2023 » sur une ligne avec un `<dl>` valide et lisible au lecteur d'écran, et choisir le lien actif alors qu'aucun lien de la navbar ne mène à la fiche. | `<dl>` en `d-flex` avec `dt` masqués à l'écran et « · » et flèches en `aria-hidden`, lien « Équipements » marqué `aria-current="true"` (et non "page"), vnu : 0 erreur sur les 4 pages. |
| 16:58 → 17:15 | 6 | Ajout de seance-01/js/theme.js (16 lignes commentées : thème mémorisé dans `localStorage`, sinon `prefers-color-scheme`, avec `try/catch`) et d'un bouton lune / soleil dans la navbar des 4 pages, puis 4 captures sombres (liste et detail à 360 et 1280 px) et 12 captures claires régénérées pour montrer le bouton. | Consigne changée en cours de partie (icônes lune et soleil au lieu du texte « Mode sombre » / « Mode clair »), annonce ambiguë avec un texte variable plus `aria-pressed`, premières captures sombres ternes car prises pendant la transition, et captures claires des parties 4 et 5 sans le bouton. | Icônes Bootstrap Icons 1.13.2 `moon-fill` et `sun-fill` (licence MIT) en SVG, nom fixe « Mode sombre » plus `aria-pressed`, captures sombres refaites avec `--wait-for-timeout 1000` et claires régénérées, vnu : 0 erreur sur les 4 pages. |

**Règle ajoutée dans `css/style.css` (partie 3)** : `.btn-outline-primary { --bs-btn-color: var(--bs-primary-text-emphasis); }`, car Bootstrap 5.3.3 garde le texte de `btn-outline-primary` en `#0d6efd` dans les deux thèmes (4,02:1 sur ligne rayée en clair, 2,73 à 3,43:1 en sombre, sous le seuil WCAG AA de 4,5:1) et aucune classe ne corrige le texte sans casser le survol (`text-primary-emphasis` est en `!important`, environ 3,1:1 au survol). Cette variable de Bootstrap suit le thème : après correction, 12,09 et 13,51:1 en clair, 5,51 et 6,39:1 en sombre, contour bleu et survol inchangés.

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : La balise `meta viewport` indique au navigateur mobile d'utiliser la vraie largeur de l'écran (`width=device-width`) avec un zoom de départ à 1. Sans elle, le téléphone affiche la page comme sur un écran d'environ 980 px puis la réduit, et les classes responsive de Bootstrap ne se déclenchent pas. `thead` et `tbody` séparent l'en-tête des données : c'est plus clair pour la sémantique et les lecteurs d'écran, on peut les styler différemment (`table-striped` ne raye que le `tbody`), et l'en-tête peut se répéter à l'impression.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifie un élément unique dans la page (il sert au `label for`, au CSS et au JavaScript). `name` est le nom sous lequel la valeur est envoyée avec le formulaire. C'est `name` que PHP utilisera en séance 2, par exemple `$_POST['emprunteur']`.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigation se replie en dessous de 768 px : à 767 px le bouton de repli apparaît, à 768 px les liens sont affichés. C'est la classe `navbar-expand-md` du header qui fixe ce seuil (palier `md` = 768 px).

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 1 (guidé)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : (résumé) Peux-tu compléter le squelette de liste.html en gardant VP-001, ajouter 3 équipements réalistes (un Prêté, un En panne) et créer index.html avec le même head, le même menu et le même pied de page ?
- **Réponse retenue** (résumé) : liste.html et index.html tels que générés (HTML pur, sans classe ni style)
- **Réponse rejetée ou modifiée**, avec la raison : aucune modification ; les remarques facultatives de la relecture (ajouter `<caption>` et `scope="col"`, harmoniser « Enregistrer un prêt » / « Nouveau prêt ») n'ont pas été appliquées, car le squelette de l'énoncé doit rester identique
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : vnu sur liste.html et index.html (code de retour 0, aucun message), diff ligne à ligne avec le squelette de l'énoncé (seuls les trous et les 3 lignes ajoutées diffèrent) et comparaison head/header/nav/footer entre les deux pages (seul le `<title>` diffère). Capture Playwright à 360 px avec scrollWidth = 360 pour clientWidth = 360, donc pas de défilement horizontal.
- **Apprentissage** (une phrase, avec vos mots) : Les balises `header`, `nav`, `main` et `footer` donnent une structure claire à la page, et vnu permet de vérifier qu'elle est valide sans passer par le site du W3C.

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1 (guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : (résumé) Peux-tu créer formulaire.html avec le même squelette, mettre le formulaire de l'énoncé dans main, compléter les attributs qui manquent et mettre les 4 équipements dans la liste déroulante ?
- **Réponse retenue** : formulaire.html telle que générée (HTML pur)
- **Réponse rejetée ou modifiée** : aucune ; la relecture n'a relevé aucun écart
- **Vérification effectuée** : relecture automatisée : vnu (code de retour 0, aucun message), diff du formulaire avec l'énoncé (5 différences, toutes des trous remplis ou les options ajoutées) et diff `<head>`/`<header>`/`<nav>`/`<footer>` avec liste.html (seul le `<title>` diffère). Script Playwright : formulaire vide → `checkValidity()` = false avec 4 champs en `valueMissing` (emprunteur, email, date_sortie, date_retour), « rakoto » → `typeMismatch`, « rakoto@exemple.mg » → valide, clic sur les 6 labels → focus sur le bon champ (6/6), 4 options identiques à liste.html et scrollWidth = clientWidth = 360 à 360 px.
- **Apprentissage** : Relier chaque `label` à son champ avec `for`/`id` rend le texte cliquable, et la validation native (`required`, `type="email"`) bloque l'envoi avant même d'écrire du PHP.

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : (résumé) Peux-tu mettre les 3 pages en forme avec Bootstrap seulement, en suivant le cahier des charges, avec un design propre qui marche aussi en mode sombre, une navbar, le pied de page toujours en bas, un en-tête avec le nombre d'équipements et un bouton, et le tableau et le formulaire dans des cards ?
- **Réponse retenue** (résumé) : habillage des 3 pages tel que généré, puis corrigé après relecture
- **Réponse rejetée ou modifiée**, avec la raison : 3 corrections après relecture (texte des boutons `btn-outline-primary` sous 4,5:1 corrigé par la règle CSS ci-dessus, lien actif renforcé avec `fw-semibold` car distingué seulement par la teinte, à 2,91:1 entre actif et inactif en clair, sous-titre raccourci à cause du « · » isolé à 360 px), plus `overflow-hidden` ajouté avant relecture à la `card` aux angles coupés à 1280 px.
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : vnu sur les 3 pages (0 message), aucune classe interdite pour le mode sombre, navbar testée avec Playwright à 360, 767, 768 et 1280 px (repli et ouverture du menu, `aria-expanded`) et captures de contrôle en clair et en sombre forcé (`data-bs-theme="dark"`) à 360 et 1280 px. Contrastes calculés (liens, textes secondaires, pastilles, boutons), aucun débordement de page à 360 et 320 px, et « Voir » après correction à 12,09 / 13,51 en clair et 5,51 / 6,39 en sombre.
- **Apprentissage** (une phrase, avec vos mots) : Un contraste se mesure sur le vrai fond (ligne rayée, mode sombre) : Bootstrap ne garantit pas 4,5:1 partout, et une variable CSS de Bootstrap peut corriger ça sans casser le thème.

### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : (résumé) Peux-tu corriger le débordement sur mobile, puis faire les captures d'index, liste et formulaire à 360, 768 et 1280 px en mode clair ?
- **Réponse retenue** (résumé) : colonne Référence masquée sous 576 px (`d-none d-sm-table-cell`) et captures générées avec `npx playwright screenshot --lang fr-FR --viewport-size=L,800`
- **Réponse rejetée ou modifiée**, avec la raison : aucune ; la relecture n'a relevé aucun écart
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : diff limité aux 5 lignes de la colonne Référence, vnu sur les 3 pages (0 message) et mesures Playwright à 320, 360, 575, 576, 768 et 1280 px (largeur du tableau = largeur du conteneur, boutons « Voir » 4/4 visibles, page sans débordement), plus un balayage de 300 à 1400 px où il ne reste qu'un défilement interne entre 300 et 319 px. Navbar repliée entre 767 px (bouton affiché) et 768 px (bouton masqué), noms accessibles « Voir VP-001 »… inchangés, aucun contraste sous 4,5:1 en sombre forcé à 360 px, et 9 captures relues à l'œil.
- **Apprentissage** (une phrase, avec vos mots) : `table-responsive` évite que la page déborde mais peut cacher des colonnes ; masquer une colonne secondaire avec `d-none d-sm-table-cell` est plus lisible sur mobile.

### Échange n° 5

- **Partie / niveau** : Partie 5 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : (résumé) Peux-tu faire detail.html comme sur la maquette (lien retour, card avec la référence, la pastille, « Salle B12 · acheté en 2023 » en dl et le bouton Emprunter vers formulaire.html, historique en list-group avec des balises time), relier les liens Voir à cette page et faire les captures à 360, 768 et 1280 px ?
- **Réponse retenue** (résumé) : detail.html telle que générée
- **Réponse rejetée ou modifiée**, avec la raison : aucune correction ; 3 remarques facultatives de la relecture non appliquées : « · » absent du `<title>` (titre libre), coupure du titre avec un texte agrandi à 200 % (au-delà du cahier des charges), et les 4 liens « Voir » qui ouvrent tous la fiche VP-001 (page statique unique demandée par l'énoncé)
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : vnu sur les 4 pages (0 message), conformité à la maquette élément par élément, diff du squelette avec liste.html (seuls le `<title>` et `aria-current` diffèrent) et liens testés par clic (Voir → detail.html, Emprunter → formulaire.html, Retour → liste.html). Arbre d'accessibilité correct (titres h1/h2/h3, termes du `<dl>` lus, « Rakoto · 12/11 au 14/11 »), rendu sans débordement à 320, 360, 768 et 1280 px en clair et en sombre forcé, contrastes tous ≥ 4,5:1 et 3 captures relues.
- **Apprentissage** (une phrase, avec vos mots) : Une liste `dl` peut s'afficher sur une ligne avec `d-flex` tout en restant lisible par un lecteur d'écran, grâce à `visually-hidden` et `aria-hidden`.

### Échange n° 6

- **Partie / niveau** : Partie 6 / niveau 3 (défi A)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : (résumé) Peux-tu ajouter un mode sombre avec un petit js/theme.js commenté (thème du système au départ, data-bs-theme changé sur html, choix gardé dans localStorage), un bouton « Mode sombre » / « Mode clair » dans la navbar des 4 pages, les contrastes vérifiés et les captures liste et detail en sombre à 360 et 1280 px, puis, en cours de partie : « Le mode sombre et clair pas en texte et logo lune et soleil », avec les captures claires à refaire dans le même commit ?
- **Réponse retenue** (résumé) : theme.js de 16 lignes et bouton à icônes lune / soleil (SVG Bootstrap Icons), nom accessible fixe « Mode sombre » et état par `aria-pressed`
- **Réponse rejetée ou modifiée**, avec la raison : première version à texte « Mode sombre » / « Mode clair » remplacée par les icônes à ma demande, et premières captures sombres refaites car prises pendant la transition CSS de 0,15 s des boutons
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : vnu sur les 4 pages (0 message), diff limité au bouton et à la ligne `<script>` (bouton identique sur les 4 pages), 101 contrôles Playwright sans échec (thème initial clair et sombre, icône, `aria-pressed`, nom accessible « Mode sombre », clic, navigation, rechargement, clavier Tab + Entrée/Espace, valeurs invalides et stockage bloqué, 0 erreur console), 85 textes par thème sans contraste sous 4,5:1, icône à 12,81:1 en clair et 5,51:1 en sombre, et aucun débordement sur 32 mesures (4 pages × 320, 360, 768, 1280 px × 2 thèmes). 3 écarts mineurs relevés (2 commentaires de `theme.js` corrigés en lignes 1 et 9, bordure du bouton à 2,95:1 en sombre laissée car l'icône à 5,51:1 identifie le bouton), plus une remarque : dès 768 px, le bouton est affiché à droite (`order-md-last`) mais reste juste après la marque dans l'ordre de tabulation.
- **Apprentissage** (une phrase, avec vos mots) : Pour un bouton bascule, le nom reste fixe et c'est `aria-pressed` qui dit s'il est activé ; mettre `data-bs-theme` sur `<html>` suffit à passer tout Bootstrap en sombre.

### Échange n° 7

- **Partie / niveau** : Rédaction du journal (questions du TP, apprentissages, sections 6 et 7) / hors niveau
- **Essai seul avant le prompt** (durée, résultat) : Aucun, brouillons rédigés directement par Claude Code
- **Prompt envoyé** : (résumé) Peux-tu me proposer dans le chat, pas dans le fichier, des brouillons courts avec un ton d'étudiant pour les 3 questions du TP, l'apprentissage de chaque échange, la section 6 et la section 7 (avec 3 lignes de code candidates que je ne saurais pas expliquer) ?
- **Réponse retenue** (résumé) : 3 réponses aux questions du TP, 6 apprentissages, 6 réponses de la section 6 et le bilan de la section 7, insérés tels que proposés
- **Réponse rejetée ou modifiée**, avec la raison : section 7 : sur les 3 lignes candidates « que je ne saurais pas expliquer », une seule conservée (seance-01/liste.html, ligne 19), les deux autres retirées à ma demande
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : brouillons relus dans le chat avant validation et recoupés avec les mesures de la séance (seuil de repli mesuré entre 767 et 768 px, dates côte à côte dès 768 px, `bootstrap.min.css` 5.3.3 de 232 800 octets). Recherche dans le journal : la ligne retenue (`data-bs-toggle`, `data-bs-target`) n'y est expliquée nulle part.
- **Apprentissage** (une phrase, avec vos mots) : Un brouillon fait par l'IA va vite, mais je dois le comparer à mes vraies mesures avant de le garder.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Phase 0 : « gh repo create » aurait échoué, le dépôt joharymanantena1-ux/m1-pret-materiel existait déjà sur GitHub (vide : aucune branche, aucun commit) | Dépôt créé avant de recommencer la séance | Dépôt conservé (ni supprimé ni recréé), branché comme remote avec « git remote add origin » puis « git push -u origin main » | Vérifier l'existence du dépôt avec « gh repo view » avant de le créer |
| Partie 1 (relecture) : le premier script Playwright de mesure du débordement échoue | La version de Playwright trouvée en cache n'avait pas de navigateur installé | Script relancé avec Playwright 1.66.1, dont Chromium est installé | Utiliser la même version de Playwright que celle de « npx playwright install chromium » |
| Partie 3 : texte « Voir » / « Enregistrer un prêt » (`btn-outline-primary`) à 4,02:1 en clair sur ligne rayée et 2,73 à 3,43:1 en sombre | Couleur de texte fixe `#0d6efd` dans Bootstrap 5.3.3, indépendante du thème et du fond rayé | Variable `--bs-btn-color` redéfinie avec `--bs-primary-text-emphasis` dans `style.css` | Mesurer le contraste sur les fonds réels (lignes rayées, survol) et dans les deux thèmes |
| Partie 3 (vérification) : premier calcul de contraste après correction faux (1,14:1 en sombre) | Script de mesure lisant la couleur pendant la transition CSS de `.btn` (0,15 s) et sans composer la rayure semi-transparente avec le fond | Attente de 600 ms après le changement de thème et composition des couleurs avant le calcul | Laisser finir les transitions avant de lire `getComputedStyle` |
| Partie 4 : champs de date affichés « mm/dd/yyyy » sur les captures malgré `--lang fr-FR` | Format imposé par la locale du Chromium headless de Playwright, pas par la page | Aucune correction dans le code (le format suit la langue du navigateur de l'utilisateur) | Savoir qu'un champ `type="date"` s'affiche selon la langue du navigateur, pas selon l'attribut `lang` de la page |
| Partie 6 : boutons « Voir » et icône du thème ternes sur les premières captures sombres | `theme.js` applique le thème sombre en fin de chargement et la capture est prise pendant la transition de couleur de `.btn` (0,15 s) | Captures refaites avec `npx playwright screenshot … --wait-for-timeout 1000` | Attendre la fin des transitions avant une capture ou une mesure |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, thème sombre
- **Démarche suivie** : pages rendues compatibles dès la partie 3 avec des classes adaptatives (`bg-body-tertiary`, `text-body-secondary`, `border`) et aucune couleur fixe. Ajout de `seance-01/js/theme.js`, dans un dossier `js/` créé pour ce défi (hors structure de l'énoncé) : thème mémorisé, sinon `prefers-color-scheme`, et bascule de `data-bs-theme` sur `<html>`. Bouton lune / soleil dans la navbar avec nom accessible fixe et `aria-pressed`, et contrastes mesurés en sombre sur les 4 pages.
- **Résultat** (captures dans `journal/seance-01/captures/`) : liste-sombre-360.png, liste-sombre-1280.png, detail-sombre-360.png, detail-sombre-1280.png
- **Limites constatées** : script en fin de body, donc la page peut s'afficher brièvement en clair et la couleur des boutons s'anime au chargement ; bordure du bouton de thème à 2,96:1 en sombre (l'icône est à 5,51:1) ; tout dépend de JavaScript et du stockage (sans JavaScript le bouton ne fait rien, en `file://` la mémorisation dépend du navigateur avec retour à la préférence système grâce aux `try/catch`, et un choix enregistré ne suit plus la préférence du système)

Pour le défi C (Tailwind), complétez la comparaison :

> Non concerné : défi A (mode sombre) réalisé.

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | 109 classes (60 différentes) dans `seance-01/liste.html` | Non mesuré : pas de version Tailwind |
| Lisibilité du HTML | Bonne : noms parlants (`card`, `navbar`, `badge`) | Plus chargée : une classe par propriété (non testé) |
| Rapidité pour obtenir un premier résultat | Rapide : composants prêts (navbar, card, tableau) | Plus lente au début : tout se compose à la main (non testé) |
| Liberté de personnalisation | Limitée : retouches par variables CSS (`--bs-btn-color`) | Grande : chaque détail se règle dans le HTML (non testé) |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `header` : en-tête du site (marque et navigation) ; `nav` : bloc des liens de navigation principale ; `main` : contenu propre à la page, un seul par page ; `footer` : pied de page (mentions, copyright).

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Pour que le libellé soit lié au champ : cliquer sur le texte met le focus dans le champ (zone cliquable plus grande), et le lecteur d'écran annonce le libellé quand on arrive sur le champ.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px (moins de 768 px), la colonne prend toute la largeur et les éléments s'empilent. À 900 px (768 px ou plus), elle prend la moitié : deux colonnes côte à côte, comme les deux dates du formulaire.

**4. Différence entre `container` et `container-fluid`**

> `container` a une largeur maximale fixe selon le palier (540, 720, 960, 1140, 1320 px) et il est centré ; `container-fluid` prend toujours 100 % de la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> À spécificité égale, la règle chargée en dernier gagne : `style.css` est lié après Bootstrap, donc il l'emporte, sauf si Bootstrap utilise `!important` (les utilitaires comme `d-none`) ou un sélecteur plus spécifique.

**6. Intérêt et coût d'un framework CSS**

> Intérêt : on a vite un rendu propre, responsive et cohérent (grille, composants, mode sombre) sans écrire de CSS. Coût : un fichier lourd chargé en entier (environ 230 ko pour le CSS minifié), beaucoup de classes dans le HTML, un style qui ressemble aux autres sites Bootstrap, et des limites (le contraste de `btn-outline-primary` a dû être corrigé à la main).

---

## 7. Bilan

- **Une notion maintenant claire** : les paliers de Bootstrap : `md` commence à 768 px, ce qui explique à la fois le repli de la navbar (`navbar-expand-md`) et les dates côte à côte (`col-md-6`), mesuré à 767/768 px.
- **Une notion encore floue** : les variables CSS de Bootstrap (`--bs-btn-color`, `--bs-primary-text-emphasis`) : je vois que la règle de `style.css` change de couleur selon le thème, mais je ne sais pas encore bien comment `var()` est résolu avec `data-bs-theme`.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-01/liste.html`, ligne 19 : `data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation"` (comment le JS de Bootstrap relie le bouton au menu).
- **Part du travail assistée par l'IA** (estimation en %) : environ 90 % : le code et le journal ont été générés par Claude Code ; ma part : les consignes, les choix (icônes lune/soleil, régénération des captures), la relecture et la validation.
- **Question à poser en début de séance 2** : faut-il garder la validation HTML (`required`, `type="email"`) si PHP revérifie les données côté serveur, et comment réafficher le formulaire avec les erreurs sans perdre la saisie ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
