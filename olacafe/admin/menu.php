<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
if (is_post()) {                                   // Delete / переключение видимости
  csrf_require(); $act = post('action'); $id = (int)post('id');
  if ($act === 'toggle') { q('UPDATE dishes SET is_visible = 1 - is_visible WHERE id = ?', [$id]); flash('ok', 'Видимость блюда изменена'); }
  elseif ($act === 'delete') {
    try {
      $photo = val('SELECT photo_url FROM dishes WHERE id = ?', [$id]);
      $n = q('DELETE FROM dishes WHERE id = ?', [$id])->rowCount();
      if ($photo && str_starts_with($photo, url('uploads/'))) @unlink(__DIR__ . '/../uploads/' . basename($photo));
      flash($n ? 'ok' : 'err', $n ? 'Блюдо удалено' : 'Блюдо не найдено');
    } catch (PDOException $ex) {
      if ($ex->getCode() === '23000') flash('err', 'Блюдо есть в заказах, удалить нельзя. Скройте его — оно пропадёт из меню.'); else throw $ex;   // ошибка внешнего ключа
    }
  }
  redirect('admin/menu.php' . (isset($_GET['page']) ? '?page=' . (int)$_GET['page'] : ''));
}
$f = ['q' => mb_substr(trim($_GET['q'] ?? ''), 0, 60), 'sort' => in_array($_GET['sort'] ?? '', ['price_asc', 'price_desc', 'name', 'rating'], true) ? $_GET['sort'] : '', 'page' => (int)($_GET['page'] ?? 1), 'per' => ADMIN_PER_PAGE];
$r = menu_query($f, false);
$page = 'admin'; $pageTitle = 'Меню (админ)'; $adminTab = 'menu'; $scripts = ['admin.js'];
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/admin_nav.php';
?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px">
  <form class="filter-bar" method="get" style="margin:0"><input class="form-input" name="q" value="<?= e($f['q']) ?>" placeholder="Поиск блюда…" aria-label="Поиск"/>
    <select class="form-select" name="sort" aria-label="Сортировка"><option value="">По популярности</option><option value="name" <?= $f['sort'] === 'name' ? 'selected' : '' ?>>По названию</option><option value="price_asc" <?= $f['sort'] === 'price_asc' ? 'selected' : '' ?>>Цена ↑</option><option value="price_desc" <?= $f['sort'] === 'price_desc' ? 'selected' : '' ?>>Цена ↓</option><option value="rating" <?= $f['sort'] === 'rating' ? 'selected' : '' ?>>Рейтинг</option></select>
    <button class="btn btn-primary" type="submit" style="padding:10px 18px">Найти</button></form>
  <a class="btn btn-primary" href="<?= e(url('admin/dish_form.php')) ?>" style="padding:10px 18px;font-size:11px;letter-spacing:1px">+ Добавить</a></div>
<div style="font-size:12px;color:var(--muted);margin-bottom:10px">Блюд: <?= $r['total'] ?></div>
<?php foreach ($r['items'] as $d): ?>
<div class="dish-row"><?= $d['photo_url'] ? '<img class="dish-row-img" src="' . e($d['photo_url']) . '" alt=""/>' : '<div class="dish-row-emo">' . e($d['emoji'] ?: '🍽') . '</div>' ?>
  <div><div class="dish-row-name"><?= e($d['name']) ?></div><div class="dish-row-meta"><?= money($d['price']) ?> · <?= e($d['weight'] ?: '—') ?> · <?= e($d['category_name']) ?><?= $d['reviews'] ? ' · ★ ' . e($d['rating']) : '' ?></div></div>
  <div class="dish-row-actions">
    <a class="act act-edit" href="<?= e(url('admin/dish_form.php?id=' . $d['id'])) ?>">✏️ Изменить</a>
    <form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"/><input type="hidden" name="id" value="<?= $d['id'] ?>"/><button class="act act-sm <?= $d['is_visible'] ? 'active' : '' ?>" type="submit"><?= $d['is_visible'] ? 'Показано' : 'Скрыто' ?></button></form>
    <form method="post" class="inline-form" data-confirm="Удалить блюдо «<?= e($d['name']) ?>» из меню?"><?= csrf_field() ?><input type="hidden" name="action" value="delete"/><input type="hidden" name="id" value="<?= $d['id'] ?>"/><button class="act act-del" type="submit">🗑 Удалить</button></form></div></div>
<?php endforeach; if (!$r['items']): ?><div class="info-box">Блюд не найдено.</div><?php endif; ?>
<?= pager_html($r['page'], $r['pages'], ['q' => $f['q'], 'sort' => $f['sort']]) ?>
<?php require __DIR__ . '/../includes/admin_end.php'; require __DIR__ . '/../includes/footer.php';
