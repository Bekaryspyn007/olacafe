<?php
require __DIR__ . '/includes/bootstrap.php';
$u = require_login();
$errors = []; $in = is_post() ? $_POST : ['name' => $u['first_name'] . ' ' . $u['last_name'], 'phone' => $u['phone'] ?? '', 'date' => today(), 'guests' => 2];
if (is_post()) {
  csrf_require();
  $name = post('name'); $phone = post('phone'); $date = post('date'); $time = post('time'); $guests = (int)post('guests'); $pref = post('preference'); $comment = post('comment');
  if ($name === '') $errors['name'] = 'Введите имя'; elseif (len($name) < 2 || len($name) > 120) $errors['name'] = 'Имя: от 2 до 120 символов';
  if ($phone === '') $errors['phone'] = 'Введите телефон'; elseif (!v_phone($phone)) $errors['phone'] = 'Неверный номер телефона';
  if (!v_date($date)) $errors['date'] = 'Выберите дату'; elseif ($date < today()) $errors['date'] = 'Дата не может быть в прошлом';
  if ($guests < 1 || $guests > 20) $errors['guests'] = 'Количество гостей — от 1 до 20';
  if ($time === '') $errors['time'] = 'Выберите время'; elseif (!in_array($time, TIME_SLOTS, true)) $errors['time'] = 'Недопустимое время';
  elseif (!isset($errors['date']) && $date === today() && $time <= date('H:i')) $errors['time'] = 'Это время уже прошло';
  if (len($pref) > 40) $errors['preference'] = 'Не больше 40 символов';
  if (len($comment) > 200) $errors['comment'] = 'Комментарий не длиннее 200 символов';
  if (!$errors) {
    $pdo = db(); $pdo->beginTransaction();
    try {
      $pdo->query('SELECT id FROM restaurant_tables FOR UPDATE');   // блокируем столы: два гостя не получат один и тот же стол
      $dup = val("SELECT 1 FROM reservations WHERE user_id = ? AND res_date = ? AND res_time = ? AND status <> 'cancelled'", [$u['id'], $date, $time . ':00']);
      if ($dup) { $errors['time'] = 'У вас уже есть бронь на это время'; $pdo->rollBack(); }
      else {
        $free = free_tables($date, $time . ':00', $guests);        // Q10
        if (!$free) { $errors['time'] = 'На это время нет свободных столов для такой компании. Выберите другое время.'; $pdo->rollBack(); }
        else {
          q('INSERT INTO reservations (user_id, table_id, name, phone, res_date, res_time, guests, preference, comment, status) VALUES (?,?,?,?,?,?,?,?,?,\'new\')',
            [$u['id'], $free[0]['id'], $name, $phone, $date, $time . ':00', $guests, $pref ?: null, $comment ?: null]);
          $rid = (int)$pdo->lastInsertId(); $pdo->commit();
          telegram("📅 Новая бронь #$rid — " . APP_NAME . "\n👤 $name\n📞 $phone\n📆 " . fmt_date($date) . " в $time\n👥 Гостей: $guests\n🪑 Стол: {$free[0]['number']}");
          redirect('confirmation.php?type=reservation&id=' . $rid);
        }
      }
    } catch (Throwable $ex) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $ex; }
  }
}
$page = 'reserve'; $pageTitle = 'Бронь стола'; $scripts = ['reserve.js'];
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="narrow"><form class="reserve-wrap" id="resForm" method="post" novalidate><?= csrf_field() ?>
  <div class="sec-head" style="padding:0 0 24px"><div class="eyebrow">Онлайн бронь</div><h1 class="sec-title">Забронируй <em>стол</em></h1></div>
  <div class="form-row">
    <div class="form-sec"><label class="form-label" for="resName">Ваше имя</label><input class="form-input<?= inv($errors, 'name') ?>" id="resName" name="name" type="text" maxlength="120" placeholder="Имя и фамилия" value="<?= old($in, 'name') ?>"/><?= err_html($errors, 'name') ?></div>
    <div class="form-sec"><label class="form-label" for="resPhone">Телефон</label><input class="form-input<?= inv($errors, 'phone') ?>" id="resPhone" name="phone" type="tel" placeholder="+7 777 000 00 00" value="<?= old($in, 'phone') ?>"/><?= err_html($errors, 'phone') ?></div>
  </div>
  <div class="form-row">
    <div class="form-sec"><label class="form-label" for="resDate">Дата</label><input class="form-input<?= inv($errors, 'date') ?>" id="resDate" name="date" type="date" min="<?= today() ?>" value="<?= old($in, 'date') ?>"/><?= err_html($errors, 'date') ?></div>
    <div class="form-sec"><label class="form-label" for="resPeople">Кол-во гостей</label><input class="form-input<?= inv($errors, 'guests') ?>" id="resPeople" name="guests" type="number" min="1" max="20" value="<?= old($in, 'guests', '2') ?>"/><?= err_html($errors, 'guests') ?></div>
  </div>
  <div class="form-sec"><label class="form-label">Время <small style="color:var(--muted)">(занятые слоты отключены)</small></label><div class="time-grid" id="timeSlots"></div><input type="hidden" id="resTimeView" name="time" value="<?= old($in, 'time') ?>"/><?= err_html($errors, 'time') ?></div>
  <div class="form-sec"><label class="form-label" for="resPref">Пожелание по месту (необязательно)</label><input class="form-input<?= inv($errors, 'preference') ?>" id="resPref" name="preference" type="text" maxlength="40" placeholder="У окна, терраса..." value="<?= old($in, 'preference') ?>"/><?= err_html($errors, 'preference') ?></div>
  <div class="form-sec"><label class="form-label" for="resComment">Комментарий</label><textarea class="form-input<?= inv($errors, 'comment') ?>" id="resComment" name="comment" maxlength="200" placeholder="Повод, особые пожелания..."><?= old($in, 'comment') ?></textarea><?= err_html($errors, 'comment') ?></div>
  <button class="btn btn-primary btn-full" id="submitResBtn" type="submit">Забронировать стол</button>
  <div style="margin-top:16px;text-align:center;font-size:12px;color:var(--muted);line-height:1.7">Стол подбирается автоматически под размер компании<br/><a class="lnk" href="tel:<?= e(preg_replace('/[^+\d]/', '', RESTAURANT['phone'])) ?>"><?= e(RESTAURANT['phone']) ?></a></div>
</form></div></div>
<?php require __DIR__ . '/includes/footer.php';
