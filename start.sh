#!/usr/bin/env sh
set -e

APP_PORT="${PORT:-80}"

sed -ri "s/Listen 80/Listen ${APP_PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${APP_PORT}>/g" /etc/apache2/sites-available/*.conf

exec apache2-foreground
