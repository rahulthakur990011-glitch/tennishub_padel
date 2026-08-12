<?php
$navCartButtonId = 'openCart';
$navCartCountId = 'count';
$navSearchValue = '';
ob_start();
require __DIR__ . '/components/navigation.php';
$reusableNavigation = ob_get_clean();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>My Account | TennisHub Padel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="assets/css/navigation.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <style>
    :root {
      --ink: #062532;
      --deep: #031f2b;
      --lime: #caff36;
      --paper: #f8f8f4;
      --line: #d8e0dc;
      --muted: #5c7075;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      background: var(--paper);
      color: var(--ink);
      font-family: 'Barlow Condensed', Arial, sans-serif;
    }
    a { color: inherit; text-decoration: none; }
    button { font: inherit; }
    .top {
      background: #081e57;
      color: #fff;
      text-align: center;
      font: 500 11px 'DM Mono', monospace;
      padding: 10px 20px;
    }
    .top b { color: var(--lime); padding: 0 9px; }
    .nav { background: #fff; position: sticky; top: 0; z-index: 20; border-bottom: 1px solid var(--line); }
    .nav-main, .nav-links, .shell { max-width: 1180px; margin: auto; }
    .nav-main { height: 78px; display: flex; align-items: center; gap: 42px; padding: 0 25px; }
    .logo { font-size: 29px; font-weight: 900; letter-spacing: -1.7px; white-space: nowrap; }
    .search { flex: 1; background: #f0f3f1; border-radius: 24px; color: #75858a; padding: 10px 17px; font-size: 16px; }
    .bag-btn { border: 0; background: none; cursor: pointer; color: var(--ink); font-weight: 800; font-size: 14px; padding: 0; }
    .nav-links { display: flex; gap: 27px; justify-content: center; border-top: 1px solid var(--line); padding: 14px 20px; font-size: 14px; font-weight: 800; background: #081e57; }
    .nav-links a { color: #fff; }
    .nav-links a:first-child { color: var(--lime); }
    
    .crumb { background: #eef2ef; padding: 15px 28px; color: #547075; font: 11px 'DM Mono'; }
    .crumb div { max-width: 1120px; margin: auto; }
    .page-head { padding: 45px 28px 30px; background: #fff; border-bottom: 1px solid var(--line); }
    .eyebrow { font: 500 11px 'DM Mono'; letter-spacing: .07em; color: #14605e; margin: 0 0 10px; }
    .page-head h1 { font-size: 48px; line-height: .9; letter-spacing: -1.5px; margin: 0; text-transform: uppercase; }

    .account-layout { padding: 40px 28px 80px; }
    .grid { display: grid; grid-template-columns: 280px 1fr; gap: 30px; }
    .account-card { background: #fff; border: 1px solid var(--line); border-radius: 8px; padding: 25px; }
    .avatar { width: 70px; height: 70px; border-radius: 50%; background: #081e57; color: #fff; display: grid; place-items: center; font-size: 28px; margin-bottom: 15px; }
    .profile-name { font-size: 24px; font-weight: 800; margin: 0; }
    .profile-email { color: var(--muted); font-size: 15px; margin: 5px 0 20px; }
    .nav-menu { display: flex; flex-direction: column; gap: 6px; }
    .nav-menu a { display: flex; align-items: center; gap: 10px; padding: 12px 15px; border-radius: 6px; font-size: 15px; font-weight: 700; color: var(--ink); transition: background .2s; }
    .nav-menu a:hover, .nav-menu a.active { background: #f0f3f1; color: #081e57; }
    .nav-menu a i { width: 18px; color: #14605e; }

    .dashboard-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
    .dash-box { background: #fff; border: 1px solid var(--line); border-radius: 8px; padding: 20px; display: flex; align-items: center; gap: 15px; }
    .dash-icon { width: 50px; height: 50px; border-radius: 8px; background: #eaf0ed; color: #081e57; display: grid; place-items: center; font-size: 20px; }
    .dash-box h4 { margin: 0; font-size: 14px; color: var(--muted); font-weight: 600; text-transform: uppercase; }
    .dash-box p { margin: 4px 0 0; font-size: 24px; font-weight: 800; }

    .recent-orders { background: #fff; border: 1px solid var(--line); border-radius: 8px; padding: 25px; }
    .recent-orders h2 { font-size: 24px; margin: 0 0 20px; text-transform: uppercase; }
    .order-table { width: 100%; border-collapse: collapse; text-align: left; }
    .order-table th, .order-table td { padding: 12px 15px; border-bottom: 1px solid var(--line); font-size: 15px; }
    .order-table th { font: 500 11px 'DM Mono'; color: var(--muted); text-transform: uppercase; }
    .status-badge { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 700; background: #e1f5fe; color: #0288d1; }
    
    @media(max-width: 768px) {
      .grid { grid-template-columns: 1fr; }
      .dashboard-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <div class="top">FREE SHIPPING ABOVE Rs. 2,999 <b>*</b> EXPERT RACQUET GUIDANCE <b>*</b> SECURE CHECKOUT</div>

  <?= $reusableNavigation ?>

  <div class="crumb">
    <div class="shell">HOME / ACCOUNT / DASHBOARD</div>
  </div>

  <section class="page-head">
    <div class="shell">
      <p class="eyebrow">WELCOME BACK</p>
      <h1>My Account</h1>
    </div>
  </section>

  <main class="account-layout">
    <div class="shell grid">
      <aside class="account-card">
        <div class="avatar"><i class="fa-solid fa-user"></i></div>
        <h2 class="profile-name">Padel Player</h2>
        <p class="profile-email">player@tennishub.in</p>
        <nav class="nav-menu">
          <a class="active" href="account.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
          <a href="#"><i class="fa-solid fa-box"></i> My Orders</a>
          <a href="wishlist.php"><i class="fa-solid fa-heart"></i> Wishlist</a>
          <a href="#"><i class="fa-solid fa-location-dot"></i> Addresses</a>
          <a href="#"><i class="fa-solid fa-gear"></i> Account Settings</a>
        </nav>
      </aside>

      <section>
        <div class="dashboard-grid">
          <div class="dash-box">
            <div class="dash-icon"><i class="fa-solid fa-box-open"></i></div>
            <div>
              <h4>Total Orders</h4>
              <p>3 Orders</p>
            </div>
          </div>
          <div class="dash-box">
            <div class="dash-icon"><i class="fa-solid fa-heart"></i></div>
            <div>
              <h4>Saved Items</h4>
              <p>2 Items</p>
            </div>
          </div>
          <div class="dash-box">
            <div class="dash-icon"><i class="fa-solid fa-ticket"></i></div>
            <div>
              <h4>Rewards Club</h4>
              <p>450 Pts</p>
            </div>
          </div>
        </div>

        <div class="recent-orders">
          <h2>Recent Orders</h2>
          <table class="order-table">
            <thead>
              <tr>
                <th>Order #</th>
                <th>Date</th>
                <th>Status</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>#TH-8902</td>
                <td>Aug 10, 2026</td>
                <td><span class="status-badge">Dispatched</span></td>
                <td>Rs. 18,990</td>
              </tr>
              <tr>
                <td>#TH-7654</td>
                <td>Jul 24, 2026</td>
                <td><span class="status-badge" style="background:#e8f5e9;color:#2e7d32;">Delivered</span></td>
                <td>Rs. 790</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </main>

  <?php require __DIR__ . '/components/footer.php'; ?>
  <!-- <?php require __DIR__ . '/components/cart-drawer.php'; ?> -->

  <script>
    const cart = JSON.parse(localStorage.getItem('tennishubBag') || '[]');
    const cartEl = document.querySelector('#cart');
    const overlay = document.querySelector('#cartOverlay');
    const items = document.querySelector('#cartItems');
    const total = document.querySelector('#cartTotal');
    const count = document.querySelector('#bagCount');

    function renderCart() {
      if (count) count.textContent = cart.reduce((n, x) => n + x.qty, 0);
      if (total) total.textContent = 'Rs. ' + cart.reduce((n, x) => n + x.price * x.qty, 0).toLocaleString('en-IN');
      if (items) items.innerHTML = cart.length ? cart.map((x, i) => `
        <div class="cart-item">
          <img src="${x.image}" alt="${x.name}">
          <div>
            <h4>${x.name}</h4>
            <p>Rs. ${x.price.toLocaleString('en-IN')} x ${x.qty}</p>
            <button class="remove" onclick="removeItem(${i})">Remove</button>
          </div>
        </div>
      `).join('') : '<p class="empty">Your bag is ready for its first point.</p>';
    }

    function openCart() {
      if (cartEl) cartEl.classList.add('show');
      if (overlay) overlay.classList.add('show');
      document.body.classList.add('cart-open');
    }

    function closeCart() {
      if (cartEl) cartEl.classList.remove('show');
      if (overlay) overlay.classList.remove('show');
      document.body.classList.remove('cart-open');
    }

    window.removeItem = (i) => { cart.splice(i, 1); renderCart(); };

    const openBtn = document.querySelector('#openCart');
    if (openBtn) openBtn.onclick = openCart;

    const closeBtn = document.querySelector('#closeCart');
    if (closeBtn) closeBtn.onclick = closeCart;
    if (overlay) overlay.onclick = closeCart;

    renderCart();
  </script>
</body>
</html>
