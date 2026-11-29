<?php
/**
 * Все «сложные» SQL-запросы проекта. Каждый помечен номером (Q1…Q12) — те же запросы лежат в sql/queries.sql.
 * Везде prepared statements: пользовательский ввод идёт только через параметры.
 */

/** Q1 — меню: JOIN категорий + LEFT JOIN отзывов + AVG/COUNT + GROUP BY. Поиск, фильтр по категории и цене, сортировка, пагинация. */
function menu_query(array $f, bool $onlyVisible = true): array {
  $where = $onlyVisible ? ['d.is_visible = 1'] : ['1=1']; $p = [];
  if (($f['q'] ?? '') !== '')   { $like = '%' . addcslashes($f['q'], '%_\\') . '%'; $where[] = '(d.name LIKE :q1 OR d.description LIKE :q2)'; $p[':q1'] = $like; $p[':q2'] = $like; }
  if (($f['cat'] ?? 'all') !== 'all' && $f['cat'] !== '') { $where[] = 'c.slug = :cat'; $p[':cat'] = $f['cat']; }
  $price = $f['price'] ?? '';
  if ($price === 'lt')  $where[] = 'd.price < 2000';
  if ($price === 'mid') $where[] = 'd.price BETWEEN 2000 AND 3000';
  if ($price === 'gt')  $where[] = 'd.price > 3000';
  $order = ['price_asc' => 'd.price ASC', 'price_desc' => 'd.price DESC', 'name' => 'd.name ASC', 'rating' => 'rating DESC, reviews DESC'][$f['sort'] ?? ''] ?? 'd.is_hit DESC, d.id ASC';
  $per = max(1, (int)($f['per'] ?? PER_PAGE)); $page = max(1, (int)($f['page'] ?? 1));
  $w = implode(' AND ', $where);
  $total = (int)val("SELECT COUNT(*) FROM dishes d JOIN categories c ON c.id = d.category_id WHERE $w", $p);
  $pages = max(1, (int)ceil($total / $per)); $page = min($page, $pages);
  $sql = "SELECT d.id, d.name, d.description, d.price, d.weight, d.emoji, d.photo_url, d.features, d.is_hit, d.is_visible,
                 c.slug AS category, c.name AS category_name,
                 ROUND(AVG(r.rating), 1) AS rating, COUNT(r.id) AS reviews
          FROM dishes d
          JOIN categories c ON c.id = d.category_id
          LEFT JOIN reviews r ON r.dish_id = d.id
          WHERE $w GROUP BY d.id ORDER BY $order LIMIT $per OFFSET " . (($page - 1) * $per);
  $items = array_map(fn($r) => ['photo_url' => photo_src($r['photo_url'])] + $r, all($sql, $p));
  return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => $pages];
}

