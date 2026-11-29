<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_login();
$errors = []; $section = '';
if (is_post()) {
  csrf_require(); $act = post('action');
  if ($act === 'update') {                       // редактирование профиля
    $section = 'edit';
    $first = post('first_name'); $last = post('last_name'); $phone = post('phone'); $dob = post('dob');
    if ($first === '' || len($first) < 2 || len($first) > 60) $errors['first_name'] = 'Имя: от 2 до 60 символов';
    if ($last === ''  || len($last) < 2  || len($last) > 60)  $errors['last_name']  = 'Фамилия: от 2 до 60 символов';
    if ($phone !== '' && !v_phone($phone)) $errors['phone'] = 'Неверный номер телефона';
    if ($dob !== '' && (!v_date($dob) || $dob > today())) $errors['dob'] = 'Неверная дата рождения';
    if (!$errors) { q('UPDATE users SET first_name = ?, last_name = ?, phone = ?, dob = ? WHERE id = ?', [$first, $last, $phone ?: null, $dob ?: null, $u['id']]); flash('ok', 'Профиль обновлён'); redirect('profile.php'); }
  } elseif ($act === 'password') {               // смена пароля
    $section = 'pass';
    $cur = $_POST['current'] ?? ''; $new = $_POST['new'] ?? ''; $conf = $_POST['confirm'] ?? '';
    $hash = val('SELECT password_hash FROM users WHERE id = ?', [$u['id']]);
    if (!password_verify($cur, $hash)) $errors['current'] = 'Текущий пароль неверный';
    if (strlen($new) < 6 || strlen($new) > 72) $errors['new'] = 'Новый пароль: от 6 до 72 символов';
    if ($conf !== $new) $errors['confirm'] = 'Пароли не совпадают';
    if (!$errors) { q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $u['id']]); session_regenerate_id(true); flash('ok', 'Пароль изменён'); redirect('profile.php'); }
  } elseif ($act === 'cancel_reservation') {     // отмена своей брони (проверка владельца в самом запросе)
    $n = q("UPDATE reservations SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status <> 'cancelled' AND res_date >= CURDATE()", [(int)post('id'), $u['id']])->rowCount();
    flash($n ? 'ok' : 'err', $n ? 'Бронь отменена' : 'Эту бронь отменить нельзя'); redirect('profile.php');
  } elseif ($act === 'cancel_order') {           // отмена заказа, пока он «Принят»
    $n = q("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'new'", [(int)post('id'), $u['id']])->rowCount();
    flash($n ? 'ok' : 'err', $n ? 'Заказ отменён' : 'Этот заказ уже нельзя отменить'); redirect('profile.php');
  }
}
$u = current_user(true);
$orders = all('SELECT o.id, o.total, o.status, o.created_at, t.number AS table_number FROM orders o JOIN restaurant_tables t ON t.id = o.table_id WHERE o.user_id = ? ORDER BY o.id DESC LIMIT 30', [$u['id']]);
$rsv = all('SELECT id, res_date, res_time, guests, status FROM reservations WHERE user_id = ? ORDER BY res_date DESC, res_time DESC LIMIT 30', [$u['id']]);
$spent = (int)val("SELECT COALESCE(SUM(total),0) FROM orders WHERE user_id = ? AND status <> 'cancelled'", [$u['id']]);
$showEdit = $section === 'edit'; $showPass = $section === 'pass';
$page = 'profile'; $pageTitle = 'Мой кабинет'; $scripts = ['profile.js'];
require __DIR__ . '/includes/header.php';
$ini = mb_strtoupper(mb_substr($u['first_name'], 0, 1) . mb_substr($u['last_name'], 0, 1));
?>
<div class="page active"><div class="wrap"><div class="sec-head"><div class="eyebrow">Личный кабинет</div><h1 class="sec-title">Мой <em>профиль</em></h1></div>
<div class="profile-grid">
  <div><div class="p-card"><div class="p-avatar"><?= e($ini) ?></div>
    <div><h2 class="p-name"><?= e($u['first_name'] . ' ' . $u['last_name']) ?></h2><p><?= e($u['email']) ?></p><p>📞 <?= e($u['phone'] ?: 'не указан') ?></p><p>🎂 <?= $u['dob'] ? e(fmt_date($u['dob'])) : 'не указана' ?></p></div>
    <button class="btn btn-primary" id="editBtn" type="button">Редактировать профиль</button>
    <form id="editForm" method="post" class="<?= $showEdit ? '' : 'hidden' ?>" novalidate><?= csrf_field() ?><input type="hidden" name="action" value="update"/>
      <div class="form-sec"><label class="form-label" for="efFirst">Имя</label><input class="form-input<?= inv($errors, 'first_name') ?>" id="efFirst" name="first_name" maxlength="60" value="<?= old($showEdit ? $_POST : $u, 'first_name') ?>"/><?= err_html($errors, 'first_name') ?></div>
      <div class="form-sec"><label class="form-label" for="efLast">Фамилия</label><input class="form-input<?= inv($errors, 'last_name') ?>" id="efLast" name="last_name" maxlength="60" value="<?= old($showEdit ? $_POST : $u, 'last_name') ?>"/><?= err_html($errors, 'last_name') ?></div>
      <div class="form-sec"><label class="form-label" for="efPhone">Телефон</label><input class="form-input<?= inv($errors, 'phone') ?>" id="efPhone" name="phone" type="tel" value="<?= old($showEdit ? $_POST : $u, 'phone') ?>"/><?= err_html($errors, 'phone') ?></div>
      <div class="form-sec"><label class="form-label" for="efDob">Дата рождения</label><input class="form-input<?= inv($errors, 'dob') ?>" id="efDob" name="dob" type="date" max="<?= today() ?>" value="<?= old($showEdit ? $_POST : $u, 'dob') ?>"/><?= err_html($errors, 'dob') ?></div>
      <button class="btn btn-primary" type="submit">Сохранить</button></form>
    <button class="btn btn-ghost" id="passBtn" type="button" style="margin-top:8px">Сменить пароль</button>
    <form id="passForm" method="post" class="<?= $showPass ? '' : 'hidden' ?>" novalidate><?= csrf_field() ?><input type="hidden" name="action" value="password"/>
      <div class="form-sec"><label class="form-label" for="pfCur">Текущий пароль</label><input class="form-input<?= inv($errors, 'current') ?>" id="pfCur" name="current" type="password" autocomplete="current-password"/><?= err_html($errors, 'current') ?></div>
      <div class="form-sec"><label class="form-label" for="pfNew">Новый пароль</label><input class="form-input<?= inv($errors, 'new') ?>" id="pfNew" name="new" type="password" autocomplete="new-password"/><?= err_html($errors, 'new') ?></div>
      <div class="form-sec"><label class="form-label" for="pfConf">Повторите новый пароль</label><input class="form-input<?= inv($errors, 'confirm') ?>" id="pfConf" name="confirm" type="password" autocomplete="new-password"/><?= err_html($errors, 'confirm') ?></div>
      <button class="btn btn-primary" type="submit">Изменить пароль</button></form>
    <form method="post" action="<?= e(url('logout.php')) ?>" style="margin-top:8px"><?= csrf_field() ?><button class="btn btn-ghost" type="submit">Выйти из аккаунта</button></form></div></div>
  <div>
    <div class="p-kpis"><div class="stat-card"><div class="stat-num"><?= count($orders) ?></div><div class="stat-label">Заказов</div></div><div class="stat-card"><div class="stat-num"><?= count($rsv) ?></div><div class="stat-label">Броней</div></div><div class="stat-card"><div class="stat-num"><?= money($spent) ?></div><div class="stat-label">Потрачено</div></div></div>
    <h2 class="p-h">Мои заказы</h2>
    <?php if ($orders): ?><div class="tw"><table><tr><th>№</th><th>Дата</th><th>Стол</th><th>Сумма</th><th>Статус</th><th></th></tr>
      <?php foreach ($orders as $o): ?><tr><td><a href="<?= e(url('confirmation.php?type=order&id=' . $o['id'])) ?>">#<?= $o['id'] ?></a></td><td><?= e(fmt_date($o['created_at'])) ?></td><td><?= (int)$o['table_number'] ?></td><td><?= money($o['total']) ?></td><td><?= status_badge($o['status']) ?></td>
        <td><?php if ($o['status'] === 'new'): ?><form method="post" data-confirm="Отменить заказ?" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="cancel_order"/><input type="hidden" name="id" value="<?= $o['id'] ?>"/><button class="act act-del" type="submit">Отменить</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div>
    <?php else: ?><div class="info-box">Заказов пока нет. <a class="lnk" href="<?= e(url('menu.php')) ?>">Открыть меню</a></div><?php endif; ?>
    <h2 class="p-h">Мои брони</h2>
    <?php if ($rsv): ?><div class="tw"><table><tr><th>№</th><th>Дата</th><th>Время</th><th>Гостей</th><th>Статус</th><th></th></tr>
      <?php foreach ($rsv as $r): ?><tr><td><a href="<?= e(url('confirmation.php?type=reservation&id=' . $r['id'])) ?>">#<?= $r['id'] ?></a></td><td><?= e(fmt_date($r['res_date'])) ?></td><td><?= e(substr($r['res_time'], 0, 5)) ?></td><td><?= (int)$r['guests'] ?></td><td><?= res_badge($r['status']) ?></td>
        <td><?php if ($r['status'] !== 'cancelled' && $r['res_date'] >= today()): ?><form method="post" data-confirm="Отменить бронь?" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="cancel_reservation"/><input type="hidden" name="id" value="<?= $r['id'] ?>"/><button class="act act-del" type="submit">Отменить</button></form><?php endif; ?></td></tr><?php endforeach; ?></table></div>
    <?php else: ?><div class="info-box">Броней пока нет. <a class="lnk" href="<?= e(url('reserve.php')) ?>">Забронировать стол</a></div><?php endif; ?>
    <div class="hero-cta"><a class="btn btn-primary" href="<?= e(url('menu.php')) ?>">Новый заказ</a><a class="btn btn-ghost" style="width:auto;display:inline-flex;margin:0" href="<?= e(url('reserve.php')) ?>">Забронировать стол</a></div>
  </div>
</div></div></div>
<?php require __DIR__ . '/includes/footer.php';
