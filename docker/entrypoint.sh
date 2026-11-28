#!/bin/sh
set -eu

if [ "${1:-}" = apache2-foreground ]; then
    : "${APP_KEY:?Configure APP_KEY antes de iniciar a SOLE.}"
    if [ "${APP_ENV:-production}" = production ]; then
        case "${APP_URL:-}" in
            https://*) ;;
            *) echo 'APP_URL deve ser um endereço HTTPS em produção.' >&2; exit 1 ;;
        esac
        if [ "${DB_CONNECTION:-mysql}" = mysql ] && [ ! -r "${MYSQL_ATTR_SSL_CA:-}" ]; then
            echo 'Configure MYSQL_ATTR_SSL_CA com um certificado CA legível.' >&2
            exit 1
        fi
    fi

    php artisan package:discover --no-interaction
    php artisan config:cache --no-interaction
    php artisan view:cache --no-interaction
    chown -R www-data:www-data storage bootstrap/cache
    chmod 0640 bootstrap/cache/config.php
fi

exec "$@"
