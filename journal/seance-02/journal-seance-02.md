# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU001931|
| **Nom et prénom** |ANDRIAMIHAVANA Tafita Joda Antonio|
| **Date** |22/12/2026|
| **Durée réelle** |4h15 |
| **Dépôt public** |https://github.com/Antonio001931/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** |windows10-64bit|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|20:OO | 1 |complete le trous;Exécuter `php init.php`| Difficulté à comprendre et compléter les scripts PDO| Consulter la documentation officielle de PDO|
|20:10| 2 |complete le trous et remplace le tableau statique par un tableau alimenté par la base |Difficulté à écrire le script PDO|Consulter la documentation officielle de PDO |
| 20:30| 3 |Afficher et traiter le formulaire, proposer les équipements disponibles, valider les données saisies,message d'alerte en cas d'erreur enregistrer le prêt et modifier l'état de l'équipement. | Difficulté à écrire le script PDO pour gérer une transaction|Consulter la documentation PDO|
|21:30| 4 |Recevoir l'identifiant de l'équipement, afficher ses informations et l'historique de ses prêts, gérer les identifiants invalides et afficher le bouton « Emprunter » si l'équipement est disponible. | | |
|22:30| 5 |	Créer inc/header.php et inc/footer.php, gérer le titre et le lien actif de la navigation, puis les utiliser dans toutes les pages. | | |
|23:00| 6 |Ajouter un champ de recherche, construire une requête SQL par concaténation, rechercher ' OR '1'='1, corriger avec une requête préparée, retirer puis remettre l'échappement dans detail.php et tester le script XSS. |Difficulté à comprendre l'injection SQL et la faille XSS. |Consulter la documentation PHP et tester les corrections avec prepare() et htmlspecialchars().|
|23:45| 7 |afficher le nombre d'équipements par état à l'aide d'une seule requête de regroupement sur index.php | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :La première exécution de php init.php crée les tables et insère les données initiales. La deuxième exécution vérifie si les éléments existent déjà et peut éviter les doublons, selon le code du script.
> PDO::ERRMODE_EXCEPTION indique à PDO de déclencher une exception lorsqu'il y a une erreur SQL
> Le fichier .sqlite n'est pas versionné parce qu'il contient les données de la base, qui changent régulièrement.
**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : il n y a pas de différence entre `<?= ... ?>` et `<?php echo ... ?>`
> `(int)` devant `$eq: pour assurer que l'identifiant est un entier.
**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :Avec la redirection, F5 ne répète pas l'enregistrement. Sans redirection, le prêt risque d'être enregistré deux fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :40lignes
> include continue même si le fichier est introuvable, tandis que require arrête le programme.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :Non, il faut aussi valider les données et sécuriser leur affichage
> Non. La requête préparée protège les requêtes SQL tandis que l'échappement HTML protège l'affichage des données.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide |message d'erreur s'affiche|oui |
| E-mail invalide | message d'erreur s'affiche|oui |
| Retour antérieur à la sortie |message d'erreur s'affiche | oui|
| Prêt valide : prêt enregistré, état de l'équipement modifié |Le prêt est enregistré et l'état passe à « Prêté ». | oui|
| Actualisation (F5) après enregistrement |Le prêt n'est pas enregistré une deuxième fois. | oui|
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement |Le serveur refuse le prêt |Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :$equipements = $pdo->query("
    SELECT *
    FROM equipements
    WHERE designation LIKE '%" . $q . "%'
    ORDER BY reference
")->fetchAll();
- **Recherche normale** (valeur saisie et résultat) :Saisie : Caméra → Résultat : l'équipement CA-007 - Caméra
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :SELECT *
FROM equipements
WHERE designation LIKE '%' OR '1'='1%'
ORDER BY reference; ,Tous les équipements sont affichés,La saisie modifie la requête SQL et peut afficher des résultats non souhaités.
- **Correction appliquée** (copiez la ligne de code) :$stmt = $pdo->prepare("
    SELECT *
    FROM equipements
    WHERE designation LIKE ?
    ORDER BY reference
");
$stmt->execute(['%' . $q . '%']);
$equipements = $stmt->fetchAll();
- **Résultat après correction** :La saisie malveillante est considérée comme un simple texte

### Expérience B : faille XSS

- **Ligne de code sans échappement** :<?= $pret['emprunteur'] ?>
- **Valeur enregistrée** :<script>alert('XSS')</script>
- **Comportement observé dans la page** :Une fenêtre d'alerte JavaScript s'affiche dans le navigateur.
- **Explication** :Le navigateur exécute le script parce que la donnée n'est pas protégée avec htmlspecialchars().
- **Correction appliquée et résultat** :Utilisation de e($pret['emprunteur']),Le script s'affiche comme du texte et ne s'exécute plus.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :Partie 6 ,Niveau 2
- **Essai seul avant le prompt** (durée, résultat) :10mn ,difficulté à comprendre l'injection SQL
- **Prompt envoyé** :Pourquoi utiliser une requête préparée plutôt qu'une concaténation ?
- **Réponse retenue** (résumé) :Une requête préparée protège la base de données contre les injections SQL, contrairement à la concaténation.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :Test avec la saisie ' OR '1'='1 avant et après la correction.
- **Apprentissage** (une phrase, avec vos mots) :J'ai appris que les requêtes préparées empêchent les saisies utilisateur de modifier la requête SQL.

### Échange n° 2

- **Partie / niveau** :Partie 6 ,Niveau 2
- **Essai seul avant le prompt** :10 minutes, je ne comprenais pas pourquoi le script JavaScript s'exécutait.
- **Prompt envoyé** :Pourquoi le navigateur exécute-t-il le script <script>alert('XSS')</script> ?
- **Réponse retenue** :Parce que le script est affiché sans protection. Le navigateur l'interprète comme du code JavaScript et l'exécute.Utiliser htmlspecialchars() pour protéger l'affichage des données.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :Test dans le navigateur après la correction.
- **Apprentissage** :J'ai appris à protéger les données affichées contre les attaques XSS.

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|Warning: Undefined variable $pdo in D:\M1\m1-pret-materiel\seance-02\detail.php on line 4
Fatal error: Uncaught Error: Call to a member function prepare() on null in D:\M1\m1-pret-materiel\seance-02\detail.php:4 Stack trace: #0 {main} thrown in D:\M1\m1-pret-materiel\seance-02\detail.php on line 4|La connexion PDO n'était pas initialisée|Ajouter $pdo = connecter();|Toujours vérifier la connexion avant d'utiliser PDO.|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :D
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

>  GET : transmet les données dans l'URL. Exemple : rechercher un équipement avec liste.php?q=caméra.
> POST : transmet les données dans le formulaire. Exemple : enregistrer un prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> pour protèger contre les injections SQL et sécurise les données saisies par l'utilisateur

**3. Rôle de `htmlspecialchars`, et faille évitée**

> protège l'affichage des données HTML et évite les attaques XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour éviter qu'un nouvel enregistrement soit effectué lors de l'actualisation.

**5. Différence entre `include` et `require`**

> include affiche un avertissement et continue, tandis que require arrête le programme si le fichier est introuvable.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le code est répété dans plusieurs pages.
>Les modifications sont plus difficiles à gérer et à maintenir.
---

## 9. Bilan

- **Une notion maintenant claire** :Les requêtes préparées permettent de protéger la base de données contre les injections SQL.
- **Une notion encore floue** :injection sql
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :40%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.Répétition de la connexion à la base de données.
  2.Répétition des requêtes SQL.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [X] `php init.php` recrée la base sans erreur
- [X] Numéro ETU renseigné en tête de journal
- [X] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [X] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [X] Tag `seance-02` créé et poussé
