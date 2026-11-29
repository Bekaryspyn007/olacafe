<?php
function dish_card(array $d, int $inCart = 0): string {
  $pic = !empty($d['photo_url']) ? '<img class="dish-img" src="' . e($d['photo_url']) . '" alt="' . e($d['name']) . '" loading="lazy"/>' : '<div class="dish-placeholder">' . e($d['emoji'] ?: '🍽') . '</div>';
  $rate = ((int)$d['reviews'] > 0) ? '<span class="dish-rate">★ ' . e($d['rating']) . '</span>' : '';
  return '<article class="dish-card" data-id="' . (int)$d['id'] . '">' . $pic . ($inCart ? '<span class="in-cart-badge show">× ' . $inCart . '</span>' : '') .
    '<div class="dish-body"><span class="dish-cat">' . e($d['category_name']) . '</span> ' . $rate .
    '<div class="dish-name">' . e($d['name']) . '</div><div class="dish-desc">' . e($d['description']) . '</div>' .
    '<div class="dish-meta"><div><div class="dish-price">' . money($d['price']) . '</div><div class="dish-weight">' . e($d['weight']) . '</div></div>' .
    '<button class="dish-add ' . ($inCart ? 'in-cart' : '') . '" type="button" aria-label="Добавить в корзину" data-add="' . (int)$d['id'] . '">+</button></div>' .
    '<a class="dish-more" href="' . e(url('dish.php?id=' . (int)$d['id'])) . '">Подробнее →</a></div></article>';
}
function status_badge(string $s): string { return '<span class="status-badge status-' . e($s) . '">' . e(ORDER_STATUS[$s] ?? $s) . '</span>'; }
function res_badge(string $s): string { return '<span class="res-status ' . e($s) . '">' . e(RES_STATUS[$s] ?? $s) . '</span>'; }
function photo_src(?string $p): ?string { if (!$p) return null; return preg_match('~^https?://~', $p) ? $p : url($p); }
