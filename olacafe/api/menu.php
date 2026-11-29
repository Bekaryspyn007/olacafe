<?php
/** GET api/menu.php?q=&cat=&price=&sort=&page= → JSON {ok, items[], total, page, pages} (Q1) */
require __DIR__ . '/../includes/bootstrap.php';
$cats = array_column(all('SELECT slug FROM categories'), 'slug');
$cat = $_GET['cat'] ?? 'all';
if ($cat !== 'all' && !in_array($cat, $cats, true)) json_error('Неизвестная категория', 422);
$price = $_GET['price'] ?? '';
if (!in_array($price, ['', 'lt', 'mid', 'gt'], true)) json_error('Неверный фильтр цены', 422);
$sort = $_GET['sort'] ?? '';
if (!in_array($sort, ['', 'price_asc', 'price_desc', 'name', 'rating'], true)) json_error('Неверная сортировка', 422);
$q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 60);
$r = menu_query(['q' => $q, 'cat' => $cat, 'price' => $price, 'sort' => $sort, 'page' => (int)($_GET['page'] ?? 1)]);
$inCart = array_map(fn($c) => $c['qty'], cart_get());
foreach ($r['items'] as &$it) { $it['id'] = (int)$it['id']; $it['price'] = (int)$it['price']; $it['reviews'] = (int)$it['reviews']; $it['in_cart'] = $inCart[$it['id']] ?? 0; }
json_out(['ok' => true] + $r);
