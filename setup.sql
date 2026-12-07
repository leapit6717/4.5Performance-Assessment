CREATE DATABASE IF NOT EXISTS sdc310_wk4pa
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE sdc310_wk4pa;

CREATE TABLE IF NOT EXISTS products (
    ProductNo INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(50) NOT NULL,
    Type VARCHAR(50) NOT NULL
);

INSERT INTO products (ProductNo, Name, Type)
VALUES
    (1, 'Maytag Washer', 'Appliances'),
    (2, 'Maytag Dryer', 'Appliances'),
    (3, 'Toshiba Laptop', 'Electronics-Computers'),
    (4, 'Sony LED TV', 'Electronics-Televisions'),
    (5, 'Nintendo Switch Game System', 'Electronics-Games')
ON DUPLICATE KEY UPDATE ProductNo = products.ProductNo;

-- Uses the ecpi_user account created by the local Week 3 setup.
GRANT SELECT ON sdc310_wk4pa.* TO 'ecpi_user'@'localhost';
