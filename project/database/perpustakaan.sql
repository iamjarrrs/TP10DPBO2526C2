CREATE DATABASE IF NOT EXISTS perpustakaan_mvvm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perpustakaan_mvvm;

CREATE TABLE authors (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  bio TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  description VARCHAR(255) NOT NULL DEFAULT ''
);
CREATE TABLE books (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  isbn VARCHAR(30) NOT NULL UNIQUE,
  published_year SMALLINT UNSIGNED NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  author_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  CONSTRAINT fk_books_author FOREIGN KEY (author_id) REFERENCES authors(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_books_category FOREIGN KEY (category_id) REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT
);
CREATE TABLE members (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL,
  joined_on DATE NOT NULL
);
CREATE TABLE loans (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  member_id INT UNSIGNED NOT NULL,
  book_id INT UNSIGNED NOT NULL,
  borrowed_on DATE NOT NULL,
  due_on DATE NOT NULL,
  returned_on DATE NULL,
  CONSTRAINT fk_loans_member FOREIGN KEY (member_id) REFERENCES members(id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books(id) ON UPDATE CASCADE ON DELETE RESTRICT
);

INSERT INTO authors (name,email,bio) VALUES
('Pramoedya Ananta Toer','pramoedya@example.test','Penulis Bumi Manusia.'),
('Dee Lestari','dee@example.test','Penulis novel dan musisi.');
INSERT INTO categories (name,description) VALUES
('Novel','Karya fiksi panjang.'),('Sains','Buku ilmu pengetahuan.');
INSERT INTO books (title,isbn,published_year,stock,author_id,category_id) VALUES
('Bumi Manusia','9789799731234',1980,5,1,1),('Filosofi Kopi','9789799625701',2006,3,2,1);
INSERT INTO members (name,email,phone,joined_on) VALUES
('Ayu Pratiwi','ayu@example.test','081234567890','2026-01-10'),('Bima Saputra','bima@example.test','081298765432','2026-02-14');
INSERT INTO loans (member_id,book_id,borrowed_on,due_on,returned_on) VALUES
(1,1,'2026-03-01','2026-03-15',NULL),(2,2,'2026-03-02','2026-03-16','2026-03-10');
