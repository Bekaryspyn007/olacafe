<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_login();
if (!cart_get()) { flash('', 'Корзина пуста — добавьте блюда.'); redirect('cart.php'); }
$tables  = all('SELECT id, number, seats, zone FROM restaurant_tables ORDER BY number');
$waiters = all('SELECT id, name FROM waiters WHERE is_active = 1 ORDER BY name');
$errors = []; $in = $_POST;

if (is_post()) {
  csrf_require();
  $tableId = (int)post('table_id'); $waiterId = (int)post('waiter_id'); $comment = post('comment');
  if (!in_array($tableId, array_column($tables, 'id'), true)) $errors['table_id'] = 'Выберите стол из списка';
  if (!in_array($waiterId, array_column($waiters, 'id'), true)) $errors['waiter_id'] = 'Выберите официанта';
  if (len($comment) > 200) $errors['comment'] = 'Комментарий не длиннее 200 символов';
  if (!$errors) {
    $pdo = db();
    $pdo->beginTransaction();           // заказ + позиции — одна транзакция: либо всё сохранилось, либо ничего
    try {
      $lines = cart_lines();            // цены берём из БД, а не от клиента
      if (!$lines) throw new RuntimeException('empty');
      $total = cart_total($lines);
      q('INSERT INTO orders (user_id, table_id, waiter_id, total, comment, status) VALUES (?,?,?,?,?,\'new\')', [$u['id'], $tableId, $waiterId, $total, $comment ?: null]);
      $orderId = (int)$pdo->lastInsertId();
      $st = $pdo->prepare('INSERT INTO order_items (order_id, dish_id, quantity, unit_price, comment) VALUES (?,?,?,?,?)');
      foreach ($lines as $l) $st->execute([$orderId, $l['id'], $l['qty'], $l['price'], $l['comment'] ?: null]);
      $pdo->commit();
    } catch (Throwable $ex) {
      if ($pdo->inTransaction()) $pdo->rollBack();
      if ($ex instanceof RuntimeException) { flash('err', 'Корзина пуста.'); redirect('cart.php'); }
      throw $ex;
    }
    $txt = "🍽 Новый заказ #$orderId — " . APP_NAME . "\n\n🪑 Стол: " . array_column($tables, 'number', 'id')[$tableId] . "   👤 Официант: " . array_column($waiters, 'name', 'id')[$waiterId] . "\n\n"
         . implode("\n", array_map(fn($l) => "  • {$l['name']} × {$l['qty']} — " . money($l['sum']) . ($l['comment'] ? " ({$l['comment']})" : ''), $lines)) . "\n\n💰 " . money($total);
    $_SESSION['cart'] = [];
    telegram($txt);
    redirect('confirmation.php?type=order&id=' . $orderId);
  }
}
$lines = cart_lines(); $total = cart_total($lines);
$page = 'order'; $pageTitle = 'Оформление заказа'; $scripts = ['order.js'];
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="narrow"><form class="order-wrap" id="orderForm" method="post" novalidate><?= csrf_field() ?>
  <div class="sec-head" style="padding:0 0 22px"><div class="eyebrow">Оформление</div><h1 class="sec-title">Ваш <em>заказ</em></h1></div>
  <div class="order-summary"><div class="order-sum-label">Состав заказа</div>
    <?php foreach ($lines as $l): ?><div class="order-sum-row"><span><?= e($l['name']) ?> × <?= (int)$l['qty'] ?><?= $l['comment'] ? ' <span style="font-size:11px;color:var(--sage)">(' . e($l['comment']) . ')</span>' : '' ?></span><span><?= money($l['sum']) ?></span></div><?php endforeach; ?>
    <div class="order-sum-row total"><span>Итого</span><span><?= money($total) ?></span></div></div>
  <div class="form-sec"><label class="form-label" for="tableId">Стол</label>
    <select class="form-select<?= inv($errors, 'table_id') ?>" id="tableId" name="table_id"><option value="">Выберите стол…</option>
      <?php foreach ($tables as $t): ?><option value="<?= $t['id'] ?>" <?= ($in['table_id'] ?? '') == $t['id'] ? 'selected' : '' ?>>№ <?= $t['number'] ?> · <?= e($t['zone']) ?> · мест: <?= $t['seats'] ?></option><?php endforeach; ?></select><?= err_html($errors, 'table_id') ?></div>
  <div class="form-sec"><label class="form-label">Ваш официант</label><div class="waiter-select-wrap" id="waiterBtns">
      <?php foreach ($waiters as $w): ?><button type="button" class="waiter-btn <?= ($in['waiter_id'] ?? '') == $w['id'] ? 'active' : '' ?>" data-id="<?= $w['id'] ?>"><?= e($w['name']) ?></button><?php endforeach; ?></div>
    <input type="hidden" id="waiterId" name="waiter_id" value="<?= old($in, 'waiter_id') ?>"/><?= err_html($errors, 'waiter_id') ?></div>
  <div class="form-sec"><label class="form-label" for="orderComment">Комментарий к заказу</label><textarea class="form-input<?= inv($errors, 'comment') ?>" id="orderComment" name="comment" maxlength="200" placeholder="Пожелания, аллергии..."><?= old($in, 'comment') ?></textarea><?= err_html($errors, 'comment') ?></div>
  <button class="btn btn-primary btn-full" id="submitOrderBtn" type="submit">Отправить заказ</button>
  <a class="btn-ghost" style="display:flex;justify-content:center" href="<?= e(url('cart.php')) ?>">← Вернуться в корзину</a>
</form></div></div>
<?php require __DIR__ . '/includes/footer.php';
