# Streamflix

A streaming platform: a Symfony API with a React frontend, running in Docker.

## Getting started

You only need **[Docker Desktop](https://www.docker.com/products/docker-desktop)**, and it must be running.

```
git clone <repository-url>
cd streamflix
docker compose up --build
```

The first start takes a few minutes. Docker installs everything, creates the JWT login keys, runs the migrations and loads the test data. It is ready when the log shows `Starting Apache` and `Local: http://localhost:5173`.

Then open **http://localhost:5173** and log in with `alice@streamflix.com` / `password123`.

## Addresses

| What | Where |
| --- | --- |
| Frontend | http://localhost:5173 |
| API | http://localhost:8081/api |
| API documentation | http://localhost:8081/api/openapi.json |
| phpMyAdmin | http://localhost:8080 |
| Database (DBeaver, DataGrip) | `localhost:3307`, database `streamflixDB` |

Database user for you (phpMyAdmin, DBeaver): `SDB_usr`, password: `SDB_secretpwd`.

## Database accounts

Each program connects with its own account and only the rights it needs. See section 6 of [docs/database-objects.md](docs/database-objects.md).

| Account | Password | Used by |
| --- | --- | --- |
| `SDB_usr` | `SDB_secretpwd` | you, in phpMyAdmin or DBeaver |
| `api_user_account` | `Api_user_pwd1` | the running API: no schema changes, passwords and payments only through views and procedures |
| `streamflix_migrator` | `Migrator_pwd1` | the `migrate` service: migrations and test data |

On start, docker compose runs `db` → `migrate` (runs the migrations and loads the test data, then stops) → `db-init` (grants rights, then stops) → `php` (the API).

The API account cannot change the schema, so run migration commands in the `migrate` service:

```
docker compose run --rm migrate                                              # run new migrations
docker compose run --rm --entrypoint "" migrate php bin/console make:migration  # generate a migration
```

## Test accounts

All accounts use the password `password123`.

| Email | Notes |
| --- | --- |
| alice@streamflix.com | verified, 3 profiles |
| bob@streamflix.com | verified, 2 profiles |
| charlie@streamflix.com | verified, 2 profiles |
| diana@streamflix.com | verified, 2 profiles |
| eve@streamflix.com | not verified, 1 profile |
| frank@streamflix.com | verified, 2 profiles |
| grace@streamflix.com | verified, 2 profiles |
| henry@streamflix.com | blocked, login is refused |

## Employee database accounts

Employees connect to the database (`localhost:3307`) with their own account. Each account has a role that only allows views, never the tables themselves. See [docs/database-objects.md](docs/database-objects.md) for the views, triggers, stored procedure and the reasoning behind them.

| User | Password | Role | Can |
| --- | --- | --- | --- |
| `emp_junior` | `Junior_pwd1` | junior | read account status and the catalogue |
| `emp_mid` | `Mid_pwd1` | mid-level | also read profiles, viewing activity, watch lists, plans and invitations (no prices or discounts); block or unblock accounts |
| `emp_senior` | `Senior_pwd1` | senior | also read prices, discounts and revenue; activate an invitation discount |

## Stopping and resetting

| Command | What it does |
| --- | --- |
| `Ctrl+C` or `docker compose down` | Stop everything (data is kept) |
| `docker compose down -v` | Stop and delete the database; accounts and test data are recreated on the next start |

## Project structure

This is exactly what the VS Code sidebar shows, in the same order (folders first, then files, A to Z).

```
streamflix/
├── .vscode/                    editor settings (hides files you never edit, see below)
├── api/                        Symfony (PHP) backend
│   ├── config/                 Symfony settings
│   │   ├── packages/           settings per package (security, database, mail, ...)
│   │   ├── routes.yaml         tells Symfony to find routes in src/Controller
│   │   └── services.yaml       how services get their dependencies
│   ├── database/
│   │   ├── init/               creates the migrator and API accounts (runs once, on the very first start)
│   │   ├── migrations/         database schema changes, views, triggers and stored procedures
│   │   ├── api_grants.sql      rights of the API account (run as root by db-init)
│   │   ├── roles.sql           employee roles and accounts (run as root by db-init)
│   │   └── seed.sql            test data, loaded on first start
│   ├── docker/                 Dockerfile, its ignore list, entrypoint.sh (starts the API) and migrate.sh (migrations + test data)
│   ├── src/
│   │   ├── Controller/         API endpoints (receive requests, return JSON)
│   │   ├── Entity/             database tables as PHP classes
│   │   ├── Enum/               fixed lists of values (title type, token type, ...)
│   │   ├── EventListener/      keeps Doctrine's schema tools aware of columns the API may not read
│   │   ├── Repository/         database queries
│   │   └── Service/            business logic; Interface/ holds the interfaces, Exception/ the exceptions
│   ├── tests/
│   │   ├── Functional/         tests that call the API endpoints
│   │   ├── Unit/               tests for single services
│   │   └── bootstrap.php       test setup
│   ├── .env                    settings and keys the API reads
│   ├── .env.test               extra settings used only when running tests
│   ├── composer.json           PHP packages the API uses
│   └── phpunit.xml.dist        test settings
├── docs/
│   └── database-objects.md     database views, roles, triggers and procedure, and why
├── frontend/                   React app (Vite)
│   ├── docker/                 Dockerfile and its ignore list for the frontend
│   ├── src/
│   │   ├── api/client.ts       the one place that calls the API
│   │   ├── components/         shared pieces (header, rows, banner); ui/ has buttons and inputs
│   │   ├── context/            login state shared across pages
│   │   ├── pages/              one file per screen
│   │   ├── App.tsx             the routes: which page shows for which URL
│   │   ├── index.css           all styling
│   │   └── main.tsx            starts the app
│   ├── index.html              the page the app loads into
│   ├── package.json            JavaScript packages the app uses
│   └── vite.config.js          dev server settings
├── .gitignore                  files git leaves out
├── docker-compose.yml          starts the database, migrations, rights, API, frontend and phpMyAdmin
└── README.md
```

`.vscode/settings.json` hides files you never edit from the sidebar: installed packages (`vendor/`, `node_modules/`), caches (`var/`), lock files, the generated JWT keys and Symfony framework files (`bin/`, `public/`, `Kernel.php`, ...). They still exist and the app needs them. To show one again, remove its line from that file.

## Troubleshooting

- **Containers won't start:** check that Docker Desktop is running and that ports 5173, 8080, 8081 and 3307 are free.
- **API errors right after starting:** the first start is slow; wait for `Starting Apache` in the log.
- **API says `Access denied for user 'api_user_account'`:** the database was created before the separate accounts existed. Reset it once with `docker compose down -v` and start again.
- **Something else is wrong:** look at the logs with `docker compose logs php` (or `migrate`, `db-init`, `db`, `frontend`), or reset with `docker compose down -v` and start again.

## Credits

UI components are based on [shadcn/ui](https://ui.shadcn.com/) ([MIT license](https://github.com/shadcn-ui/ui/blob/main/LICENSE.md)). Photos are from [Unsplash](https://unsplash.com) ([license](https://unsplash.com/license)).
