-- ============================================================================
-- STREAMFLIX EMPLOYEE ROLES
--
-- Runs as root (CREATE ROLE / CREATE USER need a global privilege the app user
-- SDB_usr does not have, and should not have). It runs after the migrations,
-- because a GRANT on a view fails if the view does not exist yet.
-- docker compose runs it automatically through the db-init service.
-- Safe to run more than once.
--
-- Least privilege:
--   * No role gets any right on a base table. Every role works only through views
--     (and the senior role through one stored procedure). The views and the
--     procedure run with SQL SECURITY DEFINER, so the rights on the tables belong
--     to the definer, not to the employee.
--   * The roles build on each other: senior = mid + finance, mid = junior + more.
--   * The only write rights are: UPDATE of one column (is_blocked) through one
--     view for mid, and EXECUTE of one procedure for senior.
--
-- The full justification is in docs/database-objects.md.
-- ============================================================================

-- ----------------------------------------------------------------------------
-- Roles
-- ----------------------------------------------------------------------------
CREATE ROLE IF NOT EXISTS streamflix_junior;
CREATE ROLE IF NOT EXISTS streamflix_mid;
CREATE ROLE IF NOT EXISTS streamflix_senior;

-- ----------------------------------------------------------------------------
-- Junior: first-line helpdesk, read only.
-- Can look up an account (status, number of profiles, has a subscription yes/no)
-- and the catalogue. Sees no viewing behaviour and no money.
-- ----------------------------------------------------------------------------
GRANT SELECT ON streamflixDB.vw_junior_accounts  TO streamflix_junior;
GRANT SELECT ON streamflixDB.vw_junior_catalogue TO streamflix_junior;

-- ----------------------------------------------------------------------------
-- Mid-level: second-line support. Everything junior has, plus profiles,
-- viewing activity, watchlists, subscription plans/dates and invitations.
-- NO financial data: none of these views has a price or discount column.
-- May block or unblock an account, and change nothing else.
-- ----------------------------------------------------------------------------
GRANT streamflix_junior TO streamflix_mid;

GRANT SELECT ON streamflixDB.vw_mid_account_status  TO streamflix_mid;
GRANT UPDATE (is_blocked) ON streamflixDB.vw_mid_account_status TO streamflix_mid;
GRANT SELECT ON streamflixDB.vw_mid_profiles        TO streamflix_mid;
GRANT SELECT ON streamflixDB.vw_mid_watch_activity  TO streamflix_mid;
GRANT SELECT ON streamflixDB.vw_mid_watchlist       TO streamflix_mid;
GRANT SELECT ON streamflixDB.vw_mid_subscriptions   TO streamflix_mid;
GRANT SELECT ON streamflixDB.vw_mid_invitations     TO streamflix_mid;

-- ----------------------------------------------------------------------------
-- Senior: team lead / finance. Everything mid has, plus prices, discounts and
-- revenue, and may activate an invitation discount by hand (for example after
-- a complaint). Only through the procedure, so the business rules always apply.
-- ----------------------------------------------------------------------------
GRANT streamflix_mid TO streamflix_senior;

GRANT SELECT ON streamflixDB.vw_senior_subscription_finance TO streamflix_senior;
GRANT SELECT ON streamflixDB.vw_senior_invitation_discounts TO streamflix_senior;
GRANT SELECT ON streamflixDB.vw_senior_revenue_per_plan     TO streamflix_senior;
GRANT EXECUTE ON PROCEDURE streamflixDB.sp_activate_invitation_discount TO streamflix_senior;

-- ----------------------------------------------------------------------------
-- Example employee accounts (development only).
-- In production every employee gets a personal account with the right role,
-- so actions can be traced back to a person; these three are for testing.
-- ----------------------------------------------------------------------------
CREATE USER IF NOT EXISTS 'emp_junior'@'%' IDENTIFIED BY 'Junior_pwd1';
CREATE USER IF NOT EXISTS 'emp_mid'@'%'    IDENTIFIED BY 'Mid_pwd1';
CREATE USER IF NOT EXISTS 'emp_senior'@'%' IDENTIFIED BY 'Senior_pwd1';

GRANT streamflix_junior TO 'emp_junior'@'%';
GRANT streamflix_mid    TO 'emp_mid'@'%';
GRANT streamflix_senior TO 'emp_senior'@'%';

-- Active on login, so employees do not have to run SET ROLE themselves.
SET DEFAULT ROLE streamflix_junior FOR 'emp_junior'@'%';
SET DEFAULT ROLE streamflix_mid    FOR 'emp_mid'@'%';
SET DEFAULT ROLE streamflix_senior FOR 'emp_senior'@'%';
