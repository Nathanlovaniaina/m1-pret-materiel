# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003241|
| **Nom et prénom** | ANDRIAMAROZAKA Lovaniaina Nathanael|
| **Date** | 28-12-2026|
| **Durée réelle** | 2 heure et 19 minutes|
| **Dépôt public** |https://github.com/Nathanlovaniaina/m1-pret-materiel.git  |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | Réponse JSON|
| **Système et version de PHP** |Windows 11 - PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | x | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | x |
| Écrire un test automatisé simple | ☐ | x | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | x | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
Il n'y a pas.
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:58| 1 | Création des classes Database et Equipement. Ajout des méthodes de gestion des équipements.| | |
| 16:15| 2 | Création du fichier autoload.php et modification de public/index.php.|Difficulté à comprendre le chargement automatique.|Utilisation de spl_autoload_register().|
| 16:31| 3 | Création des classes Request, Controller et Router. Organisation des contrôleurs et des vues.|Comment passer les paramètres capturés par le routeur aux méthodes des contrôleurs et gérer les erreurs 404/405.|Instancier le contrôleur avec `$requete`, utiliser `...array_map('intval', $trouve)` et rendre `erreur()` publique.|
| 17:13| 4 | Création du fichier tests/modeles.php et test des méthodes des modèles.| | |
| 17:31| 5 | Ajout de la règle des 14 jours et vérification des dépendances avec grep.| | |
| 17:38| 6 | Ajouter une méthode json() au contrôleur de base et une route /api/equipements qui renvoie la liste en JSON avec le bon en-tête| | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` veut dire qu'on peut appeler la methode directement sur la classe  sans creer une instance. On garde la connexion dans une propriete statique pour ne pas ouvrir une nouvelle connexion PDO a chaque requete. `self::` sert a acceder aux membres statiques de la classe, alors que `$this->` sert pour l'objet courant (une instance).

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction de l'autoload automatiquement des qu'on utilise une classe qui n'a pas encore ete chargee. Si le nom du fichier ne correspond pas au nom de la classe, la fonction ne trouve pas le fichier et PHP renvoie une erreur fatale (`Class ... not found`).

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : `erreur()` est publique parce que le routeur doit pouvoir l'appeler depuis l'exterieur pour afficher les erreurs 404 et 405. Regrouper la validation dans le modele permet de reutiliser les regles de validation.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : Le routeur , les controleurs  et les vues ne peuvent pas etre testes ainsi car ils dependent des requetes HTTP, des redirections et du rendu HTML dans le navigateur.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : Un seul fichier a du etre modifie : `app/Models/Pret.php` (dans la methode `Pret::valider()`). Dans l'application de la seance 2, il aurait fallu modifier directement `formulaire.php` au milieu du code HTML/SQL, et si un autre formulaire existait, dupliquer la regle.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 10 écrites, 10 réussies (`[OK]`, code de sortie 0) | Oui |
| `grep -rn "Database" app/Controllers app/Views` | aucune correspondance (0 ligne) | Oui |
| `grep -rnE "echo|<html|<div" app/Models` | aucune correspondance (0 ligne) | Oui |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | aucune correspondance (0 ligne) | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | toutes les routes et codes HTTP conservés | Oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :
- **Même modification dans la séance 2 : fichiers concernés** :
- **Conclusion sur la séparation des responsabilités** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 (autoload et namespaces), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 5 min, je voyais `spl_autoload_register` dans `app/autoload.php` mais je ne comprenais pas comment ca chargeait les classes sans `require`
- **Prompt envoyé** : a quoi sert l'autoload et `spl_autoload_register` en PHP ?
- **Réponse retenue (résumé)** : `spl_autoload_register` enregistre une fonction qui s'execute automatiquement quand on utilise une classe pas encore chargee, pour faire le `require` du bon fichier a partir de son namespace
- **Réponse rejetée ou modifiée, avec la raison** : rien rejete, juste applique a notre structure `App\...` -> `app/...`
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `app/autoload.php` et `public/index.php`
- **Apprentissage (une phrase, avec vos mots)** : l'autoload evite d'ecrire plein de `require` a la main en chargeant automatiquement le fichier d'une classe des qu'on l'utilise

### Échange n° 2

- **Partie / niveau** : Partie 3 (controleurs et routeur), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 20 min, j'avais ecrit le debut de `Router::repartir()` et `Controller` mais je ne savais pas comment instancier dynamiquement le controleur a partir du nom de classe et lui passer les parametres captures
- **Prompt envoyé** : relis mon `Router::repartir()` et explique moi comment instancier une classe en PHP a partir d'une variable `$classe` et appeler sa methode avec `...array_map('intval', $trouve)`
- **Réponse retenue (résumé)** : en PHP `new $classe($requete)` permet d'instancier la classe stockee dans `$classe`, puis `$controleur->$methode(...)` appelle la methode avec les parametres convertis en entiers
- **Réponse rejetée ou modifiée, avec la raison** : j'ai garde ma propre structure de `routes.php` avec `[Classe::class, 'methode']`
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `Router.php`, `Controller.php` et test des routes dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** : on peut stocker `NomClasse::class` dans un tableau et faire `new $classe($requete)` pour que le routeur reste generique

### Échange n° 3

- **Partie / niveau** : Partie 4 (`tests/modeles.php`), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 5 min, je ne savais pas comment organiser la fonction `verifier()` pour compter les echecs et renvoyer un code de sortie non nul
- **Prompt envoyé** : a quoi sert la fonction `verifier(bool $condition, string $message)` dans un script de test en PHP et donne moi un petit exemple d'utilisation ?
- **Réponse retenue (résumé)** : `verifier()` affiche `[OK]` ou `[ÉCHEC]`, incremente un compteur `$echecs` en cas d'echec, et on termine le script par `exit($echecs > 0 ? 1 : 0)`
- **Réponse rejetée ou modifiée, avec la raison** : j'ai ecrit moi-meme les 10 cas de test sur `Equipement` et `Pret`
- **Vérification effectuée (documentation, test, relecture du code)** : execution de `php tests/modeles.php` (10 `[OK]`, code de sortie 0)
- **Apprentissage (une phrase, avec vos mots)** : une simple fonction `verifier()` avec `exit(1)` en cas d'echec permet de tester automatiquement les modeles en ligne de commande sans navigateur

### Échange n° 4

- **Partie / niveau** : Partie 6 / Defi C (Reponse JSON `/api/equipements`), niveau 3
- **Essai seul avant le prompt (durée, résultat)** : 5 min, je ne savais pas si il fallait une bibliotheque externe en PHP pour generer du JSON
- **Prompt envoyé** : est ce qu'il y a une classe ou bibliotheque en PHP pour creer du JSON et quel en-tete HTTP envoyer ?
- **Réponse retenue (résumé)** : PHP integre directement `json_encode($donnees, JSON_UNESCAPED_UNICODE)` sans bibliotheque, avec l'en-tete `Content-Type: application/json; charset=utf-8`
- **Réponse rejetée ou modifiée, avec la raison** : rien rejete, ajoute dans `Controller::json()` puis utilise dans `EquipementController::apiListe()`
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `Controller.php`, `EquipementController.php` et `config/routes.php`
- **Apprentissage (une phrase, avec vos mots)** : `json_encode()` transforme directement un tableau PHP en JSON et `Content-Type: application/json` indique au client le format de la reponse

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Failed opening required '...\seance-04/src/config.php' in ...\seance-04\init.php:2` | `init.php` utilisait encore l'ancien chemin `src/config.php` de la seance 3 au lieu de `config/config.php` | mettre `require __DIR__ . '/config/config.php';` dans `init.php` | mettre a jour les chemins des scripts racine quand on reorganise les dossiers |
| `Call to undefined method App\Core\Database::connexion() in ...\app\Models\Equipement.php:29` | j'avais nomme la methode `connect()` au lieu de `connexion()` dans `Database.php` | renommer la methode en `connexion()` dans `app/Core/Database.php` | garder les memes noms de methodes partout entre `Database` et les modeles |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C (Réponse JSON)
- **Démarche suivie** : ajout de `json(mixed $donnees, int $code = 200)` dans `Controller.php` avec `json_encode(..., JSON_UNESCAPED_UNICODE)` et `Content-Type: application/json; charset=utf-8`, ajout de `apiListe()` dans `EquipementController.php` et de la route `GET /api/equipements` dans `config/routes.php`
- **Résultat** (captures dans `journal/seance-04/captures/`) : `/api/equipements` renvoie la liste des équipements au format JSON avec le bon en-tête HTTP
- **Limites constatées** : pas de pagination ni de filtrage sur l'endpoint API pour l'instant

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modele gere les donnees et les regles metier ; la vue affiche le HTML avec les donnees recues ; le controleur recoit la requete HTTP, appelle le modele et choisit la vue ou la redirection.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> 1. Les controleurs et les vues ne font jamais de SQL et n'appellent pas `Database`. 
> 2. Les modeles ne contiennent jamais de HTML, ne lisent pas `$_GET`/`$_POST` et ne font pas de redirection.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique (`spl_autoload_register`) charge automatiquement le fichier d'une classe quand on l'utilise

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Pour verifier rapidement les requetes SQL et les regles de validation en ligne de commande sur une base temporaire, et ca facilite la verification que toutes les fonctions sont correctes lors de la passation du code ou apres une modification.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une methode `static` s'appelle directement sur la classe sans avoir besion de creer une instance, alors qu'une methode d'instance s'appelle sur un objet cree avec `new`.

