# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003241|
| **Nom et prénom** | ANDRIAMAROZAKA Lovaniaina Nathanael|
| **Date** | 23-12-2026|
| **Durée réelle** | 2 heures et 16 minutes |
| **Dépôt public** |https://github.com/Nathanlovaniaina/m1-pret-materiel.git  |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | Implementation de journal d'acces|
| **Système et version de PHP** |Windows 11 - PHP 8.6.1 |
---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | x | ☐ |
| Écrire une expression régulière simple | ☐ | x | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | x |
| Utiliser les fonctions de mise en tampon (`ob_start`) | x | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | x | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18:52| 1 | créer les dossiers, tester public/index.php| | |
| 19:10| 2 | Completer src/routes.php| | |
| 19:46| 3 | Migrer vers helpers.php, actions.php, layout.php et les vues| | |
| 20:32| 4 | tester le routeur| | |
| 20:41| 5 | Mettre pret.sqlite dans public/ pour tester l'accès| | |
| 20:49| 6 | Implementation de journal d'acces| | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant `rtrim`, `/equipements/` gardait le `/` final et ne correspondait pas a la route `/equipements` (404). Apres `rtrim` (ou `trim`), les deux donnent le meme chemin. On met `public/` en racine du serveur pour que les fichiers sensibles (`src/`, `data/`, `templates/`) ne soient pas accessibles directement depuis le navigateur.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'operateur `...` (splat) decompresse le tableau en arguments separes pour appeler la fonction. On distingue 404 (page introuvable) et 405 (adresse connue mais mauvaise methode HTTP, ex: POST au lieu de GET). Convertir en `int` permet de securiser et typer les parametres (comme `$id`) avant de les passer aux actions.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Un seul fichier PHP est accessible directement : `public/index.php`. Chaque ancienne page contenait le `<!DOCTYPE html>`, `<head>`, `<header>`, `<nav>` et `<footer>`, qu'on a maintenant ecrit une seule fois dans `templates/layout.php`.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Il faut toujours les placer en dehors du dossier `public/` (racine web) pour qu'ils ne puissent jamais etre lus ou telecharges directement depuis le navigateur.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 | Oui |
| `GET /equipements/` | 200 | Oui |
| `GET /equipements/3?q=x` | 200 | Oui |
| `GET /equipements/999` | 404 | Oui |
| `GET /equipements/abc` | 404 | Oui |
| `POST /equipements` | 405 | Oui |
| `GET /prets/3/retour` | 405 | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 302 (redirection vers `/equipements/{id}`) | Oui |
| `GET /index.php` | 404 | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` -> **200**, le navigateur telecharge directement le fichier de la base de donnees SQLite
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : **404** pour les trois adresses car elles sont en dehors de `public/`
- **Explication du risque** : si la base de donnees ou les fichiers de config sont dans `public/`, n'importe qui peut les telecharger depuis le navigateur et recuperer toutes les donnees (emails, prets, mots de passe...)
- **Règle d'architecture retenue** : ne mettre dans `public/` que le point d'entree (`index.php`) et les assets publics (`css/`, images), et garder `src/`, `templates/` et `data/` en dehors de `public/`

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 (routeur et expressions regulieres), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10 min, j'avais du mal avec la syntaxe `preg_match` et les delimiteurs `#...#`
- **Prompt envoyé** : donne moi une documentation court sur comment utiliser regex sur php
- **Réponse retenue (résumé)** : utilisation de `preg_match('#^/equipements/([0-9]+)$#', $chemin, $matches)` avec les delimiteurs et les groupes de capture
- **Réponse rejetée ou modifiée, avec la raison** : les exemples avec `preg_replace` qui n'etaient pas utiles pour le routeur
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `src/routes.php` et `src/router.php`
- **Apprentissage (une phrase, avec vos mots)** : `preg_match` permet de verifier si une URL correspond a un motif et de recuperer l'id en parametre

### Échange n° 2

