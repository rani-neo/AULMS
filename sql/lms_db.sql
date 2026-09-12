/* ============================================================
   AULMS DATABASE SCRIPT
   Part 3 – Task 1
   Student: Rashmi Rani
   ============================================================ */

-- -------------------------------------------------------------
-- 1. CREATE DATABASE
-- -------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS lms_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE lms_db;

-- -------------------------------------------------------------
-- 2. CREATE TABLES
-- -------------------------------------------------------------

/* -----------------------------
   Table: users
------------------------------ */
CREATE TABLE users (
  MemberID        INT(11) NOT NULL AUTO_INCREMENT,
  MemberType      ENUM('Member','Admin') NOT NULL DEFAULT 'Member',
  FirstName       VARCHAR(20) NOT NULL,
  LastName        VARCHAR(20) NOT NULL,
  EmailAddress    VARCHAR(50) NOT NULL,
  PasswordMD5Hash CHAR(32) NOT NULL,
  PRIMARY KEY (MemberID),
  UNIQUE KEY EmailAddress (EmailAddress)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* -----------------------------
   Table: books
------------------------------ */
CREATE TABLE books (
  BookID     INT(11) NOT NULL AUTO_INCREMENT,
  ISBN       VARCHAR(20) NOT NULL,
  cover      VARCHAR(255) DEFAULT NULL,
  BookTitle  VARCHAR(30) NOT NULL,
  Author     VARCHAR(30) NOT NULL,
  Publisher  VARCHAR(30) NOT NULL,
  Language   ENUM('English','French','German','Mandarin','Japanese','Russian','Other')
               NOT NULL DEFAULT 'English',
  Category   ENUM('Fiction','Non-fiction','Reference')
               NOT NULL DEFAULT 'Fiction',
  PRIMARY KEY (BookID),
  UNIQUE KEY ISBN (ISBN)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/* -----------------------------
   Table: bookstatus
------------------------------ */
CREATE TABLE bookstatus (
  BookStatusID INT(11) NOT NULL AUTO_INCREMENT,
  BookID       INT(11) NOT NULL,
  MemberID     INT(11) DEFAULT NULL,
  Status       ENUM('Available','Onloan','Deleted') NOT NULL DEFAULT 'Available',
  AppliedDate  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  PRIMARY KEY (BookStatusID),
  KEY bs_book_fk   (BookID),
  KEY bs_member_fk (MemberID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -------------------------------------------------------------
-- 3. INSERT SAMPLE DATA
-- -------------------------------------------------------------

/* -----------------------------
   Insert Sample Users
------------------------------ */
INSERT INTO users (MemberID, MemberType, FirstName, LastName, EmailAddress, PasswordMD5Hash)
VALUES
(1,  'Admin',  'Rashmi', 'Rani',  'admin@aulms.local', '0e7517141fb53f21ee439b355b5a1d0a'),
(13, 'Member', 'Ishaan', 'Kumar', 'ishaan@gmail.com',  '4a146907e7f651b3d44abc5b3e8f31f0');

/* -----------------------------
   Insert Sample Books
------------------------------ */
INSERT INTO books (BookID, ISBN, cover, BookTitle, Author, Publisher, Language, Category)
VALUES
(12, 'DUMMY-ISBN',       'dummy.png',             'Deleted Placeholder', 'Unknown',        'Unknown',     'English', 'Fiction'),
(13, '9780140449174',    'anna_karenina.png',     'Anna Karenina',       'Leo Tolstoy',    'Penguin Books','English', 'Fiction'),
(14, '9780141439563',    'great_expectations.png','Great Expectations',  'Charles Dickens','Penguin Books','English', 'Fiction'),
(15, '9780199601080',    'oxford_dictionary.png', 'Oxford Dictionary',   'Oxford Press',   'OUP',          'English', 'Reference'),
(16, '978-0142437148',   'tale_of_genji.png',     'The tale of genji',   'Murasaki Shikibu','kinokuniya', 'Japanese', 'Fiction');

/* -----------------------------
   Insert Sample Book Status
------------------------------ */
INSERT INTO bookstatus (BookStatusID, BookID, MemberID, Status, AppliedDate)
VALUES
(21, 13, 13,  'Available', '2025-11-22 18:30:39'),
(23, 16, NULL,'Available', '2025-11-23 15:45:23'),
(25, 12, NULL,'Deleted',   '2025-11-24 13:29:15'),
(26, 12, NULL,'Deleted',   '2025-11-24 13:29:17'),
(27, 14, NULL,'Deleted',   '2025-11-24 13:30:57');

-- -------------------------------------------------------------
-- 4. UPDATE AUTO-INCREMENTS
-- -------------------------------------------------------------
ALTER TABLE books
  MODIFY BookID INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

ALTER TABLE bookstatus
  MODIFY BookStatusID INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

ALTER TABLE users
  MODIFY MemberID INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

-- -------------------------------------------------------------
-- 5. ADD FOREIGN KEY CONSTRAINTS
-- -------------------------------------------------------------
ALTER TABLE bookstatus
  ADD CONSTRAINT fk_bookstatus_book
    FOREIGN KEY (BookID) REFERENCES books(BookID),
  ADD CONSTRAINT fk_bookstatus_member
    FOREIGN KEY (MemberID) REFERENCES users(MemberID) ON DELETE SET NULL;

-- END OF SCRIPT
/* ============================================================ */
