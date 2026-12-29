# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003241|
| **Nom et prénom** | ANDRIAMAROZAKA Lovaniaina Nathanael|
| **Date** | 29-12-2026|
| **Durée réelle** | 2h|
| **Dépôt public** |https://github.com/Nathanlovaniaina/m1-pret-materiel.git  |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | API JSON|
| **Système et version de PHP** |Windows 11 - PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | x | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | x | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | x | ☐ |
| Lire le code source d'une bibliothèque | ☐ | x | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | x| ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19:40| 1 | Configurer Composer (`composer.json` + autoload PSR-4) et installer Flight|Erreur `The openssl extension is required for SSL/TLS protection` lors de `composer require`.|Activer `extension=openssl` et `extension_dir = "ext"` dans `php.ini`.|
| 20:02| 2 | Créer le point d'entrée `public/index.php` avec la première route Flight| | |
| 20:21| 3 | Migrer les contrôleurs, modèles et vues vers Flight| | |
| 20:56| 4 | Compléter le tableau de comparaison entre MVC maison et Flight| | |
| 21:06| 5 | Lire le code source de Flight dans `vendor/flightphp/core`| | |
| 21:21| 6 | API JSON| | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : `composer.lock` contient la liste exacte des versions des paquets installes. On le versionne pour que tout le monde installe exactement les memes versions. `composer install` installe les versions du `composer.lock`, alors que `composer update` cherche les dernieres versions compatibles dans `composer.json` et met a jour `composer.lock`.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est notre code qui cree l'objet controleur. Si la methode declare `int $id`, Flight passe les parametres captures de l'URL comme des chaines (`string`), ce qui peut provoquer une `TypeError` (`Argument #1 ($id) must be of type int, string given`) : il faut donc declarer `string $id` et caster `(int) $id` dans la methode.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight gere le routage, la lecture de la requete GET/POST, le rendu des vues, les redirections et les erreurs 404, et Composer gere le chargement des classes. Ce qui reste a notre charge est la logique de l'application : les modeles (`Equipement`, `Pret`), les requetes SQL avec PDO, la validation des donnees, les controleurs et les vues HTML.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Notre routeur de la seance 4 convertissait les parametres en `int` et renvoyait `302` pour les redirections, alors que Flight passe les parametres en `string` et renvoie `303` par defaut. Lire le code source permet de voir exactement comment la bibliotheque fonctionne (ex: `matchUrl()`, `405` dans `Router.php`) meme quand la documentation ne donne pas tous les details.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, page d'accueil affichee | Oui |
| `GET /equipements/2` | 200, fiche de l'equipement 2 affichee | Oui |
| `GET /equipements/abc` | 404, page d'erreur (`notFound` car contrainte `@id:[0-9]+`) | Oui |
| `GET /equipements/999` | 404, message "Équipement introuvable." | Oui |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire re-affiche avec les erreurs et les valeurs saisies | Oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303, redirection vers `/equipements/{id}` | Oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 404 (ou 405 selon Flight `notFound`) | Oui |
| `php tests/modeles.php` | 10 `[OK]`, code de sortie 0 | Oui |

### Tableau de comparaison (partie 4)

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `Request::methode()`, `Request::chemin()` | `Flight::request()->method`, `Flight::request()->url` | ~12 |
| Correspondance des routes | `Router::repartir()` avec `preg_match` | `Flight::route()` et `Flight::start()` | ~20 |
| Paramètres d'URL | `array_map('intval', $trouve)` dans `Router` | `@id:[0-9]+` passé en argument à la méthode | ~5 |
| Lecture de GET et POST | `Request::get()`, `Request::post()` | `Flight::request()->query`, `Flight::request()->data` | ~10 |
| Rendu des vues | `Controller::vue()` (`ob_start`, `extract`, `layout.php`) | `Flight::render()` + `afficher()` dans `helpers.php` | ~18 |
| Réponses 404 et 405 | `Router::repartir()` + `Controller::erreur()` | `Flight::map('notFound', ...)` + `erreur()` | ~10 |
| Redirection | `Controller::rediriger()` (`header('Location: ...')`) | `Flight::redirect()` | ~5 |
| Chargement des classes | `app/autoload.php` (`spl_autoload_register`) | `vendor/autoload.php` (Composer PSR-4) | ~15 |

