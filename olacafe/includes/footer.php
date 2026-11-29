<?php
$R = RESTAURANT; $u = current_user(); $cartN = cart_count(); $page = $page ?? ''; $scripts = $scripts ?? [];
$act = fn(string $k) => ((['dish' => 'menu', 'order' => 'cart', 'payment' => 'cart', 'confirm' => 'cart'][$page] ?? $page) === $k) ? 'active' : '';
$ic = fn(string $p) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">' . $p . '</svg>';
$B = [
  ['index.php', 'home', 'Главная', $ic('<path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>')],
  ['menu.php', 'menu', 'Меню', $ic('<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>')],
  ['cart.php', 'cart', 'Корзина', $ic('<path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>') . '<span class="bnav-badge cart-count ' . ($cartN ? 'show' : '') . '">' . $cartN . '</span>'],
  ['reserve.php', 'reserve', 'Бронь', $ic('<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>')],
  [$u ? 'profile.php' : 'login.php', $u ? 'profile' : 'login', $u ? 'Кабинет' : 'Войти', $ic('<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 016-6h4a6 6 0 016 6v1"/>')],
];
?>
</main>
<footer class="site-footer" id="foot"><div class="foot-in"><div class="foot-grid">
  <div><div class="brand foot-brand"><span class="brand-mark">✦</span><?= e($R['name']) ?></div><p>Авторская грузинская кухня в Алматы. Рецепты, которые передаются из поколения в поколение.</p></div>
  <div><h4>Навигация</h4><a href="<?= e(url('index.php')) ?>">Главная</a><a href="<?= e(url('menu.php')) ?>">Меню</a><a href="<?= e(url('reserve.php')) ?>">Бронь стола</a><a href="<?= e(url('about.php')) ?>">О нас</a></div>
  <div><h4>Контакты</h4><a href="https://maps.google.com/?q=<?= e(urlencode($R['address'])) ?>" target="_blank" rel="noopener"><?= e($R['address']) ?></a><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $R['phone'])) ?>"><?= e($R['phone']) ?></a><a href="mailto:<?= e($R['email']) ?>"><?= e($R['email']) ?></a><a href="<?= e(url('about.php')) ?>#hours"><?= e($R['hours']) ?></a></div></div>
  <div class="foot-bottom"><span>© <?= date('Y') ?> <?= e($R['name']) ?> — учебный проект</span><span class="flinks"><a href="<?= e(url('about.php')) ?>">О нас</a><a href="<?= e(url('about.php')) ?>#contact">Контакты</a><a href="<?= e(url('privacy.php')) ?>">Конфиденциальность</a><a href="<?= e(url('terms.php')) ?>">Условия</a></span></div>
  <div class="foot-bottom"><span class="flinks"><a href="https://instagram.com" target="_blank" rel="noopener">Instagram</a><a href="https://facebook.com" target="_blank" rel="noopener">Facebook</a><a href="https://t.me" target="_blank" rel="noopener">Telegram</a></span></div></div>
</footer>
<nav class="bnav" id="bnav" aria-label="Нижнее меню">
<?php foreach ($B as [$h, $k, $t, $svg]): ?><a class="bnav-item <?= $act($k) ?>" href="<?= e(url($h)) ?>"><?= $svg . $t ?></a><?php endforeach; ?>
</nav>
<script>window.APP = { base: <?= json_encode(BASE_URL) ?>, csrf: <?= json_encode(csrf_token()) ?> };</script>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
<?php foreach ($scripts as $s): ?><script src="<?= e(url('assets/js/' . $s)) ?>"></script><?php endforeach; ?>
<script src="<?= e(url('assets/js/i18n.js')) ?>"></script>
</body>
</html>
