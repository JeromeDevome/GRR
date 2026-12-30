GRR avec Docker
===============

Docker est facultatif : l'installation classique (copie des fichiers par FTP sur un hébergement PHP/MySQL) ne change pas.

Installation
------------

Depuis la racine du dépôt GRR :

1. `cp docker/env.example .env`, puis renseigner `DB_PASSWORD`.
2. `docker compose up -d --build`
3. Ouvrir `http://localhost:8080/installation/install_mysql.php` et suivre l'assistant :
   - l'adresse du serveur (`db`), l'utilisateur et la base sont proposés ; saisir le mot de passe `DB_PASSWORD` ;
   - choisir la base existante `grr` (ne pas en créer une nouvelle) ;
   - corriger l'URL de GRR proposée, qui ne contient pas le port et commence toujours par `https://`.

Terminer l'assistant avant de rendre le site accessible de l'extérieur.

`DB_PASSWORD`, `DB_USER` et `DB_NAME` ne servent qu'à la création de la base : les modifier ensuite dans `.env` ne change ni la base, ni `connect.inc.php`.

Données
-------

| Volume | Contenu |
|---|---|
| `personnalisation` | `connect.inc.php` (dont la clé de chiffrement), images, CSS, documents, modules |
| `export` | fichiers exportés |
| `db` | base MySQL |

`docker compose down` conserve les volumes ; `docker compose down -v` les **supprime définitivement**.

Sauvegarde :

```bash
docker compose exec -T db sh -c 'mysqldump --no-tablespaces -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' > grr.sql
docker compose exec -T grr tar -C /var/www/html -czf - personnalisation > personnalisation.tar.gz
```

Copier un fichier de configuration ou un module dans le volume, puis corriger les droits en redémarrant :

```bash
docker compose cp configperso.inc.php grr:/var/www/html/personnalisation/
docker compose restart grr
```

Mise à jour
-----------

Sauvegarder, récupérer la nouvelle version, puis :

```bash
docker compose up -d --build
```

Ouvrir ensuite `/installation/maj.php` pour mettre la base à jour ; le code demandé est `$gc_codeMaj` (`configperso.inc.php`) s'il est défini, sinon `DB_PASSWORD`. Le cache Symfony est recréé avec le conteneur.

HTTPS et reverse proxy
----------------------

Le conteneur répond en HTTP ; placer devant lui un reverse proxy (Traefik, Caddy, Nginx…) qui gère HTTPS et transmet `Host`, `X-Forwarded-For` et `X-Forwarded-Proto`. Déclarer son adresse ou son réseau dans `GRR_TRUSTED_PROXY` (`.env`) pour que GRR reconnaisse HTTPS et l'adresse réelle des visiteurs. Le port de GRR ne doit alors plus être joignable directement.

Tâches automatiques
-------------------

Dans l'administration, donner au chemin complet de GRR la valeur `/var/www/html/` et définir le mot de passe des tâches automatiques. Puis, dans le cron de la machine hôte :

```
*/15 * * * * cd /chemin/vers/grr && docker compose exec -T -u www-data grr php verif_auto_grr.php MOT_DE_PASSE
```

Autres commandes
----------------

- Vider le cache : `docker compose exec -u www-data grr php bin/console cache:clear`
- Journaux : `docker compose logs -f grr`
- Autre version de PHP : `docker compose build --build-arg PHP_VERSION=8.4`
