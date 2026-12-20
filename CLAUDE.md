# CLAUDE.md

Ce fichier guide Claude Code (claude.ai/code) pour travailler dans ce dépôt.

GRR (Gestion et Réservation de Ressources) est une application PHP de réservation de salles et de ressources, dérivée de MRBS. La branche `master` porte la version 5.0, en cours de migration progressive vers Symfony 7.4. Le code, les commentaires et les messages de commit sont en français.

## Commandes

```bash
composer install            # dépendances PHP (vendor/ est versionné : committer les changements de vendor/ avec composer.lock)
composer test               # tests de fumée : php tests/symfony_smoke.php puis php tests/api_smoke.php
php tests/api_smoke.php     # un seul fichier de test (aucune base de données nécessaire)
php bin/console cache:clear # vider le cache Symfony (var/cache) ; à refaire en dev ET en prod après ajout d'une extension Twig ou d'un service
php bin/inventaire_raw.php > docs/inventaire-raw.md   # régénérer l'inventaire des |raw Twig (--resume pour un décompte)
```

Pas de PHPUnit ni de linter PHP : les tests sont des scripts qui lèvent une exception ou affichent `FAIL`. La CI GitHub (`.github/workflows/`) fait `composer validate --strict`, `composer install` et `composer test` en PHP 8.3. `package.json` sert seulement à recompiler le thème AdminLTE (`build/`), pas au développement courant.

Environnement local : WAMP (Apache + `mod_rewrite`, MySQL). Le `.htaccess` racine définit `APP_ENV=dev`, `APP_DEBUG=1` et `APP_SECRET` pour `localhost` uniquement. La configuration de la base est dans `personnalisation/connect.inc.php` (ignoré par git).

## Architecture : deux mondes qui cohabitent

### 1. Pages servies par Symfony (front, compte, API)

