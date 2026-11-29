<?php
/** POST JSON {action: add|change|comment|remove|clear, id, delta, comment} → {ok, count, total, lines[]} */
require __DIR__ . '/../includes/bootstrap.php';
if (!is_post()) json_error('Только POST', 405);
if (!csrf_ok()) json_error('Сессия устарела, обновите страницу', 419);
$in = json_input(); $action = $in['action'] ?? ''; $id = (int)($in['id'] ?? 0); $name = '';
$cart = cart_get();
if (in_array($action, ['add', 'change', 'comment', 'remove'], true)) {
  $dish = one('SELECT id, name FROM dishes WHERE id = ? AND is_visible = 1', [$id]);
  if (!$dish) json_error('Блюдо не найдено', 404);
  $name = $dish['name'];
}
switch ($action) {
  case 'add':     $cart[$id] = ['qty' => min(50, ($cart[$id]['qty'] ?? 0) + 1), 'comment' => $cart[$id]['comment'] ?? '']; break;
  case 'change':
    $delta = (int)($in['delta'] ?? 0); if (!isset($cart[$id])) json_error('Блюда нет в корзине', 404);
    $cart[$id]['qty'] = min(50, $cart[$id]['qty'] + $delta); if ($cart[$id]['qty'] <= 0) unset($cart[$id]); break;
  case 'comment': if (isset($cart[$id])) $cart[$id]['comment'] = mb_substr(trim((string)($in['comment'] ?? '')), 0, 80); break;
  case 'remove':  unset($cart[$id]); break;
  case 'clear':   $cart = []; break;
  default: json_error('Неизвестное действие', 422);
}
$_SESSION['cart'] = $cart;
$lines = cart_lines();
json_out(['ok' => true, 'name' => $name, 'count' => cart_count(), 'total' => cart_total($lines), 'lines' => $lines]);
