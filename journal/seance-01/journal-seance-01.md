# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 21/12/2026 |
| **Durée réelle** | 59 min (16:16 → 17:15, de la mise en place au dernier commit de code) |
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
| 16:17 → 16:21 | 1 | Squelette de liste.html complété (`lang="fr"`, `charset="utf-8"`, header, nav, main, footer, lien « Voir » → detail.html) ; 3 équipements ajoutés à VP-001 : PC-001 Ordinateur portable Lenovo ThinkPad E14 (Prêté), AP-001 Appareil photo Canon EOS 250D (En panne), EN-001 Enceinte portable JBL Flip 6 (Disponible) ; index.html créée avec le même head, la même navigation et le même pied de page ; captures : aucune pour cette partie | Aucune bloquante ; le squelette imposé n'a ni `<caption>` ni `scope="col"` sur les `<th>` (relevé en relecture comme simple remarque) | Squelette conservé à l'identique, conformément à la consigne ; vnu : 0 erreur, 0 avertissement |
| 16:24 → 16:28 | 2 | formulaire.html créée sur le même squelette que liste.html (seul le `<title>` change) ; formulaire de l'énoncé placé dans `<main>` ; trous remplis : `name="emprunteur"`, `type="email"`, `type="date"`, `type="submit"` ; liste déroulante complétée avec les 4 équipements de la liste (VP-001, PC-001, AP-001, EN-001) ; captures : aucune pour cette partie | Aucune bloquante ; sans CSS, les champs s'affichent à la suite sur la même ligne (attendu avant Bootstrap) ; messages de validation du navigateur de test en anglais (langue du Chromium headless, pas de la page) | Formulaire laissé conforme à l'énoncé, mise en forme reportée à la partie 3 ; vnu : 0 erreur, 0 avertissement |
| 16:28 → 16:42 | 3 | Bootstrap 5.3.3 par CDN (CSS avant `style.css`, bundle JS avant `</body>`) sur index, liste et formulaire ; `body` en `d-flex flex-column min-vh-100` ; `navbar navbar-expand-md bg-body-tertiary border-bottom` avec marque (`h1`), bouton de repli, lien courant `active` + `aria-current="page"` + `fw-semibold` ; `main` en `container my-4` ; `footer` en `mt-auto border-top text-center text-body-secondary small` ; liste : en-tête titre + sous-titre « Matériel prêtable · 4 équipements » + bouton « Nouveau prêt » à droite, tableau dans une `card` (`table-responsive`, `table-striped table-hover align-middle`, références en `font-monospace`, pastilles `badge rounded-pill` `text-bg-success`/`text-bg-warning`/`text-bg-danger`, « Voir » en `btn-sm btn-outline-primary` avec la référence en `visually-hidden`) ; formulaire dans une `card`, 2 `fieldset` titrés (Emprunteur, Prêt), `form-label`/`form-control`/`form-select`, 3 `form-text` reliés par `aria-describedby`, dates en `row` > `col-md-6`, bouton `btn-primary` ; uniquement des classes compatibles mode sombre ; captures : aucune dans le dépôt pour cette partie (captures de contrôle hors dépôt) | Cahier « marque + 2 liens » contre squelette à 3 liens ; angles de la `card` coupés par le tableau ; texte de « Voir » (`btn-outline-primary`, `#0d6efd`) sous 4,5:1 : 4,02 sur ligne rayée en clair, 2,73 à 3,43 en sombre ; lien actif distingué seulement par la teinte ; « · » seul en fin de ligne à 360 px | 3 liens du squelette conservés, la marque mène aussi à l'accueil ; `overflow-hidden` sur la `card` ; une règle dans `style.css` (voir ci-dessous) ; `fw-semibold` sur le lien actif ; sous-titre raccourci avec espace insécable ; vnu : 0 erreur sur les 3 pages |
| 16:42 → 16:49 | 4 | Mesure du tableau de liste.html à 360 px : 388,5 px dans un conteneur `table-responsive` de 334 px, colonne Action hors champ ; colonne Référence masquée sous 576 px avec `d-none d-sm-table-cell` (`th` et 4 `td`), la référence restant dans le texte `visually-hidden` des boutons « Voir » et sur la page détail ; captures en mode clair : index-360.png, index-768.png, index-1280.png, liste-360.png, liste-768.png, liste-1280.png, formulaire-360.png, formulaire-768.png, formulaire-1280.png (journal/seance-01/captures/) | `table-responsive` évitait le débordement de la page mais cachait la colonne Action dans un défilement horizontal sans indice visuel | Colonne la moins utile sur mobile masquée sous le palier sm ; tableau 334 px dans 334 px à 360 px, 294 px dans 294 px à 320 px, Référence de retour dès 576 px ; vnu : 0 erreur |
| 16:49 → 16:58 | 5 | detail.html construite d'après la maquette, sur le même squelette que les autres pages ; lien « ← Retour à la liste » ; card avec « VP-001 · Vidéoprojecteur » et pastille « Disponible », « Salle B12 · acheté en 2023 » en `<dl>` (libellés `dt` Emplacement et Achat en `visually-hidden`), bouton « Emprunter » vers formulaire.html ; « Historique des prêts » en `list-group` avec dates en `<time datetime>` (Rakoto · 12/11 → 14/11, Rasoa · 03/11 → 05/11) ; lien « Équipements » de la navbar marqué `active` avec `aria-current="true"` ; les 4 liens « Voir » de liste.html mènent à detail.html ; captures : detail-360.png, detail-768.png, detail-1280.png | Afficher « Salle B12 · acheté en 2023 » sur une ligne comme la maquette tout en gardant un `<dl>` valide et lisible par un lecteur d'écran ; aucun lien de la navbar ne mène à la page détail | `<dl>` en `d-flex` avec 2 groupes `div > dt + dd`, `dt` masqués à l'écran, « · » et flèches en `aria-hidden` (« au » masqué à l'écran pour la lecture vocale) ; rubrique « Équipements » marquée avec `aria-current="true"` (et non "page") ; vnu : 0 erreur sur les 4 pages |
| 16:58 → 17:15 | 6 | Création de seance-01/js/theme.js (16 lignes commentées : thème initial mémorisé dans `localStorage` sinon `prefers-color-scheme`, bascule de `data-bs-theme` sur `<html>`, `try/catch` en lecture et en écriture) ; bouton de bascule ajouté dans la navbar des 4 pages et script chargé en fin de body après `bootstrap.bundle` ; bouton en icônes lune / soleil (SVG intégrés) avec nom accessible constant « Mode sombre » (`visually-hidden`) et état porté par `aria-pressed` ; captures sombres : liste-sombre-360.png, liste-sombre-1280.png, detail-sombre-360.png, detail-sombre-1280.png ; 12 captures claires régénérées (index, liste, formulaire, detail à 360, 768 et 1280 px) pour montrer le bouton de thème | Consigne modifiée en cours de partie (bouton prévu d'abord avec le texte « Mode sombre » / « Mode clair », puis demandé en icônes lune et soleil) ; texte qui change + `aria-pressed` donnait une annonce ambiguë pour un lecteur d'écran ; premières captures sombres prises pendant la transition de couleur des boutons (couleurs ternes) ; captures claires des parties 4 et 5 sans le nouveau bouton | Tracés officiels Bootstrap Icons 1.13.2 `moon-fill` et `sun-fill` (licence MIT) intégrés en SVG `fill="currentColor"`, affichés ou masqués avec `d-none` ; nom fixe + `aria-pressed` (modèle du bouton bascule) ; captures sombres refaites avec `--wait-for-timeout 1000` ; captures claires régénérées ; vnu : 0 erreur sur les 4 pages |

**Règle ajoutée dans `css/style.css` (partie 3)** : `.btn-outline-primary { --bs-btn-color: var(--bs-primary-text-emphasis); }`. Bootstrap 5.3.3 garde le texte de `btn-outline-primary` en `#0d6efd` dans les deux thèmes : contraste mesuré à 4,02:1 sur ligne rayée en clair et de 2,73 à 3,43:1 en sombre (seuil WCAG AA : 4,5:1). Aucune classe ne corrige le texte sans casser le survol (`text-primary-emphasis` est en `!important`, environ 3,1:1 au survol). La règle réutilise une variable de Bootstrap qui suit le thème : après correction, 12,09 et 13,51:1 en clair, 5,51 et 6,39:1 en sombre ; contour bleu et survol inchangés.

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
- **Prompt envoyé** : consigne de la partie 1 dans le prompt de pilotage de la séance : « compléter le squelette de liste.html, garder VP-001, ajouter 3 équipements réalistes (un Prêté, un En panne), créer index.html avec même head, même navigation et même pied de page »
- **Réponse retenue** (résumé) : liste.html et index.html tels que générés (HTML pur, sans classe ni style)
- **Réponse rejetée ou modifiée**, avec la raison : aucune modification ; les remarques facultatives de la relecture (ajouter `<caption>` et `scope="col"`, harmoniser « Enregistrer un prêt » / « Nouveau prêt ») n'ont pas été appliquées, car le squelette de l'énoncé doit rester identique
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : vnu sur liste.html et index.html (code de retour 0, aucun message) ; diff ligne à ligne avec le squelette de l'énoncé (seuls les trous et les 3 lignes ajoutées diffèrent) ; comparaison head/header/nav/footer entre les deux pages (seul le `<title>` diffère) ; capture Playwright à 360 px et mesure scrollWidth = 360 pour clientWidth = 360 (pas de défilement horizontal)
- **Apprentissage** (une phrase, avec vos mots) : Les balises `header`, `nav`, `main` et `footer` donnent une structure claire à la page, et vnu permet de vérifier qu'elle est valide sans passer par le site du W3C.

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1 (guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : consigne de la partie 2 dans le prompt de pilotage de la séance : « formulaire.html : même squelette, formulaire de l'énoncé dans main, attributs complétés, liste déroulante avec les 4 équipements »
- **Réponse retenue** : formulaire.html telle que générée (HTML pur)
- **Réponse rejetée ou modifiée** : aucune ; la relecture n'a relevé aucun écart
- **Vérification effectuée** : relecture automatisée : vnu (code de retour 0, aucun message) ; diff du formulaire avec l'énoncé (5 différences, toutes des trous remplis ou les options ajoutées) ; diff `<head>`/`<header>`/`<nav>`/`<footer>` avec liste.html (seul le `<title>` diffère) ; script Playwright : formulaire vide → `checkValidity()` = false, 4 champs en `valueMissing` (emprunteur, email, date_sortie, date_retour) ; e-mail « rakoto » → `typeMismatch`, « rakoto@exemple.mg » → valide ; clic sur chacun des 6 labels → focus sur le champ associé (6/6) ; 4 options identiques aux références et désignations de liste.html ; scrollWidth = clientWidth = 360 à 360 px
- **Apprentissage** : Relier chaque `label` à son champ avec `for`/`id` rend le texte cliquable, et la validation native (`required`, `type="email"`) bloque l'envoi avant même d'écrire du PHP.

### Échange n° 3

- **Partie / niveau** : Partie 3 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : consigne de la partie 3 dans le prompt de pilotage de la séance : cahier des charges de l'énoncé + design soigné en Bootstrap uniquement, compatible mode sombre (classes adaptatives), mise en page `body` flex / `main` `container` / `footer`, navbar, en-tête de page avec compteur et bouton, tableau et formulaire dans des cards
- **Réponse retenue** (résumé) : habillage des 3 pages tel que généré, puis corrigé après relecture
- **Réponse rejetée ou modifiée**, avec la raison : 3 corrections après relecture : texte des boutons `btn-outline-primary` sous 4,5:1 → règle CSS justifiée ci-dessus ; lien actif renforcé (`fw-semibold`) car distingué seulement par la teinte (2,91:1 entre actif et inactif en clair) ; sous-titre raccourci (« · » isolé à 360 px). Avant relecture, `overflow-hidden` ajouté à la `card` (angles coupés à 1280 px).
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : vnu sur les 3 pages (0 message) ; recherche des classes interdites pour le mode sombre (0) ; navbar testée avec Playwright à 360, 767, 768 et 1280 px (repli et ouverture du menu, `aria-expanded`) ; captures de contrôle en clair et en sombre forcé (`data-bs-theme="dark"`) à 360 et 1280 px ; contrastes calculés (liens, textes secondaires, pastilles, boutons) ; débordement de page à 360 et 320 px (aucun) ; contrôle du contraste de « Voir » après correction (12,09 / 13,51 en clair, 5,51 / 6,39 en sombre)
- **Apprentissage** (une phrase, avec vos mots) : Un contraste se mesure sur le vrai fond (ligne rayée, mode sombre) : Bootstrap ne garantit pas 4,5:1 partout, et une variable CSS de Bootstrap peut corriger ça sans casser le thème.

### Échange n° 4

- **Partie / niveau** : Partie 4 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : consigne de la partie 4 dans le prompt de pilotage de la séance : « débordement mobile corrigé ; captures index, liste, formulaire à 360, 768 et 1280 px (mode clair) »
- **Réponse retenue** (résumé) : masquage de la colonne Référence sous 576 px (`d-none d-sm-table-cell`) ; captures générées avec `npx playwright screenshot --lang fr-FR --viewport-size=L,800`
- **Réponse rejetée ou modifiée**, avec la raison : aucune ; la relecture n'a relevé aucun écart
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : diff limité aux 5 lignes de la colonne Référence ; vnu sur les 3 pages (0 message) ; mesures Playwright à 320, 360, 575, 576, 768 et 1280 px (largeur du tableau = largeur du conteneur, boutons « Voir » 4/4 visibles, page sans débordement) ; balayage de 300 à 1400 px (seul défilement interne restant entre 300 et 319 px, page jamais en débordement) ; seuil de repli de la navbar mesuré entre 767 px (bouton affiché) et 768 px (bouton masqué) ; noms accessibles « Voir VP-001 »… inchangés ; liste en sombre forcé à 360 px (aucun contraste sous 4,5:1) ; 9 captures relues à l'œil
- **Apprentissage** (une phrase, avec vos mots) : `table-responsive` évite que la page déborde mais peut cacher des colonnes ; masquer une colonne secondaire avec `d-none d-sm-table-cell` est plus lisible sur mobile.

### Échange n° 5

- **Partie / niveau** : Partie 5 / niveau 2 (semi-guidé)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : consigne de la partie 5 dans le prompt de pilotage de la séance : « detail.html d'après la maquette : lien retour, card (référence · désignation + pastille, Salle B12 · acheté en 2023 en dl, bouton Emprunter vers formulaire.html), historique en list-group avec time datetime ; liens Voir vers detail.html ; captures à 360, 768 et 1280 px »
- **Réponse retenue** (résumé) : detail.html telle que générée
- **Réponse rejetée ou modifiée**, avec la raison : aucune correction ; 3 remarques facultatives de la relecture non appliquées : « · » absent du `<title>` (titre libre), coupure du titre avec un texte agrandi à 200 % (au-delà du cahier des charges), et les 4 liens « Voir » qui ouvrent tous la fiche VP-001 (page statique unique demandée par l'énoncé)
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : vnu sur les 4 pages (0 message) ; conformité à la maquette élément par élément ; diff du squelette avec liste.html (seuls le `<title>` et `aria-current` diffèrent) ; liens testés par clic (Voir → detail.html, Emprunter → formulaire.html, Retour → liste.html) ; arbre d'accessibilité (titres h1/h2/h3, termes du `<dl>` lus, « Rakoto · 12/11 au 14/11 ») ; rendu à 320, 360, 768 et 1280 px en clair et en sombre forcé, sans débordement ; contrastes tous ≥ 4,5:1 en clair et en sombre ; 3 captures relues
- **Apprentissage** (une phrase, avec vos mots) : Une liste `dl` peut s'afficher sur une ligne avec `d-flex` tout en restant lisible par un lecteur d'écran, grâce à `visually-hidden` et `aria-hidden`.

### Échange n° 6

- **Partie / niveau** : Partie 6 / niveau 3 (défi A)
- **Essai seul avant le prompt** (durée, résultat) : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : consigne de la partie 6 dans le prompt de pilotage de la séance : « js/theme.js d'une quinzaine de lignes, commenté : thème initial selon prefers-color-scheme, bascule de data-bs-theme sur html, mémorisation localStorage avec try/catch ; bouton dans la navbar des 4 pages (texte Mode sombre / Mode clair, aria-pressed) ; script en fin de body ; contraste vérifié en sombre ; captures liste et detail en sombre à 360 et 1280 px », puis message en cours de partie : « Le mode sombre et clair pas en texte et logo lune et soleil », et demande de régénérer les captures claires dans ce commit
- **Réponse retenue** (résumé) : theme.js de 16 lignes et bouton à icônes lune / soleil (SVG Bootstrap Icons), nom accessible fixe « Mode sombre » et état par `aria-pressed`
- **Réponse rejetée ou modifiée**, avec la raison : première version à texte « Mode sombre » / « Mode clair » remplacée par les icônes à ma demande ; premières captures sombres rejetées (prises pendant la transition CSS de 0,15 s des boutons) et refaites
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : relecture automatisée : vnu sur les 4 pages (0 message) ; diff limité au bouton et à la ligne `<script>` sur chaque page, bouton identique sur les 4 pages ; 101 contrôles Playwright sans échec (thème initial clair et sombre, icône visible, `aria-pressed`, nom accessible « Mode sombre », clic, navigation entre pages, rechargement, clavier Tab + Entrée/Espace, valeurs invalides et stockage bloqué, 0 erreur console) ; contraste de 85 textes par thème sur les 4 pages, aucun sous 4,5:1 ; icône du bouton 12,81:1 en clair et 5,51:1 en sombre ; aucun débordement sur 32 mesures (4 pages × 320, 360, 768, 1280 px × 2 thèmes) ; 3 écarts mineurs relevés : 2 commentaires de `theme.js` corrigés (dépendance au bouton signalée en ligne 1, cas réels de stockage refusé en ligne 9), et bordure du bouton à 2,95:1 en sombre laissée telle quelle, car c'est l'icône (5,51:1) qui identifie le bouton et le contour bleu reprend le choix de la partie 3 ; remarque : à partir de 768 px, le bouton est affiché à droite (`order-md-last`) mais reste juste après la marque dans l'ordre de tabulation
- **Apprentissage** (une phrase, avec vos mots) : Pour un bouton bascule, le nom reste fixe et c'est `aria-pressed` qui dit s'il est activé ; mettre `data-bs-theme` sur `<html>` suffit à passer tout Bootstrap en sombre.

### Échange n° 7

- **Partie / niveau** : Rédaction du journal (questions du TP, apprentissages, sections 6 et 7) / hors niveau
- **Essai seul avant le prompt** (durée, résultat) : Aucun, brouillons rédigés directement par Claude Code
- **Prompt envoyé** : « Me proposer dans le chat (pas dans le fichier) des brouillons courts, sur un ton d'étudiant, pour les 3 questions du TP, l'apprentissage de chaque échange, la section 6 (6 réponses) et la section 7 (notion claire, notion floue, 3 lignes candidates que je ne saurais pas expliquer, part d'IA, question pour la séance 2) »
- **Réponse retenue** (résumé) : 3 réponses aux questions du TP, 6 apprentissages, 6 réponses de la section 6 et le bilan de la section 7, insérés tels que proposés
- **Réponse rejetée ou modifiée**, avec la raison : section 7 : sur les 3 lignes candidates « que je ne saurais pas expliquer », une seule conservée (seance-01/liste.html, ligne 19), les deux autres retirées à ma demande
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : brouillons relus dans le chat avant validation ; réponses recoupées avec les mesures de la séance (seuil de repli mesuré entre 767 et 768 px, dates côte à côte dès 768 px, `bootstrap.min.css` 5.3.3 de 232 800 octets) ; recherche dans le journal confirmant que la ligne retenue (`data-bs-toggle`, `data-bs-target`) n'y est expliquée nulle part
- **Apprentissage** (une phrase, avec vos mots) :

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
- **Démarche suivie** : pages rendues compatibles dès la partie 3 (classes adaptatives `bg-body-tertiary`, `text-body-secondary`, `border`, aucune couleur fixe) ; ajout de `seance-01/js/theme.js`, fichier hors de la structure de l'énoncé (dossier `js/` créé pour ce défi) ; thème initial = choix mémorisé, sinon `prefers-color-scheme` ; bascule de `data-bs-theme` sur `<html>` ; bouton de la navbar en icônes lune / soleil, nom accessible fixe et `aria-pressed` ; contrastes mesurés en sombre sur les 4 pages
- **Résultat** (captures dans `journal/seance-01/captures/`) : liste-sombre-360.png, liste-sombre-1280.png, detail-sombre-360.png, detail-sombre-1280.png
- **Limites constatées** : script en fin de body : la page peut s'afficher brièvement en clair avant de passer en sombre, et la couleur des boutons s'anime au chargement ; bordure du bouton de thème à 2,96:1 en sombre (l'icône est à 5,51:1) ; sans JavaScript le bouton ne fait rien ; en `file://`, la mémorisation dépend du navigateur (elle fonctionne dans Chromium, le thème revient sinon à la préférence système grâce aux `try/catch`) ; une fois un choix enregistré, un changement de préférence du système n'est plus suivi

Pour le défi C (Tailwind), complétez la comparaison :

> Non concerné : défi A (mode sombre) réalisé.

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

> Note : réponses rédigées avec l'aide d'une IA, relues et vérifiées par moi (voir Échange n° 7).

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

- **Une notion maintenant claire** : les paliers de Bootstrap : `md` commence à 768 px, ce qui explique à la fois le repli de la navbar (`navbar-expand-md`) et les dates côte à côte (`col-md-6`) ; on l'a mesuré à 767/768 px.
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
- [ ] Tag `seance-01` créé et poussé
