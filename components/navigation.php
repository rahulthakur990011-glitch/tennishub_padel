<?php
$navCartButtonId = $navCartButtonId ?? 'bagButton';
$navCartCountId = $navCartCountId ?? 'bagCount';
$navSearchValue = $navSearchValue ?? '';
$accountUrl = isset($_SESSION['user_email']) ? 'account.php' : 'login.php';
?>
<header class="nav">
  <div class="nav-main">
    <a class="logo" href="index.php" aria-label="TennisHub Padel home">
      <img src="https://d2f594itnhlick.cloudfront.net/media/logo/stores/1/logo-1_1_1__2_.png" alt="TennisHub Padel" height="55">
    </a>
    <form class="search" action="products.php" method="get">
      <input name="q" value="<?= htmlspecialchars($navSearchValue) ?>" placeholder="Search racquets, shoes, bags...">
    </form>
    <div class="account">
      <a href="<?= $accountUrl ?>"><i class="fa-solid fa-user"></i> MY ACCOUNT</a><b>|</b>
      <a href="wishlist.php"><i class="fa-solid fa-heart"></i> WISHLIST</a><b>|</b>
      <button class="bag-btn" id="<?= htmlspecialchars($navCartButtonId) ?>" type="button"><i class="fa-solid fa-bag-shopping"></i> MY CART (<span id="<?= htmlspecialchars($navCartCountId) ?>">0</span>)</button>
    </div>
  </div>

  <nav class="nav-links" aria-label="Main navigation">
    <a href="products.php?tag=Sale"><span class="menu-icon"><i class="fa-solid fa-bolt"></i></span>SALE</a>
    <div class="nav-item has-mega-menu">
      <a href="products.php?category=Racquets" aria-haspopup="true">
        <span class="menu-icon"><i class="fa-solid fa-table-tennis-paddle-ball"></i></span>PADEL RACQUETS <i class="fa-solid fa-chevron-down nav-arrow"></i>
      </a>
      <?php require __DIR__ . '/racquet-mega-menu.php'; ?>
    </div>
    <a href="products.php?category=Shoes"><span class="menu-icon"><i class="fa-solid fa-shoe-prints"></i></span>SHOES</a>
    <a href="products.php?category=Bags"><span class="menu-icon"><i class="fa-solid fa-bag-shopping"></i></span>BAGS</a>
    <a href="products.php?category=Balls"><span class="menu-icon"><i class="fa-solid fa-baseball"></i></span>BALLS</a>
    <a href="products.php"><span class="menu-icon"><i class="fa-solid fa-shirt"></i></span>CLOTHING</a>
    <a href="wishlist.php"><span class="menu-icon"><i class="fa-solid fa-heart"></i></span>WISHLIST</a>
    <a href="index.php#brands"><span class="menu-icon"><i class="fa-solid fa-medal"></i></span>BRANDS</a>
  </nav>
</header>
