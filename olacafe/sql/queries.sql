-- Ola Cafe — нетривиальные SQL-запросы проекта (Q1–Q12).
-- Каждый запрос выполняется в приложении (файл и страница указаны в комментарии) и даёт видимый результат.
-- Здесь параметры заменены примерами, чтобы запросы можно было запускать вручную в phpMyAdmin.
USE ola_cafe;

-- Q1. Меню: JOIN + LEFT JOIN + AVG/COUNT + GROUP BY, фильтры, сортировка, пагинация
--     includes/queries.php → menu_query()  ·  страницы menu.php, api/menu.php, index.php, admin/menu.php
SELECT d.id, d.name, d.price, c.name AS category, ROUND(AVG(r.rating),1) AS rating, COUNT(r.id) AS reviews
FROM dishes d
JOIN categories c ON c.id = d.category_id
LEFT JOIN reviews r ON r.dish_id = d.id
WHERE d.is_visible = 1 AND d.price BETWEEN 2000 AND 3000 AND (d.name LIKE '%а%' OR d.description LIKE '%а%')
GROUP BY d.id
ORDER BY rating DESC, reviews DESC
LIMIT 8 OFFSET 0;

-- Q2. Топ блюд по выручке: JOIN 3 таблиц + SUM/COUNT + GROUP BY            (admin/index.php)
SELECT d.name, SUM(oi.quantity) AS qty, SUM(oi.quantity * oi.unit_price) AS revenue, COUNT(DISTINCT o.id) AS orders_cnt
FROM order_items oi JOIN orders o ON o.id = oi.order_id JOIN dishes d ON d.id = oi.dish_id
WHERE o.status <> 'cancelled'
GROUP BY d.id ORDER BY revenue DESC LIMIT 5;

-- Q3. Выручка по дням за 14 дней: даты + SUM/COUNT/AVG                       (api/stats.php → график в admin/index.php)
SELECT DATE(created_at) AS day, COUNT(*) AS orders_cnt, SUM(total) AS revenue, ROUND(AVG(total)) AS avg_check
FROM orders
WHERE status <> 'cancelled' AND created_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
GROUP BY DATE(created_at) ORDER BY day DESC;

-- Q4. Официанты: JOIN + COUNT/SUM/AVG/MAX + GROUP BY + HAVING                (admin/waiters.php)
SELECT w.name, COUNT(o.id) AS orders_cnt, SUM(o.total) AS revenue, ROUND(AVG(o.total)) AS avg_check, MAX(o.total) AS max_check
FROM waiters w JOIN orders o ON o.waiter_id = w.id AND o.status <> 'cancelled'
GROUP BY w.id HAVING COUNT(o.id) >= 3 ORDER BY revenue DESC;

-- Q5. Пользователи: LEFT JOIN + подзапрос в SELECT + SUM + HAVING            (admin/users.php)
SELECT u.id, u.first_name, u.email, COUNT(o.id) AS orders_cnt, COALESCE(SUM(o.total),0) AS spent,
       (SELECT COUNT(*) FROM reservations r WHERE r.user_id = u.id) AS res_cnt
FROM users u LEFT JOIN orders o ON o.user_id = u.id AND o.status <> 'cancelled'
GROUP BY u.id HAVING spent >= 10000 ORDER BY spent DESC;

-- Q6. Блюда, которые ни разу не заказывали: подзапрос NOT EXISTS              (admin/index.php)
SELECT d.id, d.name, d.price FROM dishes d
WHERE d.is_visible = 1 AND NOT EXISTS (SELECT 1 FROM order_items oi WHERE oi.dish_id = d.id);

-- Q7. Заказы выше среднего чека: подзапрос AVG в WHERE + LEFT JOIN            (admin/index.php)
SELECT o.id, o.total, CONCAT(u.first_name,' ',u.last_name) AS guest
FROM orders o LEFT JOIN users u ON u.id = o.user_id
WHERE o.status <> 'cancelled' AND o.total > (SELECT AVG(total) FROM orders WHERE status <> 'cancelled')
ORDER BY o.total DESC LIMIT 5;

