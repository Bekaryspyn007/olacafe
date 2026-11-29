<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_login();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$o = one('SELECT id, user_id, total, status FROM orders WHERE id = ?', [$id]);
if (!$o || ((int)$o['user_id'] !== (int)$u['id'] && $u['role'] !== 'admin')) fail_page(404, 'Заказ не найден', 'Такого заказа нет или он вам недоступен.');
if ($o['status'] === 'cancelled') fail_page(409, 'Заказ отменён', 'Для отменённого заказа оплата недоступна.');
$pay = one('SELECT * FROM payments WHERE order_id = ? ORDER BY id DESC LIMIT 1', [$id]);
if (is_post()) {
  csrf_require();
  $m = post('method');
  if (!isset(PAY_METHODS[$m])) { flash('err', 'Выберите способ оплаты из списка.'); redirect('payment.php?id=' . $id); }
  if ($pay && $pay['status'] === 'paid') { flash('', 'Заказ уже оплачен.'); redirect('payment.php?id=' . $id); }
  if ($pay) q('UPDATE payments SET method = ? WHERE id = ?', [$m, $pay['id']]);
  else q('INSERT INTO payments (order_id, method, amount, status) VALUES (?,?,?,\'pending\')', [$id, $m, $o['total']]);
  flash('ok', 'Способ оплаты: ' . PAY_METHODS[$m][0]); redirect('payment.php?id=' . $id);
}
$page = 'payment'; $pageTitle = 'Оплата';
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="narrow"><div class="pay-wrap" id="payBox">
  <div class="sec-head" style="padding:0 0 18px"><div class="eyebrow">Оплата</div><h1 class="sec-title">Выберите <em>способ</em></h1></div>
  <div class="order-sum-row total" style="margin-bottom:18px"><span>К оплате · заказ #<?= $id ?></span><span><?= money($o['total']) ?></span></div>
  <?php if ($pay): ?><div class="info-box <?= $pay['status'] === 'paid' ? 'green' : '' ?>">Способ: <b><?= e(PAY_METHODS[$pay['method']][0]) ?></b> · статус: <b><?= ['pending' => 'ожидает оплаты', 'paid' => 'оплачено', 'refunded' => 'возврат'][$pay['status']] ?></b></div>
    <?php if ($pay['status'] !== 'paid' && PAY_METHODS[$pay['method']][3]): ?><p><a class="btn btn-primary" href="<?= e(PAY_METHODS[$pay['method']][3]) ?>" target="_blank" rel="noopener">Открыть <?= e(PAY_METHODS[$pay['method']][0]) ?> →</a></p><?php endif; ?><?php endif; ?>
  <?php if (!$pay || $pay['status'] !== 'paid'): ?>
  <form method="post" class="pay-methods-wrap" id="paymentGrid"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"/>
    <?php foreach (PAY_METHODS as $k => [$name, $icon, $color]): ?><button class="pay-method-btn" name="method" value="<?= e($k) ?>" type="submit" style="--pay-color:<?= e($color) ?>"><div class="pay-method-icon"><?= $icon ?></div><div class="pay-method-name"><?= e($name) ?></div><div class="pay-method-arrow">→</div></button><?php endforeach; ?>
  </form><?php endif; ?>
  <a class="lnk center-lnk" href="<?= e(url('profile.php')) ?>">Мой кабинет</a>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php';
