DROP DATABASE IF EXISTS toko_web;
CREATE DATABASE toko_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toko_web;

CREATE TABLE categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(80) NOT NULL,
  slug VARCHAR(90) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_slug (slug),
  KEY idx_categories_active_name (is_active, name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  category_id INT UNSIGNED NULL,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(170) NOT NULL,
  description TEXT NULL,
  price INT UNSIGNED NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  weight_grams INT UNSIGNED NOT NULL DEFAULT 0,
  image_url VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_products_slug (slug),
  KEY idx_products_active_created (is_active, created_at),
  KEY idx_products_category (category_id),
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE admin_users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  username VARCHAR(60) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login_at TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orders (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_code VARCHAR(30) NOT NULL,
  customer_name VARCHAR(120) NOT NULL,
  customer_phone VARCHAR(20) NOT NULL,
  customer_email VARCHAR(190) NULL,
  shipping_method VARCHAR(20) NOT NULL,
  customer_address TEXT NULL,
  payment_method VARCHAR(20) NOT NULL,
  notes TEXT NULL,
  subtotal_amount INT UNSIGNED NOT NULL,
  shipping_fee INT UNSIGNED NOT NULL DEFAULT 0,
  total_amount INT UNSIGNED NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_orders_code (order_code),
  KEY idx_orders_created (created_at),
  KEY idx_orders_status_created (status, created_at),
  KEY idx_orders_phone_created (customer_phone, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  product_name VARCHAR(150) NOT NULL,
  unit_price INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  subtotal INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY idx_order_items_order (order_id),
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (name, slug, is_active) VALUES
('Brownies', 'brownies', 1),
('Tart', 'tart', 1),
('Cookies', 'cookies', 1),
('Cupcake', 'cupcake', 1),
('Roti & Pastry', 'pastry', 1);

INSERT INTO products (category_id, name, slug, description, price, stock, weight_grams, image_url, is_active, is_featured) VALUES
((SELECT id FROM categories WHERE slug='brownies'), 'Brownies Cokelat Lumer', 'brownies-cokelat-lumer', 'Brownies fudgy dengan topping cokelat lumer. Cocok untuk hadiah dan acara.', 65000, 25, 450, 'assets/images/products/fudgy-chocolate-brownie.jpg', 1, 1),
((SELECT id FROM categories WHERE slug='tart'), 'Tart Strawberry Mini', 'tart-strawberry-mini', 'Tart mini dengan cream lembut dan topping strawberry.', 55000, 18, 350, 'assets/images/products/signature-strawberry-tart.jpg', 1, 1),
((SELECT id FROM categories WHERE slug='cookies'), 'Cookies Choco Chips', 'cookies-choco-chips', 'Cookies renyah dengan choco chips melimpah.', 38000, 40, 250, 'assets/images/products/classic-choco-chip-cookies.jpg', 1, 1),
((SELECT id FROM categories WHERE slug='cupcake'), 'Cupcake Vanilla 6pcs', 'cupcake-vanilla-6pcs', 'Cupcake vanilla lembut (isi 6) dengan frosting manis.', 48000, 22, 300, 'assets/images/products/vanilla-bean-cupcakes-box-of-6.jpg', 1, 0),
((SELECT id FROM categories WHERE slug='pastry'), 'Croissant Butter', 'croissant-butter', 'Croissant butter flaky dan harum, cocok untuk sarapan.', 22000, 35, 90, 'assets/images/products/french-butter-croissant.jpg', 1, 0),
((SELECT id FROM categories WHERE slug='tart'), 'Tart Cokelat Premium', 'tart-cokelat-premium', 'Tart cokelat dengan lapisan ganache dan sponge lembut.', 125000, 10, 900, 'assets/images/products/dark-chocolate-ganache-tart.jpg', 1, 1),
((SELECT id FROM categories WHERE slug='cookies'), 'Nastar Keju', 'nastar-keju', 'Nastar lembut dengan isian nanas dan taburan keju.', 60000, 16, 500, 'assets/images/products/golden-cheese-nastar.jpg', 1, 0),
((SELECT id FROM categories WHERE slug='pastry'), 'Donat Gula', 'donat-gula', 'Donat empuk dengan taburan gula halus.', 15000, 50, 80, 'assets/images/products/sugar-glazed-donuts.jpg', 1, 0);

INSERT INTO admin_users (name, username, password_hash) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
