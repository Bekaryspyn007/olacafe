<?php
/** Ожидает: $page (ключ навигации), $pageTitle. Выводит <head>, верхнюю панель и открывает <main>. */
$u = current_user(); $R = RESTAURANT; $cartN = cart_count();
$page = $page ?? ''; $pageTitle = $pageTitle ?? APP_NAME;
$act = fn(string $k) => ((['dish' => 'menu', 'order' => 'cart', 'payment' => 'cart', 'confirm' => 'cart'][$page] ?? $page) === $k) ? 'active' : '';
$links = [['index.php', 'Главная', 'home'], ['menu.php', 'Меню', 'menu'], ['reserve.php', 'Бронь', 'reserve'], ['about.php', 'О нас', 'about']];
if ($u) $links[] = ['profile.php', 'Мой кабинет', 'profile'];
if ($u && $u['role'] === 'admin') $links[] = ['admin/index.php', 'Админ', 'admin'];
$logoutForm = fn(string $cls, string $label) => '<form method="post" action="' . e(url('logout.php')) . '" class="inline-form">' . csrf_field() . '<button class="' . $cls . '" type="submit">' . $label . '</button></form>';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<meta name="description" content="Ola Cafe — авторская грузинская кухня в Алматы. Меню, заказ и бронь стола онлайн."/>
<meta name="theme-color" content="#f4f1eb"/>
<meta name="csrf-token" content="<?= e(csrf_token()) ?>"/>
<title><?= e($pageTitle) ?> · <?= e($R['name']) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,600;0,700;1,300;1,600&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="icon" href="<?= e(url('assets/images/logo.svg')) ?>"/>
<link rel="stylesheet" href="<?= e(url('assets/css/styles.css')) ?>"/>
<link rel="stylesheet" href="<?= e(url('assets/css/pages.css')) ?>"/>
<link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>"/>
</head>
<body data-page="<?= e($page) ?>">
<div id="loader"></div>
<div class="toast" id="toast"></div>
<header class="topbar" id="top"><div class="topbar-in">
  <a class="brand" href="<?= e(url('index.php')) ?>"><span class="brand-mark">✦</span><?= e(explode(' ', $R['name'])[0]) ?> <em><?= e(implode(' ', array_slice(explode(' ', $R['name']), 1))) ?></em></a>
  <nav class="tnav" id="tnav">
    <?php foreach ($links as [$h, $t, $k]): ?><a class="<?= $act($k) ?>" href="<?= e(url($h)) ?>"><?= $t ?></a><?php endforeach; ?>
    <a class="<?= $act('cart') ?>" href="<?= e(url('cart.php')) ?>">Корзина <span class="bnav-badge tbadge cart-count <?= $cartN ? 'show' : '' ?>"><?= $cartN ?></span></a>
    <?php if ($u): ?><span class="only-m"><?= $logoutForm('nav-btn', 'Выйти') ?></span>
    <?php else: ?><a class="only-m <?= $act('login') ?>" href="<?= e(url('login.php')) ?>">Войти</a><a class="only-m <?= $act('register') ?>" href="<?= e(url('register.php')) ?>">Регистрация</a><?php endif; ?>
  </nav>
  <div class="tuser">
    <?php if ($u): ?>
      <a class="chip-user" href="<?= e(url('profile.php')) ?>"><span class="ava"><?= e(mb_strtoupper(mb_substr($u['first_name'], 0, 1) . mb_substr($u['last_name'], 0, 1))) ?></span><?= e($u['first_name']) ?></a><?= $logoutForm('btn-sm', 'Выйти') ?>
    <?php else: ?><a class="btn-sm <?= $act('login') ?>" href="<?= e(url('login.php')) ?>">Войти</a><a class="btn-sm solid" href="<?= e(url('register.php')) ?>">Регистрация</a><?php endif; ?>
  </div>
  <button class="tburger" aria-label="Меню" onclick="document.getElementById('tnav').classList.toggle('open')">☰</button>
</div></header>
<main>
<?php foreach (take_flash() as [$ft, $fm]): ?><div class="wrap flash-wrap"><div class="info-box <?= $ft === 'ok' ? 'green' : ($ft === 'err' ? 'red' : '') ?>"><?= e($fm) ?></div></div><?php endforeach; ?>
