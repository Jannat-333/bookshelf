-- Bookshelf database. Import with phpMyAdmin or: mysql -u root -p < database.sql
CREATE DATABASE IF NOT EXISTS bookshelf CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookshelf;

DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  author VARCHAR(100) NOT NULL,
  genre VARCHAR(50) DEFAULT NULL,
  price DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  year SMALLINT DEFAULT NULL,
  cover_url VARCHAR(500) DEFAULT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin login:  username: admin   password: admin123
INSERT INTO admins (username, password_hash) VALUES ('admin', '$2y$10$mTdc/iHFa.cssjWTUwxWSOMGJ.rBQV7YMBlcFQ3hs4a2bqYhXoMCC');

INSERT INTO books (title, author, genre, price, year, cover_url, description) VALUES
('The Great Gatsby','F. Scott Fitzgerald','Classic',12.99,1925,'https://covers.openlibrary.org/b/isbn/9780743273565-L.jpg','A portrait of the Jazz Age and the hollow glitter of the American Dream.'),
('1984','George Orwell','Dystopian',10.50,1949,'https://covers.openlibrary.org/b/isbn/9780451524935-L.jpg','A chilling vision of surveillance, control and the fragility of truth.'),
('To Kill a Mockingbird','Harper Lee','Classic',11.25,1960,'https://covers.openlibrary.org/b/isbn/9780061120084-L.jpg','Justice and childhood in the Deep South, seen through Scout Finch.'),
('The Hobbit','J.R.R. Tolkien','Fantasy',13.75,1937,'https://covers.openlibrary.org/b/isbn/9780547928227-L.jpg','Bilbo Baggins leaves his quiet hole in the ground for a dragon-guarded treasure.'),
('Pride and Prejudice','Jane Austen','Romance',9.99,1813,'https://covers.openlibrary.org/b/isbn/9780141439518-L.jpg','Wit, manners and misjudgment in Regency England.'),
('Dune','Frank Herbert','Science Fiction',14.99,1965,'https://covers.openlibrary.org/b/isbn/9780441172719-L.jpg','Politics, religion and ecology collide on the desert planet Arrakis.');
