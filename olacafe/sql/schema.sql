-- Ola Cafe — схема базы данных (MySQL 8 / MariaDB 10.4+)
-- Запуск: mysql -u root -p < sql/schema.sql
CREATE DATABASE IF NOT EXISTS ola_cafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ola_cafe;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS reviews, returns, payments, order_items, orders, reservations,
                     restaurant_tables, waiters, dishes, categories, users;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Пользователи (роли: user / admin)
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  first_name    VARCHAR(60)  NOT NULL,
  last_name     VARCHAR(60)  NOT NULL,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  phone         VARCHAR(20)  NULL,
  dob           DATE         NULL,
  role          ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Категории меню
CREATE TABLE categories (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug       VARCHAR(30) NOT NULL UNIQUE,
  name       VARCHAR(60) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

-- 3. Блюда
CREATE TABLE dishes (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name        VARCHAR(120) NOT NULL,
  description VARCHAR(255) NULL,
  price       INT UNSIGNED NOT NULL,
  weight      VARCHAR(30)  NULL,
  emoji       VARCHAR(8)   NULL,
  photo_url   VARCHAR(255) NULL,
  features    VARCHAR(255) NULL,            -- через запятую
  is_hit      TINYINT(1) NOT NULL DEFAULT 0,
  is_visible  TINYINT(1) NOT NULL DEFAULT 1,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_dish_price CHECK (price > 0),
  CONSTRAINT fk_dish_cat FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
  INDEX idx_dish_cat (category_id),
  INDEX idx_dish_price (price)
) ENGINE=InnoDB;

-- 4. Официанты
CREATE TABLE waiters (
  id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name      VARCHAR(60) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- 5. Столы ресторана
CREATE TABLE restaurant_tables (
  id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  number SMALLINT UNSIGNED NOT NULL UNIQUE,
  seats  TINYINT UNSIGNED NOT NULL,
  zone   VARCHAR(30) NOT NULL DEFAULT 'Основной зал',
  CONSTRAINT chk_seats CHECK (seats BETWEEN 1 AND 20)
) ENGINE=InnoDB;

-- 6. Заказы
CREATE TABLE orders (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NULL,
  table_id   INT UNSIGNED NOT NULL,
  waiter_id  INT UNSIGNED NOT NULL,
  total      INT UNSIGNED NOT NULL,
  comment    VARCHAR(200) NULL,
  status     ENUM('new','cooking','ready','served','cancelled') NOT NULL DEFAULT 'new',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ord_user   FOREIGN KEY (user_id)   REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_ord_table  FOREIGN KEY (table_id)  REFERENCES restaurant_tables(id),
  CONSTRAINT fk_ord_waiter FOREIGN KEY (waiter_id) REFERENCES waiters(id),
  INDEX idx_ord_user (user_id),
  INDEX idx_ord_created (created_at)
) ENGINE=InnoDB;

-- 7. Позиции заказа
CREATE TABLE order_items (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id   INT UNSIGNED NOT NULL,
  dish_id    INT UNSIGNED NOT NULL,
  quantity   SMALLINT UNSIGNED NOT NULL,
  unit_price INT UNSIGNED NOT NULL,         -- цена на момент заказа
  comment    VARCHAR(80) NULL,
  CONSTRAINT chk_qty CHECK (quantity BETWEEN 1 AND 50),
  CONSTRAINT fk_oi_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_oi_dish  FOREIGN KEY (dish_id)  REFERENCES dishes(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 8. Брони столов
CREATE TABLE reservations (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NULL,
  table_id   INT UNSIGNED NULL,
  name       VARCHAR(120) NOT NULL,
  phone      VARCHAR(20)  NOT NULL,
  res_date   DATE NOT NULL,
  res_time   TIME NOT NULL,
  guests     TINYINT UNSIGNED NOT NULL,
  preference VARCHAR(40) NULL,
  comment    VARCHAR(200) NULL,
  status     ENUM('new','confirmed','cancelled') NOT NULL DEFAULT 'new',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_guests CHECK (guests BETWEEN 1 AND 20),
  CONSTRAINT fk_res_user  FOREIGN KEY (user_id)  REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_res_table FOREIGN KEY (table_id) REFERENCES restaurant_tables(id) ON DELETE SET NULL,
  INDEX idx_res_date (res_date, res_time)
) ENGINE=InnoDB;

-- 9. Платежи
CREATE TABLE payments (
  id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  method   ENUM('kaspi','halyk','cash') NOT NULL,
  amount   INT UNSIGNED NOT NULL,
  status   ENUM('pending','paid','refunded') NOT NULL DEFAULT 'pending',
  paid_at  DATETIME NULL,
  CONSTRAINT fk_pay_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 10. Возвраты
CREATE TABLE returns (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id   INT UNSIGNED NOT NULL,
  amount     INT UNSIGNED NOT NULL,
  reason     VARCHAR(200) NOT NULL,
  items_text VARCHAR(200) NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_ret_amount CHECK (amount > 0),
  CONSTRAINT fk_ret_order FOREIGN KEY (order_id)   REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_ret_user  FOREIGN KEY (created_by) REFERENCES users(id)  ON DELETE SET NULL
) ENGINE=InnoDB;

-- 11. Отзывы о блюдах (один отзыв пользователя на блюдо)
CREATE TABLE reviews (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  dish_id    INT UNSIGNED NOT NULL,
  user_id    INT UNSIGNED NOT NULL,
  rating     TINYINT UNSIGNED NOT NULL,
  body       VARCHAR(300) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5),
  CONSTRAINT fk_rev_dish FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE,
  CONSTRAINT fk_rev_user FOREIGN KEY (user_id) REFERENCES users(id)  ON DELETE CASCADE,
  UNIQUE KEY uq_review (dish_id, user_id)
) ENGINE=InnoDB;
