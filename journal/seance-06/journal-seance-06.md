# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | ETU003241|
| **Nom et prénom** | ANDRIAMAROZAKA Lovaniaina Nathanael|
| **Date** | 30-12-2026|
| **Durée réelle** | 1 heure et 25 minutes|
| **Dépôt public** |https://github.com/Nathanlovaniaina/m1-pret-materiel.git  |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** |  Contrôle de santé|
| **Système et version de PHP** |Windows 11 - PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | x |
| Lire un `Dockerfile` | ☐ | ☐ | x | ☐ |
| Écrire un fichier Docker Compose | ☐ | x | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | x | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | x | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

- `docker --version` : `Docker version 29.10.2, build 57d3ebd`
- `docker run hello-world` : `Hello from Docker! This message shows that your installation appears to be working correctly.`

### Résultats des commandes (Partie 1)

| Commande | Sortie | Signification |
|---|---|---|
| `docker run --rm hello-world` | `Hello from Docker!` | Télécharge l'image `hello-world`, exécute le conteneur de test et le supprime (`--rm`). |
| `docker run --rm php:8.3-cli php -v` | `PHP 8.3.38 (cli)` | Télécharge l'image `php:8.3-cli` et affiche la version de PHP dans le conteneur. |
| `docker run --rm php:8.3-cli php -m` | Liste des modules (`PDO`, `pdo_sqlite`, `sqlite3`, `openssl`...) | Affiche les extensions PHP déjà installées dans l'image `php:8.3-cli`. |
| `docker images` | `hello-world:latest` (25.9kB), `php:8.3-cli` (750MB) | Liste les images Docker téléchargées et stockées localement. |
| `docker ps -a` | Liste vide | Aucun conteneur arrêté n'est conservé car `--rm` les supprime à la fin. |
| `docker run --rm -v ${PWD}:/app -w /app composer:2 install` | `Installing flightphp/core (v3.19.6)` + `Generating autoload files` | Monte le dossier courant dans `/app` et installe les dépendances Composer sans avoir Composer installé sur l'hôte. |
| `docker run --rm -v ${PWD}:/app -w /app php:8.3-cli php tests/modeles.php` | 10 `[OK]` | Exécute les tests des modèles dans un conteneur PHP 8.3 (sous PowerShell, il faut `${PWD}` et non `"$(pwd)"`). |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 15:33| 1 | Tester les premiers conteneurs Docker| | |
| 15:47| 2 | Écrire le `Dockerfile` et construire l'image de l'application|Je ne connaissais pas la commande `a2enconf` pour Apache.|Compris qu'elle active la conf dans `/etc/apache2/conf-available/`.|
| 16:12| 3 | Configurer `docker-compose.yml` et les variables d'environnement| | |
| 16:33| 4 | Vérifier la persistance des données SQLite avec un volume| | |
| 16:38| 5 | Observer les couches et le cache lors du build Docker| | |
| 16:46| 6 |  Contrôle de santé| | |

