-- B2 Small library lending system
-- Import this file in phpMyAdmin into an empty database called "library".

SET NAMES utf8mb4;

-- 1. People who can log in. The role is 'member' or 'admin'.
CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('member', 'admin') NOT NULL DEFAULT 'member',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Shelves of the library. The color is used for the book cover.
CREATE TABLE categories (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  name  VARCHAR(60) NOT NULL UNIQUE,
  color CHAR(7) NOT NULL DEFAULT '#16324f'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. One row is one real book on the shelf.
CREATE TABLE books (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  category_id    INT NOT NULL,
  title          VARCHAR(200) NOT NULL,
  author         VARCHAR(150) NOT NULL,
  published_year SMALLINT NULL,
  cover_image    VARCHAR(100) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. One row is one borrowing. returned_at is NULL while the book is out.
CREATE TABLE loans (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  user_id     INT NOT NULL,
  book_id     INT NOT NULL,
  borrowed_at DATE NOT NULL,
  due_date    DATE NOT NULL,
  returned_at DATE NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Test data -----------------------------------------------------------

INSERT INTO users (id, name, email, password_hash, role) VALUES
(1, 'Library Admin', 'admin@library.test',  '$2y$10$58nMEUOKnY7XrjiixrH2xe8BdIVVr7jJJqEmvlR.EzLy83uMwdj3q', 'admin'),
(2, 'Test Member',   'member@library.test', '$2y$10$unaAK65msJxj3rjmDuEStuwDOK/mA7oYAtOxiop3OYMGMUA9Ddrzy', 'member'),
(3, 'Deniz Kaya',    'deniz@library.test',  '$2y$10$c3.QtWukKPk.CsOzJA5vQeE0GJgpuAl3Z19s9hZ7EhDiy7xb4P5Wm', 'member');

INSERT INTO categories (id, name, color) VALUES
(1, 'Novel',           '#7a2139'),
(2, 'Science',         '#1c5d52'),
(3, 'History',         '#5b4a1f'),
(4, 'Computing',       '#23408e'),
(5, 'Science fiction', '#54306f');

INSERT INTO books (id, category_id, title, author, published_year) VALUES
(1,  1, 'My Name Is Red',                  'Orhan Pamuk',        1998),
(2,  1, 'Madonna in a Fur Coat',           'Sabahattin Ali',     1943),
(3,  1, 'Pride and Prejudice',             'Jane Austen',        1813),
(4,  1, 'Crime and Punishment',            'Fyodor Dostoevsky',  1866),
(5,  2, 'A Brief History of Time',         'Stephen Hawking',    1988),
(6,  2, 'Cosmos',                          'Carl Sagan',         1980),
(7,  2, 'On the Origin of Species',        'Charles Darwin',     1859),
(8,  3, 'Sapiens',                         'Yuval Noah Harari',  2011),
(9,  3, 'The Silk Roads',                  'Peter Frankopan',    2015),
(10, 4, 'Clean Code',                      'Robert C. Martin',   2008),
(11, 4, 'The Pragmatic Programmer',        'Andrew Hunt, David Thomas', 1999),
(12, 4, 'Don''t Make Me Think',            'Steve Krug',         2000),
(13, 5, 'Dune',                            'Frank Herbert',      1965),
(14, 5, 'The Left Hand of Darkness',       'Ursula K. Le Guin',  1969),
(15, 5, 'Foundation',                      'Isaac Asimov',       1951);

-- Sapiens is out, Dune is out and late, Cosmos came back.
INSERT INTO loans (user_id, book_id, borrowed_at, due_date, returned_at) VALUES
(3, 8,  CURDATE() - INTERVAL 4 DAY,  CURDATE() + INTERVAL 10 DAY, NULL),
(3, 13, CURDATE() - INTERVAL 20 DAY, CURDATE() - INTERVAL 6 DAY,  NULL),
(2, 6,  CURDATE() - INTERVAL 30 DAY, CURDATE() - INTERVAL 16 DAY, CURDATE() - INTERVAL 18 DAY);

-- Relations between the tables (foreign keys) -------------------------

ALTER TABLE books
  ADD CONSTRAINT fk_books_category FOREIGN KEY (category_id) REFERENCES categories (id);

ALTER TABLE loans
  ADD CONSTRAINT fk_loans_user FOREIGN KEY (user_id) REFERENCES users (id),
  ADD CONSTRAINT fk_loans_book FOREIGN KEY (book_id) REFERENCES books (id);
