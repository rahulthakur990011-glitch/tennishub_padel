<?php
/**
 * Reusable Product Card Component
 * Expected input: $product (array)
 * Optional inputs: $cardIndex (int), $showQuickAdd (bool)
 */
require_once __DIR__ . '/ui-helpers.php';

$p = $product ?? [];
$name = $p['name'] ?? 'Padel Item';
$brand = $p['brand'] ?? 'TennisHub';
$category = $p['category'] ?? 'Gear';
$price = $p['price'] ?? 0;
$oldPrice = $p['oldPrice'] ?? null;
$rating = $p['rating'] ?? '4.8';
$reviews = $p['reviews'] ?? 10;
$tag = $p['tag'] ?? null;
$image = $p['image'] ?? 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=800&q=85';
$delay = isset($cardIndex) ? ($cardIndex * 0.05) : 0;
$quickAdd = $showQuickAdd ?? true;
$dataNameAttr = strtolower($name . ' ' . $brand . ' ' . $category);
$pdpUrl = 'product-detail.php?name=' . urlencode($name);
?>
<article class="product card-product" 
         data-category="<?= htmlspecialchars($category) ?>" 
         data-tag="<?= htmlspecialchars($tag ?? '') ?>" 
         data-name="<?= htmlspecialchars($dataNameAttr) ?>" 
         data-brand="<?= htmlspecialchars($brand) ?>" 
         data-image="<?= htmlspecialchars($image) ?>" 
         data-price="<?= htmlspecialchars($price) ?>" 
         style="animation-delay: <?= $delay ?>s">
  <div class="product-image">
    <a href="<?= htmlspecialchars($pdpUrl) ?>" aria-label="View <?= htmlspecialchars($name) ?> details" style="display:block;height:100%;">
      <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
    </a>
    <?php if ($tag): ?>
      <span class="tag badge"><?= htmlspecialchars($tag) ?></span>
    <?php endif; ?>
    <button class="wish" data-name="<?= htmlspecialchars($name) ?>" aria-label="Add <?= htmlspecialchars($name) ?> to wishlist">
      <i class="fa-regular fa-heart"></i>
    </button>
  </div>
  <p class="p-type"><?= htmlspecialchars($brand) ?> / <?= htmlspecialchars($category) ?></p>
  <h3><a href="<?= htmlspecialchars($pdpUrl) ?>"><?= htmlspecialchars($name) ?></a></h3>
  <div class="price-line">
    <span><?= money($price) ?></span>
    <?php if ($oldPrice): ?>
      <span class="old"><?= money($oldPrice) ?></span>
    <?php endif; ?>
  </div>
  <div class="rating">
    <i class="fa-solid fa-star" style="color: #f59e0b;"></i> <?= htmlspecialchars($rating) ?> / <?= htmlspecialchars($reviews) ?> reviews
  </div>
  <?php if ($quickAdd): ?>
    <button class="quick-add add" 
            data-name="<?= htmlspecialchars($name) ?>" 
            data-price="<?= htmlspecialchars($price) ?>" 
            data-image="<?= htmlspecialchars($image) ?>">
      <i class="fa-solid fa-cart-plus"></i> ADD TO BAG
    </button>
  <?php endif; ?>
</article>
