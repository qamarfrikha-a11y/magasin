CREATE DATABASE IF NOT EXISTS sfax_market
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE sfax_market;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  description TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(160) NOT NULL,
  description TEXT NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  price DECIMAL(10, 3) NOT NULL,
  image_url VARCHAR(500) NOT NULL DEFAULT '',
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  is_promotion TINYINT(1) NOT NULL DEFAULT 0,
  promotion_percentage DECIMAL(5, 2) NOT NULL DEFAULT 0,
  category_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id)
    REFERENCES categories(id) ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  total DECIMAL(10, 3) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  delivery_date DATE NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  unit_price DECIMAL(10, 3) NOT NULL,
  CONSTRAINT fk_items_order FOREIGN KEY (order_id)
    REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id)
    REFERENCES products(id) ON DELETE RESTRICT
);

INSERT IGNORE INTO categories (code, name, description) VALUES
  ('TECH', 'Technology', 'Everyday electronics and useful accessories.'),
  ('HOME', 'Home & living', 'Simple products to make your home feel better.'),
  ('STYLE', 'Style', 'A few useful picks for your everyday look.');

INSERT IGNORE INTO products
  (reference, name, description, stock, price, image_url, is_available, is_promotion, promotion_percentage, category_id)
VALUES
  ('TECH-001', 'Wireless headphones', 'Comfortable wireless headphones for work, travel and music.', 18, 129.900, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=85', 1, 1, 10, 1),
  ('TECH-002', 'Compact speaker', 'A portable Bluetooth speaker with a clean, balanced sound.', 12, 89.000, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=900&q=85', 1, 0, 0, 1),
  ('HOME-001', 'Ceramic coffee set', 'A pair of handmade-look ceramic cups for a slower morning.', 24, 42.500, 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?auto=format&fit=crop&w=900&q=85', 1, 0, 0, 2),
  ('STYLE-001', 'Everyday backpack', 'A lightweight everyday backpack with a roomy main pocket.', 9, 115.000, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=85', 1, 1, 10, 3),
  ('HOME-002', 'Desk lamp', 'A warm, adjustable lamp for your desk or bedside table.', 14, 74.900, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=85', 1, 0, 0, 2),
  ('TECH-003', 'Smart watch', 'A simple watch to keep your activity and notifications close.', 7, 199.000, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=85', 1, 1, 10, 1);
