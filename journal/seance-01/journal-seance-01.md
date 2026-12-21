# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |ETU001931 |
| **Nom et prénom** | ANDRIAMIHAVANA Tafita Joda Antonio|
| **Date** |21/12/2026 |
| **Durée réelle** | |4h
| **Dépôt public** | |https://github.com/Antonio001931/m1-pret-materiel.git
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |22h30

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18:00| 1 | `liste.html`complété,3 équipements saisis,| | |
| 18:15| 2 |`formulaire.html`complété,validation tésté,| | |
| 18:30| 3 |`liste.html`et`formulaire.html`: Barre responsive avec marque, 2 liens, bouton de repli sur mobile, lien de la page courante visible, Contenu centré dans un conteneur, marges verticales cohérentes,Lignes rayées, survol, état affiché en pastille de couleur (vert, orange, rouge),Bouton « Voir » petit, contour bleu,Champs pleine largeur avec le style Bootstrap, les deux dates côte à côte dès la largeur,Bouton plein « Enregistrer le prêt,Texte discret, centré, séparé du contenu|Les deux dates ne s'affichaient pas côte à côte |Utilisation de Breakpoints col-md-6 de Bootstrap apres le avoir l explication de difference entre col-md-6 et col-6 et apres la documentation |
| 19:30| 4 | `liste.html`et`formulaire.html`:Capture de chaque page à **360 px**, **768 px** et **1280 px**, Correction du débordement éventuel du tableau sur mobile| correction du debordement|utilistion de responsive apres le documentation du bootstrap|
| 20:00| 5 | Construction `detail.html`,modification des bouton et lien| | |
| 20:30| 6 | Redéfinition la couleur primaire de Bootstrap dans `style.css`|La couleur bleue par défaut de Bootstrap ne changeait pas. | Modifier les variables CSS des boutons dans style.css pour appliquer les couleurs de l’ITU.|

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :`meta viewport` indique au navigateur mobile d'utiliser la largeur réelle de l'écran. Sans cette balise, le téléphone affiche la page comme sur un ordinateur, puis la réduit : tout devient minuscule. 
>On separe `thead` et `tbody` pour mieux organiser le code et faciliter sa maintenance


**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id`:identifie un élément de manière unique dans une page. 
>`name`:identifie une donnée envoyée par un formulaire au serveur.
>`name` sert à PHP pour récupérer les données d'un formulaire avec $_POST ou $_GET.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :La navigation se replie en dessous de 992 px.
>La classe navbar-expand-lg commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** partie 3, niveau 2 :
- **Essai seul avant le prompt** (durée, résultat) :15mn;J'avais mis `col-6` sur mes deux dates : elles restaient côte à côte même sur mobile
- **Prompt envoyé** :Quel est la difference entre col-6 et col-md-6 en bootstrap 5 et donne une exemple .
- **Réponse retenue** (résumé) :`col-6` prend 50 % de la largeur à toutes les tailles. `col-md-6` prend 100 % sous 768 px et 50 % au-dessus.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :page *Grid system* de la documentation, puis test à 360 px et 1280 px dans les outils de développement.
- **Apprentissage** (une phrase, avec vos mots) :Le prefixe md signifie Medium (écran moyen) dans Bootstrap.

### Échange n° 2

- **Partie / niveau**  partie 6, niveau 3:
- **Essai seul avant le prompt** :10mn;J'ai essayé de modifier la couleur primaire de Bootstrap dans style.css, mais les boutons gardaient leur couleur bleue par défaut.
- **Prompt envoyé** :Comment redéfinir les couleurs primaires et secondaires de Bootstrap 5.3 dans css et donne moi une courte exemple 
- **Réponse retenue** :Utiliser les variables CSS de Bootstrap pour personnaliser les couleurs.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :Tester les couleurs des boutons dans le navigateur.
- **Apprentissage** :Les variables CSS permettent de personnaliser les couleurs de Bootstrap

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :B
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

> header:En tête de la page
>nav:Contient les lien de navigation
>main:Contient le contenu principal de la page
>footer:Contient le pied de la page
**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> pour faciliter la saisie

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> à 500 px ,`col-md-6` occupe 100% de largeur de taille de l' ecran.
> à 900 px,`col-md-6` occupe 50% de largeur de taille de l'ecran.

**4. Différence entre `container` et `container-fluid`**

> `container`:largeur limité et centré
>`container-fluid`:pleine largeur

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> `style.css` est prioritaire car il charge apres le bootstrap

**6. Intérêt et coût d'un framework CSS**

> Intérêt:gagner du temps;Avoir un design coherant
>coût:moins de liberté dans la personalisation

---

## 7. Bilan

- **Une notion maintenant claire** : la logique des breakpoints de la grille
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en 40%) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur:erreur 503 sur https://validator.w3.org/
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
