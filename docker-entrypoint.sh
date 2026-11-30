#!/bin/sh
set -e

# PaaS como Render/Railway injetam a porta em $PORT.
# Localmente (docker run -p 8080:80) usa a 80.
PORT="${PORT:-80}"

sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