---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : `vendor/flightphp/core/flight/net/Route.php`, méthode `matchUrl()` (lignes 125-176) avec `preg_replace_callback`
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : `405` (ou `404` selon le handler), décidé dans `vendor/flightphp/core/flight/net/Router.php` lignes 283-287 (`$this->executedRoute = $route`)
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : `303` par défaut dans `Engine::_redirect(string $url, int $code = 303)`, contre `302` avec `header('Location: ...')` à la séance 4

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 (installation de Flight avec Composer), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 5 min, j'ai lance `composer require flightphp/core` mais ca a bloque avec une erreur sur `openssl`
- **Prompt envoyé** : explique moi cette erreur Composer : `The openssl extension is required for SSL/TLS protection but is not available.`
- **Réponse retenue (résumé)** : l'extension `openssl` de PHP n'est pas activee dans `php.ini`, il faut decommenter `extension=openssl` et `extension_dir = "ext"` puis relancer `composer require`
- **Réponse rejetée ou modifiée, avec la raison** : je n'ai pas desactive TLS (`disable-tls`) car ce n'est pas securise
- **Vérification effectuée (documentation, test, relecture du code)** : modification de `php.ini` et relance de `composer require flightphp/core` qui a reussi
- **Apprentissage (une phrase, avec vos mots)** : Composer a besoin de l'extension `openssl` de PHP pour telecharger les paquets en HTTPS de facon securisee

### Échange n° 2

