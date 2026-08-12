<?php
/**
 * Standalone Button Component
 * Expected variables:
 *  - $btnText (string)
 *  - $btnUrl (string|null)
 *  - $btnVariant (string: 'primary' | 'secondary' | 'dark' | 'outline' | 'ghost')
 *  - $btnIcon (string|null, e.g. 'fa-solid fa-arrow-right')
 *  - $btnAttr (string, e.g. 'id="myBtn" data-name="test"')
 *  - $btnClass (string)
 */

$btnText = $btnText ?? 'Button';
$btnUrl = $btnUrl ?? null;
$btnVariant = $btnVariant ?? 'primary';
$btnIcon = $btnIcon ?? null;
$btnAttr = $btnAttr ?? '';
$btnClass = $btnClass ?? '';

$iconHtml = $btnIcon ? '<i class="' . htmlspecialchars($btnIcon) . '"></i> ' : '';
$classes = 'btn btn-' . htmlspecialchars($btnVariant) . ($btnClass ? ' ' . htmlspecialchars($btnClass) : '');

if ($btnUrl !== null): ?>
  <a href="<?= htmlspecialchars($btnUrl) ?>" class="<?= $classes ?>" <?= $btnAttr ?>>
    <?= $iconHtml ?><?= htmlspecialchars($btnText) ?>
  </a>
<?php else: ?>
  <button type="button" class="<?= $classes ?>" <?= $btnAttr ?>>
    <?= $iconHtml ?><?= htmlspecialchars($btnText) ?>
  </button>
<?php endif; ?>
