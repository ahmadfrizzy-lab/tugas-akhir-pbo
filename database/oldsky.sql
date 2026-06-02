
CREATE DATABASE oldsky;

USE oldsky;

CREATE TABLE admin(
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100),
password VARCHAR(100)
);

INSERT INTO admin(username,password)
VALUES('admin','admin123');

CREATE TABLE menu(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
category VARCHAR(100),
price INT,
image VARCHAR(255)
);

CREATE TABLE reservation(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
guest INT,
date DATE
);