- Point d'entrée : `public/index.php` (`app.php` à la racine n'en est qu'un alias). Le `.htaccess` réécrit vers lui `app.php`, `/api/v*`, `/_symfony`, `/_profiler` et la liste des pages propres (`/jour`, `/semaine`, `/vuereservation`, …).
- **Ajouter une page** : l'ajouter à `Pages::ROUTE_REQUIREMENT` dans `src/Devome/Grr/Routing/Pages.php` **et** à la règle de réécriture du `.htaccess` racine ; `tests/symfony_smoke.php` vérifie que les deux concordent.
- Code dans `src/Devome/Grr/` (namespace `Devome\Grr\`, PSR-4) : `Controller/` (une classe par page, routes par attributs), `Api/` (API REST `/api/v1`, jetons, `EntryService`), `Service/`, `Twig/` (extensions `csrf_champ`, `html_sur`, saisie), `LegacyAjax/`.
- Templates : `templates/reservation/` et `templates/account/`.
- Les contrôleurs **ne sont pas du Symfony « pur »** : ils appellent `GrrApplicationContext::boot()`, qui charge le bootstrap legacy (`include/grr_application_bootstrap.inc.php` : config, connexion MySQL, `Settings`, session, langue, hooks), déclare des `global` et utilise les fonctions historiques (`grr_sql_*`, `getUserName()`, `SecuAccess`, `Settings::get()`). Pour interrompre la page, le code legacy lève une `PageInterruption` (gérée par `EventListener/PageInterruptionListener`) au lieu de faire `exit`.

### 2. Points d'entrée legacy (PHP procédural)

- `index.php` : vérifie l'installation puis redirige vers la page d'accueil.
- `admin/admin.php?p=<page>` : dispatcher de l'administration. Il inclut `admin/controleurs/<page>.php` (seulement si le fichier existe), qui prépare `$d`/`$trad` et rend `admin/templates/<page>.twig` (Twig sans Symfony, extension `TwigGRR` de `include/twiggrr.class.php`). Logique partagée dans `admin/modeles/`. Les droits sont contrôlés dans `admin.php` et à nouveau dans chaque contrôleur (`SecuAccess::CheckAccess($niveau, $back)`).
- `installation/` : installation (`tables.my.sql`, `install_mysql.php`) et mise à jour du schéma (`installation/fonctions/maj.php`).
- `lasso/` (SAML), `outils/`, `verif_auto_grr.php` (tâches automatiques).

### Couche commune (`include/`)

- `mysql.inc.php` : accès base. Toujours utiliser les requêtes préparées : `grr_sql_query($sql, "is", [$id, $nom])`, `grr_sql_query1`, `grr_sql_command`, et `grr_sql_in()` pour les listes `IN (...)`. Tables nommées `TABLE_PREFIX."_entry"`, etc.
- `securite.class.php` : `SecuChaine` (lecture des paramètres avec `GetFormVarSecure($nom, $type, $defaut)`, nettoyage), `SecuAccess` (niveaux de droits, `UserLevel`), `SecuCrypto` (chiffrement de secrets dans les fichiers de config), `SecuCsrf`.
- `settings.class.php` (`Settings::get()` lit la table `_setting`), `functions.inc.php` / `misc.inc.php` (fonctions métier ; `misc.inc.php` contient `$gm_version_grr` et `$gm_version_bdd`), `session.inc.php` (authentification locale, LDAP, CAS, SAML, IMAP), `hook.class.php` (points d'accroche des modules), `language.inc.php`.
- `include/config.inc.php` : options `$gc_*` (debug, mode CSRF…), surchargeables dans `personnalisation/configperso.inc.php`.

## Conventions importantes

- **Évolution du schéma** : ajouter les requêtes dans `execute_maj4()` de `installation/fonctions/maj.php`, dans le bloc de la version en cours (`if (intval($version_old_bdd) < 500000)`), reporter le changement dans `installation/tables.my.sql`, et incrémenter `$gm_version_bdd` dans `include/misc.inc.php` si un nouveau palier est créé.
- **Traductions** : la source unique est `translations/messages.<locale>.yaml` (12 langues + variantes `fr-ca`, `fr-be`, `fr-ch`, `fr-lu` qui ne contiennent que leurs différences, repli sur `fr-fr`). Toute nouvelle clé s'ajoute dans **toutes** les langues. Côté Twig : `{{ 'cle'|trans }}` ou `trad.cle` ; côté PHP : `get_vocab('cle')`. Cache des traductions legacy dans `var/cache/translations/`.
- **Échappement Twig** : le texte saisi est encodé **à la saisie** (`CleanInput` → `htmlspecialchars`) puis affiché avec `|raw`. Pour du code nouveau, lire `docs/securite-affichage-twig.md` : pas de `|raw` par défaut, `|html_sur` pour le HTML riche, `|json_encode|raw` dans un `<script>`. Régénérer `docs/inventaire-raw.md` après avoir touché aux `|raw`.
- **CSRF** : tout formulaire POST contient `{{ csrf_champ() }}` ; les layouts posent la meta `csrf-token` pour les appels AJAX jQuery ; les liens d'action en GET portent `?csrf_jeton=`. Le contrôle central est dans `admin/admin.php` et dans le bootstrap ; une page qui écrit en GET appelle `SecuCsrf::ActiverGarde('<contexte>')`. `$gc_csrf_mode` : 1 = journalisation (« GRR CSRF : » dans le journal PHP), 2 = blocage.
- **Modules** : `personnalisation/modules/<auteur>__<nom>/` (`infos.php`, `installation.php`, `controleur.php`, `admin.php`), branchés via `Hook`. Ce dossier est ignoré par git. Les tables créées par un module se nomment `TABLE_PREFIX."_y_<nom>"`.
- **`personnalisation/`** contient tout ce qui est propre à une installation (connexion, CSS, images, modules, documents) : ne jamais y mettre de code du cœur.
- **Fins de ligne** : `core.autocrlf=true`, fichiers en CRLF dans la copie de travail. Les outils qui réécrivent les fichiers (`sed` de Git Bash) retirent les CR : vérifier `git diff` avant de committer.
- **Branche 4.6.X** : maintenue en parallèle (support). Un correctif de 4.6.X se reporte à la main sur `master`, car les anciens `reservation/controleurs/*.php` sont devenus des contrôleurs de `src/Devome/Grr/Controller/` (par exemple `editentreetrt` → `ReservationEditSubmitController`, `vuereservation` → `ReservationViewController`).