-- Q8. Выручка по категориям: 4 таблицы, LEFT JOIN, SUM/COUNT/MAX             (admin/index.php)
SELECT c.name, COUNT(DISTINCT d.id) AS dishes_cnt, COALESCE(SUM(oi.quantity),0) AS sold,
       COALESCE(SUM(oi.quantity * oi.unit_price),0) AS revenue, COALESCE(MAX(oi.unit_price),0) AS max_price
FROM categories c
LEFT JOIN dishes d ON d.category_id = c.id
LEFT JOIN order_items oi ON oi.dish_id = d.id
LEFT JOIN orders o ON o.id = oi.order_id AND o.status <> 'cancelled'
GROUP BY c.id ORDER BY revenue DESC;

-- Q9. Чистая выручка за 30 дней: SUM по заказам + подзапрос по возвратам      (api/stats.php)
SELECT COUNT(o.id) AS orders_cnt, COALESCE(SUM(o.total),0) AS gross,
       (SELECT COALESCE(SUM(r.amount),0) FROM returns r WHERE r.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)) AS refunded
FROM orders o WHERE o.status <> 'cancelled' AND o.created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY);

-- Q10. Свободные столы на дату/время: NOT IN + подзапрос, брони пересекаются ±2 часа   (reserve.php, api/slots.php)
SELECT t.id, t.number, t.seats, t.zone FROM restaurant_tables t
WHERE t.seats >= 4 AND t.id NOT IN (
  SELECT r.table_id FROM reservations r
  WHERE r.table_id IS NOT NULL AND r.res_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY) AND r.status <> 'cancelled'
    AND ABS(TIME_TO_SEC(TIMEDIFF(r.res_time, '19:00:00'))) < 7200)
ORDER BY t.seats, t.number;

-- Q11. Брони: JOIN столов, фильтр по статусу и диапазону дат, сортировка       (admin/reservations.php)
SELECT r.id, r.name, r.res_date, r.res_time, r.guests, r.status, t.number AS table_number, t.zone
FROM reservations r LEFT JOIN restaurant_tables t ON t.id = r.table_id
WHERE r.status = 'confirmed' AND r.res_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
ORDER BY r.res_date DESC, r.res_time DESC;

-- Q12. Заказы: 3 JOIN + LEFT JOIN + подзапросы (возвраты, GROUP_CONCAT состава)   (admin/orders.php)
SELECT o.id, o.total, o.status, t.number AS table_number, w.name AS waiter, CONCAT(u.first_name,' ',u.last_name) AS guest,
       (SELECT COALESCE(SUM(amount),0) FROM returns r WHERE r.order_id = o.id) AS refunded,
       (SELECT GROUP_CONCAT(CONCAT(d.name,' × ',oi.quantity) SEPARATOR ' · ')
          FROM order_items oi JOIN dishes d ON d.id = oi.dish_id WHERE oi.order_id = o.id) AS items_text
FROM orders o
JOIN restaurant_tables t ON t.id = o.table_id
JOIN waiters w ON w.id = o.waiter_id
LEFT JOIN users u ON u.id = o.user_id
WHERE o.status = 'served' AND DATE(o.created_at) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
ORDER BY o.created_at DESC LIMIT 10;

-- ───────── INSERT / UPDATE / DELETE (используются в приложении) ─────────
-- INSERT  заказа и позиций в транзакции (order.php):
--   START TRANSACTION;
--   INSERT INTO orders (user_id, table_id, waiter_id, total, comment, status) VALUES (2, 3, 1, 4000, NULL, 'new');
--   INSERT INTO order_items (order_id, dish_id, quantity, unit_price) VALUES (LAST_INSERT_ID(), 1, 1, 2800);
--   COMMIT;
-- UPDATE  статуса заказа (api/admin_status.php):   UPDATE orders SET status = 'served' WHERE id = 1;
-- UPDATE  платежей при «Подан»:                   UPDATE payments SET status = 'paid', paid_at = NOW() WHERE order_id = 1 AND status = 'pending';
-- DELETE  блюда (admin/menu.php):                 DELETE FROM dishes WHERE id = 17;
