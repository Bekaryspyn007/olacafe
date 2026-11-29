<?php
require __DIR__ . '/../includes/bootstrap.php';
$admin = require_admin();
$errors = []; $in = is_post() ? $_POST : ['order_id' => (int)($_GET['order'] ?? 0) ?: ''];
if (is_post()) {
  csrf_require();
  $oid = (int)post('order_id'); $amount = post('amount'); $reason = post('reason'); $items = post('items_text');
  if ($oid < 1) $errors['order_id'] = 'Укажите номер заказа';
  if (!ctype_digit($amount) || (int)$amount < 1) $errors['amount'] = 'Сумма — целое число больше 0';
  if ($reason === '' || len($reason) > 200) $errors['reason'] = 'Укажите причину (до 200 символов)';
  if (len($items) > 200) $errors['items_text'] = 'До 200 символов';
  if (!$errors) {
    $pdo = db(); $pdo->beginTransaction();    // возврат + смена статуса платежа — атомарно
    try {
      $o = one('SELECT id, total, status FROM orders WHERE id = ? FOR UPDATE', [$oid]);
      if (!$o) $errors['order_id'] = 'Заказ не найден';
      elseif ($o['status'] === 'cancelled') $errors['order_id'] = 'Заказ отменён — возврат не нужен';
      else {
        $already = (int)val('SELECT COALESCE(SUM(amount),0) FROM returns WHERE order_id = ?', [$oid]);
        if ((int)$amount > (int)$o['total'] - $already) $errors['amount'] = 'Сумма возврата больше остатка по заказу (доступно: ' . money($o['total'] - $already) . ')';
      }
      if ($errors) $pdo->rollBack();
      else {
        q('INSERT INTO returns (order_id, amount, reason, items_text, created_by) VALUES (?,?,?,?,?)', [$oid, (int)$amount, $reason, $items ?: null, $admin['id']]);
        if ($already + (int)$amount >= (int)$o['total']) q("UPDATE payments SET status = 'refunded' WHERE order_id = ?", [$oid]);
        $pdo->commit(); flash('ok', 'Возврат оформлен'); redirect('admin/returns.php');
      }
    } catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $ex; }
  }
}
$rows = all('SELECT r.*, o.total, CONCAT(u.first_name, " ", u.last_name) AS admin_name FROM returns r JOIN orders o ON o.id = r.order_id LEFT JOIN users u ON u.id = r.created_by ORDER BY r.created_at DESC, r.id DESC LIMIT 50');
$page = 'admin'; $pageTitle = 'Возвраты'; $adminTab = 'returns'; $scripts = ['admin.js'];
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/admin_nav.php';
?>
<form method="post" id="retForm" novalidate style="max-width:560px"><?= csrf_field() ?><h2 class="p-h">Оформить возврат</h2>
  <div class="form-row"><div class="form-sec"><label class="form-label" for="rtOrder">№ заказа</label><input class="form-input<?= inv($errors, 'order_id') ?>" id="rtOrder" name="order_id" inputmode="numeric" value="<?= old($in, 'order_id') ?>"/><?= err_html($errors, 'order_id') ?></div>
    <div class="form-sec"><label class="form-label" for="rtAmount">Сумма, ₸</label><input class="form-input<?= inv($errors, 'amount') ?>" id="rtAmount" name="amount" inputmode="numeric" value="<?= old($in, 'amount') ?>"/><?= err_html($errors, 'amount') ?></div></div>
  <div class="form-sec"><label class="form-label" for="rtReason">Причина</label><input class="form-input<?= inv($errors, 'reason') ?>" id="rtReason" name="reason" maxlength="200" value="<?= old($in, 'reason') ?>"/><?= err_html($errors, 'reason') ?></div>
  <div class="form-sec"><label class="form-label" for="rtItems">Что вернули (необязательно)</label><input class="form-input<?= inv($errors, 'items_text') ?>" id="rtItems" name="items_text" maxlength="200" value="<?= old($in, 'items_text') ?>"/><?= err_html($errors, 'items_text') ?></div>
  <button class="btn btn-primary" type="submit">Оформить возврат</button></form>
<h2 class="p-h" style="margin-top:30px">История возвратов</h2>
<?php if ($rows): ?><div class="tw"><table><tr><th>№</th><th>Заказ</th><th>Сумма</th><th>Причина</th><th>Оформил</th><th>Дата</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['id'] ?></td><td>#<?= $r['order_id'] ?></td><td><?= money($r['amount']) ?></td><td><?= e($r['reason']) ?><?= $r['items_text'] ? ' <small>(' . e($r['items_text']) . ')</small>' : '' ?></td><td><?= e($r['admin_name'] ?: '—') ?></td><td><?= e(fmt_date($r['created_at'])) ?></td></tr><?php endforeach; ?></table></div>
<?php else: ?><div class="info-box">Возвратов пока нет.</div><?php endif; ?>
<?php require __DIR__ . '/../includes/admin_end.php'; require __DIR__ . '/../includes/footer.php';
