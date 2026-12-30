# Image de GRR : Apache + PHP. À construire depuis la racine du dépôt : docker build -f docker/Dockerfile .
ARG PHP_VERSION=8.3
FROM php:${PHP_VERSION}-apache

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions gd imap intl ldap mysqli opcache zip

# Le .htaccess de GRR (réécritures, protection des dossiers) doit être pris en compte
RUN set -eux; \
    mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"; \
    a2enmod deflate headers remoteip rewrite; \
    printf '%s\n' '<Directory /var/www/html>' '    AllowOverride All' '    Require all granted' '</Directory>' > /etc/apache2/conf-available/grr.conf; \
    a2enconf grr

COPY . /var/www/html/
COPY docker/entrypoint.sh /usr/local/bin/grr-entrypoint

# Le code reste à root ; seuls les dossiers où GRR écrit appartiennent à www-data.
# Une copie du contenu d'origine de personnalisation/ sert à compléter un volume vide.
RUN set -eux; \
    chmod +x /usr/local/bin/grr-entrypoint; \
    mkdir -p export temp var/cache var/log; \
    cp -R personnalisation /usr/src/grr-personnalisation; \
    chown -R www-data:www-data export personnalisation temp var

VOLUME ["/var/www/html/personnalisation", "/var/www/html/export"]
ENTRYPOINT ["grr-entrypoint"]
CMD ["apache2-foreground"]
