<?php
require __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect('profile.php');
$errors = []; $in = $_POST;
if (is_post()) {
  csrf_require();
  $first = post('first_name'); $last = post('last_name'); $email = mb_strtolower(post('email')); $pass = $_POST['password'] ?? ''; $conf = $_POST['confirm'] ?? '';
  $phone = post('phone'); $dob = post('dob');
  if ($first === '') $errors['first_name'] = 'Введите имя'; elseif (len($first) < 2 || len($first) > 60) $errors['first_name'] = 'Имя: от 2 до 60 символов';
  if ($last === '')  $errors['last_name']  = 'Введите фамилию'; elseif (len($last) < 2 || len($last) > 60) $errors['last_name'] = 'Фамилия: от 2 до 60 символов';
  if ($email === '') $errors['email'] = 'Введите email'; elseif (!v_email($email)) $errors['email'] = 'Введите корректный email, например name@mail.com';
  elseif (val('SELECT 1 FROM users WHERE email = ?', [$email])) $errors['email'] = 'Этот email уже зарегистрирован';
  if ($pass === '') $errors['password'] = 'Введите пароль'; elseif (strlen($pass) < 6) $errors['password'] = 'Пароль должен быть не короче 6 символов'; elseif (strlen($pass) > 72) $errors['password'] = 'Пароль слишком длинный (максимум 72)';
  if ($conf !== $pass) $errors['confirm'] = 'Пароли не совпадают';
  if ($phone !== '' && !v_phone($phone)) $errors['phone'] = 'Неверный номер телефона';
  if ($dob !== '' && (!v_date($dob) || $dob > today())) $errors['dob'] = 'Неверная дата рождения (не может быть в будущем)';
  if (!$errors) {
    try {
      q('INSERT INTO users (first_name, last_name, email, password_hash, phone, dob, role) VALUES (?,?,?,?,?,?,\'user\')',
        [$first, $last, $email, password_hash($pass, PASSWORD_DEFAULT), $phone ?: null, $dob ?: null]);
      flash('ok', 'Аккаунт создан! Теперь войдите.'); redirect('login.php');
    } catch (PDOException $ex) {
      if ($ex->getCode() === '23000') $errors['email'] = 'Этот email уже зарегистрирован'; else throw $ex;   // гонка двух регистраций
    }
  }
}
$page = 'register'; $pageTitle = 'Регистрация'; $scripts = ['auth.js'];
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="auth-wrap"><form id="regForm" class="auth-card" method="post" novalidate>
  <?= csrf_field() ?>
  <h1 class="sec-title">Создать <em>аккаунт</em></h1><p class="auth-sub">Это займёт меньше минуты.</p>
  <div class="form-row">
    <div class="form-sec"><label class="form-label" for="regFirst">Имя</label><input class="form-input<?= inv($errors, 'first_name') ?>" id="regFirst" name="first_name" type="text" maxlength="60" autocomplete="given-name" value="<?= old($in, 'first_name') ?>"/><?= err_html($errors, 'first_name') ?></div>
    <div class="form-sec"><label class="form-label" for="regLast">Фамилия</label><input class="form-input<?= inv($errors, 'last_name') ?>" id="regLast" name="last_name" type="text" maxlength="60" autocomplete="family-name" value="<?= old($in, 'last_name') ?>"/><?= err_html($errors, 'last_name') ?></div>
  </div>
  <div class="form-sec"><label class="form-label" for="regEmail">Email</label><input class="form-input<?= inv($errors, 'email') ?>" id="regEmail" name="email" type="email" maxlength="120" placeholder="name@mail.com" autocomplete="username" value="<?= old($in, 'email') ?>"/><?= err_html($errors, 'email') ?></div>
  <div class="form-sec"><label class="form-label" for="regPass">Пароль (минимум 6 символов)</label><input class="form-input<?= inv($errors, 'password') ?>" id="regPass" name="password" type="password" autocomplete="new-password"/><?= err_html($errors, 'password') ?></div>
  <div class="form-sec"><label class="form-label" for="regConfirm">Повторите пароль</label><input class="form-input<?= inv($errors, 'confirm') ?>" id="regConfirm" name="confirm" type="password" autocomplete="new-password"/><?= err_html($errors, 'confirm') ?></div>
  <div class="form-row">
    <div class="form-sec"><label class="form-label" for="regPhone">Телефон (необязательно)</label><input class="form-input<?= inv($errors, 'phone') ?>" id="regPhone" name="phone" type="tel" placeholder="+7 777 000 00 00" value="<?= old($in, 'phone') ?>"/><?= err_html($errors, 'phone') ?></div>
    <div class="form-sec"><label class="form-label" for="regDob">Дата рождения (необязательно)</label><input class="form-input<?= inv($errors, 'dob') ?>" id="regDob" name="dob" type="date" max="<?= today() ?>" value="<?= old($in, 'dob') ?>"/><?= err_html($errors, 'dob') ?></div>
  </div>
  <button class="btn btn-primary btn-full" type="submit">Зарегистрироваться</button>
  <p class="auth-links">Уже есть аккаунт? <a class="lnk" href="<?= e(url('login.php')) ?>">Войти</a></p>
</form></div></div>
<?php require __DIR__ . '/includes/footer.php';
