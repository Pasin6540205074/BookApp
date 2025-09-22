CREATE DATABASE IF NOT EXISTS bookdb;
USE bookdb;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    file_type VARCHAR(50),
    release_date DATE,
    pages INT,
    cover_image VARCHAR(1000)
);

INSERT INTO books (title, author, price, description, file_type, release_date, pages, cover_image)
VALUES
('Clean Code', 'Robert C. Martin', 279.00, 'A Handbook of Agile Software Craftsmanship', 'pdf, epub', '2020-01-01', 464, 'https://cdn-ookbee.okbcdn.net/Books/InterComic/2022/2022091509073362889/Thumbnails/Cover.jpg'),
('The Pragmatic Programmer', 'Andrew Hunt', 189.00, 'Your Journey to Mastery, 20th Anniversary Edition', 'pdf, epub', '2021-03-15', 352, 'https://cdn-ookbee.okbcdn.net/Books/InterComic/2022/2022091508501762885/Thumbnails/Cover.jpg'),
('Design Patterns', 'Erich Gamma', 249.00, 'Elements of Reusable Object-Oriented Software', 'pdf, epub', '2019-06-10', 395, 'https://cdn-ookbee.okbcdn.net/Books/InterComic/2024/20240109061658248734/Thumbnails/Cover.jpg');


-สร้าง user สำหรับ PHP
CREATE USER IF NOT EXISTS 'bookuser'@'%' IDENTIFIED BY 'bookpass';
GRANT ALL PRIVILEGES ON bookdb.* TO 'bookuser'@'%';
FLUSH PRIVILEGES;

