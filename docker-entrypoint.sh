#!/bin/sh

# Replace localhost/127.0.0.1 with docker service names in .env if running in container
if [ -f .env ]; then
    sed -i "s/DB_HOST=127.0.0.1/DB_HOST=db/g" .env
    sed -i "s/REDIS_HOST=127.0.0.1/REDIS_HOST=redis/g" .env
    sed -i "s/DB_PORT=8889/DB_PORT=3306/g" .env
fi

# Clear config cache to be safe
php artisan config:clear

# Execute the original command
exec "$@"
