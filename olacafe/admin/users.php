<?php
require __DIR__ . '/../includes/bootstrap.php';
$admin = require_admin();
if (is_post()) {
  csrf_require(); $act = post('action'); $id = (int)post('id');
  if ($id === (int)$admin['id']) { flash('err', 'Нельзя изменить или удалить собственный аккаунт.'); }
  elseif ($act === 'role') {
    $role = post('role') === 'admin' ? 'admin' : 'user'; q('UPDATE users SET role = ? WHERE id = ?', [$role, $id]); flash('ok', 'Роль изменена');
  } elseif ($act === 'delete') { $n = q('DELETE FROM users WHERE id = ?', [$id])->rowCount(); flash($n ? 'ok' : 'err', $n ? 'Пользователь удалён (история заказов сохранена обезличенно)' : 'Пользователь не найден'); }
  redirect('admin/users.php');
}
$search = mb_substr(trim($_GET['q'] ?? ''), 0, 60); $min = max(0, (int)($_GET['min'] ?? 0));
$rows = users_report($search, $min);
$page = 'admin'; $pageTitle = 'Пользователи'; $adminTab = 'users'; $scripts = ['admin.js'];
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/admin_nav.php';
?>
<form class="filter-bar" method="get"><div class="form-sec"><label class="form-label" for="uQ">Поиск</label><input class="form-input" id="uQ" name="q" value="<?= e($search) ?>" placeholder="Имя или email"/></div>
  <div class="form-sec"><label class="form-label" for="uMin">Потратили от, ₸</label><input class="form-input" id="uMin" type="number" min="0" name="min" value="<?= $min ?: '' ?>"/></div>
  <button class="btn btn-primary" type="submit" style="padding:10px 18px">Найти</button><a class="btn-ghost" href="<?= e(url('admin/users.php')) ?>">Сбросить</a></form>
<div class="tw"><table id="usersTable"><tr><th>ID</th><th>Имя</th><th>Email</th><th>Заказов</th><th>Броней</th><th>Потрачено</th><th>Роль</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= $r['id'] ?></td><td><?= e($r['first_name'] . ' ' . $r['last_name']) ?></td><td><?= e($r['email']) ?></td><td><?= (int)$r['orders_cnt'] ?></td><td><?= (int)$r['res_cnt'] ?></td><td><?= money($r['spent']) ?></td>
  <td><?php if ((int)$r['id'] === (int)$admin['id']): ?><b>admin (вы)</b><?php else: ?><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="role"/><input type="hidden" name="id" value="<?= $r['id'] ?>"/>
    <select class="status-select" name="role" onchange="if(confirm('Изменить роль пользователя?'))this.form.submit();else this.value=this.querySelector('[selected]').value" aria-label="Роль"><option value="user" <?= $r['role'] === 'user' ? 'selected' : '' ?>>user</option><option value="admin" <?= $r['role'] === 'admin' ? 'selected' : '' ?>>admin</option></select></form><?php endif; ?></td>
  <td><?php if ((int)$r['id'] !== (int)$admin['id']): ?><form method="post" class="inline-form" data-confirm="Удалить пользователя <?= e($r['email']) ?>?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"/><input type="hidden" name="id" value="<?= $r['id'] ?>"/><button class="act act-del" type="submit">Удалить</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></table></div><?php if (!$rows): ?><div class="info-box">Никого не найдено.</div><?php endif; ?>
<div class="rep-note">Запрос Q5: users LEFT JOIN orders, подзапрос по броням, SUM, GROUP BY, HAVING</div>
<?php require __DIR__ . '/../includes/admin_end.php'; require __DIR__ . '/../includes/footer.php';
