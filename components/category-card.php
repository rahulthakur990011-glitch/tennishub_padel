<?php
/**
 * Reusable Category Card Component
 * Expected inputs: $category (array with 'name', 'note', 'image')
 */
$cat = $category ?? [];
$catName = $cat['name'] ?? 'Category';
$catNote = $cat['note'] ?? 'Explore Collection';
$catImage = $cat['image'] ?? '';
$catUrl = 'products.php?category=' . urlencode(str_replace('Padel ', '', $catName));
?>
<a class="category card-category" href="<?= htmlspecialchars($catUrl) ?>">
  <img src="<?= htmlspecialchars($catImage) ?>" alt="<?= htmlspecialchars($catName) ?>" loading="lazy">
  <div class="category-text">
    <h3><?= htmlspecialchars($catName) ?></h3>
    <p><?= htmlspecialchars($catNote) ?> &rarr;</p>
  </div>
</a>
