-- OLD SKY RESTAURANT DATABASE
-- Import file ini melalui phpMyAdmin.

CREATE DATABASE IF NOT EXISTS oldsky_db;
USE oldsky_db;

DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS menus;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS users;

-- Tabel users menyimpan akun admin dan kasir.
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY, -- ID user otomatis
    username VARCHAR(50) NOT NULL UNIQUE, -- Username login
    password VARCHAR(255) NOT NULL, -- Password hash SHA-256
    fullname VARCHAR(100) NOT NULL, -- Nama lengkap user
    role ENUM('admin','kasir') NOT NULL, -- Hak akses user
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Waktu dibuat
);


-- Tabel settings digunakan untuk menyimpan informasi restoran.
-- Data ini bisa diatur dari halaman admin.
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE, -- Nama pengaturan
    setting_value TEXT -- Isi pengaturan
);

-- Tabel categories menyimpan kategori menu, hanya admin yang mengelola.
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY, -- ID kategori
    name VARCHAR(80) NOT NULL UNIQUE, -- Nama kategori
    description TEXT, -- Deskripsi kategori
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Waktu dibuat
);

-- Tabel menus menyimpan data menu restoran.
CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY, -- ID menu
    category_id INT, -- Relasi ke categories
    name VARCHAR(120) NOT NULL, -- Nama menu
    price INT NOT NULL, -- Harga menu
    description TEXT, -- Deskripsi menu
    image_source ENUM('upload','url') DEFAULT 'url', -- Sumber gambar
    image_path VARCHAR(255), -- Path/URL gambar
    status ENUM('Available','Unavailable') DEFAULT 'Available', -- Status menu
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Tabel reservations menyimpan reservasi pelanggan.

-- Tabel reviews menyimpan ulasan pelanggan dari landing page.
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120) NOT NULL, -- Nama pelanggan
    rating INT NOT NULL, -- Rating 1 sampai 5
    message TEXT NOT NULL, -- Isi review
    status ENUM('Show','Hide') DEFAULT 'Show', -- Status tampil/sembunyi
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- Waktu review dibuat
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(30),
    guest_count INT NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    message TEXT,
    status ENUM('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users(username,password,fullname,role) VALUES
('admin','240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9','Administrator Old Sky','admin'),
('kasir','f02b7c1e519e4fa436147f7e1399974f9510aa9c8e0cb8be29151eb540f9d214','Kasir Old Sky','kasir');

INSERT INTO categories(name,description) VALUES
('Main Course','Menu makanan utama'),
('Japanese','Menu khas Jepang'),
('Dessert','Menu penutup'),
('Beverage','Menu minuman');

INSERT INTO menus(category_id,name,price,description,image_source,image_path,status) VALUES
(1,'Wagyu Steak',250000,'Premium grilled wagyu steak with black pepper sauce.','url','https://images.unsplash.com/photo-1544025162-d76694265947','Available'),
(2,'Premium Sushi',180000,'Fresh sushi platter with elegant presentation.','url','https://images.unsplash.com/photo-1553621042-f6e147245754','Available'),
(3,'Chocolate Lava Cake',95000,'Warm chocolate cake with melted center.','url','https://images.unsplash.com/photo-1606313564200-e75d5e30476c','Available');

INSERT INTO reservations(customer_name,email,phone,guest_count,reservation_date,reservation_time,message,status) VALUES
('Andi Pratama','andi@email.com','08123456789',4,'2026-06-15','19:00:00','Table near window','Confirmed');


-- Data awal pengaturan restoran.
INSERT INTO settings(setting_key, setting_value) VALUES
('restaurant_address','Jl. Mastrip No. 21, Jember, Jawa Timur'),
('restaurant_phone','0812-3456-7890'),
('restaurant_email','oldskyrestaurant@gmail.com'),
('instagram_url','https://instagram.com/oldskyrestaurant'),
('whatsapp_url','https://wa.me/6281234567890'),
('maps_url','https://www.google.com/maps?q=Politeknik%20Negeri%20Jember'),
('maps_embed','https://www.google.com/maps?q=Politeknik%20Negeri%20Jember&output=embed'),
('weekday_label','Senin - Jumat'),
('weekday_hours','10.00 - 22.00'),
('weekend_label','Sabtu - Minggu'),
('weekend_hours','09.00 - 23.00');

-- Data awal review pelanggan.
INSERT INTO reviews(customer_name,rating,message,status) VALUES
('Rani Aulia',5,'Tempatnya nyaman, makanan enak, dan pelayanannya sangat baik.','Show'),
('Dimas Pratama',4,'Menu steak dan dessert sangat recommended untuk dinner.','Show');