**6. Deux limites de ce MVC fait maison**

> Il n'y a pas encore de couche Repository (les requetes SQL sont directement dans les modeles), et on a du ecrire a la main le routeur, la validation et le moteur de vues alors que des bibliotheques existent.

---

## 9. Bilan

- **Une notion maintenant claire** : l'architecture MVC (separation entre Modeles, Controleurs et Vues) et l'autoloading avec `spl_autoload_register`
- **Une notion encore floue** : la gestion des exceptions et des erreurs dans les transactions PDO
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `app/Core/Router.php`, ligne 28 (`$controleur->$methode_controleur(...array_map('intval', $trouve));`)
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routeur (`Router`) et l'objet `Request`
  2. Le moteur de templates / vues (`Controller::vue()` avec `ob_start()` et `extract()`)
  3. La validation des formulaires (`Pret::valider()`)
- **Question à poser en début de séance 5** : comment installer et utiliser des bibliotheques externes avec Composer pour remplacer ce qu'on a ecrit a la main ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | x | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | x | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | x |
| Écrire un test automatisé simple | ☐ | x | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-04/` du dépôt public
- [x] Captures dans `journal/seance-04/captures/`
- [x] Sources placées dans `seance-04/`, commits poussés
- [x] Tag `seance-04` créé et poussé
