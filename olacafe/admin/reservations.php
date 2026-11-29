<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
if (is_post()) {
  csrf_require();
  if (post('action') === 'delete') { $n = q('DELETE FROM reservations WHERE id = ?', [(int)post('id')])->rowCount(); flash($n ? 'ok' : 'err', $n ? 'Бронь удалена' : 'Бронь не найдена'); }
  redirect('admin/reservations.php');
}
$f = ['status' => isset(RES_STATUS[$_GET['status'] ?? '']) ? $_GET['status'] : '', 'from' => v_date($_GET['from'] ?? '') ? $_GET['from'] : '', 'to' => v_date($_GET['to'] ?? '') ? $_GET['to'] : ''];
$pg = max(1, (int)($_GET['page'] ?? 1));
[, $total] = reservations_list($f, 1, 0); $pages = max(1, (int)ceil($total / ADMIN_PER_PAGE)); $pg = min($pg, $pages);
[$rows] = reservations_list($f, ADMIN_PER_PAGE, ($pg - 1) * ADMIN_PER_PAGE);
$page = 'admin'; $pageTitle = 'Брони (админ)'; $adminTab = 'reservations'; $scripts = ['admin.js'];
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/admin_nav.php';
?>
<form class="filter-bar" method="get">
  <div class="form-sec"><label class="form-label" for="rStatus">Статус</label><select class="form-select" id="rStatus" name="status"><option value="">Все</option><?php foreach (RES_STATUS as $k => $v): ?><option value="<?= $k ?>" <?= $f['status'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
  <div class="form-sec"><label class="form-label" for="rFrom">С даты</label><input class="form-input" id="rFrom" type="date" name="from" value="<?= e($f['from']) ?>"/></div>
  <div class="form-sec"><label class="form-label" for="rTo">По дату</label><input class="form-input" id="rTo" type="date" name="to" value="<?= e($f['to']) ?>"/></div>
  <button class="btn btn-primary" type="submit" style="padding:10px 18px">Применить</button><a class="btn-ghost" href="<?= e(url('admin/reservations.php')) ?>">Сбросить</a></form>
<div style="font-size:12px;color:var(--muted);margin-bottom:14px">Найдено броней: <?= $total ?></div>
<?php foreach ($rows as $r): ?>
<div class="res-card"><div class="res-card-head"><div><b><?= e($r['name']) ?></b> <span style="font-size:12px;color:var(--muted)">· <?= e($r['phone']) ?></span></div>
  <select class="status-select" data-status-type="reservation" data-id="<?= $r['id'] ?>" aria-label="Статус брони"><?php foreach (RES_STATUS as $k => $v): ?><option value="<?= $k ?>" <?= $k === $r['status'] ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
  <div class="res-info">#<?= $r['id'] ?> · <?= e(fmt_date($r['res_date'])) ?>, <?= e(substr($r['res_time'], 0, 5)) ?> · гостей: <?= (int)$r['guests'] ?> · стол: <?= $r['table_number'] ? '№ ' . (int)$r['table_number'] . ' (' . e($r['zone']) . ')' : '—' ?><?= $r['preference'] ? ' · ' . e($r['preference']) : '' ?></div>
  <?php if ($r['comment']): ?><div class="res-info">💬 <?= e($r['comment']) ?></div><?php endif; ?>
  <form method="post" class="inline-form" data-confirm="Удалить бронь #<?= $r['id'] ?>?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"/><input type="hidden" name="id" value="<?= $r['id'] ?>"/><button class="act act-del" type="submit">🗑 Удалить</button></form></div>
<?php endforeach; if (!$rows): ?><div class="info-box">Броней по такому фильтру нет.</div><?php endif; ?>
<?= pager_html($pg, $pages, $f) ?>
<?php require __DIR__ . '/../includes/admin_end.php'; require __DIR__ . '/../includes/footer.php';
