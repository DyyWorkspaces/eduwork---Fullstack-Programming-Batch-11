-- =============================================
-- DATABASE KLONTONGPEDIA
-- E-commerce kebutuhan sehari-hari
-- =============================================

-- 1. Buat database
CREATE DATABASE IF NOT EXISTS klontong_db;
USE klontong_db;

-- 2. Buat tabel users (untuk pelanggan)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Buat tabel category (sesuai folder sesi-5)
CREATE TABLE IF NOT EXISTS category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Buat tabel products (sesuai struktur products.js)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL DEFAULT 10,
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE RESTRICT
);

-- 5. Buat tabel orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(20) NOT NULL UNIQUE,
    total_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    user_id INT NOT NULL,
    date_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'proses', 'dikirim', 'selesai', 'dibatalkan') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Buat tabel order_items
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- =============================================
-- INPUT DATA CATEGORY (sesuai sesi-5)
-- =============================================
INSERT INTO category (name) VALUES
('Makanan & Minuman'),
('Kebersihan'),
('Rumah Tangga'),
('Kesehatan'),
('Alat Tulis');

-- =============================================
-- INPUT DATA PRODUCTS (sesuai products.js)
-- =============================================

-- Makanan & Minuman
INSERT INTO products (name, description, image, price, quantity, category_id) VALUES
('Beras Premium 5kg', 'Beras putih pulen kualitas premium, cocok untuk keluarga.', 'https://placehold.co/300x300/f0fdf4/166534?text=Beras', 68000, 50, 1),
('Minyak Goreng 2L', 'Minyak goreng kelapa sawit jernih, bebas kolesterol.', 'https://placehold.co/300x300/fefce8/713f12?text=Minyak', 32000, 100, 1),
('Gula Pasir 1kg', 'Gula pasir putih halus, cocok untuk masak dan minuman.', 'https://placehold.co/300x300/fefce8/713f12?text=Gula', 15500, 80, 1),
('Tepung Terigu 1kg', 'Tepung terigu serbaguna untuk kue, roti, dan gorengan.', 'https://placehold.co/300x300/f0fdf4/166534?text=Tepung', 12000, 60, 1),
('Mie Instan (10 pcs)', 'Mie instan rasa ayam bawang, cepat saji dan lezat.', 'https://placehold.co/300x300/fefce8/713f12?text=Mie', 25000, 120, 1),
('Kopi Bubuk 200g', 'Kopi robusta asli Nusantara, aroma kuat dan khas.', 'https://placehold.co/300x300/fef3c7/92400e?text=Kopi', 22000, 40, 1),
('Teh Celup 50 pcs', 'Teh hitam pilihan, cocok diminum pagi dan sore hari.', 'https://placehold.co/300x300/fef3c7/92400e?text=Teh', 14000, 70, 1),
('Susu UHT 1L', 'Susu segar UHT full cream, kaya protein dan kalsium.', 'https://placehold.co/300x300/f0fdf4/166534?text=Susu', 19500, 55, 1),
('Sarden Kaleng 155g', 'Sarden tomat lezat, sumber protein dan omega-3.', 'https://placehold.co/300x300/fef3c7/92400e?text=Sarden', 11000, 90, 1),
('Kecap Manis 275ml', 'Kecap manis kental, penyedap masakan sehari-hari.', 'https://placehold.co/300x300/fef3c7/92400e?text=Kecap', 13500, 85, 1);

-- Kebersihan
INSERT INTO products (name, description, image, price, quantity, category_id) VALUES
('Sabun Mandi Batang (6 pcs)', 'Sabun mandi dengan pelembap aloe vera, kulit lembut.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Sabun', 18000, 150, 2),
('Sampo 170ml', 'Sampo anti ketombe dengan formula keratin.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Sampo', 21000, 90, 2),
('Pasta Gigi 120g', 'Pasta gigi fluoride, melindungi gigi dari karies.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Pasta+Gigi', 12500, 100, 2),
('Deterjen Bubuk 1kg', 'Deterjen bubuk formula aktif, bersih sempurna di air dingin.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Deterjen', 20000, 75, 2),
('Sabun Cuci Piring 755ml', 'Cairan pencuci piring anti-bakteri, berbusa banyak.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Cuci+Piring', 16500, 80, 2),
('Pewangi Pakaian 900ml', 'Pewangi dan pelembut pakaian, harum seharian.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Pewangi', 25000, 50, 2),
('Tisu Toilet 10 roll', 'Tisu toilet 3 ply, lembut dan kuat.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Tisu', 28000, 60, 2),
('Pembersih Lantai 1L', 'Pembersih lantai anti-kuman, harum lavender.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Lantai', 17000, 45, 2),
('Deodoran Roll-on 50ml', 'Deodoran roll-on 48 jam perlindungan, tanpa alkohol.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Deodoran', 15000, 70, 2),
('Sikat Gigi (2 pcs)', 'Sikat gigi bulu halus, membersihkan sela-sela gigi.', 'https://placehold.co/300x300/eff6ff/1e40af?text=Sikat+Gigi', 10000, 120, 2);

