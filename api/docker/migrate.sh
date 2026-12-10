#!/bin/bash
# Runs once per start in the "migrate" service, with the streamflix_migrator account,
# then stops. The API container (php service) starts only after this succeeded and
# never gets the migrator password.
# 1. install PHP dependencies  2. wait for the database  3. run migrations  4. load test data (first start only)
set -e

echo "Migrate: starting..."

# 1. PHP dependencies (vendor/ is not in git, so a fresh clone needs this)
if [ ! -f vendor/autoload_runtime.php ]; then
    echo "Installing PHP dependencies (first start, takes a few minutes)..."
    composer install --no-interaction --prefer-dist --no-progress
else
    echo "PHP dependencies already installed."
fi

# 2. Wait for the database
echo "Waiting for database..."
counter=0
until php bin/console doctrine:query:sql "SELECT 1" > /dev/null 2>&1; do
    if [ $counter -gt 30 ]; then
        echo "ERROR: database not reachable as $MIGRATOR_USER."
        exit 1
    fi
    echo "   Database not ready, waiting..."
    sleep 2
    counter=$((counter + 1))
done
echo "Database ready!"

# 3. Migrations (DATABASE_URL in this container points at the migrator account)
echo "Running migrations..."
php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

# 4. Test data, only when the database is still empty
USER_COUNT=$(mysql --skip-ssl -N -s -h db -u "$MIGRATOR_USER" -p"$MIGRATOR_PASSWORD" "$MARIADB_DATABASE" \
    -e "SELECT COUNT(*) FROM user_account")
if [ "$USER_COUNT" -lt 1 ]; then
    echo "Loading seed data..."
    mysql --skip-ssl -h db -u "$MIGRATOR_USER" -p"$MIGRATOR_PASSWORD" "$MARIADB_DATABASE" < database/seed.sql
    echo "Seed data loaded."
else
    echo "Seed data already present ($USER_COUNT users), skipping."
fi

echo "Migrate: done."
