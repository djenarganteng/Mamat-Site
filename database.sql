CREATE DATABASE IF NOT EXISTS mamat_site;
USE mamat_site;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255)
);
INSERT INTO users (username, password) 
VALUES ('mamat', '$2y$10$NqL1bO5Hq5rkuMGsD1SgPuMEEqtqEJz5Qq4uU3HnDmb7Cz1q6fT7C');