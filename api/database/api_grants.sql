-- ============================================================================
-- RIGHTS OF THE API ACCOUNT (api_user_account)
--
-- The account itself is created by database/init/01-accounts.sql when the
-- database starts for the first time. Its rights are granted here, as root,
-- after the migrations, because a GRANT on a table, column, view or procedure
-- fails if that object does not exist yet. docker compose runs this file
-- through the db-init service, before the API starts. Safe to run more than once.
--
-- Rules:
--   * Only the tables, columns and actions the API code actually uses.
--   * No DDL at all (no CREATE, ALTER, DROP, INDEX, TRIGGER, ...): the schema is
--     changed only by streamflix_migrator.
--   * Passwords and payments only through views and stored procedures:
--       - no right on user_account.password_hash or profile.password_hash
--       - no right on user_account.discount_percentage / discount_valid_until
--       - no right on the subscription and subscription_type tables
--
-- Full justification: docs/database-objects.md
-- ============================================================================

-- Start from nothing, so a right removed from this file is also removed from the database.
REVOKE ALL PRIVILEGES, GRANT OPTION FROM 'api_user_account'@'%';

-- ----------------------------------------------------------------------------
-- Catalogue: read only. The API never changes titles.
-- ----------------------------------------------------------------------------
GRANT SELECT ON streamflixDB.title        TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.film         TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.series       TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.season       TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.episode      TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.subtitles    TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.genre        TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.title_genre  TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.age_category TO 'api_user_account'@'%';

-- ----------------------------------------------------------------------------
-- Accounts: every column EXCEPT password_hash and the discount columns.
-- New accounts are created by sp_register_account, so no INSERT.
-- UPDATE only for verifying the email address and blocking. No DELETE.
-- ----------------------------------------------------------------------------
GRANT SELECT (id, email, roles, is_verified, is_blocked, created_at)
    ON streamflixDB.user_account TO 'api_user_account'@'%';
GRANT UPDATE (is_verified, is_blocked)
    ON streamflixDB.user_account TO 'api_user_account'@'%';

-- ----------------------------------------------------------------------------
-- Profiles: every column EXCEPT password_hash (the PIN). The PIN goes through
-- sp_set_profile_pin and vw_api_profile_pin_status.
-- ----------------------------------------------------------------------------
GRANT SELECT (id, profile_name, image_url, age_category, account_id)
    ON streamflixDB.profile TO 'api_user_account'@'%';
GRANT INSERT (profile_name, image_url, age_category, account_id)
    ON streamflixDB.profile TO 'api_user_account'@'%';
GRANT UPDATE (profile_name, image_url, age_category)
    ON streamflixDB.profile TO 'api_user_account'@'%';
GRANT DELETE ON streamflixDB.profile TO 'api_user_account'@'%';

-- ----------------------------------------------------------------------------
-- Viewing: watch history is never deleted by the API, the watchlist is.
-- ----------------------------------------------------------------------------
GRANT SELECT, INSERT, UPDATE ON streamflixDB.watch_history TO 'api_user_account'@'%';
GRANT SELECT, INSERT, DELETE ON streamflixDB.watchlist     TO 'api_user_account'@'%';

-- ----------------------------------------------------------------------------
-- Invitations: the API creates them. Accepting (and the discount that comes
-- with it) goes through sp_activate_invitation_discount, so no UPDATE.
-- ----------------------------------------------------------------------------
GRANT SELECT, INSERT ON streamflixDB.invitation TO 'api_user_account'@'%';

-- ----------------------------------------------------------------------------
-- One-time tokens (email verification, password recovery).
-- ----------------------------------------------------------------------------
GRANT SELECT, INSERT, UPDATE ON streamflixDB.token TO 'api_user_account'@'%';
GRANT SELECT, INSERT, UPDATE, DELETE ON streamflixDB.password_recovery TO 'api_user_account'@'%';

-- ----------------------------------------------------------------------------
-- Payments: views only (read) ...
-- ----------------------------------------------------------------------------
GRANT SELECT ON streamflixDB.vw_api_subscription_types    TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.vw_api_account_subscriptions TO 'api_user_account'@'%';
GRANT SELECT ON streamflixDB.vw_api_account_discounts     TO 'api_user_account'@'%';
-- ... and procedures (write).
GRANT EXECUTE ON PROCEDURE streamflixDB.sp_create_subscription          TO 'api_user_account'@'%';
GRANT EXECUTE ON PROCEDURE streamflixDB.sp_activate_invitation_discount TO 'api_user_account'@'%';

-- ----------------------------------------------------------------------------
-- Passwords: procedures and one view only.
-- ----------------------------------------------------------------------------
GRANT SELECT ON streamflixDB.vw_api_profile_pin_status TO 'api_user_account'@'%';
GRANT EXECUTE ON PROCEDURE streamflixDB.sp_register_account      TO 'api_user_account'@'%';
GRANT EXECUTE ON PROCEDURE streamflixDB.sp_get_login_credentials TO 'api_user_account'@'%';
GRANT EXECUTE ON PROCEDURE streamflixDB.sp_set_account_password  TO 'api_user_account'@'%';
GRANT EXECUTE ON PROCEDURE streamflixDB.sp_set_profile_pin       TO 'api_user_account'@'%';
