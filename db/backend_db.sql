-- ============================================================
--  backend_db  –  Full Database Schema
--  Project  : E-Commerce Fullstack (PHP + React)
--  Tables   : users, addresses, categories, category_parents,
--             products, product_images, product_categories,
--             cart, orders, order_items, payments
--  Charset  : utf8mb4   Collation : utf8mb4_general_ci
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- Create (or re-create) the database
-- ------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `backend_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `backend_db`;

-- ============================================================
-- 1. USERS
-- ============================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id`    INT          NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(150) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `phone`      VARCHAR(20)  DEFAULT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 2. ADDRESSES
--    Both "addresses" and "user_addresses" names are handled
--    in PHP; we create the canonical "addresses" table here.
-- ============================================================
DROP TABLE IF EXISTS `addresses`;
CREATE TABLE `addresses` (
  `address_id` INT          NOT NULL AUTO_INCREMENT,
  `user_id`    INT          NOT NULL,
  `full_name`  VARCHAR(100) DEFAULT NULL,
  `phone`      VARCHAR(20)  DEFAULT NULL,
  `address`    VARCHAR(255) NOT NULL,
  `city`       VARCHAR(100) NOT NULL,
  `state`      VARCHAR(100) NOT NULL,
  `zip_code`   VARCHAR(20)  NOT NULL,
  `country`    VARCHAR(100) NOT NULL DEFAULT 'India',
  `is_default` TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`address_id`),
  KEY `fk_addr_user` (`user_id`),
  CONSTRAINT `fk_addr_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 3. CATEGORY_PARENTS
--    Stores top-level / parent category groupings
-- ============================================================
DROP TABLE IF EXISTS `category_parents`;
CREATE TABLE `category_parents` (
  `parent_id`   INT          NOT NULL AUTO_INCREMENT,
  `parent_name` VARCHAR(100) NOT NULL,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`parent_id`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 4. CATEGORIES
-- ============================================================
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `category_id`   INT          NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(100) NOT NULL,
  `parent_id`     INT          DEFAULT NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`category_id`),
  KEY `fk_cat_parent` (`parent_id`),
  CONSTRAINT `fk_cat_parent`
    FOREIGN KEY (`parent_id`) REFERENCES `category_parents` (`parent_id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 5. PRODUCTS
-- ============================================================
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `product_id`   INT            NOT NULL AUTO_INCREMENT,
  `product_name` VARCHAR(200)   NOT NULL,
  `description`  TEXT           DEFAULT NULL,
  `price`        DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
  `stock`        INT            NOT NULL DEFAULT 0,
  `tag`          VARCHAR(100)   DEFAULT NULL,
  `created_at`   TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 6. PRODUCT_IMAGES
-- ============================================================
DROP TABLE IF EXISTS `product_images`;
CREATE TABLE `product_images` (
  `image_id`   INT          NOT NULL AUTO_INCREMENT,
  `product_id` INT          NOT NULL,
  `image_path` VARCHAR(500) NOT NULL,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`image_id`),
  KEY `fk_pimg_product` (`product_id`),
  CONSTRAINT `fk_pimg_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 7. PRODUCT_CATEGORIES  (many-to-many: products ↔ categories)
-- ============================================================
DROP TABLE IF EXISTS `product_categories`;
CREATE TABLE `product_categories` (
  `id`          INT NOT NULL AUTO_INCREMENT,
  `product_id`  INT NOT NULL,
  `category_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_prod_cat` (`product_id`, `category_id`),
  KEY `fk_pc_product`  (`product_id`),
  KEY `fk_pc_category` (`category_id`),
  CONSTRAINT `fk_pc_product`
    FOREIGN KEY (`product_id`)  REFERENCES `products`   (`product_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pc_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 8. CART
-- ============================================================
DROP TABLE IF EXISTS `cart`;
CREATE TABLE `cart` (
  `id`         INT       NOT NULL AUTO_INCREMENT,
  `user_id`    INT       NOT NULL,
  `product_id` INT       NOT NULL,
  `quantity`   INT       NOT NULL DEFAULT 1,
  `added_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cart_user_product` (`user_id`, `product_id`),
  KEY `fk_cart_product` (`product_id`),
  CONSTRAINT `fk_cart_user`
    FOREIGN KEY (`user_id`)    REFERENCES `users`    (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cart_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 9. ORDERS
-- ============================================================
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `order_id`       INT            NOT NULL AUTO_INCREMENT,
  `user_id`        INT            NOT NULL,
  `total_amount`   DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
  `shipping_cost`  DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
  `order_status`   ENUM('pending','shipped','delivered','cancelled','processing')
                                  NOT NULL DEFAULT 'pending',
  `payment_status` ENUM('pending','paid','failed')
                                  NOT NULL DEFAULT 'pending',
  -- Shipping / billing address snapshot (stored at order time)
  `full_name`      VARCHAR(100)   DEFAULT NULL,
  `phone`          VARCHAR(20)    DEFAULT NULL,
  `address`        VARCHAR(255)   DEFAULT NULL,
  `city`           VARCHAR(100)   DEFAULT NULL,
  `state`          VARCHAR(100)   DEFAULT NULL,
  `zip_code`       VARCHAR(20)    DEFAULT NULL,
  `country`        VARCHAR(100)   NOT NULL DEFAULT 'India',
  `notes`          TEXT           DEFAULT NULL,
  `created_at`     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  KEY `fk_order_user` (`user_id`),
  CONSTRAINT `fk_order_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 10. ORDER_ITEMS
-- ============================================================
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `item_id`    INT           NOT NULL AUTO_INCREMENT,
  `order_id`   INT           NOT NULL,
  `product_id` INT           NOT NULL,
  `quantity`   INT           NOT NULL DEFAULT 1,
  `price`      DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`item_id`),
  KEY `fk_oi_order`   (`order_id`),
  KEY `fk_oi_product` (`product_id`),
  CONSTRAINT `fk_oi_order`
    FOREIGN KEY (`order_id`)   REFERENCES `orders`   (`order_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_oi_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- 11. PAYMENTS
-- ============================================================
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `payment_id`     INT           NOT NULL AUTO_INCREMENT,
  `order_id`       INT           NOT NULL,
  `user_id`        INT           NOT NULL,
  `amount`         DECIMAL(10,2) NOT NULL,
  `payment_method` VARCHAR(50)   NOT NULL DEFAULT 'online',
  `transaction_id` VARCHAR(100)  DEFAULT NULL,
  `status`         VARCHAR(50)   NOT NULL DEFAULT 'pending',
  `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `uq_transaction` (`transaction_id`),
  KEY `fk_pay_order` (`order_id`),
  KEY `fk_pay_user`  (`user_id`),
  CONSTRAINT `fk_pay_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pay_user`
    FOREIGN KEY (`user_id`)  REFERENCES `users`  (`user_id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Re-enable foreign key checks
-- ============================================================
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- OPTIONAL SAMPLE DATA  (uncomment to insert demo records)
-- ============================================================

-- -- Demo categories
-- INSERT INTO `category_parents` (`parent_name`) VALUES ('Electronics'), ('Fashion'), ('Home & Kitchen');
-- INSERT INTO `categories` (`category_name`, `parent_id`) VALUES
--   ('Mobiles', 1), ('Laptops', 1),
--   ('Men', 2), ('Women', 2),
--   ('Furniture', 3), ('Appliances', 3);
