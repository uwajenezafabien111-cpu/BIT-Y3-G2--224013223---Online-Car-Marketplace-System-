-- ============================================================
-- SEED DATA
-- Passwords (all hashed with password_hash, algorithm PASSWORD_DEFAULT):
--   admin@carmarket.com    → Admin@123
--   seller@carmarket.com   → Seller@123
--   buyer@carmarket.com    → Buyer@123
-- ============================================================
USE online_car_marketplace;

-- USERS
INSERT INTO users (username, email, password_hash, role) VALUES
('Admin',  'admin@carmarket.com',
 '$2y$10$QEueOpJvUe5JGtnrW7s6G.IZS2xm4jozWSdzP4Tl3dQzT5OdaY/yi', 'admin'),
('John Seller', 'seller@carmarket.com',
 '$2y$10$e0NRx0J8Wp9NqUqgVhOQ1.7vCkzY7Q9bFh8ZpVx3jX8y5Z6a8c0tO', 'seller'),
('Mary Buyer', 'buyer@carmarket.com',
 '$2y$10$eLr8jFfUtABgOnw9RLd5Aet2Bcxs5PMNSrCHNPUFQ02bJqZf/sMua', 'buyer');

-- CARS (seller_id = 2)
INSERT INTO cars (seller_id, make, model, year, price, mileage, status, image) VALUES
(2, 'Honda',     'CR-V',        2019, 18500.00,  48000, 'available', 'honda-crv.jpg'),
(2, 'Hyundai',   'Tucson',      2021, 24900.00,  22000, 'available', 'hyundai-tucson.jpg'),
(2, 'Kia',       'Sportage',    2022, 27900.00,  15000, 'available', 'kia-sportage.jpg'),
(2, 'Mazda',     'CX-5',        2020, 22000.00,  38000, 'available', 'mazda-cx5.jpg'),
(2, 'Toyota',    'Corolla Cross',2021,23500.00,  19000, 'available', 'toyota-corolla-cross.jpg'),
(2, 'Toyota',    'Hilux',       2020, 32000.00,  65000, 'available', 'toyota-hilux.jpg'),
(2, 'Toyota',    'Land Cruiser',2018, 68000.00,  72000, 'available', 'toyota-landcruiser.jpg'),
(2, 'Toyota',    'RAV4',        2022, 29500.00,  12000, 'available', 'toyota-rav4.jpg');

-- ENQUIRIES (buyer_id = 3)
INSERT INTO enquiries (car_id, buyer_id, buyer_name, buyer_phone, message) VALUES
(1, 3, 'Mary Buyer', '+250780000001', 'Is this Honda CR-V still available? Can I view it this weekend?'),
(2, 3, 'Mary Buyer', '+250780000001', 'Interested in the Tucson. Any accident history?');

-- REPORTS
INSERT INTO reports (car_id, reported_by, reason, status) VALUES
(6, 3, 'Price looks suspiciously low for this Hilux. Please verify.', 'pending');