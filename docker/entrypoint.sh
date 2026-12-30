#!/bin/sh
# Démarrage du conteneur GRR : prépare les volumes puis lance Apache (ou la commande demandée).
set -eu

# Droits d'écriture ; un montage qui refuse chown (partage réseau, Docker Desktop) n'empêche pas le démarrage
droits() {
    find "$@" ! -user www-data -exec chown www-data:www-data {} + \
        || echo "GRR : droits non modifiables sur $*, vérifiez que www-data peut y écrire." >&2
}

if [ "${1:-}" = "apache2-foreground" ]; then
    # Fichiers d'origine absents du volume (premier démarrage, ou ajoutés par une nouvelle version) ;
    # un fichier déjà présent n'est jamais remplacé
    tar -C /usr/src/grr-personnalisation -cf - . \
        | tar -C /var/www/html/personnalisation -xf - --skip-old-files --no-same-owner

    droits /var/www/html/personnalisation /var/www/html/export /var/www/html/temp /var/www/html/var

    # Derrière un reverse proxy : adresse réelle du visiteur et HTTPS, seulement si le proxy est déclaré
    conf=/etc/apache2/conf-enabled/grr-proxy.conf
    rm -f "$conf"
    if [ -n "${GRR_TRUSTED_PROXY:-}" ]; then
        {
            echo "RemoteIPHeader X-Forwarded-For"
            echo "RemoteIPInternalProxy $GRR_TRUSTED_PROXY"
            echo 'SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on'
        } > "$conf"
    fi
fi

exec docker-php-entrypoint "$@"