/** Q2 — топ блюд по выручке: 3 таблицы + SUM/COUNT + GROUP BY. */
function report_top_dishes(int $limit = 5): array {
  return all("SELECT d.name, SUM(oi.quantity) AS qty, SUM(oi.quantity * oi.unit_price) AS revenue, COUNT(DISTINCT o.id) AS orders_cnt
              FROM order_items oi JOIN orders o ON o.id = oi.order_id JOIN dishes d ON d.id = oi.dish_id
              WHERE o.status <> 'cancelled' GROUP BY d.id ORDER BY revenue DESC LIMIT $limit");
}
/** Q3 — выручка по дням за N дней (даты, SUM, COUNT, AVG). */
function report_revenue_by_day(int $days = 14): array {
  return all("SELECT DATE(created_at) AS day, COUNT(*) AS orders_cnt, SUM(total) AS revenue, ROUND(AVG(total)) AS avg_check
              FROM orders WHERE status <> 'cancelled' AND created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
              GROUP BY DATE(created_at) ORDER BY day DESC", [$days]);
}
/** Q4 — официанты: JOIN + SUM/COUNT/AVG/MAX + GROUP BY + HAVING (минимум заказов). */
function report_waiters(int $minOrders = 1): array {
  return all("SELECT w.id, w.name, COUNT(o.id) AS orders_cnt, SUM(o.total) AS revenue, ROUND(AVG(o.total)) AS avg_check, MAX(o.total) AS max_check
              FROM waiters w JOIN orders o ON o.waiter_id = w.id AND o.status <> 'cancelled'
              GROUP BY w.id HAVING COUNT(o.id) >= ? ORDER BY revenue DESC", [$minOrders]);
}
/** Q5 — пользователи: LEFT JOIN заказов (+ броней подзапросом), SUM, HAVING по минимальной сумме. Поиск по имени/email. */
function users_report(string $search = '', int $minSpent = 0): array {
  $p = [':min' => $minSpent]; $w = '1=1';
  if ($search !== '') { $like = '%' . addcslashes($search, '%_\\') . '%'; $w = '(u.first_name LIKE :s1 OR u.last_name LIKE :s2 OR u.email LIKE :s3)'; $p[':s1'] = $p[':s2'] = $p[':s3'] = $like; }
  return all("SELECT u.id, u.first_name, u.last_name, u.email, u.phone, u.role, u.created_at,
                     COUNT(o.id) AS orders_cnt, COALESCE(SUM(o.total), 0) AS spent,
                     (SELECT COUNT(*) FROM reservations r WHERE r.user_id = u.id) AS res_cnt
              FROM users u LEFT JOIN orders o ON o.user_id = u.id AND o.status <> 'cancelled'
              WHERE $w GROUP BY u.id HAVING spent >= :min ORDER BY spent DESC, u.id", $p);
}
/** Q6 — блюда, которые ещё ни разу не заказывали: подзапрос NOT EXISTS. */
function report_never_ordered(): array {
  return all("SELECT d.id, d.name, d.price FROM dishes d
              WHERE d.is_visible = 1 AND NOT EXISTS (SELECT 1 FROM order_items oi WHERE oi.dish_id = d.id) ORDER BY d.name");
}
/** Q7 — «крупные» заказы: подзапрос со средним чеком в WHERE + JOIN. */
function report_big_orders(int $limit = 5): array {
  return all("SELECT o.id, o.total, o.created_at, CONCAT(u.first_name, ' ', u.last_name) AS guest
              FROM orders o LEFT JOIN users u ON u.id = o.user_id
              WHERE o.status <> 'cancelled' AND o.total > (SELECT AVG(total) FROM orders WHERE status <> 'cancelled')
              ORDER BY o.total DESC LIMIT $limit");
}
/** Q8 — выручка по категориям: 4 таблицы + SUM/COUNT/MAX + GROUP BY (LEFT JOIN — категории без продаж тоже видны). */
function report_categories(): array {
  return all("SELECT c.name, COUNT(DISTINCT d.id) AS dishes_cnt, COALESCE(SUM(oi.quantity), 0) AS sold,
                     COALESCE(SUM(oi.quantity * oi.unit_price), 0) AS revenue, COALESCE(MAX(oi.unit_price), 0) AS max_price
              FROM categories c LEFT JOIN dishes d ON d.category_id = c.id
              LEFT JOIN order_items oi ON oi.dish_id = d.id
              LEFT JOIN orders o ON o.id = oi.order_id AND o.status <> 'cancelled'
              GROUP BY c.id ORDER BY revenue DESC");
}
/** Q9 — чистая выручка за N дней: SUM по заказам + подзапрос по возвратам (orders, returns). */
function report_net_revenue(int $days = 30): array {
  return one("SELECT COUNT(o.id) AS orders_cnt, COALESCE(SUM(o.total), 0) AS gross,
                     (SELECT COALESCE(SUM(r.amount), 0) FROM returns r WHERE r.created_at >= DATE_SUB(CURDATE(), INTERVAL :d2 DAY)) AS refunded
              FROM orders o WHERE o.status <> 'cancelled' AND o.created_at >= DATE_SUB(CURDATE(), INTERVAL :d1 DAY)",
              [':d1' => $days, ':d2' => $days]);
}
/** Q10 — свободные столы на дату/время: подзапрос NOT IN (пересечение броней ±2 часа) + вместимость. */
function free_tables(string $date, string $time, int $guests): array {
  return all("SELECT t.id, t.number, t.seats, t.zone FROM restaurant_tables t
              WHERE t.seats >= :g AND t.id NOT IN (
                SELECT r.table_id FROM reservations r
                WHERE r.table_id IS NOT NULL AND r.res_date = :d AND r.status <> 'cancelled'
                  AND ABS(TIME_TO_SEC(TIMEDIFF(r.res_time, :t))) < 7200)
              ORDER BY t.seats, t.number", [':g' => $guests, ':d' => $date, ':t' => $time]);
}
/** Q11 — брони: JOIN столов + LEFT JOIN пользователей, фильтр по дате/статусу, сортировка по дате. */
function reservations_list(array $f, int $limit, int $offset): array {
  $w = ['1=1']; $p = [];
  if (!empty($f['status'])) { $w[] = 'r.status = :st'; $p[':st'] = $f['status']; }
  if (!empty($f['from']))   { $w[] = 'r.res_date >= :from'; $p[':from'] = $f['from']; }
  if (!empty($f['to']))     { $w[] = 'r.res_date <= :to'; $p[':to'] = $f['to']; }
  $ws = implode(' AND ', $w);
  $total = (int)val("SELECT COUNT(*) FROM reservations r WHERE $ws", $p);
  $rows = all("SELECT r.*, t.number AS table_number, t.zone FROM reservations r LEFT JOIN restaurant_tables t ON t.id = r.table_id
               WHERE $ws ORDER BY r.res_date DESC, r.res_time DESC LIMIT $limit OFFSET $offset", $p);
  return [$rows, $total];
}
/** Q12 — заказы для админки: JOIN официантов/столов + LEFT JOIN пользователей, фильтры, пагинация. */
function orders_list(array $f, int $limit, int $offset): array {
  $w = ['1=1']; $p = [];
  if (!empty($f['status'])) { $w[] = 'o.status = :st'; $p[':st'] = $f['status']; }
  if (!empty($f['date']))   { $w[] = 'DATE(o.created_at) = :d'; $p[':d'] = $f['date']; }
  if (!empty($f['waiter'])) { $w[] = 'o.waiter_id = :w'; $p[':w'] = (int)$f['waiter']; }
  $ws = implode(' AND ', $w);
  $total = (int)val("SELECT COUNT(*) FROM orders o WHERE $ws", $p);
  $rows = all("SELECT o.id, o.total, o.comment, o.status, o.created_at, t.number AS table_number, w.name AS waiter,
                      CONCAT(u.first_name, ' ', u.last_name) AS guest,
                      (SELECT COALESCE(SUM(amount),0) FROM returns r WHERE r.order_id = o.id) AS refunded,
                      (SELECT GROUP_CONCAT(CONCAT(d.name, ' × ', oi.quantity) SEPARATOR ' · ') FROM order_items oi JOIN dishes d ON d.id = oi.dish_id WHERE oi.order_id = o.id) AS items_text
               FROM orders o JOIN restaurant_tables t ON t.id = o.table_id JOIN waiters w ON w.id = o.waiter_id LEFT JOIN users u ON u.id = o.user_id
               WHERE $ws ORDER BY o.created_at DESC, o.id DESC LIMIT $limit OFFSET $offset", $p);
  return [$rows, $total];
}
function pager_html(int $page, int $pages, array $keep = []): string {
  if ($pages <= 1) return '';
  $h = '<nav class="pager" aria-label="Страницы">';
  for ($i = 1; $i <= $pages; $i++) $h .= '<a class="pg ' . ($i === $page ? 'active' : '') . '" href="?' . e(http_build_query(array_filter($keep, fn($v) => $v !== '' && $v !== null) + ['page' => $i])) . '">' . $i . '</a>';
  return $h . '</nav>';
}
