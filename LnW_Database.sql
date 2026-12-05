DROP DATABASE IF EXISTS lnw;
CREATE DATABASE lnw;
USE lnw;

CREATE TABLE users (
    userID INT(10) PRIMARY KEY AUTO_INCREMENT,
    userName VARCHAR(100) NOT NULL UNIQUE,
    userEmail VARCHAR(100) NOT NULL UNIQUE,
    userPassword VARCHAR(100) NOT NULL,
    userRole VARCHAR(20) NOT NULL
);

CREATE TABLE brands (
    brandID INT(10) PRIMARY KEY AUTO_INCREMENT,
    brandName VARCHAR(100) NOT NULL,
    brandOrigin VARCHAR(100) NOT NULL
);

CREATE TABLE products (
    productID INT(10) PRIMARY KEY AUTO_INCREMENT,
    brandID INT(10) NOT NULL,
    productName VARCHAR(100) NOT NULL,
    productDescription VARCHAR(255),
    productPrice INT(10) NOT NULL,
    productStock INT(10) NOT NULL,
    productImage VARCHAR(255) NOT NULL,
    FOREIGN KEY (brandID) REFERENCES brands(brandID)
);

CREATE TABLE carts (
    userID INT(10) NOT NULL,
    productID INT(10) NOT NULL,
    quantity INT(10) NOT NULL,
    PRIMARY KEY (userID, productID),
    FOREIGN KEY (userID) REFERENCES users(userID) ON DELETE CASCADE,
    FOREIGN KEY (productID) REFERENCES products(productID) ON DELETE CASCADE
);

-- shippingAddress pakai varchar karena isinya alamat
CREATE TABLE transactions (
    transactionID INT(10) PRIMARY KEY AUTO_INCREMENT,
    userID INT(10) NOT NULL,
    transactionDate DATE NOT NULL,
    totalAmount INT(10) NOT NULL,
    shippingAddress VARCHAR(255) NOT NULL,
    FOREIGN KEY (userID) REFERENCES users(userID)
);

CREATE TABLE transactiondetails (
    transactionID INT(10) NOT NULL,
    productID INT(10) NOT NULL,
    quantity INT(10) NOT NULL,
    subtotalPrice INT(10) NOT NULL,
    PRIMARY KEY (transactionID, productID),
    FOREIGN KEY (transactionID) REFERENCES transactions(transactionID) ON DELETE CASCADE,
    FOREIGN KEY (productID) REFERENCES products(productID)
);

-- password admin: admin123, password member: member123
INSERT INTO users (userName, userEmail, userPassword, userRole) VALUES
('admin', 'admin@gmail.com', '$2y$12$L5aAZMHeoGIbS8o2yFl43uLaaPNtsg46K24FtdxTnOmAfjoxMTLO.', 'Admin'),
('member', 'member@gmail.com', '$2y$12$1ImiR0oWV/jiUxoNHrSKYetRqeskUhgd5kZ9VS4mTiNK86qJP9WyG', 'Member'),
('rachel', 'rachel@gmail.com', '$2y$12$1ImiR0oWV/jiUxoNHrSKYetRqeskUhgd5kZ9VS4mTiNK86qJP9WyG', 'Member');

INSERT INTO brands (brandName, brandOrigin) VALUES
('Chanel', 'France'),
('Dior', 'France'),
('Tom Ford', 'United States'),
('Jo Malone', 'United Kingdom'),
('Le Labo', 'United States'),
('Byredo', 'Sweden');

INSERT INTO products (brandID, productName, productDescription, productPrice, productStock, productImage) VALUES
(1, 'Bleu de Chanel', 'Parfum dengan aroma woody dan citrus, cocok dipakai sehari-hari.', 2650000, 15, 'images/bleu_de_chanel.jpg'),
(1, 'Coco Mademoiselle', 'Aroma floral segar dengan sentuhan jeruk dan mawar.', 2800000, 10, 'images/coco_mademoiselle.jpg'),
(2, 'Sauvage', 'Wangi segar dari bergamot dengan base ambroxan.', 2100000, 20, 'images/sauvage.jpg'),
(2, 'Miss Dior', 'Parfum floral dengan peony dan rose.', 2350000, 12, 'images/miss_dior.jpg'),
(3, 'Oud Wood', 'Aroma oud yang hangat dengan campuran kayu dan rempah.', 4200000, 8, 'images/oud_wood.jpg'),
(3, 'Black Orchid', 'Wangi gelap dan mewah, cocok untuk malam hari.', 3100000, 9, 'images/black_orchid.jpg'),
(4, 'Wood Sage & Sea Salt', 'Aroma laut dan sage yang ringan.', 2450000, 14, 'images/wood_sage.jpg'),
(4, 'English Pear & Freesia', 'Wangi buah pir dan bunga freesia.', 2450000, 11, 'images/english_pear.jpg'),
(5, 'Santal 33', 'Aroma sandalwood dengan sedikit leather.', 3850000, 6, 'images/santal_33.jpg'),
(6, 'Gypsy Water', 'Campuran bergamot, pinus, dan vanilla.', 3600000, 5, 'images/gypsy_water.jpg'),
(6, 'Mojave Ghost', NULL, 2900000, 0, 'images/mojave_ghost.jpg');

INSERT INTO carts (userID, productID, quantity) VALUES
(2, 3, 1),
(2, 7, 2),
(3, 9, 1);

INSERT INTO transactions (userID, transactionDate, totalAmount, shippingAddress) VALUES
(2, '2026-11-20', 7400000, 'Jl. Kebon Jeruk Raya No. 27, Jakarta Barat'),
(2, '2026-11-28', 4200000, 'Jl. Kebon Jeruk Raya No. 27, Jakarta Barat'),
(3, '2026-12-01', 6300000, 'Jl. Raya Kelapa Dua No. 10, Tangerang');

INSERT INTO transactiondetails (transactionID, productID, quantity, subtotalPrice) VALUES
(1, 1, 2, 5300000),
(1, 3, 1, 2100000),
(2, 5, 1, 4200000),
(3, 9, 1, 3850000),
(3, 7, 1, 2450000);
