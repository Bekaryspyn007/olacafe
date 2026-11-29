<?php
require __DIR__ . '/includes/bootstrap.php';
$lines = cart_lines();
$page = 'cart'; $pageTitle = 'Корзина'; $scripts = ['cart.js'];
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="narrow"><div class="cart-wrap">
  <div class="sec-head" style="padding:0 0 18px;display:flex;justify-content:space-between;align-items:end"><div><div class="eyebrow">Ваш выбор</div><h1 class="sec-title">Корзина</h1></div>
    <button class="btn-ghost" id="clearCartBtn" type="button" style="<?= $lines ? '' : 'display:none' ?>">Очистить</button></div>
  <div id="cartContent"></div>
</div></div></div>
<script>window.CART_INIT = <?= json_encode(['lines' => $lines, 'total' => cart_total($lines), 'count' => cart_count(), 'logged' => (bool)current_user()], JSON_UNESCAPED_UNICODE) ?>;</script>
<?php require __DIR__ . '/includes/footer.php';
