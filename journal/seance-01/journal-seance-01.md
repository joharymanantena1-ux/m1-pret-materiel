# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | 2404 |
| **Nom et prénom** | ANDRIANJAFINORO Johary Manantena |
| **Date** | 21/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/joharymanantena1-ux/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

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
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :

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
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** : Partie 2 / niveau 1 (guidé)
- **Essai seul avant le prompt** : Aucun, code généré directement par Claude Code
- **Prompt envoyé** : consigne de la partie 2 dans le prompt de pilotage de la séance : « formulaire.html : même squelette, formulaire de l'énoncé dans main, attributs complétés, liste déroulante avec les 4 équipements »
- **Réponse retenue** : formulaire.html telle que générée (HTML pur)
- **Réponse rejetée ou modifiée** : aucune ; la relecture n'a relevé aucun écart
- **Vérification effectuée** : relecture automatisée : vnu (code de retour 0, aucun message) ; diff du formulaire avec l'énoncé (5 différences, toutes des trous remplis ou les options ajoutées) ; diff `<head>`/`<header>`/`<nav>`/`<footer>` avec liste.html (seul le `<title>` diffère) ; script Playwright : formulaire vide → `checkValidity()` = false, 4 champs en `valueMissing` (emprunteur, email, date_sortie, date_retour) ; e-mail « rakoto » → `typeMismatch`, « rakoto@exemple.mg » → valide ; clic sur chacun des 6 labels → focus sur le champ associé (6/6) ; 4 options identiques aux références et désignations de liste.html ; scrollWidth = clientWidth = 360 à 360 px
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Phase 0 : « gh repo create » aurait échoué, le dépôt joharymanantena1-ux/m1-pret-materiel existait déjà sur GitHub (vide : aucune branche, aucun commit) | Dépôt créé avant de recommencer la séance | Dépôt conservé (ni supprimé ni recréé), branché comme remote avec « git remote add origin » puis « git push -u origin main » | Vérifier l'existence du dépôt avec « gh repo view » avant de le créer |
| Partie 1 (relecture) : le premier script Playwright de mesure du débordement échoue | La version de Playwright trouvée en cache n'avait pas de navigateur installé | Script relancé avec Playwright 1.66.1, dont Chromium est installé | Utiliser la même version de Playwright que celle de « npx playwright install chromium » |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
