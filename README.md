
# 🐶 GRR : Gestion et Réservation de Ressources 📅


![GitHub stars](https://img.shields.io/github/stars/JeromeDevome/GRR)
![GitHub forks](https://img.shields.io/github/forks/JeromeDevome/GRR)
![GitHub watchers](https://img.shields.io/github/watchers/JeromeDevome/GRR)
![GitHub followers](https://img.shields.io/github/followers/JeromeDevome?style=social)

![GitHub last commit](https://img.shields.io/github/last-commit/JeromeDevome/GRR)
![GitHub commit activity](https://img.shields.io/github/commit-activity/m/JeromeDevome/GRR)
![GitHub contributors](https://img.shields.io/github/contributors/JeromeDevome/GRR)

![GitHub language count](https://img.shields.io/github/languages/count/JeromeDevome/GRR)
![GitHub repo size](https://img.shields.io/github/repo-size/JeromeDevome/GRR)
![GitHub code size](https://img.shields.io/github/languages/code-size/JeromeDevome/GRR)
![GitHub top language](https://img.shields.io/github/languages/top/JeromeDevome/GRR)
![Symfony](https://img.shields.io/badge/Symfony-7.4-black?logo=symfony)
![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)

![GRR](https://img.shields.io/badge/GRR-Open%20Source-blue)
![GitHub license](https://img.shields.io/github/license/JeromeDevome/GRR)

![Traductions](https://img.shields.io/badge/Languages-12-blue?style=flat-square)
![FR](https://img.shields.io/badge/🇫🇷-FR-blue?style=flat-square)
![EN](https://img.shields.io/badge/🇬🇧-EN-red?style=flat-square)
![ES](https://img.shields.io/badge/🇪🇸-ES-yellow?style=flat-square)
![IT](https://img.shields.io/badge/🇮🇹-IT-green?style=flat-square)
![DE](https://img.shields.io/badge/🇩🇪-DE-black?style=flat-square)
![PT](https://img.shields.io/badge/🇵🇹-PT-darkgreen?style=flat-square)
![EL](https://img.shields.io/badge/🇬🇷-EL-blue?style=flat-square)
![PL](https://img.shields.io/badge/🇵🇱-PL-red?style=flat-square)
![NL](https://img.shields.io/badge/🇳🇱-NL-orange?style=flat-square)
![DA](https://img.shields.io/badge/🇩🇰-DA-red?style=flat-square)
![FI](https://img.shields.io/badge/🇫🇮-FI-blue?style=flat-square)
![SV](https://img.shields.io/badge/🇸🇪-SV-yellow?style=flat-square)

![GitHub Release Date](https://img.shields.io/github/release-date/JeromeDevome/GRR?label=date%20release)
![GitHub release (latest by date)](https://img.shields.io/github/v/release/JeromeDevome/GRR)

![GitHub (Pre-)Release Date](https://img.shields.io/github/release-date-pre/JeromeDevome/GRR?label=date%20pre-releases)
![GitHub release (latest by date including pre-releases)](https://img.shields.io/github/v/release/JeromeDevome/GRR?include_prereleases&label=pre-release)

[![Site GRR](https://img.shields.io/badge/Site-GRR-blue?style=for-the-badge&logo=google-chrome&logoColor=white)](https://grr.devome.com/)
[![Forum GRR](https://img.shields.io/badge/Forum-GRR-orange?style=for-the-badge&logo=discourse&logoColor=white)](https://site.devome.com/fr/grr/forum-grr)
[![Chat Status](https://img.shields.io/discord/484639573243068417.svg?style=for-the-badge)](https://discord.com/channels/484639573243068417/)
[![Documentation](https://img.shields.io/badge/Documentation-GRR-success?style=for-the-badge&logo=readthedocs&logoColor=white)](https://devome.com/GRR/DOC/)


> [!CAUTION]
> Pour toute mise en production, merci de ne pas utiliser directement le code issu des branches, celles-ci pouvant contenir des développements en cours de test ainsi que des librairies destinées uniquement à la compilation.
> Veuillez utiliser exclusivement les versions publiées via les releases.


> [!IMPORTANT]  
> Versions disposant de support et de correctifs: 4.6.X, les versions précédentes doivent être mises à jour.


----------

Installation
-------------

Pour obtenir une description complète de la procédure d'installation, veuillez vous reporter à la [documentation](https://devome.com/GRR/DOC/installation-et-mise-a-jour/installation)

> [!NOTE]  
>**Requiert :**
>
>PHP : >= 8.3.0 && <= 8.5; nécessite au moins les modules php-fileinfo, php-gd, php-intl, php-mbstring, php-mysqli, php-mysqlnd, php-xml, php-zip (*)
> 
>MySQL: >= 5.4 && <= 9.6

Pour une installation simplifiée, décompressez simplement cette archive sur un serveur, et indiquez l'adresse où se trouvent les fichiers extraits dans un navigateur (ex: http://www.monsite.fr/grr).

>Préalables pour l'installation automatisée :
>disposer d'un espace FTP sur un serveur, pour y transférer les fichiers
>disposer d'une base de données MySQL (adresse du serveur MySQL, login, mot de passe)

### Docker (facultatif)

GRR peut aussi être lancé avec Docker, sans changer l'installation classique par FTP : voir [docker/README.md](docker/README.md).

### Migration progressive vers Symfony

Un premier socle Symfony et Twig est disponible sur `/_symfony` (Apache avec `mod_rewrite`). Toutes les URL `app.php?p=...` sont dispatchées vers des contrôleurs Symfony dédiés pour les pages de réservation, dont les plannings `jour`, `semaine`, `semaine_all`, `mois`, `mois_all`, `mois2_all`, `annee` et `annee_all`, ainsi que les pages de réservation, de rapport et d'administration. Les templates sont dans `templates/reservation/`; les modèles partagés sont dans `src/Devome/Grr/Service/Annee.php` et `src/Devome/Grr/LegacyAjax/ReportFunctions.php`. Les endpoints AJAX de réservation sont également exposés par des routes Symfony, avec les anciens chemins maintenus comme alias. Le dossier `reservation/` a été supprimé. La gestion du compte utilisateur (`moncompte`, `changemdp`, `mesreservations`, `mesconnexions` et les listes dynamiques) est servie par Symfony via `app.php?p=account&pc=...`; ses templates sont dans `templates/account/` et son modèle de réservations dans `src/Devome/Grr/Service/AccountReservations.php`. Le dossier `compte/` a aussi été supprimé. Les anciennes URL de compte sont réacheminées par Apache vers Symfony, puis redirigées vers le dispatcher (mod_rewrite requis). `p=index` redirige depuis Symfony vers `index.php`. Les contrôleurs ne dispatchent plus les anciens scripts de page. Les contrôleurs et certains endpoints AJAX réutilisent toutefois le bootstrap commun, les sessions, l'accès aux données et les fonctions métier historiques de GRR afin de préserver le comportement existant : la migration de ces services partagés et des autres points d'entrée n'est donc pas terminée. Une invite d'installation de l'application est également disponible dans les pages GRR, avec installation native lorsque le navigateur la prend en charge et des étapes pour créer un raccourci Windows ou ajouter GRR à l'écran d'accueil Android. L'installation PWA nécessite que le site soit servi en HTTPS (ou sur `localhost`) ; les pages de réservation ne sont pas mises en cache et restent accessibles uniquement avec une connexion réseau. L'installateur et les autres points d'entrée legacy gardent leur fonctionnement actuel ; ne configurez pas encore `public/` comme document root du site GRR. Pour activer les routes Symfony, configurez la variable d'environnement `APP_SECRET` sur le serveur.

`APP_SECRET` est une valeur aléatoire propre à chaque installation. L'assistant d'installation la génère et l'enregistre dans `personnalisation/connect.inc.php` (variable `$appSecret`), d'où elle est lue par `public/index.php` et `bin/console`. Pour une installation manuelle, ajoutez cette ligne en générant la valeur avec `php -r "echo bin2hex(random_bytes(32));"`. Une variable d'environnement `APP_SECRET` définie sur le serveur (par exemple `SetEnv APP_SECRET ...` dans le VirtualHost Apache) reste prioritaire.

Par défaut, GRR s'exécute en production (`APP_ENV=prod`, sans débogage). Sur un poste de développement, ajoutez `$gc_symfonyDebug = 1;` dans `personnalisation/configperso.inc.php` pour passer en `dev` ; ne le faites jamais sur un site public.

La barre de debug Symfony est installée et activée uniquement dans l'environnement `dev`. Activez-la avec `$gc_symfonyDebug = 1;`, ou en définissant `APP_ENV=dev` et `APP_DEBUG=1` dans l'environnement du serveur de développement (prioritaire). Ses routes `/_wdt` et `/_profiler` sont transmises au point d'entrée Symfony ; n'activez pas le mode `dev` en production.

La console Symfony est accessible avec `php bin/console`.

### Internationalisation Symfony

Le composant Translator de Symfony est configuré pour le domaine `messages`, avec les locales `fr-fr`, `en-gb`, `de-de`, `es-es` et `it-it`. Les catalogues `translations/messages.<locale>.yaml` sont la source unique des traductions : les pages servies par Symfony les chargent via le Translator, et les points d'entrée hors Symfony (administration, installation, tâches cron) les lisent via `include/language.inc.php`, avec `fr-fr` comme langue de repli et un cache dans `var/cache/translations/`. Les nouveaux templates Twig peuvent traduire leurs identifiants avec `{{ 'rooms'|trans }}` et leurs paramètres avec `{{ 'pwd_too_short'|trans({'%pass_leng%': 8}) }}`. Les appels legacy à `get_vocab()` utilisent le Translator lorsqu'ils sont servis par Symfony.

Mise à jour
-------------

Vous devez faire une mise à jour classique en suivant la procédure selon votre version actuelle de GRR :
- Version < GRR 4.0.X [Documentation - Mise à jour - Depuis version < 4](https://devome.com/GRR/DOC/installation-et-mise-a-jour/mise-a-jour-depuis-version-less-than-4)
- Version >= GRR 4.0.X [documentation - Mise à jour - Depuis version >= 4](https://devome.com/GRR/DOC/installation-et-mise-a-jour/mise-a-jour-depuis-version-greater-than-4)

En plus de la mise à jour classique, veuillez rendre accessible le dossier "personnalisation" en écriture. C'est désormais dans ce dossier unique que vos personnalisations seront sauvegardées.


Licence
-------------
**GRR** est publié sous les termes de la **GNU General Public Licence**, dont le contenu est disponible dans le fichier "**LICENSE**", en anglais et dans le fichiers "**licence_fr.html**" en français. **GRR** est gratuit, vous pouvez le copier, le distribuer, et le modifier, à condition que chaque partie de **GRR** réutilisée ou modifiée reste sous licence **GNU GPL**. Par ailleurs et dans un soucis d'efficacité, merci de rester en contact avec le développeur de **GRR** pour éventuellement intégrer vos contributions à une distribution ultérieure.

Enfin, **GRR** est livré en l'état sans aucune garantie. Les auteurs de cet outil ne pourront en aucun cas être tenus pour responsables d'éventuels bugs.
**GRR** est une adaptation d'une application **MRBS**.


Remarques concernant la sécurité
-------------------

La sécurisation de **GRR** est dépendante de celle du serveur. Nous vous recommandons d'utiliser un serveur Apache ou Nginx sous Linux, en utilisant le protocole **https** (transferts de données cryptées), et en veillant à toujours utiliser les dernières versions des logiciels impliqués (notamment **Apache/Nginx** et **PHP**).

L'EQUIPE DE DEVELOPPEMENT DE GRR NE SAURAIT EN AUCUN CAS ETRE TENUE POUR RESPONSABLE EN CAS D'INTRUSION EXTERIEURE LIEE A UNE FAIBLESSE DE GRR OU DE SON SUPPORT SERVEUR.

(*) en cas de dysfonctionnement, il est possible que d'autres modules de PHP soient manquants. Merci d'en tenir l'équipe de développement informée.

