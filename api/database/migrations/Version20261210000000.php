<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Database objects for employees and business rules:
 * - discount columns on user_account (filled only by the invitation procedure)
 * - views per employee level (junior, mid, senior); the roles that use them are in database/roles.sql
 * - triggers that remove a title from the watchlist once it is fully watched
 * - stored procedure that activates the invitation discount for both accounts in one transaction
 *
 * The full justification is in docs/database-objects.md.
 */
final class Version20261210000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Employee views, watchlist triggers and the invitation discount procedure';
    }

    // CREATE VIEW / TRIGGER / PROCEDURE commit implicitly in MariaDB, so a wrapping transaction means nothing here.
    public function isTransactional(): bool
    {
        return false;
    }

    public function up(Schema $schema): void
    {
        // ------------------------------------------------------------------
        // Discount per account. Written only by sp_activate_invitation_discount.
        // ------------------------------------------------------------------
        $this->addSql("ALTER TABLE user_account
            ADD discount_percentage DECIMAL(5, 2) DEFAULT '0.00' NOT NULL,
            ADD discount_valid_until DATETIME DEFAULT NULL");

        // ------------------------------------------------------------------
        // JUNIOR views: first-line helpdesk. No password hashes, no viewing behaviour, no money.
        // ------------------------------------------------------------------
        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_junior_accounts AS
            SELECT ua.id                  AS account_id,
                   ua.email               AS email,
                   ua.is_verified         AS is_verified,
                   ua.is_blocked          AS is_blocked,
                   DATE(ua.created_at)    AS member_since,
                   (SELECT COUNT(*) FROM profile p WHERE p.account_id = ua.id) AS profile_count,
                   EXISTS (SELECT 1 FROM subscription s
                           WHERE s.user_account_id = ua.id AND s.expires_at > NOW()) AS has_active_subscription
            FROM user_account ua");

        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_junior_catalogue AS
            SELECT t.id          AS title_id,
                   t.title_name  AS title_name,
                   t.title_type  AS title_type,
                   t.min_age     AS min_age,
                   g.name        AS genre
            FROM title t
            LEFT JOIN genre g ON g.id = t.genre_id");

        // ------------------------------------------------------------------
        // MID views: second-line support. Account, profile, viewing and invitation details,
        // but NO financial data (no prices, no discounts, no discount dates).
        // ------------------------------------------------------------------

        // Deliberately simple (one table, no joins or aggregates) so it is updatable:
        // mid-level employees may change is_blocked through it and nothing else (see roles.sql).
        $this->addSql("CREATE OR REPLACE ALGORITHM = MERGE SQL SECURITY DEFINER VIEW vw_mid_account_status AS
            SELECT id AS account_id, email, is_verified, is_blocked
            FROM user_account");

        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_mid_profiles AS
            SELECT p.id            AS profile_id,
                   p.account_id    AS account_id,
                   p.profile_name  AS profile_name,
                   p.age_category  AS age_category
            FROM profile p");

        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_mid_watch_activity AS
            SELECT h.id                   AS watch_history_id,
                   p.account_id           AS account_id,
                   h.profile_id           AS profile_id,
                   h.title_id             AS title_id,
                   t.title_name           AS title_name,
                   h.watched_at           AS watched_at,
                   h.last_known_position  AS last_known_position,
                   h.is_finished          AS is_finished
            FROM watch_history h
            JOIN profile p ON p.id = h.profile_id
            JOIN title t   ON t.id = h.title_id");

        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_mid_watchlist AS
            SELECT w.id          AS watchlist_id,
                   p.account_id  AS account_id,
                   w.profile_id  AS profile_id,
                   w.title_id    AS title_id,
                   t.title_name  AS title_name,
                   w.added_at    AS added_at
            FROM watchlist w
            JOIN profile p ON p.id = w.profile_id
            JOIN title t   ON t.id = w.title_id");

        // Plan name and dates only: the price lives in subscription_type.fixed_price and is left out.
        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_mid_subscriptions AS
            SELECT s.id                    AS subscription_id,
                   s.user_account_id       AS account_id,
                   st.subscription_type    AS plan,
                   s.started_at            AS started_at,
                   s.expires_at            AS expires_at,
                   (s.expires_at > NOW())  AS is_active
            FROM subscription s
            JOIN subscription_type st ON st.id = s.subscription_type_id");

        // discount_valid_until is left out: it is part of the discount, so financial.
        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_mid_invitations AS
            SELECT i.id             AS invitation_id,
                   i.invitor_id     AS inviter_account_id,
                   i.inviter_email  AS inviter_email,
                   i.invitee_id     AS invitee_account_id,
                   i.invitee_email  AS invitee_email,
                   i.status         AS status
            FROM invitation i");

        // ------------------------------------------------------------------
        // SENIOR views: team lead / finance. Prices, discounts and revenue.
        // ------------------------------------------------------------------
        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_senior_subscription_finance AS
            SELECT s.id                       AS subscription_id,
                   ua.id                      AS account_id,
                   ua.email                   AS email,
                   st.subscription_type       AS plan,
                   st.fixed_price             AS list_price,
                   CASE WHEN ua.discount_valid_until > NOW() THEN ua.discount_percentage ELSE 0 END AS active_discount_percentage,
                   ua.discount_valid_until    AS discount_valid_until,
                   ROUND(st.fixed_price * (1 - CASE WHEN ua.discount_valid_until > NOW()
                                                    THEN ua.discount_percentage ELSE 0 END / 100), 2) AS price_to_pay,
                   s.started_at               AS started_at,
                   s.expires_at               AS expires_at,
                   (s.expires_at > NOW())     AS is_active
            FROM subscription s
            JOIN subscription_type st ON st.id = s.subscription_type_id
            JOIN user_account ua      ON ua.id = s.user_account_id");

        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_senior_invitation_discounts AS
            SELECT i.id                        AS invitation_id,
                   i.status                    AS status,
                   i.discount_valid_until      AS discount_valid_until,
                   inviter.id                  AS inviter_account_id,
                   inviter.email               AS inviter_email,
                   inviter.discount_percentage AS inviter_discount_percentage,
                   invitee.id                  AS invitee_account_id,
                   i.invitee_email             AS invitee_email,
                   invitee.discount_percentage AS invitee_discount_percentage
            FROM invitation i
            JOIN user_account inviter      ON inviter.id = i.invitor_id
            LEFT JOIN user_account invitee ON invitee.id = i.invitee_id");

        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_senior_revenue_per_plan AS
            SELECT f.plan                          AS plan,
                   COUNT(*)                        AS active_subscriptions,
                   SUM(f.list_price)               AS gross_monthly_revenue,
                   SUM(f.list_price - f.price_to_pay) AS discount_given,
                   SUM(f.price_to_pay)             AS net_monthly_revenue
            FROM vw_senior_subscription_finance f
            WHERE f.is_active = 1
            GROUP BY f.plan");

        // ------------------------------------------------------------------
        // TRIGGERS: a fully watched title leaves the profile's watchlist.
        // ------------------------------------------------------------------
        // Progress normally arrives as an UPDATE (is_finished goes from 0 to 1).
        $this->addSql("CREATE TRIGGER trg_watch_history_finished_update
            AFTER UPDATE ON watch_history
            FOR EACH ROW
            BEGIN
                IF NEW.is_finished = 1 AND OLD.is_finished = 0 THEN
                    DELETE FROM watchlist
                    WHERE profile_id = NEW.profile_id
                      AND title_id   = NEW.title_id;
                END IF;
            END");

        // A history row can also be written as finished straight away (e.g. an import or a short title).
        $this->addSql("CREATE TRIGGER trg_watch_history_finished_insert
            AFTER INSERT ON watch_history
            FOR EACH ROW
            BEGIN
                IF NEW.is_finished = 1 THEN
                    DELETE FROM watchlist
                    WHERE profile_id = NEW.profile_id
                      AND title_id   = NEW.title_id;
                END IF;
            END");

        // ------------------------------------------------------------------
        // STORED PROCEDURE: accept an invitation and give BOTH accounts the discount, all or nothing.
        // ------------------------------------------------------------------
        $this->addSql("CREATE PROCEDURE sp_activate_invitation_discount(
                IN p_invitation_id      INT,
                IN p_invitee_account_id INT
            )
            SQL SECURITY DEFINER
            MODIFIES SQL DATA
            COMMENT 'Accepts an invitation and activates the discount for inviter and invitee in one transaction'
            BEGIN
                -- The procedure owns its transaction. START TRANSACTION would silently commit a
                -- transaction the caller already has open, so refuse to run inside one.
                IF @@in_transaction = 1 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Call sp_activate_invitation_discount outside a transaction';
                END IF;

                activate: BEGIN
                    DECLARE c_discount_percentage DECIMAL(5, 2) DEFAULT 10.00;
                    DECLARE v_discount_until      DATETIME      DEFAULT NOW() + INTERVAL 2 MONTH;
                    DECLARE v_status              VARCHAR(50);
                    DECLARE v_invitor_id          INT;
                    DECLARE v_invitee_email       VARCHAR(150);
                    DECLARE v_invitation_until    DATETIME;
                    DECLARE v_account_email       VARCHAR(150);
                    DECLARE v_account_blocked     TINYINT;
                    DECLARE v_locked_accounts     INT;

                    -- Any error (including our own SIGNALs below): undo everything, pass the error on.
                    DECLARE EXIT HANDLER FOR SQLEXCEPTION
                    BEGIN
                        ROLLBACK;
                        RESIGNAL;
                    END;

                    SET TRANSACTION ISOLATION LEVEL REPEATABLE READ;
                    START TRANSACTION;

                    -- 1. Lock the invitation row: a second, concurrent call waits here until we commit,
                    --    then sees status ACCEPTED and stops. This prevents a double activation.
                    SELECT status, invitor_id, invitee_email, discount_valid_until
                      INTO v_status, v_invitor_id, v_invitee_email, v_invitation_until
                      FROM invitation
                     WHERE id = p_invitation_id
                       FOR UPDATE;

                    IF v_status IS NULL THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invitation not found';
                    END IF;
                    IF v_status <> 'PENDING' THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invitation is no longer pending';
                    END IF;
                    IF v_invitation_until <= NOW() THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invitation has expired';
                    END IF;
                    IF v_invitor_id = p_invitee_account_id THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'An account cannot accept its own invitation';
                    END IF;

                    -- 2. Lock both account rows in one statement (primary-key order, so two calls
                    --    can never lock them in opposite order and deadlock).
                    SELECT COUNT(*)
                      INTO v_locked_accounts
                      FROM user_account
                     WHERE id IN (v_invitor_id, p_invitee_account_id)
                       FOR UPDATE;

                    IF v_locked_accounts <> 2 THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Inviter or invitee account not found';
                    END IF;

                    SELECT email, is_blocked
                      INTO v_account_email, v_account_blocked
                      FROM user_account
                     WHERE id = p_invitee_account_id;

                    IF v_account_email <> v_invitee_email THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invitee account does not match the invitation email';
                    END IF;
                    IF v_account_blocked = 1 THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invitee account is blocked';
                    END IF;

                    -- 3. The three writes that must succeed or fail together.
                    UPDATE invitation
                       SET status               = 'ACCEPTED',
                           invitee_id           = p_invitee_account_id,
                           discount_valid_until = v_discount_until
                     WHERE id = p_invitation_id;

                    UPDATE user_account
                       SET discount_percentage  = c_discount_percentage,
                           -- never shorten a discount the account already has from an earlier invitation
                           discount_valid_until = GREATEST(COALESCE(discount_valid_until, v_discount_until), v_discount_until)
                     WHERE id IN (v_invitor_id, p_invitee_account_id);

                    COMMIT;
                END activate;
            END");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP PROCEDURE IF EXISTS sp_activate_invitation_discount');
        $this->addSql('DROP TRIGGER IF EXISTS trg_watch_history_finished_insert');
        $this->addSql('DROP TRIGGER IF EXISTS trg_watch_history_finished_update');
        $this->addSql('DROP VIEW IF EXISTS vw_senior_revenue_per_plan, vw_senior_invitation_discounts, vw_senior_subscription_finance');
        $this->addSql('DROP VIEW IF EXISTS vw_mid_invitations, vw_mid_subscriptions, vw_mid_watchlist, vw_mid_watch_activity, vw_mid_profiles, vw_mid_account_status');
        $this->addSql('DROP VIEW IF EXISTS vw_junior_catalogue, vw_junior_accounts');
        $this->addSql('ALTER TABLE user_account DROP discount_percentage, DROP discount_valid_until');
    }
}
