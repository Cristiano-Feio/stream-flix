-- ============================================
-- STREAMFLIX DATABASE SEED DATA
-- ============================================
-- This file contains test data for development
-- Run this after migrations to populate the database
-- ============================================

-- Clear existing data (optional - comment out if you want to keep existing data)
-- SET FOREIGN_KEY_CHECKS = 0;
-- TRUNCATE TABLE watch_history;
-- TRUNCATE TABLE watchlist;
-- TRUNCATE TABLE subscription;
-- TRUNCATE TABLE profile;
-- TRUNCATE TABLE title;
-- TRUNCATE TABLE user_account;
-- TRUNCATE TABLE subscription_type;
-- TRUNCATE TABLE genre;
-- TRUNCATE TABLE age_category;
-- SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- AGE CATEGORIES
-- ============================================
INSERT INTO age_category (id, name, min_age, max_age) VALUES
(1, 'KIDS', 0, 12),
(2, 'TEENS', 13, 17),
(3, 'ADULTS', 18, 99)
ON DUPLICATE KEY UPDATE name=name;

-- ============================================
-- GENRES
-- ============================================
INSERT INTO genre (id, name) VALUES
(1, 'Action'),
(2, 'Drama'),
(3, 'Comedy'),
(4, 'Thriller'),
(5, 'Horror'),
(6, 'Sci-Fi'),
(7, 'Romance'),
(8, 'Adventure'),
(9, 'Fantasy'),
(10, 'Documentary')
ON DUPLICATE KEY UPDATE name=name;

-- ============================================
-- SUBSCRIPTION TYPES
-- ============================================
INSERT INTO subscription_type (id, subscription_type, fixed_price) VALUES
(1, 'BASIC', 9.99),
(2, 'STANDARD', 14.99),
(3, 'PREMIUM', 19.99)
ON DUPLICATE KEY UPDATE subscription_type=subscription_type;

-- ============================================
-- USER ACCOUNTS (5-10 users)
-- Password for all: "password123" (bcrypt hash)
-- Hash generated with: password_hash('password123', PASSWORD_BCRYPT)
-- ============================================
INSERT INTO user_account (id, email, password_hash, roles, is_verified, is_blocked, created_at) VALUES
(1, 'alice@streamflix.com', '$2y$10$06MYy3PAdesQzLvj3qkfeuLVXpD4RVB8Ldhy6S7FrOeZ8V.wpOCTa', '["ROLE_USER"]', 1, 0, NOW()),
(2, 'bob@streamflix.com', '$2y$10$06MYy3PAdesQzLvj3qkfeuLVXpD4RVB8Ldhy6S7FrOeZ8V.wpOCTa', '["ROLE_USER"]', 1, 0, NOW()),
(3, 'charlie@streamflix.com', '$2y$10$06MYy3PAdesQzLvj3qkfeuLVXpD4RVB8Ldhy6S7FrOeZ8V.wpOCTa', '["ROLE_USER"]', 1, 0, NOW()),
(4, 'diana@streamflix.com', '$2y$10$06MYy3PAdesQzLvj3qkfeuLVXpD4RVB8Ldhy6S7FrOeZ8V.wpOCTa', '["ROLE_USER"]', 1, 0, NOW()),
(5, 'eve@streamflix.com', '$2y$10$06MYy3PAdesQzLvj3qkfeuLVXpD4RVB8Ldhy6S7FrOeZ8V.wpOCTa', '["ROLE_USER"]', 0, 0, NOW()),
(6, 'frank@streamflix.com', '$2y$10$06MYy3PAdesQzLvj3qkfeuLVXpD4RVB8Ldhy6S7FrOeZ8V.wpOCTa', '["ROLE_USER"]', 1, 0, NOW()),
(7, 'grace@streamflix.com', '$2y$10$06MYy3PAdesQzLvj3qkfeuLVXpD4RVB8Ldhy6S7FrOeZ8V.wpOCTa', '["ROLE_USER"]', 1, 0, NOW()),
(8, 'henry@streamflix.com', '$2y$10$06MYy3PAdesQzLvj3qkfeuLVXpD4RVB8Ldhy6S7FrOeZ8V.wpOCTa', '["ROLE_USER"]', 1, 1, NOW())
ON DUPLICATE KEY UPDATE email=email;

-- ============================================
-- PROFILES (10-15 profiles)
-- ============================================
INSERT INTO profile (id, profile_name, password_hash, image_url, age_category, account_id) VALUES
-- Alice's profiles (3)
(1, 'Alice Main', NULL, NULL, 'ADULTS', 1),
(2, 'Kids Profile', NULL, NULL, 'KIDS', 1),
(3, 'Teen Profile', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'TEENS', 1),