### Questions posées par le TP

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : `--rm` supprime automatiquement le conteneur dès qu'il s'arrête. `-v` monte un dossier de notre machine dans le conteneur. La version de PHP du conteneur peut être différente de celle de notre machine parce que le conteneur est isolé et embarque son propre PHP avec ses propres extensions.

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : On copie `composer.json` et `composer.lock` avant le reste du code pour profiter du cache Docker : tant que ces deux fichiers ne changent pas, `composer install` n'est pas ré-exécuté. À la deuxième construction sans modification, Docker réutilise le cache  et le build est quasi instantané. Apache sert `public/` et pas la racine pour empêcher l'accès direct aux fichiers sensibles (`config/`, `app/`, `data/`, `vendor/`).

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : Mettre la configuration dans l'environnement permet de changer les paramètres (chemin de la base, mots de passe) selon la machine ou le serveur sans modifier le code ni reconstruire l'image. `docker compose down` arrête et supprime les conteneurs en gardant les volumes (donc les données), alors que `docker compose down -v` supprime aussi les volumes et efface la base.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : Docker stocke le volume dans son espace interne (sous Linux dans `/var/lib/docker/volumes/...`, et sous Windows avec Docker Desktop dans la VM WSL2 `\\wsl.localhost\docker-desktop\...`). Les données qui méritent un volume sont la base SQLite (`data/pret.sqlite`) et éventuellement les logs (`data/acces.log`), car ce sont des données créées pendant l'exécution qu'on ne veut pas perdre.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : À chaque modification d'un fichier PHP ou d'une vue, la couche `COPY . .` serait invalidée et Docker devrait ré-exécuter `composer install` (télécharger/installer `vendor/`), ce qui rendrait chaque build beaucoup plus lent.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `docker compose up --build` : application accessible sur `http://localhost:8080` | Page d'accueil et liste des équipements affichées sur `http://localhost:8080` | Oui |
| Logs du premier démarrage : création de la base | `Base créée : 4 équipements` affiché par `entrypoint.sh` (`php init.php`) | Oui |
| Logs d'un second démarrage : pas de recréation | La base existe déjà dans le volume, `init.php` n'est pas relancé | Oui |
| Prêt créé, puis `docker compose down` et `docker compose up` : prêt présent ? | Oui, le prêt créé est toujours présent grâce au volume `donnees` | Oui |
| `docker compose down -v` puis `docker compose up` : état de la base | Volume supprimé, la base est recréée à neuf avec les 4 équipements de `schema.sql` | Oui |
| Application lancée sans Docker (`php -S localhost:8000 -t public`) | Fonctionne normalement en utilisant `data/pret.sqlite` par défaut | Oui |
| `php tests/modeles.php` sur la machine hôte | 10 `[OK]`, code de sortie 0 | Oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : Avec le volume (`donnees`), le prêt créé reste présent après `down` et `up -d`. Avec `down -v`, le volume est supprimé et `entrypoint.sh` réinitialise la base (`Base créée : 4 équipements`). Sans volume, le prêt est perdu dès qu'on fait `down` puis `up -d` car le conteneur est recréé à neuf.
- **Expérience B : durée de la 2e construction sans modification** : quasi instantanée (< 1 seconde), toutes les couches sont en cache (`CACHED`).
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : après modification d'une vue, seule `COPY . .` (et les couches suivantes) est recalculée (`composer install` reste en cache) ; après modification de `composer.json`, `COPY composer.json composer.lock ./`, `RUN composer install` et `COPY . .` sont recalculées.
- **Expérience B : taille de l'image et couche la plus lourde** : `775MB` sur le disque (`196MB` de contenu) pour `pret-materiel:latest` ; la couche la plus lourde est `366MB` (installation des paquets de base dans `php:8.3-apache`), et nos propres couches font `38MB` (`apt-get`), `3.86MB` (`composer`), `492kB` (`composer install`) et `147kB` (`COPY . .`).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 (`Dockerfile` et configuration Apache), niveau 1
- **Essai seul avant le prompt (durée, résultat)** : 10 min, j'ai vu `a2enconf pret-materiel` dans l'instruction du `Dockerfile` mais je ne connaissais pas cette commande Apache
- **Prompt envoyé** : a quoi sert la commande `a2enconf` dans un `Dockerfile` Apache ?
- **Réponse retenue (résumé)** : `a2enconf` ("Apache 2 enable configuration") active un fichier de configuration placé dans `/etc/apache2/conf-available/` en créant un lien symbolique dans `/etc/apache2/conf-enabled/`
- **Réponse rejetée ou modifiée, avec la raison** : rien rejeté, c'était une explication de commande
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `Dockerfile` et `docker/apache.conf`
- **Apprentissage (une phrase, avec vos mots)** : copier `apache.conf` dans `conf-available/` ne suffit pas, il faut `a2enconf` pour qu'Apache l'active au démarrage

### Échange n° 2

- **Partie / niveau** : Partie 3 (`docker-compose.yml` et configuration), niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 10 min, je ne connaissais pas bien la syntaxe YAML de `docker-compose.yml` (`services`, `build`, `ports`, `volumes`)
- **Prompt envoyé** : donne moi une documentation sur `docker-compose.yml` et explique a quoi correspond chaque valeur (`services`, `build`, `ports`, `volumes`, `environment`)
- **Réponse retenue (résumé)** : `services` declare les conteneurs, `build: .` construit depuis le `Dockerfile` local, `ports: "8080:80"` relie le port hote au port conteneur et `volumes` persiste `/var/www/html/data`
- **Réponse rejetée ou modifiée, avec la raison** : rien rejete, j'ai ecrit mon propre `docker-compose.yml` avec le service `web` et le volume `donnees`
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `docker-compose.yml` et test avec `docker compose up --build`
- **Apprentissage (une phrase, avec vos mots)** : `docker-compose.yml` permet de lancer et configurer toute l'application avec une seule commande (`docker compose up`) sans retaper les options `-p` et `-v`

*(Dupliquez le bloc autant de fois que nécessaire.)*

### Échange n° 4

