<?php
/**
 * Reusable Cart Drawer & Toast Component
 * Optional variables:
 *  - $cartOverlayId (string, default 'cartOverlay')
 *  - $cartDrawerId (string, default 'cart')
 *  - $cartItemsId (string, default 'cartItems')
 *  - $cartTotalId (string, default 'cartTotal')
 *  - $cartCloseId (string, default 'closeCart')
 *  - $cartCheckoutId (string, default 'checkout')
 *  - $toastId (string, default 'toast')
 */

$cOverlayId = $cartOverlayId ?? 'cartOverlay';
$cDrawerId = $cartDrawerId ?? 'cart';
$cItemsId = $cartItemsId ?? 'cartItems';
$cTotalId = $cartTotalId ?? 'cartTotal';
$cCloseId = $cartCloseId ?? 'closeCart';
$cCheckoutId = $cartCheckoutId ?? 'checkout';
$tId = $toastId ?? 'toast';
?>
<div class="cart-overlay" id="<?= htmlspecialchars($cOverlayId) ?>"></div>

<aside class="cart" id="<?= htmlspecialchars($cDrawerId) ?>" aria-label="Shopping bag">
  <div class="cart-head">
    <h2>YOUR BAG</h2>
    <button class="close" id="<?= htmlspecialchars($cCloseId) ?>" type="button" aria-label="Close bag" onclick="if(typeof closeCart==='function'){closeCart();}else if(typeof close==='function'){close();}">
      <i class="fa-solid fa-xmark" style="pointer-events:none;"></i>
    </button>
  </div>
  <div class="cart-items" id="<?= htmlspecialchars($cItemsId) ?>">
    <p class="empty">Your bag is ready for its first point.</p>
  </div>
  <div class="cart-bottom">
    <div class="total">
      <span>Subtotal</span>
      <span id="<?= htmlspecialchars($cTotalId) ?>">Rs. 0</span>
    </div>
    <button class="checkout btn btn-primary" id="<?= htmlspecialchars($cCheckoutId) ?>" style="width:100%;">
      SECURE CHECKOUT
    </button>
  </div>
</aside>

<div class="toast" id="<?= htmlspecialchars($tId) ?>"></div>
