<?php
require __DIR__ . '/includes/bootstrap.php';
$cats = all('SELECT slug, name FROM categories ORDER BY sort_order');
$slugs = array_column($cats, 'slug');
$f = ['q' => mb_substr(trim($_GET['q'] ?? ''), 0, 60), 'cat' => in_array($_GET['cat'] ?? '', $slugs, true) ? $_GET['cat'] : 'all',
      'price' => in_array($_GET['price'] ?? '', ['lt', 'mid', 'gt'], true) ? $_GET['price'] : '',
      'sort' => in_array($_GET['sort'] ?? '', ['price_asc', 'price_desc', 'name', 'rating'], true) ? $_GET['sort'] : '', 'page' => (int)($_GET['page'] ?? 1)];
$r = menu_query($f);
$inCart = array_map(fn($c) => $c['qty'], cart_get());
$page = 'menu'; $pageTitle = 'Меню'; $scripts = ['menu.js'];
require __DIR__ . '/includes/header.php';
?>
<div class="page active"><div class="wrap">
  <div class="sec-head"><div class="eyebrow">Наше меню</div><h1 class="sec-title">Выбери <em>своё</em></h1></div>
  <form class="filters" id="menuFilters" method="get" role="search">
    <div class="search-wrap"><input class="search-input" id="searchInput" name="q" value="<?= e($f['q']) ?>" placeholder="Поиск по меню..." aria-label="Поиск по меню" autocomplete="off"/>
      <svg class="search-ico" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></div>
    <div class="price-wrap"><select class="form-select price-sel" id="priceSel" name="price" aria-label="Цена">
      <option value="">Любая цена</option><option value="lt" <?= $f['price'] === 'lt' ? 'selected' : '' ?>>до 2 000 ₸</option><option value="mid" <?= $f['price'] === 'mid' ? 'selected' : '' ?>>2 000 – 3 000 ₸</option><option value="gt" <?= $f['price'] === 'gt' ? 'selected' : '' ?>>от 3 000 ₸</option></select></div>
    <div class="price-wrap"><select class="form-select price-sel" id="sortSel" name="sort" aria-label="Сортировка">
      <option value="">По популярности</option><option value="price_asc" <?= $f['sort'] === 'price_asc' ? 'selected' : '' ?>>Сначала дешёвые</option><option value="price_desc" <?= $f['sort'] === 'price_desc' ? 'selected' : '' ?>>Сначала дорогие</option><option value="name" <?= $f['sort'] === 'name' ? 'selected' : '' ?>>По названию</option><option value="rating" <?= $f['sort'] === 'rating' ? 'selected' : '' ?>>По рейтингу</option></select></div>
    <input type="hidden" name="cat" id="catInput" value="<?= e($f['cat']) ?>"/>
    <noscript><button class="btn btn-primary" type="submit">Найти</button></noscript>
  </form>
  <div class="cats" id="catTabs">
    <button type="button" class="cat-btn <?= $f['cat'] === 'all' ? 'active' : '' ?>" data-cat="all">Все</button>
    <?php foreach ($cats as $c): ?><button type="button" class="cat-btn <?= $f['cat'] === $c['slug'] ? 'active' : '' ?>" data-cat="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button><?php endforeach; ?>
  </div>
  <div class="menu-count" id="menuCount">Найдено блюд: <?= $r['total'] ?></div>
  <div class="menu-grid" id="menuGrid"><?php foreach ($r['items'] as $d) echo dish_card($d, $inCart[$d['id']] ?? 0); ?></div>
  <div class="empty <?= $r['total'] ? '' : 'show' ?>" id="menuEmpty"><div class="empty-icon">🍽</div><div class="empty-text">Ничего не найдено</div></div>
  <div id="menuPager"><?= pager_html($r['page'], $r['pages'], ['q' => $f['q'], 'cat' => $f['cat'] === 'all' ? '' : $f['cat'], 'price' => $f['price'], 'sort' => $f['sort']]) ?></div>
</div></div>
<?php require __DIR__ . '/includes/footer.php';
