#!/bin/sh
set -eu
umask 077

key_file=storage/docker-keys.env
if [ ! -s "$key_file" ]; then
    php -r '
        printf("APP_KEY=base64:%s\n", base64_encode(random_bytes(32)));
        printf("NIK_ENCRYPTION_KEY=%s\n", bin2hex(random_bytes(32)));
        printf("NIK_HMAC_KEY=%s\n", bin2hex(random_bytes(32)));
    ' > "$key_file.tmp"
    mv "$key_file.tmp" "$key_file"
fi

set -a
. "./$key_file"
set +a

touch "$DB_DATABASE"
php artisan migrate --force
if [ ! -f storage/docker-seeded ]; then
    php artisan db:seed --force
    touch storage/docker-seeded
fi

exec php artisan serve --host=0.0.0.0 --port=8000
