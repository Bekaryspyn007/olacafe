<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
$errors = [];
if (is_post()) {
  csrf_require(); $act = post('action');
  if ($act === 'add') { $n = post('name'); if (len($n) < 2 || len($n) > 60) $errors['name'] = 'Имя: от 2 до 60 символов'; else { q('INSERT INTO waiters (name) VALUES (?)', [$n]); flash('ok', 'Официант добавлен'); redirect('admin/waiters.php'); } }
  elseif ($act === 'toggle') { q('UPDATE waiters SET is_active = 1 - is_active WHERE id = ?', [(int)post('id')]); flash('ok', 'Статус изменён'); redirect('admin/waiters.php'); }
}
$min = max(0, (int)($_GET['min'] ?? 1));
$rep = report_waiters($min);
$all = all('SELECT id, name, is_active FROM waiters ORDER BY name');
$page = 'admin'; $pageTitle = 'Официанты'; $adminTab = 'waiters'; $scripts = ['admin.js'];
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/admin_nav.php';
?>
<form class="filter-bar" method="get"><div class="form-sec"><label class="form-label" for="wMin">Минимум заказов</label><input class="form-input" id="wMin" type="number" min="0" name="min" value="<?= $min ?>"/></div><button class="btn btn-primary" type="submit" style="padding:10px 18px">Показать</button></form>
<div class="tw"><table><tr><th>Официант</th><th>Заказов</th><th>Выручка</th><th>Средний чек</th><th>Макс. чек</th></tr>
<?php foreach ($rep as $w): ?><tr><td><?= e($w['name']) ?></td><td><?= (int)$w['orders_cnt'] ?></td><td><?= money($w['revenue']) ?></td><td><?= money($w['avg_check']) ?></td><td><?= money($w['max_check']) ?></td></tr><?php endforeach; ?></table></div>
<div class="rep-note">Запрос Q4: waiters JOIN orders, COUNT/SUM/AVG/MAX, GROUP BY, HAVING</div>
<h2 class="p-h" style="margin-top:26px">Персонал</h2>
<?php foreach ($all as $w): ?><div class="dish-row"><div class="dish-row-emo">👤</div><div><div class="dish-row-name"><?= e($w['name']) ?></div><div class="dish-row-meta"><?= $w['is_active'] ? 'работает' : 'не работает' ?></div></div>
  <div class="dish-row-actions"><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"/><input type="hidden" name="id" value="<?= $w['id'] ?>"/><button class="act act-sm <?= $w['is_active'] ? 'active' : '' ?>" type="submit"><?= $w['is_active'] ? 'Активен' : 'Неактивен' ?></button></form></div></div><?php endforeach; ?>
<form method="post" style="max-width:380px;margin-top:14px" novalidate><?= csrf_field() ?><input type="hidden" name="action" value="add"/>
  <div class="form-sec"><label class="form-label" for="wName">Новый официант</label><input class="form-input<?= inv($errors, 'name') ?>" id="wName" name="name" maxlength="60"/><?= err_html($errors, 'name') ?></div><button class="btn btn-primary" type="submit">Добавить</button></form>
<?php require __DIR__ . '/../includes/admin_end.php'; require __DIR__ . '/../includes/footer.php';
