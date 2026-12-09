#!/bin/bash
# Starts the API with zero manual steps:
# 1. install PHP dependencies  2. create JWT keys  3. wait for the database
# 4. run migrations  5. load test data (first start only)  6. start Apache
set +e

echo "Starting API container..."

# 1. PHP dependencies (vendor/ is not in git, so a fresh clone needs this)
if [ ! -f vendor/autoload_runtime.php ]; then
    echo "Installing PHP dependencies (first start, takes a few minutes)..."
    composer install --no-interaction --prefer-dist --no-progress
    if [ ! -f vendor/autoload_runtime.php ]; then
        echo "ERROR: composer install failed - see the messages above."
    fi
else
    echo "PHP dependencies already installed."
fi

# 2. JWT keys for login tokens (the .pem files are not in git)
php bin/console lexik:jwt:generate-keypair --skip-if-exists

# 3. Wait for the database
echo "Waiting for database..."
counter=0
until php bin/console doctrine:query:sql "SELECT 1" > /dev/null 2>&1; do
    if [ $counter -gt 30 ]; then
        echo "Database timeout - starting anyway"
        break
    fi
    echo "   Database not ready, waiting..."
    sleep 2
    counter=$((counter + 1))
done
echo "Database ready!"

# 4. Migrations
echo "Running migrations..."
php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

# 5. Test data, only when the database is still empty
USER_COUNT=$(mysql --skip-ssl -N -s -h db -u "$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE" \
    -e "SELECT COUNT(*) FROM user_account" 2>/dev/null)
# empty or not a number (e.g. table missing) -> treat as 0
case "$USER_COUNT" in ''|*[!0-9]*) USER_COUNT=0 ;; esac

if [ "$USER_COUNT" -lt 1 ]; then
    echo "Loading seed data..."
    mysql --skip-ssl -h db -u "$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE" < database/seed.sql \
        && echo "Seed data loaded." \
        || echo "WARNING: seed data failed to load - check database/seed.sql"
else
    echo "Seed data already present ($USER_COUNT users), skipping."
fi

# Cache folder must be writable by Apache
mkdir -p var && chown -R www-data:www-data var

echo "Starting Apache on port 80 (http://localhost:8081 on your machine)..."
exec apache2-foreground
