-- ============================================================================
-- DATABASE ACCOUNTS
--
-- MariaDB runs this file once, as root, the first time the database starts
-- (the db service mounts this folder at /docker-entrypoint-initdb.d).
-- To run it again: docker compose down -v && docker compose up --build
--
-- Every program gets its own account, with only the rights it needs:
--
--   streamflix_migrator  runs the migrations and the seed (migrate service).
--                        May change the schema; never used by the running API.
--   api_user_account     the running API (php service). Its table rights are
--                        granted after the migrations by database/api_grants.sql.
--   SDB_usr              developers, through phpMyAdmin or DBeaver. Created by the
--                        MariaDB image from MARIADB_USER in docker-compose.yml.
--   emp_junior/mid/senior employees, see database/roles.sql.
--
-- The passwords are development passwords. In production they come from a
-- secret store, never from a file in git.
-- ============================================================================

-- ----------------------------------------------------------------------------
-- Migrator: may create and change tables, views, triggers and procedures in
-- streamflixDB, and read/write data (the seed, Doctrine's migration table, and
-- as DEFINER of the views and procedures). Granted on the database, so it works
-- before any table exists.
-- No GRANT OPTION and no global rights: it cannot create users or hand out rights.
-- ----------------------------------------------------------------------------
CREATE USER IF NOT EXISTS 'streamflix_migrator'@'%' IDENTIFIED BY 'Migrator_pwd1';

GRANT SELECT, INSERT, UPDATE, DELETE,
      CREATE, ALTER, DROP, INDEX, REFERENCES,
      CREATE VIEW, SHOW VIEW, TRIGGER,
      CREATE ROUTINE, ALTER ROUTINE, EXECUTE
   ON streamflixDB.* TO 'streamflix_migrator'@'%';

-- ----------------------------------------------------------------------------
-- API: created here without any rights. The tables do not exist yet, and a
-- table or column grant needs the object to exist: see database/api_grants.sql.
-- ----------------------------------------------------------------------------
CREATE USER IF NOT EXISTS 'api_user_account'@'%' IDENTIFIED BY 'Api_user_pwd1';
