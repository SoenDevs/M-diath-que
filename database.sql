-- ============================================================================
-- Base de données : Médiathèque (Entraînement CRUD PHP / PDO)
-- Nom de la base : database (conforme au docker-compose.yml)
-- Réimportable à tout moment pour réinitialiser les données.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `database`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `database`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `loans`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `members`;
DROP TABLE IF EXISTS `authors`;
DROP TABLE IF EXISTS `categories`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- Table : categories
-- ----------------------------------------------------------------------------
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table : authors
-- ----------------------------------------------------------------------------
CREATE TABLE `authors` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `last_name` VARCHAR(100) NOT NULL,
  `first_name` VARCHAR(100) NOT NULL,
  `nationality` VARCHAR(80) DEFAULT NULL,
  `birth_year` SMALLINT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table : books
-- ----------------------------------------------------------------------------
CREATE TABLE `books` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `isbn` VARCHAR(30) NOT NULL,
  `publication_year` SMALLINT UNSIGNED DEFAULT NULL,
  `page_count` SMALLINT UNSIGNED DEFAULT NULL,
  `price` DECIMAL(6, 2) DEFAULT NULL,
  `is_available` TINYINT(1) NOT NULL DEFAULT 1,
  `category_id` INT UNSIGNED NOT NULL,
  `author_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_books_isbn` (`isbn`),
  CONSTRAINT `fk_books_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  CONSTRAINT `fk_books_author` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table : members
-- ----------------------------------------------------------------------------
CREATE TABLE `members` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `last_name` VARCHAR(100) NOT NULL,
  `first_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `registered_at` DATE NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_members_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table : loans