- **Partie / niveau** : Partie 2 (gestion des erreurs 404 et 405 dans le routeur), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 10 min, le routeur appelait `erreur()` sur `/favicon.ico` et `POST /equipements` mais ca faisait une erreur fatale car la fonction n'existait pas
- **Prompt envoyé** : donne moi un exemple de code pour la fonction erreur() (envoyer le code HTTP et afficher le message)
- **Réponse retenue (résumé)** : fonction `erreur(int $code, string $message)` dans `src/helpers.php` avec `http_response_code($code)`, `htmlspecialchars` et `exit`
- **Réponse rejetée ou modifiée, avec la raison** : rien rejete, juste adapte la signature a `(int $code, string $message)`
- **Vérification effectuée (documentation, test, relecture du code)** : test avec `php -S localhost:8000 -t public` sur `/favicon.ico` (404) et `POST /equipements` (405)
- **Apprentissage (une phrase, avec vos mots)** : `http_response_code()` permet d'envoyer le bon code d'erreur HTTP avant d'afficher le message et d'arreter le script

### Échange n° 3

- **Partie / niveau** : Partie 3 (fonction `vue()` dans `src/helpers.php`), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 15 min, je voulais mettre le HTML d'un template dans une variable `$contenu` pour l'afficher dans `layout.php` mais je ne savais pas quelles fonctions PHP utiliser
- **Prompt envoyé** : comment faire en PHP pour recuperer le resultat d'un `require` de fichier HTML/PHP dans une variable sans l'afficher directement ?
- **Réponse retenue (résumé)** : `extract(..., EXTR_SKIP)` transforme les cles du tableau en variables sans ecraser celles qui existent deja, et `ob_start()` / `ob_get_clean()` capturent la sortie du `require` dans `$contenu` pour l'injecter dans `layout.php`
- **Réponse rejetée ou modifiée, avec la raison** : j'ai garde `EXTR_SKIP` et ajoute la verification `is_file($fichier)` avec `erreur(500, ...)`
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `vue()` dans `src/helpers.php` et test avec `layout.php`
- **Apprentissage (une phrase, avec vos mots)** : la temporisation de sortie (`ob_start` / `ob_get_clean`) permet de mettre le HTML d'une vue dans une variable `$contenu` avant de charger le layout global

### Échange n° 4

- **Partie / niveau** : Partie 3 (migration des actions dans `src/actions.php`), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 15 min, j'avais copie le code de `liste.php` de la seance 2 mais je ne savais pas comment bien separer la requete SQL de l'affichage HTML
- **Prompt envoyé** : relis mon debut de fonction `action_liste()` et explique moi comment passer les donnees a `vue()` sans mettre de SQL dans le gabarit
- **Réponse retenue (résumé)** : faire les requetes PDO et la lecture de `$_GET` uniquement dans `src/actions.php`, puis passer le resultat dans le tableau `$donnees` de `vue('liste', [...])`
- **Réponse rejetée ou modifiée, avec la raison** : j'ai garde ma propre logique de recherche `LIKE` sur designation et etat
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `src/actions.php` et `templates/liste.php`, verification qu'aucun gabarit n'appelle `connecter()`
- **Apprentissage (une phrase, avec vos mots)** : les actions font tout le travail avec la base de donnees et les gabarits ne font qu'afficher les variables recues

### Échange n° 5

