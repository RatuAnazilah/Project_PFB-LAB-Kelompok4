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

INSERT INTO users (userName, userEmail, userPassword, userRole) VALUES
('admin', 'admin@gmail.com', '$2y$12$L5aAZMHeoGIbS8o2yFl43uLaaPNtsg46K24FtdxTnOmAfjoxMTLO.', 'Admin'),
('member', 'member@gmail.com', '$2y$12$1ImiR0oWV/jiUxoNHrSKYetRqeskUhgd5kZ9VS4mTiNK86qJP9WyG', 'Member'),
('rachel', 'rachel@gmail.com', '$2y$12$1ImiR0oWV/jiUxoNHrSKYetRqeskUhgd5kZ9VS4mTiNK86qJP9WyG', 'Member');

INSERT INTO brands (brandName, brandOrigin) VALUES
('Khadlaj', 'United Arab Emirates'),
('Women''secret', 'Spain'),
('Maryaj', 'United Arab Emirates'),
('Yves Saint Laurent', 'France'),
('Mauboussin', 'France'),
('Giorgio Armani', 'Italy');

INSERT INTO products (brandID, productName, productDescription, productPrice, productStock, productImage) VALUES
(1, 'Khadlaj Island Dreams Extrait de Parfum 100 ml', 'Aroma tropis yang manis dan segar, tahan lama dipakai seharian.', 430000, 20, 'assets/images/product/khadlaj-island-dreams.jpg'),
(1, 'Khadlaj Island Extrait de Parfum 100 ml', 'Wangi buah dan vanilla dengan kesan hangat.', 430000, 15, 'assets/images/product/khadlaj-island.jpg'),
(1, 'Khadlaj Aura Crisp Flower EDP 100 ml', 'Parfum floral ringan, cocok untuk dipakai sehari-hari.', 300000, 18, 'assets/images/product/khadlaj-aura.jpg'),
(2, 'Women''secret Intimate EDP 100 ml Free Miniature 1ml + Vial 2 pcs', 'Wangi lembut dan feminin, sudah termasuk miniature dan vial.', 850000, 10, 'assets/images/product/womensecret-intimate.jpg'),
(3, 'Maryaj Red Force 100 ml', 'Aroma spicy dan woody untuk pria.', 420000, 12, 'assets/images/product/maryaj-red-force.jpg'),
(4, 'Yves Saint Laurent MYSLF Gift Set EDP 100 ml + 10 ml', 'Gift set berisi parfum 100 ml dan travel size 10 ml.', 2450000, 6, 'assets/images/product/ysl-myslf-gift-set.jpg'),
(5, 'Mauboussin Star Cherie EDP 90 ml + Free 20 ml Miniature', NULL, 2250000, 5, 'assets/images/product/mauboussin-star-cherie.jpg'),
(6, 'Giorgio Armani Stronger With You Powerfully EDP 100 ml', 'Wangi manis dan hangat dengan vanilla dan chestnut.', 1970000, 8, 'assets/images/product/giorgio-armani-stronger-with-you.jpg');

INSERT INTO carts (userID, productID, quantity) VALUES
(2, 8, 1),
(2, 1, 3),
(3, 4, 1);

INSERT INTO transactions (userID, transactionDate, totalAmount, shippingAddress) VALUES
(2, '2026-04-12', 1970000, 'Jl. Kebon Jeruk Raya No. 27, Jakarta Barat'),
(2, '2026-04-29', 3740000, 'Jl. Kebon Jeruk Raya No. 27, Jakarta Barat'),
(3, '2026-05-03', 1140000, 'Jl. Raya Kelapa Dua No. 10, Tangerang');

INSERT INTO transactiondetails (transactionID, productID, quantity, subtotalPrice) VALUES
(1, 8, 1, 1970000),
(2, 6, 1, 2450000),
(2, 1, 3, 1290000),
(3, 5, 2, 840000),
(3, 3, 1, 300000);