- **Partie / niveau** : Partie 1 (configuration de `composer.json` et autoload PSR-4), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 5 min, `composer init` avait cree `composer.json` mais je ne comprenais pas comment remplir la section `autoload`
- **Prompt envoyé** : donne moi une documentation sur comment configurer `composer.json` et a quoi correspond chaque valeur (notamment `autoload` et `psr-4`)
- **Réponse retenue (résumé)** : `"psr-4": { "App\\": "app/" }` associe le namespace `App\` au dossier `app/`, et `composer dump-autoload` regenere `vendor/autoload.php`
- **Réponse rejetée ou modifiée, avec la raison** : rien rejete, applique directement dans `composer.json`
- **Vérification effectuée (documentation, test, relecture du code)** : `composer dump-autoload` puis `php tests/modeles.php` (10 `[OK]`)
- **Apprentissage (une phrase, avec vos mots)** : dans `composer.json`, la section `autoload` en `psr-4` remplace notre ancien `app/autoload.php` fait maison

### Échange n° 3

- **Partie / niveau** : Partie 2 (decouverte de Flight), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 5 min, je connaissais Spring Boot mais je ne savais pas comment fonctionnent les routes, les vues et les requetes dans Flight
- **Prompt envoyé** : donne moi une documentation complete sur Flight PHP en faisant le lien avec Spring Boot que je connais deja
- **Réponse retenue (résumé)** : `Flight::route()` remplace `@GetMapping`/`@PostMapping`, `Flight::request()` donne les parametres GET/POST, `Flight::render()` gere les vues et `Flight::redirect()` fait les redirections
- **Réponse rejetée ou modifiée, avec la raison** : rien rejete, j'ai garde seulement les methodes utiles pour le TP
- **Vérification effectuée (documentation, test, relecture du code)** : lecture de la documentation et test des premieres routes dans `public/index.php`
- **Apprentissage (une phrase, avec vos mots)** : Flight est un micro-framework beaucoup plus leger que Spring Boot, base sur des methodes statiques (`Flight::route`, `Flight::request`, `Flight::render`)

### Échange n° 4

- **Partie / niveau** : Partie 5 (lecture du code source de Flight), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 10 min, j'ai ouvert `Route.php` et `Router.php` mais il y avait beaucoup de lignes et je ne savais pas ou exactement `@id:[0-9]+` et le code 405 etaient geres
- **Prompt envoyé** : explique moi dans `Route.php` et `Router.php` de Flight ou `@id:[0-9]+` est transforme en regex et ou le code 405 / 303 est decide
- **Réponse retenue (résumé)** : `Route::matchUrl()` transforme `@nom:motif` avec `preg_replace_callback`, `Router.php` capture `executedRoute` pour le 405 quand l'URL correspond mais pas la methode, et `Engine::_redirect()` utilise `303` par defaut
- **Réponse rejetée ou modifiée, avec la raison** : rien rejete, j'ai verifie directement les lignes indiquees dans `vendor/flightphp/core/flight/`
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `Route.php` (lignes 105-176), `Router.php` (lignes 283-287) et `Engine.php`
- **Apprentissage (une phrase, avec vos mots)** : lire le code source d'une bibliotheque permet de comprendre exactement ses choix (regex nommees, 405, redirection 303)

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `The openssl extension is required for SSL/TLS protection but is not available.` | l'extension `openssl` n'etait pas activee dans `php.ini` | decommenter `extension=openssl` et `extension_dir = "ext"` dans `php.ini` | verifier les extensions PHP actives avec `php -m` avant d'utiliser Composer |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A (API JSON)
- **Démarche suivie** : ajout de `apiListe()` et `apiDetail(string $id)` dans `EquipementController.php` utilisant `Flight::json(...)`, et ajout des routes `GET /api/equipements` et `GET /api/equipements/@id:[0-9]+` dans `config/routes.php`
- **Résultat** (captures dans `journal/seance-05/captures/`) : `/api/equipements` et `/api/equipements/1` renvoient le JSON avec code `200`, et `/api/equipements/999` renvoie `404` avec `{"erreur": "Équipement introuvable."}`
- **Limites constatées** : pas encore de pagination ni de filtrage par paramètres sur l'API

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer permet d'installer facilement des bibliotheques externes (comme Flight)

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> On versionne `composer.lock` pour garder les memes versions exactes des paquets pour tout le monde, et on ne versionne pas `vendor/` car il est lourd et peut etre reconstruit avec `composer install`.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Avec `Flight::route('GET /equipements/@id:[0-9]+', [new EquipementController(), 'detail'])` : Flight verifie la methode et l'URL, puis appelle la methode de l'objet controleur.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight passe les parametres d'URL en `string` (au lieu de `int`) et renvoie le code `303` par defaut pour `Flight::redirect()` (au lieu de `302`).

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les modeles avec les requetes SQL (PDO) et la validation des donnees du formulaire (`Pret::valider()`).

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> On l'utilise pour gagner du temps en evitant de reecrire le routeur et la gestion HTTP ; on peut s'en passer pour un tout petit site statique de 1 ou 2 pages.

---

## 9. Bilan

- **Une notion maintenant claire** : l'utilisation de Composer (`composer.json`, `composer.lock`, PSR-4) et du micro-framework Flight (`Flight::route`, `Flight::render`, `Flight::redirect`, `Flight::json`)
- **Une notion encore floue** : les middlewares dans Flight
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `vendor/flightphp/core/flight/net/Route.php`, ligne 207 (`preg_replace_callback("/(?:@([\w]+)(?:\:([^\/]+))?\)*)/i", ...)`)
- **Part du travail assistée par l'IA** (estimation en %) : 45 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker Desktop installe / a verifier
  2. `docker --version` a tester
  3. Pret pour conteneuriser l'application PHP en seance 6
- **Question à poser en début de séance 6** : comment faire tourner cette application PHP + SQLite dans un conteneur Docker ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | x | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | x | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | x | ☐ |
| Lire le code source d'une bibliothèque | ☐ | x | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | x| ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [x] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-05/` du dépôt public
- [x] Captures dans `journal/seance-05/captures/`
- [x] Sources placées dans `seance-05/`, commits poussés
- [x] Tag `seance-05` créé et poussé
