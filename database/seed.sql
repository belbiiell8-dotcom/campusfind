-- Seed data for CampusFind
-- Native MySQL Seeding compatible with InfinityFree

USE campusfind;

-- Clean existing data
DELETE FROM item_matches;
DELETE FROM claims;
DELETE FROM found_items;
DELETE FROM lost_items;
DELETE FROM categories;
DELETE FROM locations;
DELETE FROM users;

-- 1. SEED USERS PRESETS
-- Password for all seed users is: 'password123'
-- Hashes below are standard PHP password_hash() using PASSWORD_DEFAULT (BCrypt)
INSERT INTO users (user_id, full_name, email, password_hash, role) VALUES
(1, 'Admin CampusFind', 'admin@campusfind.id', '$2y$10$w09dK1L/6T85pY8rGco18ODeIWeCO/1Y96G04i.0XhXvE5w1mYREi', 'admin'),
(2, 'Andi Wijaya', 'andi@student.univ.ac.id', '$2y$10$w09dK1L/6T85pY8rGco18ODeIWeCO/1Y96G04i.0XhXvE5w1mYREi', 'user'),
(3, 'Siti Rahma', 'siti@student.univ.ac.id', '$2y$10$w09dK1L/6T85pY8rGco18ODeIWeCO/1Y96G04i.0XhXvE5w1mYREi', 'user'),
(4, 'Budi Santoso', 'budi@student.univ.ac.id', '$2y$10$w09dK1L/6T85pY8rGco18ODeIWeCO/1Y96G04i.0XhXvE5w1mYREi', 'user');

-- 2. SEED CATEGORIES PRESETS
INSERT INTO categories (category_id, category_name) VALUES
(1, 'Elektronik'),
(2, 'Dokumen & Kartu'),
(3, 'Aksesoris & Pakaian'),
(4, 'Alat Tulis & Buku');

-- 3. SEED LOCATIONS PRESETS
INSERT INTO locations (location_id, location_name) VALUES
(1, 'Perpustakaan Pusat'),
(2, 'Gedung Rektorat'),
(3, 'Kantin Utama'),
(4, 'Masjid Kampus');

-- 4. SEED LOST_ITEMS
INSERT INTO lost_items (lost_item_id, user_id, category_id, location_id, item_name, description, lost_date, status, image_path) VALUES
(1, 2, 1, 1, 'iPhone 13 Pro Biru', 'Belakang casing bergambar kucing hitam, retak halus di sudut kanan atas.', '2026-06-20', 'lost', NULL),
(2, 3, 2, 3, 'KTM atas nama Siti Rahma', 'Kartu Tanda Mahasiswa Universitas Gadjah Mada dengan NIM 21/47890/TK/52999.', '2026-06-21', 'lost', NULL),
(3, 4, 3, 4, 'Jaket Bomber Hitam Erigo', 'Size XL, saku kanan berisi kunci motor honda bertuliskan One Heart.', '2026-06-22', 'lost', NULL),
(4, 2, 4, 1, 'Buku Catatan Pemrograman Web', 'Buku tulis binder A5 cover kulit cokelat, berisi catatan javascript dan PHP.', '2026-06-18', 'lost', NULL);

-- 5. SEED FOUND_ITEMS
INSERT INTO found_items (found_item_id, user_id, category_id, location_id, item_name, description, found_date, status, image_path) VALUES
(1, 4, 1, 1, 'iPhone 13 Biru', 'Ditemukan di meja belajar kubikel lantai 2 perpustakaan dekat lift. Menggunakan casing kucing.', '2026-06-21', 'secured', NULL),
(2, 2, 2, 3, 'KTM Siti Rahma', 'KTM UGM tertinggal di stand bakso kantin utama jurusan mesin.', '2026-06-22', 'secured', NULL),
(3, 3, 3, 2, 'Kunci Motor Honda One Heart', 'Ditemukan tergeletak di koridor gedung rektorat sayap timur dekat ATM.', '2026-06-22', 'secured', NULL),
(4, 3, 1, 4, 'Laptop Lenovo ThinkPad', 'Laptop hitam ThinkPad L13, charger tertempel, stiker github di cover depan.', '2026-06-19', 'secured', NULL);

-- 6. SEED CLAIMS
-- Siti Rahma claims the KTM found by Andi
INSERT INTO claims (claim_id, user_id, found_item_id, claim_reason, status, verified_at, verified_by) VALUES
(1, 3, 2, 'KTM tersebut adalah milik saya pribadi, NIM dan fotonya sesuai dengan profil UGM saya.', 'pending', NULL, NULL);

-- 7. SEED SMART MATCH RATINGS (Pre-calculated using matching logic)
-- Match 1: iPhone 13 Pro Biru (Lost #1) with iPhone 13 Biru (Found #1)
-- Category match (50%), Location match (30%), Name similarity overlaps "iPhone 13" (18%) -> Score = 98.00%
-- Match 2: KTM Siti Rahma (Lost #2) with KTM Siti Rahma (Found #2)
-- Category match (50%), Location match (30%), Name matches -> Score = 100.00%
INSERT INTO item_matches (lost_item_id, found_item_id, match_score) VALUES
(1, 1, 98.00),
(2, 2, 100.00),
(3, 3, 45.00);
