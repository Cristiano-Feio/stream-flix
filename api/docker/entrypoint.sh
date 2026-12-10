#!/bin/bash
# Starts the API. By the time this runs, docker compose has already:
#   migrate  installed PHP dependencies, ran the migrations and loaded the seed (migrator account)
#   db-init  granted the API account its rights (root)
# This container only knows the API account (api_user_account), which cannot change the schema.
# 1. create JWT keys  2. start Apache
set +e

echo "Starting API container..."

# 1. JWT keys for login tokens (the .pem files are not in git)
php bin/console lexik:jwt:generate-keypair --skip-if-exists

# Cache folder must be writable by Apache
mkdir -p var && chown -R www-data:www-data var

echo "Starting Apache on port 80 (http://localhost:8081 on your machine)..."
exec apache2-foreground