- **Partie / niveau** : Partie 6 / Defi C (journal d'acces dans `data/acces.log`), niveau 3
- **Essai seul avant le prompt (durée, résultat)** : 10 min, j'avais pense mettre `file_put_contents()` apres `repartir()`, mais les pages avec `exit` (redirections 302, erreurs 404/405) n'etaient pas enregistrees
- **Prompt envoyé** : comment journaliser chaque requete (date, methode, chemin, code HTTP) dans `data/acces.log` depuis `public/index.php` meme quand une action fait `exit` ?
- **Réponse retenue (résumé)** : utiliser `register_shutdown_function()` avant `repartir()` pour ecrire la ligne avec `http_response_code()` dans `RACINE . '/data/acces.log'`
- **Réponse rejetée ou modifiée, avec la raison** : rien rejete, `LOCK_EX` ajoute pour eviter les ecritures simultanees
- **Vérification effectuée (documentation, test, relecture du code)** : test de plusieurs routes (200, 302, 404, 405) et verification du contenu de `data/acces.log`
- **Apprentissage (une phrase, avec vos mots)** : `register_shutdown_function()` s'execute toujours a la fin du script, meme apres un `exit`, ce qui permet de loguer le vrai code HTTP de toutes les requetes

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `Uncaught Error: Call to undefined function erreur() in ...\src\router.php:24` (`GET /favicon.ico`) | la fonction `erreur()` n'etait pas encore definie dans `helpers.php` | definir la fonction `erreur(int $code, string $message)` dans `src/helpers.php` | verifier que toutes les fonctions appelees dans le routeur existent |
| `Uncaught Error: Call to undefined function erreur() in ...\src\router.php:22` (`POST /equipements`) | la route `/equipements` n'accepte que `GET`, le routeur appelle `erreur(405, ...)` qui n'existait pas | definir `erreur()` dans `src/helpers.php` | tester aussi les cas d'erreur 404 et 405 des le debut |
| `404 Page introuvable` sur `GET /equipements/` | dans `src/routes.php`, la route est definie sans slash final (`#^/equipements$#`), donc `/equipements/` ne correspondait pas | utiliser `rtrim(..., '/') ?: '/'` dans `public/index.php` pour enlever le `/` final tout en gardant `/` pour l'accueil | normaliser l'URL (enlever le `/` final) des l'entree dans `public/index.php` |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : C (Journal d'acces)
- **Démarche suivie** : ajout d'un `register_shutdown_function()` dans `public/index.php` avant `repartir()` pour ecrire la date, la methode HTTP, le chemin et `http_response_code()` dans `RACINE . '/data/acces.log'` avec `file_put_contents(..., FILE_APPEND | LOCK_EX)`
- **Résultat** (captures dans `journal/seance-03/captures/`) : chaque requete (200, 302, 404, 405) ajoute bien une ligne `[YYYY-MM-DD HH:MM:SS] METHODE /chemin CODE` dans `data/acces.log`
- **Limites constatées** : le fichier `data/acces.log` grossit a chaque requete sans rotation de logs, et il n'enregistre pas l'adresse IP ni le User-Agent du client

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entree unique recoit toutes les requete et le donne au routeur , elle evite la reconnexion a la base de donnee et d'utiliser un meme layout pour plusieur template. 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour eviter le telechargement de fichier sensible comme la base de donnee precedement

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Elle contient l'url demander par la requete

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404: chemin non trouver , 405 : methode non autoriser

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() permet que les balise HTML ne soit pas directement envoyer a la page ob_get_clean() prend le html et ferme le tampon

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> l'utilisation de fonction global peut donner des conflits de nom de fonction et pour le SQL la logique metier n'est pas separer des persistences.

---

## 9. Bilan

- **Une notion maintenant claire** : le controleur frontal (`public/index.php`) avec le routeur et la separation entre actions (SQL) et gabarits (HTML)
- **Une notion encore floue** : les expressions regulieres avancees avec `preg_match`
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `src/helpers.php`, ligne 43 (`extract($donnees, EXTR_SKIP);`)
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Il n'y a pas encore de gestion de session ni d'authentification (tout le monde peut enregistrer ou retourner un pret)
  2. Les messages de succes ou d'erreur apres redirection (flash messages) ne sont pas geres
  3. Le fichier `data/acces.log` grandit sans limite et n'a pas de rotation
- **Question à poser en début de séance 4** : comment afficher un message de confirmation apres une redirection ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | x | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | x | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | x | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | x | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé


## 1.1 Observer la requête

Test (public/index.php) : affichage de REQUEST_METHOD, REQUEST_URI, parse_url(..., PHP_URL_PATH) et QUERY_STRING.

Adresses visitées : /, /equipements, /equipements/3?q=cam, /n-importe-quoi.

Ce qui change : URI (adresse complète), Chemin (sans ?q=cam) et Requête (q=cam si présent).

Ce qui reste identique : Méthode (GET) et l'exécution unique via public/index.php.