<?php
require __DIR__ . '/includes/bootstrap.php';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$d = one("SELECT d.*, c.name AS category_name, ROUND(AVG(r.rating),1) AS rating, COUNT(r.id) AS reviews
          FROM dishes d JOIN categories c ON c.id = d.category_id LEFT JOIN reviews r ON r.dish_id = d.id
          WHERE d.id = ? AND d.is_visible = 1 GROUP BY d.id", [$id]);
if (!$d) fail_page(404, 'Блюдо не найдено', 'Такого блюда нет в меню или оно скрыто.');
$d['photo_url'] = photo_src($d['photo_url']);
$u = current_user(); $errors = [];
// может ли пользователь оставить отзыв: только если заказывал это блюдо (подзапрос EXISTS)
$canReview = $u && val("SELECT EXISTS(SELECT 1 FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE oi.dish_id = ? AND o.user_id = ? AND o.status <> 'cancelled')", [$id, $u['id']]);
if (is_post()) {
  csrf_require(); $u = require_login();
  $rating = (int)post('rating'); $body = post('body');
  if (!$canReview) $errors['rating'] = 'Отзыв можно оставить только на блюдо, которое вы заказывали';
  elseif ($rating < 1 || $rating > 5) $errors['rating'] = 'Поставьте оценку от 1 до 5';
  if (len($body) > 300) $errors['body'] = 'Не длиннее 300 символов';
  if (!$errors) {
    q('INSERT INTO reviews (dish_id, user_id, rating, body) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE rating = VALUES(rating), body = VALUES(body), created_at = NOW()', [$id, $u['id'], $rating, $body ?: null]);
    flash('ok', 'Спасибо за отзыв!'); redirect('dish.php?id=' . $id);
  }
}
$reviews = all('SELECT r.rating, r.body, r.created_at, u.first_name FROM reviews r JOIN users u ON u.id = r.user_id WHERE r.dish_id = ? ORDER BY r.created_at DESC LIMIT 20', [$id]);
$related = array_map(fn($r) => ['photo_url' => photo_src($r['photo_url'])] + $r, all("SELECT d.id, d.name, d.description, d.price, d.weight, d.emoji, d.photo_url, c.name AS category_name, ROUND(AVG(r.rating),1) AS rating, COUNT(r.id) AS reviews
                FROM dishes d JOIN categories c ON c.id = d.category_id LEFT JOIN reviews r ON r.dish_id = d.id
                WHERE d.category_id = ? AND d.id <> ? AND d.is_visible = 1 GROUP BY d.id LIMIT 4", [$d['category_id'], $id]));
$inCart = array_map(fn($c) => $c['qty'], cart_get());
$page = 'dish'; $pageTitle = $d['name'];
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="wrap">
  <div class="dish-page" id="dish">
    <div class="dish-photo"><?= $d['photo_url'] ? '<img src="' . e($d['photo_url']) . '" alt="' . e($d['name']) . '"/>' : '<span>' . e($d['emoji'] ?: '🍽') . '</span>' ?></div>
    <div class="dish-info">
      <div class="eyebrow"><?= e($d['category_name']) ?></div><h1 class="sec-title"><?= e($d['name']) ?></h1>
      <?php if ($d['reviews']): ?><p class="dish-rate" style="margin:0 0 8px">★ <?= e($d['rating']) ?> · отзывов: <?= (int)$d['reviews'] ?></p><?php endif; ?>
      <p class="dish-long"><?= e($d['description']) ?></p>
      <ul class="feat-list"><?php foreach (array_filter(array_map('trim', explode(',', (string)$d['features']))) as $f): ?><li><?= e($f) ?></li><?php endforeach; ?></ul>
      <div class="dish-price-row"><span class="price-big"><?= money($d['price']) ?></span><span class="dish-weight"><?= e($d['weight']) ?></span></div>
      <div class="dish-actions"><button class="btn btn-primary" type="button" data-add="<?= $id ?>">В корзину</button><a class="btn btn-line" href="<?= e(url('reserve.php')) ?>">Забронировать стол</a></div>
      <a class="lnk" href="<?= e(url('menu.php')) ?>">← Назад в меню</a>
    </div>
  </div>

  <section style="margin-top:36px;max-width:680px"><h2 class="p-h">Отзывы</h2>
    <?php foreach ($reviews as $rv): ?><div class="review"><b><?= e($rv['first_name']) ?></b><span class="dish-rate"><?= str_repeat('★', (int)$rv['rating']) . str_repeat('☆', 5 - (int)$rv['rating']) ?></span> <small><?= e(fmt_date($rv['created_at'])) ?></small><div><?= e($rv['body']) ?></div></div>
    <?php endforeach; if (!$reviews): ?><div class="info-box">Отзывов пока нет.</div><?php endif; ?>
    <?php if ($canReview): ?>
    <form method="post" id="reviewForm" style="margin-top:18px" novalidate><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"/>
      <div class="form-sec"><label class="form-label" for="rvRating">Ваша оценка</label>
        <select class="form-select<?= inv($errors, 'rating') ?>" id="rvRating" name="rating"><option value="">Выберите…</option><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>" <?= ($_POST['rating'] ?? '') == $i ? 'selected' : '' ?>><?= str_repeat('★', $i) ?> (<?= $i ?>)</option><?php endfor; ?></select><?= err_html($errors, 'rating') ?></div>
      <div class="form-sec"><label class="form-label" for="rvBody">Комментарий (необязательно)</label><textarea class="form-input<?= inv($errors, 'body') ?>" id="rvBody" name="body" maxlength="300"><?= old($_POST, 'body') ?></textarea><?= err_html($errors, 'body') ?></div>
      <button class="btn btn-primary" type="submit">Оставить отзыв</button></form>
    <?php elseif ($u): ?><p class="rep-note">Отзыв можно оставить после заказа этого блюда.</p>
    <?php else: ?><p class="rep-note"><a class="lnk" href="<?= e(url('login.php')) ?>">Войдите</a>, чтобы оставить отзыв.</p><?php endif; ?>
  </section>

  <?php if ($related): ?><section style="margin-top:40px"><div class="sec-head"><div class="eyebrow">Вам понравится</div><h2 class="sec-title">Похожие <em>блюда</em></h2></div>
    <div class="menu-grid"><?php foreach ($related as $r) echo dish_card($r, $inCart[$r['id']] ?? 0); ?></div></section><?php endif; ?>
</div></div>
<script>document.getElementById('reviewForm')?.addEventListener('submit', e => { if (!document.getElementById('rvRating').value) { e.preventDefault(); toast('Поставьте оценку', 'err'); } });</script>
<?php require __DIR__ . '/includes/footer.php';