-- Rumah Tangga
INSERT INTO products (name, description, image, price, quantity, category_id) VALUES
('Spons Cuci Piring (3 pcs)', 'Spons cuci piring double layer, tidak mudah berjamur.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Spons', 7500, 150, 3),
('Kantong Plastik 1kg', 'Kantong plastik HD ukuran sedang, kuat dan tebal.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Kantong', 9000, 200, 3),
('Lilin Malam (10 pcs)', 'Lilin putih tahan lama untuk darurat dan dekorasi.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Lilin', 8000, 100, 3),
('Korek Api Gas', 'Korek api gas tahan angin, isi ulang.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Korek', 5000, 150, 3),
('Tali Rafia 100m', 'Tali rafia plastik kuat, serba guna untuk keperluan rumah.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Tali+Rafia', 11000, 80, 3),
('Bola Lampu LED 10W', 'Lampu LED hemat energi, cahaya putih terang.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Lampu+LED', 24000, 60, 3),
('Kertas HVS A4 (rim)', 'Kertas HVS 70gsm 500 lembar, cocok untuk printer.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Kertas+HVS', 55000, 40, 3),
('Baterai AA (4 pcs)', 'Baterai alkaline AA tahan lama untuk remote dan mainan.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Baterai', 16000, 90, 3),
('Paku Campuran 500g', 'Paku berbagai ukuran, cocok untuk keperluan bangunan ringan.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Paku', 14000, 70, 3),
('Isolasi Listrik (3 pcs)', 'Isolasi listrik PVC tahan panas, berbagai warna.', 'https://placehold.co/300x300/fdf4ff/6b21a8?text=Isolasi', 10000, 100, 3);

-- Kesehatan
INSERT INTO products (name, description, image, price, quantity, category_id) VALUES
('Masker Medis (50 pcs)', 'Masker medis 3 ply, BFE ≥95%, nyaman dipakai.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Masker', 35000, 200, 4),
('Hand Sanitizer 500ml', 'Hand sanitizer gel 70% alkohol, membunuh 99.9% kuman.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Sanitizer', 28000, 150, 4),
('Plester Luka (20 pcs)', 'Plester luka elastis anti-air, berbagai ukuran.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Plester', 9500, 180, 4),
('Obat Paracetamol (10 tab)', 'Parasetamol 500mg, pereda demam dan nyeri.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Paracetamol', 6000, 300, 4),
('Minyak Kayu Putih 60ml', 'Minyak kayu putih murni, menghangatkan dan melegakan.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Minyak+Kayu', 13000, 120, 4),
('Termometer Digital', 'Termometer digital akurat, hasil dalam 60 detik.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Termometer', 48000, 40, 4),
('Vitamin C 1000mg (10 tab)', 'Vitamin C effervescent, meningkatkan daya tahan tubuh.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Vit+C', 15000, 100, 4),
('Obat Batuk Sirup 100ml', 'Sirup obat batuk berdahak dan kering, rasa madu.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Obat+Batuk', 22000, 80, 4),
('Kapas 50g', 'Kapas steril lembut untuk perawatan luka dan kecantikan.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Kapas', 8000, 150, 4),
('Alkohol 70% 100ml', 'Alkohol isopropil 70% untuk antiseptik dan disinfektan.', 'https://placehold.co/300x300/fff1f2/9f1239?text=Alkohol', 11000, 120, 4);

-- Alat Tulis
INSERT INTO products (name, description, image, price, quantity, category_id) VALUES
('Pulpen Hitam (10 pcs)', 'Pulpen ballpoint tinta hitam lancar, ujung 0.7mm.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Pulpen', 15000, 250, 5),
('Pensil 2B (10 pcs)', 'Pensil 2B untuk menulis dan menggambar, tidak mudah patah.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Pensil', 12000, 200, 5),
('Buku Tulis 58 lembar', 'Buku tulis bergaris 58 lembar, kertas tebal anti-tembus.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Buku+Tulis', 5000, 300, 5),
('Penghapus Putih (3 pcs)', 'Penghapus putih bersih tanpa bekas noda.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Penghapus', 6000, 250, 5),
('Stabilo Warna (5 pcs)', 'Stabilo highlighter 5 warna, tinta terang tidak luntur.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Stabilo', 18000, 150, 5),
('Lem Kertas UHU 21g', 'Lem kertas serbaguna kering cepat, tidak berbau.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Lem', 9000, 200, 5),
('Gunting Kertas 20cm', 'Gunting stainless steel tajam, pegangan ergonomis.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Gunting', 13000, 100, 5),
('Penggaris 30cm', 'Penggaris plastik transparan anti-patah, skala jelas.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Penggaris', 7000, 180, 5),
('Stapler + Isi', 'Stapler mini dengan 1000 isi, cocok untuk kantor dan sekolah.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Stapler', 22000, 90, 5),
('Map Plastik Transparan', 'Map plastik tebal untuk menyimpan dokumen penting.', 'https://placehold.co/300x300/f0f9ff/0c4a6e?text=Map', 8500, 200, 5);