-- ----------------------------------------------------------------------------
CREATE TABLE `loans` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `book_id` INT UNSIGNED NOT NULL,
  `member_id` INT UNSIGNED NOT NULL,
  `loan_date` DATE NOT NULL,
  `due_date` DATE NOT NULL,
  `return_date` DATE DEFAULT NULL,
  `is_returned` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_loans_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  CONSTRAINT `fk_loans_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Table : reviews
-- ----------------------------------------------------------------------------
CREATE TABLE `reviews` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `book_id` INT UNSIGNED NOT NULL,
  `member_id` INT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL,
  `comment` TEXT DEFAULT NULL,
  `created_at` DATE NOT NULL,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_reviews_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  CONSTRAINT `fk_reviews_member` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- Seed data
-- ============================================================================

-- Categories (ids 6 & 7 intentionally empty to test deletions)
INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Science-Fiction', 'Récits futuristes, dystopies et voyages spatiaux'),
(2, 'Roman', 'Littérature générale et romans contemporains ou classiques'),
(3, 'Informatique', 'Programmation, bases de données et architecture logicielle'),
(4, 'Bande Dessinée', 'Albums illustrés, comics et romans graphiques'),
(5, 'Histoire', 'Ouvrages historiques et biographies'),
(6, 'Poésie', 'Recueils de poèmes classiques et modernes'),
(7, 'Théâtre', 'Pièces de théâtre classiques et contemporaines');

-- Authors (id 8 intentionally without books to test deletions)
INSERT INTO `authors` (`id`, `last_name`, `first_name`, `nationality`, `birth_year`) VALUES
(1, 'Herbert', 'Frank', 'Américaine', 1920),
(2, 'Orwell', 'George', 'Britannique', 1903),
(3, 'Camus', 'Albert', 'Française', 1913),
(4, 'Martin', 'Robert C.', 'Américaine', 1952),
(5, 'Goscinny', 'René', 'Française', 1926),
(6, 'Asimov', 'Isaac', 'Américaine', 1920),
(7, 'Zweig', 'Stefan', 'Autrichienne', 1881),
(8, 'Beauvoir', 'Simone de', 'Française', 1908);

-- Books (ids 14 & 15 without loans or reviews to test simple deletions)
INSERT INTO `books` (`id`, `title`, `isbn`, `publication_year`, `page_count`, `price`, `is_available`, `category_id`, `author_id`) VALUES
(1, 'Dune', '978-2266320542', 1965, 832, 11.90, 0, 1, 1),
(2, 'Le Messie de Dune', '978-2266320559', 1969, 320, 8.90, 1, 1, 1),
(3, '1984', '978-2070368228', 1949, 438, 9.50, 0, 1, 2),
(4, 'La Ferme des animaux', '978-2070375165', 1945, 160, 7.20, 1, 2, 2),
(5, 'L''Étranger', '978-2070360024', 1942, 186, 8.40, 1, 2, 3),
(6, 'La Peste', '978-2070360420', 1947, 336, 9.80, 0, 2, 3),
(7, 'Clean Code', '978-0132350884', 2008, 464, 42.50, 1, 3, 4),
(8, 'Clean Architecture', '978-0134494166', 2017, 432, 39.90, 0, 3, 4),
(9, 'Astérix le Gaulois', '978-2012101333', 1961, 48, 10.95, 1, 4, 5),
(10, 'Astérix et Cléopâtre', '978-2012101388', 1965, 48, 10.95, 1, 4, 5),
(11, 'Fondation', '978-2070360536', 1951, 256, 8.70, 1, 1, 6),
(12, 'Les Robots', '978-2290055953', 1950, 288, 7.90, 1, 1, 6),
(13, 'Le Joueur d''échecs', '978-2253060246', 1943, 128, 6.50, 1, 2, 7),
(14, 'Le Monde d''hier', '978-2253139034', 1942, 544, 16.50, 1, 5, 7),
(15, 'Fondation et Empire', '978-2070360543', 1952, 288, 8.90, 1, 1, 6);

-- Members (ids 7 & 8 intentionally without loans or reviews)
INSERT INTO `members` (`id`, `last_name`, `first_name`, `email`, `phone`, `registered_at`, `is_active`) VALUES
(1, 'Dupont', 'Alice', 'alice.dupont@mail.fr', '0601020304', '2024-01-15', 1),
(2, 'Martin', 'Lucas', 'lucas.martin@mail.fr', '0605060708', '2024-03-22', 1),
(3, 'Bernard', 'Chloé', 'chloe.bernard@mail.fr', '0611223344', '2024-06-10', 1),
(4, 'Petit', 'Hugo', 'hugo.petit@mail.fr', '0622334455', '2024-09-05', 1),
(5, 'Robert', 'Emma', 'emma.robert@mail.fr', '0633445566', '2025-01-12', 1),
(6, 'Richard', 'Léo', 'leo.richard@mail.fr', '0644556677', '2023-11-03', 0),
(7, 'Durand', 'Manon', 'manon.durand@mail.fr', '0655667788', '2025-02-18', 1),
(8, 'Moreau', 'Théo', 'theo.moreau@mail.fr', '0666778899', '2023-05-20', 0);

-- Loans (mix of active, overdue, recently returned, and old returned loans)
INSERT INTO `loans` (`id`, `book_id`, `member_id`, `loan_date`, `due_date`, `return_date`, `is_returned`) VALUES
(1, 1, 1, DATE_SUB(CURDATE(), INTERVAL 20 DAY), DATE_SUB(CURDATE(), INTERVAL 6 DAY), NULL, 0),
(2, 3, 2, DATE_SUB(CURDATE(), INTERVAL 18 DAY), DATE_SUB(CURDATE(), INTERVAL 4 DAY), NULL, 0),
(3, 6, 3, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 9 DAY), NULL, 0),
(4, 8, 4, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 11 DAY), NULL, 0),
(5, 2, 1, '2024-02-10', '2024-02-24', '2024-02-20', 1),
(6, 5, 2, '2024-04-01', '2024-04-15', '2024-04-14', 1),
(7, 7, 3, '2024-07-12', '2024-07-26', '2024-07-25', 1),
(8, 9, 4, '2024-10-05', '2024-10-19', '2024-10-18', 1),
(9, 11, 5, '2025-01-20', '2025-02-03', '2025-02-01', 1),
(10, 13, 6, '2023-12-01', '2023-12-15', '2023-12-12', 1);

-- Reviews (mix of ratings 1-5, visible and hidden)
INSERT INTO `reviews` (`id`, `book_id`, `member_id`, `rating`, `comment`, `created_at`, `is_visible`) VALUES
(1, 1, 1, 5, 'Un chef-d''œuvre incontournable de la science-fiction.', '2025-01-10', 1),
(2, 1, 2, 4, 'Très riche, un peu long à démarrer mais passionnant.', '2025-01-15', 1),
(3, 3, 2, 5, 'Terrifiant de réalisme, à lire absolument.', '2025-01-18', 1),
(4, 5, 3, 4, 'Style épuré et marquant.', '2025-02-01', 1),
(5, 7, 4, 5, 'Indispensable pour écrire du code propre et maintenable.', '2025-02-05', 1),
(6, 7, 1, 1, 'Trop théorique à mon goût.', '2025-02-07', 1),
(7, 9, 5, 5, 'Toujours aussi drôle !', '2025-02-10', 1),
(8, 11, 5, 4, 'Excellente intrigue galactique.', '2025-02-12', 1),
(9, 3, 6, 1, 'Commentaire hors-sujet à modérer.', '2024-11-20', 0),
(10, 6, 4, 2, 'Avis masqué temporairement.', '2024-12-05', 0);