-- Bob's profiles (2)
(4, 'Bob', NULL, NULL, 'ADULTS', 2),
(5, 'Bob Jr', NULL, NULL, 'KIDS', 2),

-- Charlie's profiles (2)
(6, 'Charlie', NULL, NULL, 'ADULTS', 3),
(7, 'Charlie Work', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'ADULTS', 3),

-- Diana's profiles (2)
(8, 'Diana', NULL, NULL, 'ADULTS', 4),
(9, 'Family', NULL, NULL, 'KIDS', 4),

-- Eve's profiles (1)
(10, 'Eve', NULL, NULL, 'ADULTS', 5),

-- Frank's profiles (2)
(11, 'Frank', NULL, NULL, 'ADULTS', 6),
(12, 'Frankie', NULL, NULL, 'TEENS', 6),

-- Grace's profiles (2)
(13, 'Grace', NULL, NULL, 'ADULTS', 7),
(14, 'Gracie', NULL, NULL, 'KIDS', 7)
ON DUPLICATE KEY UPDATE profile_name=profile_name;

-- ============================================
-- TITLES (20+ titles - Films and Series)
-- ============================================
INSERT INTO title (id, title_name, title_type, description, available_quality, min_age, tmdb_id, genre_id) VALUES
-- Films
(1, 'The Matrix', 'FILM', 'A computer hacker learns from mysterious rebels about the true nature of his reality and his role in the war against its controllers.', '["HD", "FHD", "4K"]', 16, 603, 1),
(2, 'Fight Club', 'FILM', 'An insomniac office worker and a devil-may-care soapmaker form an underground fight club that evolves into something much bigger.', '["HD", "FHD"]', 18, 550, 2),
(3, 'Inception', 'FILM', 'A thief who steals corporate secrets through dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.', '["HD", "FHD", "4K"]', 13, 27205, 1),
(4, 'The Dark Knight', 'FILM', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests.', '["HD", "FHD", "4K"]', 13, 155, 1),
(5, 'Pulp Fiction', 'FILM', 'The lives of two mob hitmen, a boxer, a gangster and his wife, and a pair of diner bandits intertwine in four tales of violence and redemption.', '["HD", "FHD"]', 18, 680, 2),
(6, 'The Shawshank Redemption', 'FILM', 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.', '["HD", "FHD"]', 13, 278, 2),
(7, 'Forrest Gump', 'FILM', 'The presidencies of Kennedy and Johnson, the Vietnam War, the Watergate scandal and other historical events unfold from the perspective of an Alabama man.', '["HD", "FHD"]', 13, 13, 2),
(8, 'The Godfather', 'FILM', 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.', '["HD", "FHD"]', 18, 238, 2),
(9, 'Interstellar', 'FILM', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.', '["HD", "FHD", "4K"]', 13, 157336, 6),
(10, 'The Avengers', 'FILM', 'Earth\'s mightiest heroes must come together and learn to fight as a team to stop the mischievous Loki.', '["HD", "FHD", "4K"]', 13, 24428, 1),

-- Series
(11, 'Breaking Bad', 'SERIES', 'A high school chemistry teacher turned methamphetamine manufacturer partners with a former student.', '["HD", "FHD"]', 18, 1396, 2),
(12, 'Game of Thrones', 'SERIES', 'Nine noble families fight for control over the lands of Westeros, while an ancient enemy returns after being dormant for millennia.', '["HD", "FHD", "4K"]', 18, 1399, 9),
(13, 'Stranger Things', 'SERIES', 'When a young boy vanishes, a small town uncovers a mystery involving secret experiments, terrifying supernatural forces and one strange little girl.', '["HD", "FHD", "4K"]', 16, 66732, 5),
(14, 'The Office', 'SERIES', 'A mockumentary on a group of typical office workers, where the workday consists of ego clashes, inappropriate behavior, and tedium.', '["HD", "FHD"]', 13, 2316, 3),
(15, 'The Crown', 'SERIES', 'Follows the political rivalries and romance of Queen Elizabeth II\'s reign and the events that shaped the second half of the 20th century.', '["HD", "FHD", "4K"]', 13, 65494, 2),
(16, 'The Mandalorian', 'SERIES', 'The travels of a lone bounty hunter in the outer reaches of the galaxy, far from the authority of the New Republic.', '["HD", "FHD", "4K"]', 13, 82856, 6),
(17, 'The Witcher', 'SERIES', 'Geralt of Rivia, a mutated monster-hunter for hire, journeys toward his destiny in a turbulent world where people often prove more wicked than beasts.', '["HD", "FHD", "4K"]', 18, 71912, 9),
(18, 'Black Mirror', 'SERIES', 'An anthology series exploring a twisted, high-tech multiverse where humanity\'s greatest innovations and darkest instincts collide.', '["HD", "FHD"]', 18, 42009, 6),
(19, 'The Boys', 'SERIES', 'A group of vigilantes set out to take down corrupt superheroes who abuse their superpowers.', '["HD", "FHD", "4K"]', 18, 76479, 1),
(20, 'Chernobyl', 'SERIES', 'In April 1986, an explosion at the Chernobyl nuclear power plant in the Union of Soviet Socialist Republics becomes one of the world\'s worst man-made catastrophes.', '["HD", "FHD", "4K"]', 18, 87108, 2),
(21, 'The Last of Us', 'SERIES', 'After a global pandemic destroys civilization, a hardened survivor takes charge of a 14-year-old girl who may be humanity\'s last hope.', '["HD", "FHD", "4K"]', 18, 100088, 5),
(22, 'House of the Dragon', 'SERIES', 'The Targaryen dynasty is at the absolute apex of its power, with more than 15 dragons under their yoke.', '["HD", "FHD", "4K"]', 18, 94997, 9),
(23, 'Wednesday', 'SERIES', 'Follows Wednesday Addams\' years as a student, when she attempts to master her emerging psychic ability, thwart a killing spree, and solve the mystery.', '["HD", "FHD"]', 13, 119051, 3),
(24, 'Squid Game', 'SERIES', 'Hundreds of cash-strapped players accept a strange invitation to compete in children\'s games. Inside, a tempting prize awaits with deadly high stakes.', '["HD", "FHD", "4K"]', 18, 93405, 4),
(25, 'The Bear', 'SERIES', 'A young chef from the fine dining world returns to Chicago to run his family\'s Italian beef sandwich shop.', '["HD", "FHD"]', 18, 128784, 3)
ON DUPLICATE KEY UPDATE title_name=title_name;

-- ============================================
-- SUBSCRIPTIONS
-- ============================================
INSERT INTO subscription (id, created_at, started_at, expires_at, subscription_type_id, user_account_id) VALUES
(1, '2024-01-01 00:00:00', '2024-01-01 00:00:00', '2024-02-01 00:00:00', 3, 1),
(2, '2024-01-15 00:00:00', '2024-01-15 00:00:00', '2024-02-15 00:00:00', 2, 2),
(3, '2024-01-20 00:00:00', '2024-01-20 00:00:00', '2024-02-20 00:00:00', 1, 3),
(4, '2024-02-01 00:00:00', '2024-02-01 00:00:00', '2024-03-01 00:00:00', 3, 4),
(5, '2024-02-10 00:00:00', '2024-02-10 00:00:00', '2024-03-10 00:00:00', 2, 6),
(6, '2024-02-15 00:00:00', '2024-02-15 00:00:00', '2024-03-15 00:00:00', 1, 7)
ON DUPLICATE KEY UPDATE created_at=created_at;

-- ============================================
-- WATCH HISTORY
-- ============================================
INSERT INTO watch_history (id, watched_at, last_known_position, is_finished, has_user_stopped, profile_id, title_id) VALUES
(1, '2024-01-05 20:30:00', 3600, 1, 0, 1, 1),
(2, '2024-01-10 19:00:00', 1800, 0, 1, 1, 2),
(3, '2024-01-12 21:15:00', 5400, 1, 0, 1, 3),
(4, '2024-01-15 18:45:00', 2400, 0, 1, 4, 1),
(5, '2024-01-20 20:00:00', 7200, 1, 0, 4, 5),
(6, '2024-01-25 19:30:00', 1800, 0, 1, 6, 11),
(7, '2024-02-01 21:00:00', 3600, 1, 0, 6, 12),
(8, '2024-02-05 20:15:00', 900, 0, 1, 8, 13),
(9, '2024-02-10 19:45:00', 4500, 1, 0, 8, 14),
(10, '2024-02-12 18:30:00', 2700, 0, 1, 11, 15),
(11, '2024-02-15 20:00:00', 1800, 0, 1, 13, 16),
(12, '2024-02-18 19:15:00', 5400, 1, 0, 13, 17)
ON DUPLICATE KEY UPDATE watched_at=watched_at;

-- ============================================
-- WATCHLIST
-- ============================================
INSERT INTO watchlist (id, added_at, profile_id, title_id) VALUES
(1, '2024-01-20 10:00:00', 1, 4),
(2, '2024-01-22 11:00:00', 1, 6),
(3, '2024-01-25 12:00:00', 1, 9),
(4, '2024-02-01 10:30:00', 4, 7),
(5, '2024-02-05 11:30:00', 4, 8),
(6, '2024-02-10 12:00:00', 6, 11),
(7, '2024-02-12 10:00:00', 6, 12),
(8, '2024-02-15 11:00:00', 8, 18),
(9, '2024-02-18 12:00:00', 11, 19),
(10, '2024-02-20 10:00:00', 13, 21)
ON DUPLICATE KEY UPDATE added_at=added_at;