-- =============================================
-- QUERY READ DATA
-- =============================================

-- 1. Tampilkan semua produk dengan kategori
SELECT 
    p.id,
    p.name,
    p.description,
    p.image,
    p.price,
    p.quantity,
    c.name AS category_name
FROM products p
JOIN category c ON p.category_id = c.id
ORDER BY p.id;

-- 2. Tampilkan produk berdasarkan kategori tertentu
-- Contoh: Makanan & Minuman
SELECT 
    p.id,
    p.name,
    p.description,
    p.image,
    p.price,
    p.quantity
FROM products p
JOIN category c ON p.category_id = c.id
WHERE c.name = 'Makanan & Minuman';

-- 3. Tampilkan produk dengan stock rendah (< 20)
SELECT 
    p.name,
    p.quantity,
    c.name AS category_name
FROM products p
JOIN category c ON p.category_id = c.id
WHERE p.quantity < 20;

-- 4. Tampilkan produk dengan range harga
-- Contoh: antara 10.000 dan 50.000
SELECT 
    p.name,
    p.price,
    c.name AS category_name
FROM products p
JOIN category c ON p.category_id = c.id
WHERE p.price BETWEEN 10000 AND 50000
ORDER BY p.price ASC;

-- 5. Tampilkan 10 produk termurah
SELECT 
    p.name,
    p.price,
    c.name AS category_name
FROM products p
JOIN category c ON p.category_id = c.id
ORDER BY p.price ASC
LIMIT 10;

-- 6. Tampilkan jumlah produk per kategori
SELECT 
    c.name AS category_name,
    COUNT(p.id) AS total_products,
    SUM(p.quantity) AS total_stock
FROM category c
LEFT JOIN products p ON c.id = p.category_id
GROUP BY c.id, c.name;

-- =============================================
-- QUERY UPDATE DATA
-- =============================================

-- 1. Update harga produk berdasarkan ID
UPDATE products 
SET price = 65000 
WHERE id = 1;

-- 2. Update stok produk (tambah stok)
UPDATE products 
SET quantity = quantity + 30 
WHERE id = 2;

-- 3. Update nama produk
UPDATE products 
SET name = 'Beras Premium Organik 5kg' 
WHERE id = 1;

-- 4. Update stok setelah penjualan (otomatis berkurang)
-- Contoh: menjual 3 unit produk id = 5
UPDATE products 
SET quantity = quantity - 3 
WHERE id = 5 AND quantity >= 3;

-- 5. Update kategori produk (pindahkan dari satu kategori ke kategori lain)
UPDATE products 
SET category_id = 2 
WHERE id = 22;

-- 6. Update harga berdasarkan kategori (diskon 10% untuk kategori Makanan & Minuman)
UPDATE products p
JOIN category c ON p.category_id = c.id
SET p.price = p.price * 0.9
WHERE c.name = 'Makanan & Minuman';

-- =============================================
-- QUERY DELETE DATA
-- =============================================

-- 1. Hapus produk berdasarkan ID
DELETE FROM products 
WHERE id = 50;

-- 2. Hapus produk dengan stok 0
DELETE FROM products 
WHERE quantity = 0;

-- 3. Hapus produk dari kategori tertentu
-- Contoh: hapus semua produk dari kategori "Alat Tulis"
DELETE p FROM products p
JOIN category c ON p.category_id = c.id
WHERE c.name = 'Alat Tulis';

-- 4. Hapus semua data order_items (jika perlu reset data transaksi)
DELETE FROM order_items;

-- 5. Hapus semua data orders
DELETE FROM orders;

-- =============================================
-- QUERY TAMBAHAN (untuk e-commerce)
-- =============================================

-- Cari produk berdasarkan kata kunci (search)
SELECT 
    p.id,
    p.name,
    p.price,
    c.name AS category_name
FROM products p
JOIN category c ON p.category_id = c.id
WHERE p.name LIKE '%kertas%' OR p.description LIKE '%kertas%';

-- Tampilkan produk yang tersedia (stock > 0)
SELECT 
    p.name,
    p.price,
    p.quantity,
    c.name AS category_name
FROM products p
JOIN category c ON p.category_id = c.id
WHERE p.quantity > 0;

-- Tampilkan produk dengan harga termahal per kategori
SELECT 
    c.name AS category_name,
    p.name AS most_expensive,
    p.price
FROM products p
JOIN category c ON p.category_id = c.id
WHERE p.price = (
    SELECT MAX(p2.price) 
    FROM products p2 
    WHERE p2.category_id = c.id
);
