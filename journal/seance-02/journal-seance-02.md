# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003241|
| **Nom et prénom** | ANDRIAMAROZAKA Lovaniaina Nathanael|
| **Date** | 22-12-2026|
| **Durée réelle** | |
| **Dépôt public** | https://github.com/Nathanlovaniaina/m1-pret-materiel.git|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** |implementation du formulaire et remplissage doc|
| **Système et version de PHP** |Windows 11 - PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | x |
| Connexion et requêtes avec PDO | ☐ | x | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | ☐ | x | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 16:56| 1 | Completion de schema.sql, inc/db.php et init.php, test de init.php| | |
| 17:10| 2 | Remplacement du tableau statique de liste.php en utilisant PDO| | |
| 17:31| 3 | Implémentation de formulaire.php| | |
| 18:50| 4 | Implementation page detail.php| | |
| 19:04 | 5 | Implementation de header.php et footer.php| | |
| 19:19| 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : La premiere fois il creer les tables et insert les donnees mais la deuxieme fois init.php efface d'abord les tableaux existant, PDO::ERRMODE_EXCEPTION fait lever une exception SQL si il y a une erreur, .sqlite n'est pas versionner car c'est une base local et elle peut creer des conflits sur github et peut aussi avoir une risque de fuite de donnee.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : il n'y a pas de difference c'est un raccourci de synthaxe.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : en actualisant la page refait l'insertion des donnees, la redirection permet d'eviter ca

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Il y avait environ 38 lignes identiques par page, include met juste un avertissement si le fichier includer n'existe pas mais require retourne une erreur dans le meme cas. Partager des variables avec include/require est fragile car les autres fichier peuvent les écraser.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : Non elle ne suffit pas, L'échappement HTML et la requête préparée ne sont interchangeables car l'autre gerer la partie base de donnee et l'autre la partie navigateur.


---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | tout les erreur s'affiche dans une alerte rouge | Oui |
| E-mail invalide | le navigateur bloque l'envoi avec le champ email | Oui |
| Retour antérieur à la sortie | message d'erreur qui dit que la date de retour ne peut pas etre avant la sortie | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | le pret est ajouter dans la base et l'equipement passe a Prêté puis ca redirige vers liste.php | Oui |
| Actualisation (F5) après enregistrement | ca recharge liste.php sans refaire l'insertion | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | message d'erreur equipement introuvable ou indisponible | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$pdo->query("SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%'")`
- **Recherche normale** (valeur saisie et résultat) : `Vidéo` affiche uniquement `VP-001 · Vidéoprojecteur`.
- **Recherche `' OR '1'='1`** : requête obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%'`, résultat affiché : tout les equipements s'affichent car `'1'='1'` est toujours vrai.
- **Correction avec requête préparée et résultat** : avec `prepare('SELECT * FROM equipements WHERE designation LIKE ?')`, la recherche `' OR '1'='1` ne retourne aucun resultat car la chaine est traitee comme un texte normal.

### Expérience B : faille XSS

- **Comportement observé sans échappement** : quand on ouvre `detail.php`, une boite d'alerte JavaScript `XSS` s'affiche dans le navigateur.
- **Explication** : comme `htmlspecialchars` n'est pas utiliser, le navigateur interprete `<script>alert('XSS')</script>` comme du vrai code JavaScript au lieu de l'afficher comme du texte.
- **Résultat après remise de l'échappement** : le texte `<script>alert('XSS')</script>` s'affiche normalement dans le tableau sans executer de script.
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / niveau 2
- **Essai seul avant le prompt** (durée, résultat) : scripte remplit
- **Prompt envoyé** :donne moi un resumer complet de comment se connecter a une base de donnee via PDO jusqu'a inserer et recuperer des donnes sachant que je maitrise spring boot. Donne moi a quoi sert chaque parametre pour chaque fonction et configuration.
- **Réponse retenue** (résumé) : tableau de comparaison avec Spring Boot et les transactions
- **Réponse rejetée ou modifiée**, avec la raison : exemple utilisait PostgreSQL, le TP utilise sqlite
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :à faire avec php init.php, data/pret.sqlite, git status et la lecture de la page liste.php dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) :PDO envoie des requêtes préparées pour lire et écrire en base

### Échange n° 2

- **Partie / niveau** :Partie 3 (formulaire POST et redirection), niveau 2 (semi-guidé)
- **Essai seul avant le prompt** : utilisation du pdo pour faire l'insertion et l'update
- **Prompt envoyé** : donne moi un exemple de code pour une formulaire post avec php
- **Réponse retenue** :le principe Post / Redirect / Get avec $_SERVER['REQUEST_METHOD'] === 'POST', $_POST['']
- **Réponse rejetée ou modifiée** : l'exemple ajoutait un jeton
- **Vérification effectuée** : à faire dans le navigateur
- **Apprentissage** : la récupération des données envoyées en POST et GET

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `PHP Parse error: Unclosed '{' on line 21 in formulaire.php` | j'avais oublier de fermer l'accolade du if ($_SERVER['REQUEST_METHOD'] === 'POST') | rajouter l'accolade fermante `}` avant `?>` | bien verifier les accolade quand on modifie un bloc  |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET met les donnees dans l'URL  POST envoie les donnees dans le corps de la requete .

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> eviter les injections SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> Pour eviter que l'utilisateur renvoie le formulaire et refasse l'insertion en base si il appuie sur F5 (actualiser).

**5. Différence entre `include` et `require`**

> Si le fichier n'est pas trouve, `include` affiche juste un warning et continue le script, alors que `require` retourn  une erreur .

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Il y a beaucoup de code duplique entre les pages (le header, le footer, la connexion) et le PHP est melange avec le HTML dans le meme fichier.

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | x |
| Connexion et requêtes avec PDO | ☐ | x | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | x | ☐ | ☐ |
| Échappement et failles XSS | x | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
