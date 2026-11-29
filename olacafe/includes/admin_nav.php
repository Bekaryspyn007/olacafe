<?php
$tabs = ['index' => ['📊 Обзор', 'admin/index.php'], 'orders' => ['📋 Заказы', 'admin/orders.php'], 'menu' => ['🍽 Меню', 'admin/menu.php'], 'reservations' => ['📅 Брони', 'admin/reservations.php'],
         'users' => ['👥 Пользователи', 'admin/users.php'], 'returns' => ['↩ Возвраты', 'admin/returns.php'], 'waiters' => ['👤 Официанты', 'admin/waiters.php']];
?>
<div class="admin-intro wrap"><div class="eyebrow">Только для персонала</div><h1 class="sec-title">Панель <em>управления</em></h1></div>
<div class="admin-body"><div class="admin-tabs" style="margin-top:14px">
<?php foreach ($tabs as $k => [$t, $h]): ?><a class="admin-tab <?= ($adminTab ?? '') === $k ? 'active' : '' ?>" href="<?= e(url($h)) ?>"><?= $t ?></a><?php endforeach; ?>
</div><div class="admin-panel active">
