<?php
require __DIR__ . '/../includes/bootstrap.php';
require_admin();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$dish = $id ? one('SELECT * FROM dishes WHERE id = ?', [$id]) : null;
if ($id && !$dish) fail_page(404, 'Блюдо не найдено', 'Такого блюда нет.');
$cats = all('SELECT id, name FROM categories ORDER BY sort_order');
$errors = []; $in = is_post() ? $_POST : ($dish ?: ['is_visible' => 1]);
if (is_post()) {
  csrf_require();
  $name = post('name'); $cat = (int)post('category_id'); $desc = post('description'); $price = post('price'); $weight = post('weight'); $emoji = post('emoji'); $feat = post('features');
  $hit = isset($_POST['is_hit']) ? 1 : 0; $vis = isset($_POST['is_visible']) ? 1 : 0;
  if ($name === '' || len($name) > 120) $errors['name'] = 'Название: 1–120 символов';
  if (!in_array($cat, array_column($cats, 'id'), true)) $errors['category_id'] = 'Выберите категорию';
  if (!ctype_digit($price) || (int)$price < 1 || (int)$price > 1000000) $errors['price'] = 'Цена — целое число от 1 до 1 000 000';
  if (len($desc) > 255) $errors['description'] = 'Описание до 255 символов';
  if (len($weight) > 30) $errors['weight'] = 'До 30 символов';
  if (len($emoji) > 8) $errors['emoji'] = 'Один-два символа';
  if (len($feat) > 255) $errors['features'] = 'До 255 символов';
  $photo = $dish['photo_url'] ?? null; $newFile = null;
  if (!empty($_FILES['photo']['name'])) {                       // загрузка фото с проверкой типа и размера
    $f = $_FILES['photo'];
    if ($f['error'] !== UPLOAD_ERR_OK) $errors['photo'] = 'Не удалось загрузить файл';
    elseif ($f['size'] > 2 * 1024 * 1024) $errors['photo'] = 'Файл больше 2 МБ';
    else {
      $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
      if (!$ext || !@getimagesize($f['tmp_name'])) $errors['photo'] = 'Допустимы только JPG, PNG или WebP';
      else $newFile = ['tmp' => $f['tmp_name'], 'name' => bin2hex(random_bytes(10)) . '.' . $ext];
    }
  }
  if (!$errors) {
    if ($newFile) { move_uploaded_file($newFile['tmp'], __DIR__ . '/../uploads/' . $newFile['name']); if ($photo && str_starts_with($photo, 'uploads/')) @unlink(__DIR__ . '/../' . $photo); $photo = 'uploads/' . $newFile['name']; }
    $vals = [$cat, $name, $desc ?: null, (int)$price, $weight ?: null, $emoji ?: null, $photo, $feat ?: null, $hit, $vis];
    if ($dish) { q('UPDATE dishes SET category_id=?, name=?, description=?, price=?, weight=?, emoji=?, photo_url=?, features=?, is_hit=?, is_visible=? WHERE id=?', [...$vals, $id]); flash('ok', 'Блюдо обновлено'); }
    else { q('INSERT INTO dishes (category_id, name, description, price, weight, emoji, photo_url, features, is_hit, is_visible) VALUES (?,?,?,?,?,?,?,?,?,?)', $vals); flash('ok', 'Блюдо добавлено'); }
    redirect('admin/menu.php');
  }
}
$page = 'admin'; $pageTitle = $dish ? 'Редактирование блюда' : 'Новое блюдо'; $adminTab = 'menu'; $scripts = ['admin.js'];
require __DIR__ . '/../includes/header.php'; require __DIR__ . '/../includes/admin_nav.php';
?>
<form method="post" enctype="multipart/form-data" id="dishForm" novalidate style="max-width:620px"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>"/>
  <h2 class="p-h"><?= $dish ? 'Изменить блюдо' : 'Добавить блюдо' ?></h2>
  <div class="form-sec"><label class="form-label" for="dfName">Название</label><input class="form-input<?= inv($errors, 'name') ?>" id="dfName" name="name" maxlength="120" value="<?= old($in, 'name') ?>"/><?= err_html($errors, 'name') ?></div>
  <div class="form-row"><div class="form-sec"><label class="form-label" for="dfCat">Категория</label><select class="form-select<?= inv($errors, 'category_id') ?>" id="dfCat" name="category_id"><option value="">Выберите…</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= ($in['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select><?= err_html($errors, 'category_id') ?></div>
    <div class="form-sec"><label class="form-label" for="dfPrice">Цена, ₸</label><input class="form-input<?= inv($errors, 'price') ?>" id="dfPrice" name="price" inputmode="numeric" value="<?= old($in, 'price') ?>"/><?= err_html($errors, 'price') ?></div></div>
  <div class="form-row"><div class="form-sec"><label class="form-label" for="dfWeight">Вес / объём</label><input class="form-input<?= inv($errors, 'weight') ?>" id="dfWeight" name="weight" maxlength="30" value="<?= old($in, 'weight') ?>"/><?= err_html($errors, 'weight') ?></div>
    <div class="form-sec"><label class="form-label" for="dfEmoji">Эмодзи</label><input class="form-input<?= inv($errors, 'emoji') ?>" id="dfEmoji" name="emoji" maxlength="8" value="<?= old($in, 'emoji') ?>"/><?= err_html($errors, 'emoji') ?></div></div>
  <div class="form-sec"><label class="form-label" for="dfDesc">Описание</label><textarea class="form-input<?= inv($errors, 'description') ?>" id="dfDesc" name="description" maxlength="255"><?= old($in, 'description') ?></textarea><?= err_html($errors, 'description') ?></div>
  <div class="form-sec"><label class="form-label" for="dfFeat">Особенности (через запятую)</label><input class="form-input<?= inv($errors, 'features') ?>" id="dfFeat" name="features" maxlength="255" value="<?= old($in, 'features') ?>"/><?= err_html($errors, 'features') ?></div>
  <div class="form-sec"><label class="form-label" for="dfPhoto">Фото (JPG/PNG/WebP, до 2 МБ)</label><input class="form-input<?= inv($errors, 'photo') ?>" id="dfPhoto" name="photo" type="file" accept="image/jpeg,image/png,image/webp"/><?= err_html($errors, 'photo') ?>
    <?php if (!empty($dish['photo_url'])): ?><img src="<?= e(photo_src($dish['photo_url'])) ?>" alt="" style="max-width:120px;border-radius:10px;margin-top:8px"/><?php endif; ?></div>
  <label style="display:flex;gap:8px;align-items:center;margin-bottom:8px"><input type="checkbox" name="is_hit" <?= !empty($in['is_hit']) ? 'checked' : '' ?>/> Хит (показывать первым)</label>
  <label style="display:flex;gap:8px;align-items:center;margin-bottom:16px"><input type="checkbox" name="is_visible" <?= !empty($in['is_visible']) ? 'checked' : '' ?>/> Показывать в меню</label>
  <button class="btn btn-primary" type="submit">Сохранить</button> <a class="btn-ghost" href="<?= e(url('admin/menu.php')) ?>">Отмена</a>
</form>
<?php require __DIR__ . '/../includes/admin_end.php'; require __DIR__ . '/../includes/footer.php';
