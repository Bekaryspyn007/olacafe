<?php
require __DIR__ . '/includes/bootstrap.php';
$R = RESTAURANT; $u = current_user();
$popular = menu_query(['per' => 4])['items'];   // сортировка по умолчанию: хиты первыми
$inCart = array_map(fn($c) => $c['qty'], cart_get());
$page = 'home'; $pageTitle = 'Главная';
require __DIR__ . '/includes/header.php';
?>
<div class="page active">
  <section class="hero">
    <div class="hero-bg"></div><div class="hero-grad"></div><div class="hero-stripe"></div>
    <div class="hero-content">
      <div class="hero-eyebrow">Авторская кухня · Алматы</div>
      <h1 class="hero-name"><span><?= e($R['name']) ?></span><em><?= e($R['tagline']) ?></em></h1>
      <p class="hero-sub"><?= $u ? 'Добро пожаловать, ' . e($u['first_name']) . '! ' : '' ?>С любовью.<br/>Рецепты, которые передаются из поколения в поколение.</p>
      <div class="hero-cta"><a class="btn btn-primary" href="<?= e(url('menu.php')) ?>">Открыть меню</a><a class="btn btn-outline" href="<?= e(url('reserve.php')) ?>">Забронировать стол</a></div>
    </div>
  </section>
  <div class="geo-divider" style="margin-top:30px"><span>✦</span></div>
  <section class="home-sec"><div class="wrap"><div class="chip-row">
    <a class="chip-card" href="<?= e(url('menu.php?cat=dishes')) ?>"><div class="ci">🫕</div><div class="ct">Горячие блюда</div><div class="cd">Хачапури, хинкали, шашлык</div></a>
    <a class="chip-card" href="<?= e(url('menu.php?cat=drinks')) ?>"><div class="ci">🍷</div><div class="ct">Грузинские вина</div><div class="cd">Саперави и другие</div></a>
    <a class="chip-card" href="<?= e(url('reserve.php')) ?>"><div class="ci">📅</div><div class="ct">Бронь столика</div><div class="cd">Выберите дату и время</div></a>
    <a class="chip-card" href="<?= e(url('cart.php')) ?>"><div class="ci">💳</div><div class="ct">Заказ и оплата</div><div class="cd">Kaspi, Halyk, наличные</div></a>
  </div></div></section>
  <section class="home-sec"><div class="wrap">
    <div class="sec-head"><div class="eyebrow">Любимое гостей</div><h2 class="sec-title">Популярные <em>блюда</em></h2></div>
    <div class="menu-grid" id="popular"><?php foreach ($popular as $d) echo dish_card($d, $inCart[$d['id']] ?? 0); ?></div>
    <div class="center"><a class="btn btn-primary" href="<?= e(url('menu.php')) ?>">Всё меню</a></div>
  </div></section>
  <section class="home-sec" style="padding-top:44px"><div class="wrap">
    <div class="sec-head"><div class="eyebrow">Просто и быстро</div><h2 class="sec-title">Как это <em>работает</em></h2></div>
    <div class="steps">
      <div class="step-card"><b>1</b><h3>Войдите в аккаунт</h3><p>Зарегистрируйтесь за минуту — и заказы с бронями всегда под рукой.</p></div>
      <div class="step-card"><b>2</b><h3>Выберите блюда</h3><p>Добавьте любимое в корзину или забронируйте стол на нужное время.</p></div>
      <div class="step-card"><b>3</b><h3>Получите подтверждение</h3><p>Номер заказа или брони придёт сразу, а история — в личном кабинете.</p></div>
    </div>
    <div class="cta-band"><h2>Проголодались?</h2><p>Столики на выходные разбирают быстро — забронируйте свой сейчас.</p><a class="btn" href="<?= e(url('reserve.php')) ?>">Забронировать стол</a></div>
  </div></section>
</div>
<?php require __DIR__ . '/includes/footer.php';
