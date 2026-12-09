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

Database user: `SDB_usr`, password: `SDB_secretpwd`.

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

## Stopping and resetting

| Command | What it does |
| --- | --- |
| `Ctrl+C` or `docker compose down` | Stop everything (data is kept) |
| `docker compose down -v` | Stop and delete the database; test data is reloaded on the next start |

## Project structure

```
streamflix/
├── docker-compose.yml       starts the database, API, frontend and phpMyAdmin
├── api/                     Symfony (PHP) backend
│   ├── src/
│   │   ├── Controller/      API endpoints (receive requests, return JSON)
│   │   ├── Service/         business logic; Interface/ holds the interfaces
│   │   ├── Repository/      database queries
│   │   ├── Entity/          database tables as PHP classes
│   │   └── Enum/            fixed lists of values (title type, token type, ...)
│   ├── database/
│   │   ├── migrations/      database schema changes
│   │   └── seed.sql         test data, loaded on first start
│   ├── tests/               Unit/ and Functional/ tests
│   ├── config/              Symfony settings (security, database, services)
│   ├── docker/              Dockerfile and the script that runs when the container starts
│   ├── .env                 settings and keys the API reads (.env.test for tests)
│   ├── composer.json        PHP packages the API uses
│   └── phpunit.xml.dist     test settings
└── frontend/                React app (Vite)
    ├── src/
    │   ├── pages/           one file per screen
    │   ├── components/      shared pieces (header, rows, banner); ui/ has buttons and inputs
    │   ├── api/client.ts    the one place that calls the API
    │   └── context/         login state shared across pages
    ├── docker/              Dockerfile for the frontend container
    ├── index.html           the page the app loads into
    ├── package.json         JavaScript packages the app uses
    └── vite.config.js       dev server settings
```

`.vscode/settings.json` hides files you never edit from the VS Code sidebar: installed packages (`vendor/`, `node_modules/`), caches (`var/`), lock files and Symfony framework files. They still exist and the app needs them. To show one again, remove its line from that file.

## Troubleshooting

- **Containers won't start:** check that Docker Desktop is running and that ports 5173, 8080, 8081 and 3307 are free.
- **API errors right after starting:** the first start is slow; wait for `Starting Apache` in the log.
- **Something else is wrong:** look at the logs with `docker compose logs php` (or `db`, `frontend`), or reset with `docker compose down -v` and start again.

## Credits

UI components are based on [shadcn/ui](https://ui.shadcn.com/) ([MIT license](https://github.com/shadcn-ui/ui/blob/main/LICENSE.md)). Photos are from [Unsplash](https://unsplash.com) ([license](https://unsplash.com/license)).
