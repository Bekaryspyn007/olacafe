<?php
require __DIR__ . '/../includes/bootstrap.php';
$admin = require_admin();
$f = ['status' => isset(ORDER_STATUS[$_GET['status'] ?? '']) ? $_GET['status'] : '', 'date' => v_date($_GET['date'] ?? '') ? $_GET['date'] : '', 'waiter' => (int)($_GET['waiter'] ?? 0) ?: ''];
$pg = max(1, (int)($_GET['page'] ?? 1));
[, $total] = orders_list($f, 1, 0); $pages = max(1, (int)ceil($total / ADMIN_PER_PAGE)); $pg = min($pg, $pages);
[$rows] = orders_list($f, ADMIN_PER_PAGE, ($pg - 1) * ADMIN_PER_PAGE);
$waiters = all('SELECT id, name FROM waiters ORDER BY name');
$page = 'admin'; $pageTitle = 'Заказы'; $adminTab = 'orders'; $scripts = ['admin.js'];
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/admin_nav.php';
?>
<form class="filter-bar" method="get">
  <div class="form-sec"><label class="form-label" for="fStatus">Статус</label><select class="form-select" id="fStatus" name="status"><option value="">Все</option><?php foreach (ORDER_STATUS as $k => $v): ?><option value="<?= $k ?>" <?= $f['status'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
  <div class="form-sec"><label class="form-label" for="fDate">Дата</label><input class="form-input" id="fDate" type="date" name="date" value="<?= e($f['date']) ?>"/></div>
  <div class="form-sec"><label class="form-label" for="fWaiter">Официант</label><select class="form-select" id="fWaiter" name="waiter"><option value="">Все</option><?php foreach ($waiters as $w): ?><option value="<?= $w['id'] ?>" <?= $f['waiter'] == $w['id'] ? 'selected' : '' ?>><?= e($w['name']) ?></option><?php endforeach; ?></select></div>
  <button class="btn btn-primary" type="submit" style="padding:10px 18px">Применить</button><a class="btn-ghost" href="<?= e(url('admin/orders.php')) ?>">Сбросить</a>
</form>
<div style="font-size:12px;color:var(--muted);margin-bottom:14px">Найдено заказов: <?= $total ?>. Статус меняется прямо в карточке (без перезагрузки).</div>
<?php foreach ($rows as $o): ?>
<div class="order-card" data-order="<?= $o['id'] ?>"><div class="order-card-head"><div class="order-card-num">#<?= $o['id'] ?></div><div style="display:flex;gap:8px;align-items:center"><span style="font-size:11px;color:var(--sage)">👤 <?= e($o['waiter']) ?></span><div class="order-card-time"><?= e(fmt_date($o['created_at'])) ?>, <?= date('H:i', strtotime($o['created_at'])) ?></div></div></div>
  <div class="order-table">Стол <?= (int)$o['table_number'] ?></div> <span class="order-guest">Гость: <?= e($o['guest'] ?: '—') ?></span>
  <div class="order-items-text"><?= e($o['items_text']) ?></div>
  <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px"><div class="order-total"><?= money($o['total']) ?><?= $o['refunded'] ? ' <small style="color:#8a2c2c">(возврат ' . money($o['refunded']) . ')</small>' : '' ?></div>
    <div class="order-actions"><select class="status-select status-<?= e($o['status']) ?>" data-status-type="order" data-id="<?= $o['id'] ?>" aria-label="Статус заказа"><?php foreach (ORDER_STATUS as $k => $v): ?><option value="<?= $k ?>" <?= $k === $o['status'] ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
      <a class="act act-edit" href="<?= e(url('admin/returns.php?order=' . $o['id'])) ?>">↩ Возврат</a></div></div>
  <?php if ($o['comment']): ?><div class="order-comment-text"><?= e($o['comment']) ?></div><?php endif; ?></div>
<?php endforeach; if (!$rows): ?><div class="info-box">Заказов по такому фильтру нет.</div><?php endif; ?>
<?= pager_html($pg, $pages, $f) ?>
<?php require __DIR__ . '/../includes/admin_end.php'; require __DIR__ . '/../includes/footer.php';
