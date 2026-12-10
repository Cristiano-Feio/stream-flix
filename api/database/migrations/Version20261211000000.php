<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * The API account (api_user_account) may not touch passwords or payment data directly.
 * These views and procedures are the only way it can:
 *
 *   passwords  -> sp_register_account, sp_get_login_credentials, sp_set_account_password,
 *                 sp_set_profile_pin, vw_api_profile_pin_status
 *   payments   -> vw_api_subscription_types, vw_api_account_subscriptions, vw_api_account_discounts,
 *                 sp_create_subscription (and sp_activate_invitation_discount from the previous migration)
 *
 * The rights themselves are granted in database/api_grants.sql. Justification: docs/database-objects.md.
 */
final class Version20261211000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Views and procedures through which the API account handles passwords and payments';
    }

    // CREATE VIEW / PROCEDURE commit implicitly in MariaDB, so a wrapping transaction means nothing here.
    public function isTransactional(): bool
    {
        return false;
    }

    public function up(Schema $schema): void
    {
        // ------------------------------------------------------------------
        // PAYMENTS: read-only views. Prices are worked out here, in one place.
        // ------------------------------------------------------------------
        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_api_subscription_types AS
            SELECT id                 AS type_id,
                   subscription_type  AS plan,
                   fixed_price        AS price
            FROM subscription_type");

        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_api_account_subscriptions AS
            SELECT s.id                  AS subscription_id,
                   s.user_account_id     AS account_id,
                   st.subscription_type  AS plan,
                   st.fixed_price        AS list_price,
                   CASE WHEN ua.discount_valid_until > NOW() THEN ua.discount_percentage ELSE 0 END AS active_discount_percentage,
                   ROUND(st.fixed_price * (1 - CASE WHEN ua.discount_valid_until > NOW()
                                                    THEN ua.discount_percentage ELSE 0 END / 100), 2) AS price_to_pay,
                   s.started_at          AS started_at,
                   s.expires_at          AS expires_at,
                   (s.expires_at > NOW()) AS is_active
            FROM subscription s
            JOIN subscription_type st ON st.id = s.subscription_type_id
            JOIN user_account ua      ON ua.id = s.user_account_id");

        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_api_account_discounts AS
            SELECT id AS account_id,
                   CASE WHEN discount_valid_until > NOW() THEN discount_percentage ELSE 0 END AS active_discount_percentage,
                   discount_valid_until
            FROM user_account");

        // ------------------------------------------------------------------
        // PASSWORDS: the profile PIN hash never leaves the database, only "has a PIN: yes/no".
        // ------------------------------------------------------------------
        $this->addSql("CREATE OR REPLACE SQL SECURITY DEFINER VIEW vw_api_profile_pin_status AS
            SELECT id                          AS profile_id,
                   account_id                  AS account_id,
                   (password_hash IS NOT NULL) AS has_pin
            FROM profile");

        // ------------------------------------------------------------------
        // PASSWORDS: procedures. Each one touches exactly one account or profile.
        // They refuse anything that is not a bcrypt/argon2 hash, so a plain-text
        // password can never be stored by mistake.
        // ------------------------------------------------------------------
        $this->addSql("CREATE PROCEDURE sp_register_account(
                IN p_email         VARCHAR(150),
                IN p_password_hash VARCHAR(255)
            )
            SQL SECURITY DEFINER
            MODIFIES SQL DATA
            COMMENT 'Creates an account with a hashed password; returns account_id'
            BEGIN
                IF p_password_hash IS NULL
                   OR (p_password_hash NOT LIKE '\$2y\$%' AND p_password_hash NOT LIKE '\$argon2%') THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Password must be hashed (bcrypt or argon2)';
                END IF;

                INSERT INTO user_account (email, password_hash, roles, is_verified, is_blocked, created_at)
                VALUES (p_email, p_password_hash, '[\"ROLE_USER\"]', 0, 0, NOW());

                SELECT LAST_INSERT_ID() AS account_id;
            END");

        // Returns the hash of ONE account, found by email (0 or 1 row). There is no way for the
        // API account to read all hashes at once, so an SQL injection cannot dump them.
        $this->addSql("CREATE PROCEDURE sp_get_login_credentials(
                IN p_email VARCHAR(150)
            )
            SQL SECURITY DEFINER
            READS SQL DATA
            COMMENT 'Returns account_id and password_hash of one account, for password_verify() in PHP'
            BEGIN
                SELECT id AS account_id, password_hash
                FROM user_account
                WHERE email = p_email;
            END");

        $this->addSql("CREATE PROCEDURE sp_set_account_password(
                IN p_account_id    INT,
                IN p_password_hash VARCHAR(255)
            )
            SQL SECURITY DEFINER
            MODIFIES SQL DATA
            COMMENT 'Replaces the password hash of one account'
            BEGIN
                IF p_password_hash IS NULL
                   OR (p_password_hash NOT LIKE '\$2y\$%' AND p_password_hash NOT LIKE '\$argon2%') THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Password must be hashed (bcrypt or argon2)';
                END IF;
                IF NOT EXISTS (SELECT 1 FROM user_account WHERE id = p_account_id) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Account not found';
                END IF;

                UPDATE user_account SET password_hash = p_password_hash WHERE id = p_account_id;
            END");

        // NULL removes the PIN.
        $this->addSql("CREATE PROCEDURE sp_set_profile_pin(
                IN p_profile_id INT,
                IN p_pin_hash   VARCHAR(255)
            )
            SQL SECURITY DEFINER
            MODIFIES SQL DATA
            COMMENT 'Sets (or with NULL removes) the PIN hash of one profile'
            BEGIN
                IF p_pin_hash IS NOT NULL
                   AND p_pin_hash NOT LIKE '\$2y\$%' AND p_pin_hash NOT LIKE '\$argon2%' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'PIN must be hashed (bcrypt or argon2)';
                END IF;
                IF NOT EXISTS (SELECT 1 FROM profile WHERE id = p_profile_id) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Profile not found';
                END IF;

                UPDATE profile SET password_hash = p_pin_hash WHERE id = p_profile_id;
            END");

        // ------------------------------------------------------------------
        // PAYMENTS: the only way for the API to create a subscription.
        // ------------------------------------------------------------------
        $this->addSql("CREATE PROCEDURE sp_create_subscription(
                IN p_account_id INT,
                IN p_type_id    INT,
                IN p_is_trial   TINYINT
            )
            SQL SECURITY DEFINER
            MODIFIES SQL DATA
            COMMENT 'Creates a trial (7 days) or paid (30 days) subscription; returns the new row'
            BEGIN
                DECLARE v_blocked TINYINT;

                IF NOT EXISTS (SELECT 1 FROM subscription_type WHERE id = p_type_id) THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid subscription type';
                END IF;

                SELECT is_blocked INTO v_blocked FROM user_account WHERE id = p_account_id;
                IF v_blocked IS NULL THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Account not found';
                END IF;
                IF v_blocked = 1 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Account is blocked';
                END IF;

                INSERT INTO subscription (created_at, started_at, expires_at, subscription_type_id, user_account_id)
                VALUES (NOW(), NOW(),
                        NOW() + INTERVAL IF(p_is_trial = 1, 7, 30) DAY,
                        p_type_id, p_account_id);

                SELECT * FROM vw_api_account_subscriptions WHERE subscription_id = LAST_INSERT_ID();
            END");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP PROCEDURE IF EXISTS sp_create_subscription');
        $this->addSql('DROP PROCEDURE IF EXISTS sp_set_profile_pin');
        $this->addSql('DROP PROCEDURE IF EXISTS sp_set_account_password');
        $this->addSql('DROP PROCEDURE IF EXISTS sp_get_login_credentials');
        $this->addSql('DROP PROCEDURE IF EXISTS sp_register_account');
        $this->addSql('DROP VIEW IF EXISTS vw_api_profile_pin_status, vw_api_account_discounts, vw_api_account_subscriptions, vw_api_subscription_types');
    }
}