- **Partie / niveau** : Partie 6 / Defi B (documentation `healthcheck` dans Docker Compose), niveau 3
- **Essai seul avant le prompt (durée, résultat)** : 5 min, je ne savais pas quelles options existent pour `healthcheck` dans `docker-compose.yml`
- **Prompt envoyé** : donne moi une documentation sur `healthcheck` dans `docker-compose.yml` (`test`, `interval`, `timeout`, `retries`)
- **Réponse retenue (résumé)** : `test` lance la commande de verification, `interval` definit la frequence (ex: `10s`), `timeout` le delai max (`5s`) et `retries` le nombre d'echecs avant de passer `unhealthy`
- **Réponse rejetée ou modifiée, avec la raison** : rien rejete, utilise `interval: 10s`, `timeout: 5s`, `retries: 3`
- **Vérification effectuée (documentation, test, relecture du code)** : relecture de `docker-compose.yml` et test avec `docker compose ps`
- **Apprentissage (une phrase, avec vos mots)** : `healthcheck` permet a Docker de verifier regulierement que le serveur web dans le conteneur repond bien

### Échange n° 5

- **Partie / niveau** : Partie 6 / Defi B (fonctionnement de `test:` dans `healthcheck`), niveau 3
- **Essai seul avant le prompt (durée, résultat)** : 5 min, je ne comprenais pas la syntaxe `["CMD", "php", "-r", ...]` et pourquoi on renvoie `exit(0)` ou `exit(1)`
- **Prompt envoyé** : comment marche la valeur de `test:` dans `healthcheck` (`CMD` et les codes de retour `0` ou `1`) ?
- **Réponse retenue (résumé)** : `CMD` execute la commande directement dans le conteneur ; si le code de sortie est `0` le conteneur est `healthy`, sinon (`1`) le test echoue
- **Réponse rejetée ou modifiée, avec la raison** : j'ai choisi `php -r` avec `file_get_contents('http://localhost/')` plutot que `curl` pour ne pas dependre d'un outil externe
- **Vérification effectuée (documentation, test, relecture du code)** : `docker compose up -d` puis `docker compose ps` qui affiche `(healthy)`
- **Apprentissage (une phrase, avec vos mots)** : Docker juge la sante d'un conteneur grace au code de sortie de la commande `test` (`0` = sain, `1` = en echec)

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B (Contrôle de santé)
- **Démarche suivie** : ajout d'un `healthcheck` dans `docker-compose.yml` qui teste `http://localhost/` avec `php -r "exit(@file_get_contents('http://localhost/') === false ? 1 : 0);"` toutes les 10 secondes
- **Résultat** (captures dans `journal/seance-06/captures/`) : `docker compose ps` affiche le statut `(healthy)` pour le service `web`
- **Limites constatées** : teste uniquement que la page `/` répond, sans vérifier l'état de la base SQLite

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> L'image est un modele en lecture seule (le plan), et le conteneur est une instance qui tourne a partir de cette image.

**2. Rôle d'un volume et exemple de donnée à y placer**

> Le volume sert a garder les donnees meme si on supprime ou recree le conteneur, par exemple la base SQLite `data/pret.sqlite`.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Parce que Docker garde chaque ligne en cache : si on met ce qui change rarement en haut (comme `composer.json`) et le code en bas (`COPY . .`), il ne refait pas tout le build.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Pour changer les reglages (chemin de la base, mots de passe) selon la machine sans modifier le code ni reconstruire l'image.

**5. À quoi sert un fichier `.dockerignore` ?**

> A exclure les fichiers inutiles ou lourds (`.git`, `vendor`, `data/*.sqlite`) pour ne pas les copier dans l'image Docker.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage : ca marche pareil sur toutes les machines sans rien installer ; limite : les images prennent de la place sur le disque (775 Mo ici).

---

## 9. Bilan

- **Une notion maintenant claire** : le fonctionnement des conteneurs, des volumes Docker (`donnees`) et du cache des couches dans un `Dockerfile`
- **Une notion encore floue** : la gestion des réseaux Docker entre plusieurs conteneurs
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `Dockerfile` (`sed -ri -e 's!/var/www/html!...` pour changer le `DocumentRoot` d'Apache)
- **Part du travail assistée par l'IA** (estimation en %) : 40 %
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. SQLite est un simple fichier local, alors qu'un serveur (MySQL/PostgreSQL) tourne comme un service réseau séparé (un autre conteneur)
  2. Un serveur de base de données gère plusieurs utilisateurs, droits d'accès et connexions simultanées
  3. Avec un serveur, on se connecte via un hôte, un port, un utilisateur et un mot de passe plutôt qu'un chemin de fichier
- **Question à poser en début de séance 7** : comment connecter notre conteneur PHP à un conteneur PostgreSQL ou MySQL avec Docker Compose ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ☐ | x |
| Lire un `Dockerfile` | ☐ | ☐ | x | ☐ |
| Écrire un fichier Docker Compose | ☐ | x | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | x | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [x] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-06/` du dépôt public
- [x] Captures dans `journal/seance-06/captures/`
- [x] Sources placées dans `seance-06/`, commits poussés
- [x] Tag `seance-06` créé et poussé
