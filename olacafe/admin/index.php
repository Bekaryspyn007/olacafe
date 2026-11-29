<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
$top = report_top_dishes(5); $cats = report_categories(); $never = report_never_ordered(); $big = report_big_orders(5);
$page = 'admin'; $pageTitle = 'Обзор'; $adminTab = 'index'; $scripts = ['admin.js'];
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/admin_nav.php';
?>
<div id="kpis"><div class="loading-text">Загрузка сводки…</div></div>
<div class="rep-card" style="margin-top:18px"><h3>Выручка за 14 дней</h3><div id="chart" class="bar-chart"></div><div class="rep-note">Данные грузятся через AJAX (api/stats.php).</div></div>
<div class="rep-grid">
  <div class="rep-card"><h3>Топ блюд по выручке</h3><table><tr><th>Блюдо</th><th class="r">Шт.</th><th class="r">Выручка</th></tr>
    <?php foreach ($top as $t): ?><tr><td><?= e($t['name']) ?></td><td class="r"><?= (int)$t['qty'] ?></td><td class="r"><?= money($t['revenue']) ?></td></tr><?php endforeach; ?></table><div class="rep-note">Запрос Q2: order_items + orders + dishes, SUM, GROUP BY</div></div>
  <div class="rep-card"><h3>Категории</h3><table><tr><th>Категория</th><th class="r">Блюд</th><th class="r">Продано</th><th class="r">Выручка</th></tr>
    <?php foreach ($cats as $c): ?><tr><td><?= e($c['name']) ?></td><td class="r"><?= (int)$c['dishes_cnt'] ?></td><td class="r"><?= (int)$c['sold'] ?></td><td class="r"><?= money($c['revenue']) ?></td></tr><?php endforeach; ?></table><div class="rep-note">Запрос Q8: 4 таблицы, LEFT JOIN, SUM/COUNT/MAX</div></div>
  <div class="rep-card"><h3>Заказы выше среднего чека</h3><table><tr><th>№</th><th>Гость</th><th class="r">Сумма</th></tr>
    <?php foreach ($big as $b): ?><tr><td>#<?= $b['id'] ?></td><td><?= e($b['guest'] ?: 'Гость удалён') ?></td><td class="r"><?= money($b['total']) ?></td></tr><?php endforeach; ?></table><div class="rep-note">Запрос Q7: подзапрос AVG(total) в WHERE</div></div>
  <div class="rep-card"><h3>Ни разу не заказывали</h3><?php if ($never): ?><table><?php foreach ($never as $n): ?><tr><td><?= e($n['name']) ?></td><td class="r"><?= money($n['price']) ?></td></tr><?php endforeach; ?></table><?php else: ?><p>Все блюда хотя бы раз заказывали 🎉</p><?php endif; ?><div class="rep-note">Запрос Q6: NOT EXISTS</div></div>
</div>
<?php require __DIR__ . '/../includes/admin_end.php'; require __DIR__ . '/../includes/footer.php';
