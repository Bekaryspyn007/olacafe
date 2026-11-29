<?php
require __DIR__ . '/includes/bootstrap.php';
$R = RESTAURANT; $page = 'about'; $pageTitle = 'О нас';
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="wrap"><div class="sec-head"><div class="eyebrow">О нас</div><h1 class="sec-title">Наша <em>история</em></h1></div>
  <div class="about-story"><p>Ola Cafe — это маленький кусочек Грузии в Алматы. Мы готовим по семейным рецептам: хачапури выпекается при вас, хинкали лепятся вручную, а на мангале всегда жарится шашлык.</p><p>Заказывайте блюда онлайн, бронируйте стол на нужный вечер и следите за историей визитов в личном кабинете.</p></div>
  <div class="contact-wrap" id="contact"><div class="contact-card">
    <div class="contact-top"><div class="contact-logo"><?= e($R['name']) ?></div><div class="contact-tagline"><?= e($R['tagline']) ?></div></div>
    <a class="contact-row" href="tel:<?= e(preg_replace('/[^+\d]/', '', $R['phone'])) ?>"><div class="contact-icon">📞</div><div><div class="contact-label">Телефон</div><div class="contact-val"><?= e($R['phone']) ?></div></div></a>
    <a class="contact-row" href="mailto:<?= e($R['email']) ?>"><div class="contact-icon">✉️</div><div><div class="contact-label">Email</div><div class="contact-val"><?= e($R['email']) ?></div></div></a>
    <div class="contact-row"><div class="contact-icon">📍</div><div><div class="contact-label">Адрес</div><div class="contact-val"><?= e($R['address']) ?></div></div></div>
    <div class="contact-row" id="hours"><div class="contact-icon">🕐</div><div><div class="contact-label">Часы работы</div><div class="contact-val"><?= e($R['hours']) ?></div></div></div>
  </div></div>
</div></div>
<?php require __DIR__ . '/includes/footer.php';
