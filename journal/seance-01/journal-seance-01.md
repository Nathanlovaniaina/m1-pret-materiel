# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003241|
| **Nom et prénom** | ANDRIAMAROZAKA Lovaniaina Nathanael|
| **Date** |22/12/2026 |
| **Durée réelle** | 1 h 29 |
| **Dépôt public** | https://github.com/Nathanlovaniaina/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | implementation de la reconfiguration des class bootstrap  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | x | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | x |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | x |
| Grille Bootstrap | ☐ | ☐ | x | ☐ |
| Tests responsive | ☐ | ☐ | x | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|15:28 | 1 | Completion des squelettes des pages liste.html et formulaire.html| | |
|15:40 | 2 | Integration de Boostrap dans les pages html | | |
|15:44| 3 | Mise en page de liste.html| | |
|15:56 | 4 | Mise en page de formulaire.html| | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :meta viewport permet l'adaptation de l'affichage sur ecran mobile (ex. : evite que les textes soient illisibles sur mobile),utiliser thead et tbody permet de faciliter au navigateur l'affichage et la lecture du tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :l'id est l'identification unique dans la page mais name est le nom de la valeur saisie dans le formulaire, c;est le name qui est utiliser sur PHP

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :la navigation se replie en menu burger en dessous de 992px, la classe qui commande ca est navbar-expand

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Le style des templates ne s'applique pas| Oubli des class | Ajoute des class dans la documentation | Bien lire la documentation avant de coder |
|This document has heading elements but none of them has a computed heading level of 1.|Aucun h1 n'est present alors que h2 est utiliser|remplacer le h2 par h1 ou ajouter un h1 avant|Definir le squelette du html et verifier|

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : ajout de css/style.css apres Bootstrap dans <head>, puis surcharge des variables globales (:root) et des boutons (.btn-primary, .btn-outline-primary) pour appliquer les couleurs ITU (#222E76 et #76B729).
- **Résultat** (captures dans `journal/seance-01/captures/`) : avant= Capture d'écran 2026-12-21 164356.png , apres= config-couleur.png
- **Limites constatées** : Il faut aussi redefinir les classes .btn-* et leurs autre etats (ex:hover).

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

> header , nav , main , footer

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> permet de donner le focus au champ en cliquant sur son texte.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> .container a une largeur maximale centrer qui change selon l'ecran mais .container-fluid occupe toujours 100 % de la largeur.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> permet de reconfigurer facilement et rapidement une class

**6. Intérêt et coût d'un framework CSS**

> ameliore la vitesse de develeppement 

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
| Structure d'une page HTML | ☐ | ☐ | x | ☐ |
| Formulaire HTML | ☐ | ☐ | x | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | x | ☐ |
| Grille Bootstrap | ☐ | x | ☐ | ☐ |
| Tests responsive | ☐ | x | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
