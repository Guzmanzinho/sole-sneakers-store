#!/bin/sh
set -eu

if [ "${1:-}" = apache2-foreground ]; then
    : "${APP_KEY:?Configure APP_KEY antes de iniciar a SOLE.}"
    if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
        export APP_URL="$RENDER_EXTERNAL_URL"
    fi

    if [ "${APP_ENV:-production}" = production ]; then
        url="${APP_URL:-}"
        if [ "$url" = "${url#https://}" ] || [ -z "${url#https://}" ]; then
            echo 'APP_URL deve ser um endereço HTTPS em produção.' >&2
            exit 1
        fi
        if [ "${APP_DEBUG:-false}:${SESSION_SECURE_COOKIE:-true}:${SESSION_ENCRYPT:-true}" != false:true:true ]; then
            echo 'Desative APP_DEBUG e proteja os cookies de sessão em produção.' >&2
            exit 1
        fi
        if [ "${DB_CONNECTION:-mysql}" != mysql ] || [ ! -r "${MYSQL_ATTR_SSL_CA:-}" ]; then
            echo 'Configure MySQL com um certificado CA legível em produção.' >&2
            exit 1
        fi
        : "${DB_HOST:?Configure DB_HOST em produção.}"
        : "${DB_DATABASE:?Configure DB_DATABASE em produção.}"
        : "${DB_USERNAME:?Configure DB_USERNAME em produção.}"
        : "${DB_PASSWORD:?Configure DB_PASSWORD em produção.}"
        : "${CLOUDINARY_URL:?Configure CLOUDINARY_URL em produção.}"
    fi

    php artisan package:discover --no-interaction
    php artisan sole:inicializar-chave --no-interaction
    php artisan config:cache --no-interaction
    if [ "${SOLE_RUN_MIGRATIONS:-false}" = true ]; then
        php artisan migrate --force --no-interaction
    fi
    php artisan view:cache --no-interaction
    chown -R www-data:www-data storage bootstrap/cache
    chmod 0640 bootstrap/cache/config.php
fi

exec "$@"
