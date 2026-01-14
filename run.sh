#!/bin/sh
set -e

echo "Starting application..."

php artisan config:clear
php artisan config:cache

if [ -z "$APP_KEY" ]; then
  php artisan key:generate --force
fi

php artisan migrate --force

echo "Waiting for RabbitMQ at $RABBITMQ_HOST:$RABBITMQ_PORT..."

until php -r "
\$fp = fsockopen(
    getenv('RABBITMQ_HOST'),
    getenv('RABBITMQ_PORT'),
    \$errno,
    \$errstr,
    3
);
if (!\$fp) {
    exit(1);
}
fclose(\$fp);
"; do
  echo 'RabbitMQ not ready, retrying in 3s...'
  sleep 3
done

echo 'RabbitMQ is ready. Starting consumer...'

exec php artisan fcm:consume
