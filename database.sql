-- Bite & Brew Cafe Database Schema
-- MySQL compatible

-- 1) Create database (if not exists) and select it
CREATE DATABASE IF NOT EXISTS bite_and_brew
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE bite_and_brew;

-- 2) users table
-- Used by: register.php, login.php, checkout.php, admin/manage_users.php, admin/reports.php, my_orders.php, admin/order pages
DROP TABLE IF EXISTS users;
CREATE TABLE users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NULL,
  phone VARCHAR(50) NULL,
  address VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) menu_items table
-- Structure referenced in FOOD_ITEMS_QUICK_REFERENCE.txt and MENU_ITEMS_QUICK_REFERENCE.txt
DROP TABLE IF EXISTS menu_items;
CREATE TABLE menu_items (
  item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT NULL,
  price DECIMAL(10,2) NOT NULL,
  category VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) orders table
-- Used by: checkout.php, my_orders.php, admin/manage_orders.php, admin/reports.php, admin/dashboard.php, admin/view_order.php, admin/update_order.php, order_confirmation.php
DROP TABLE IF EXISTS orders;
CREATE TABLE orders (
  order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'Pending',
  order_date DATETIME NOT NULL,
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users(user_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5) order_items table
-- Used by: checkout.php, my_orders.php, admin/reports.php, admin/view_order.php, order_confirmation.php
DROP TABLE IF EXISTS order_items;
CREATE TABLE order_items (
  order_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  item_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  price DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_order_items_order
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT fk_order_items_menu_item
    FOREIGN KEY (item_id) REFERENCES menu_items(item_id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6) settings table
-- Matches admin/setup_settings_table.php
DROP TABLE IF EXISTS settings;
CREATE TABLE settings (
  setting_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_name VARCHAR(255) UNIQUE NOT NULL,
  setting_value LONGTEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Note:
-- After importing this schema, you can optionally run:
--   INSERT_FOOD_ITEMS.sql
--   INSERT_MENU_ITEMS.sql
-- to seed menu data, and visit:
--   /admin/setup_settings_table.php
-- once to ensure default settings values are populated.
