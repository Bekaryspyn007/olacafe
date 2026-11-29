<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_login();
$type = ($_GET['type'] ?? '') === 'reservation' ? 'reservation' : 'order'; $id = (int)($_GET['id'] ?? 0);
$isOrder = $type === 'order'; $rec = null;
if ($isOrder) {
  $rec = one('SELECT o.*, t.number AS table_number, w.name AS waiter, (SELECT COALESCE(SUM(quantity),0) FROM order_items WHERE order_id = o.id) AS items_cnt
              FROM orders o JOIN restaurant_tables t ON t.id = o.table_id JOIN waiters w ON w.id = o.waiter_id WHERE o.id = ?', [$id]);
} else {
  $rec = one('SELECT r.*, t.number AS table_number FROM reservations r LEFT JOIN restaurant_tables t ON t.id = r.table_id WHERE r.id = ?', [$id]);
}
// доступ только к своим записям (админ видит всё) — проверяется на сервере
if (!$rec || ((int)$rec['user_id'] !== (int)$u['id'] && $u['role'] !== 'admin')) fail_page(404, 'Запись не найдена', 'Такой записи нет или она вам недоступна.');
$page = 'confirm'; $pageTitle = 'Подтверждение';
require __DIR__ . '/includes/header.php';
$rows = $isOrder
  ? [['Номер заказа', '#' . $rec['id']], ['Дата', fmt_date($rec['created_at']) . ', ' . date('H:i', strtotime($rec['created_at']))], ['Стол', '№ ' . $rec['table_number']], ['Официант', $rec['waiter']], ['Позиций', $rec['items_cnt']], ['Сумма', money($rec['total'])], ['Статус', ORDER_STATUS[$rec['status']]]]
  : [['Номер брони', '#' . $rec['id']], ['Дата', fmt_date($rec['res_date'])], ['Время', substr($rec['res_time'], 0, 5)], ['Гостей', $rec['guests']], ['Стол', $rec['table_number'] ? '№ ' . $rec['table_number'] : 'будет назначен рестораном'], ['Статус', RES_STATUS[$rec['status']]]];
?>
<div class="page active"><div class="narrow"><div class="conf-wrap" id="conf">
  <div class="conf-ok">✓</div><h1 class="sec-title" style="text-align:center"><?= $isOrder ? 'Заказ <em>принят</em>!' : 'Бронь <em>принята</em>!' ?></h1>
  <p class="conf-sub"><?= $isOrder ? 'Официант уже получил ваш заказ.' : 'Мы свяжемся с вами для подтверждения.' ?></p>
  <dl class="conf-list"><?php foreach ($rows as [$a, $b]): ?><dt><?= e($a) ?></dt><dd><?= e($b) ?></dd><?php endforeach; ?></dl>
  <?php if ($isOrder): ?><a class="btn btn-primary btn-full" href="<?= e(url('payment.php?id=' . $rec['id'])) ?>">Перейти к оплате</a><?php endif; ?>
  <a class="btn <?= $isOrder ? 'btn-ghost' : 'btn-primary btn-full' ?>" style="display:flex" href="<?= e(url('profile.php')) ?>">Мои заказы и брони</a>
  <a class="lnk center-lnk" href="<?= e(url('index.php')) ?>">На главную</a>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php';
