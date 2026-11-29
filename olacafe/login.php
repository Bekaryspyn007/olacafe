<?php
require __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect('profile.php');
$errors = []; $in = $_POST;
if (is_post()) {
  csrf_require();
  $email = mb_strtolower(post('email')); $pass = $_POST['password'] ?? '';
  if (($_SESSION['lock'] ?? 0) > time()) { $errors['form'] = 'Слишком много попыток. Подождите ' . ($_SESSION['lock'] - time()) . ' сек.'; }
  else {
    if ($email === '') $errors['email'] = 'Введите email'; elseif (!v_email($email)) $errors['email'] = 'Введите корректный email';
    if ($pass === '') $errors['password'] = 'Введите пароль';
    if (!$errors) {
      $user = one('SELECT id, password_hash FROM users WHERE email = ?', [$email]);
      if (!$user) $errors['email'] = 'Пользователь с таким email не найден';
      elseif (!password_verify($pass, $user['password_hash'])) $errors['password'] = 'Неверный пароль';
      if ($errors) { $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1; if ($_SESSION['fails'] >= 5) { $_SESSION['lock'] = time() + 60; $_SESSION['fails'] = 0; } }
      else {
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $user['id']]);
        $next = $_SESSION['next'] ?? ''; login_user((int)$user['id']); unset($_SESSION['next']);
        // редирект только на внутренние адреса (защита от open redirect)
        redirect(($next && str_starts_with($next, '/') && !str_starts_with($next, '//')) ? $next : 'index.php');
      }
    }
  }
}
$page = 'login'; $pageTitle = 'Вход'; $scripts = ['auth.js'];
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="auth-wrap"><form id="logForm" class="auth-card" method="post" novalidate>
  <?= csrf_field() ?>
  <h1 class="sec-title">С <em>возвращением</em></h1><p class="auth-sub">Войдите, чтобы заказывать и бронировать столы.</p>
  <?php if (isset($errors['form'])): ?><div class="info-box red"><?= e($errors['form']) ?></div><?php endif; ?>
  <div class="form-sec"><label class="form-label" for="logEmail">Email</label><input class="form-input<?= inv($errors, 'email') ?>" id="logEmail" name="email" type="email" placeholder="name@mail.com" autocomplete="username" value="<?= old($in, 'email') ?>"/><?= err_html($errors, 'email') ?></div>
  <div class="form-sec"><label class="form-label" for="logPass">Пароль</label><input class="form-input<?= inv($errors, 'password') ?>" id="logPass" name="password" type="password" placeholder="•••••••••" autocomplete="current-password"/><?= err_html($errors, 'password') ?></div>
  <button class="btn btn-primary btn-full" type="submit">Войти</button>
  <p class="auth-links">Нет аккаунта? <a class="lnk" href="<?= e(url('register.php')) ?>">Зарегистрироваться</a></p>
  <p class="demo-note">Демо-доступ<br/>Админ: admin@olacafe.kz / admin123<br/>Гость: aigerim@mail.com / demo123</p>
</form></div></div>
<?php require __DIR__ . '/includes/footer.php';
