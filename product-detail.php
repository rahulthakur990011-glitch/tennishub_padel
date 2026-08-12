<?php
require_once __DIR__ . '/components/ui-helpers.php';

// Full product catalog database with extended detail specifications
$allProducts = [
  [
    'id' => 1,
    'name' => 'Vertex 04 Comfort',
    'brand' => 'Bullpadel',
    'category' => 'Racquets',
    'price' => 18990,
    'oldPrice' => 20990,
    'rating' => '4.9',
    'reviews' => 42,
    'tag' => 'Best seller',
    'image' => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=1000&q=85',
    'gallery' => [
      'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=1000&q=85',
      'https://images.unsplash.com/photo-1628769444093-18f9f2f028ab?auto=format&fit=crop&w=1000&q=85',
      'https://images.unsplash.com/photo-1613918431703-aa50889e3c8a?auto=format&fit=crop&w=1000&q=85'
    ],
    'description' => 'The Bullpadel Vertex 04 Comfort is a maximum power racquet with a high performance without loss of control. Designed for professional or advanced players seeking explosive power with incredible comfort on impact.',
    'specs' => [
      'Shape' => 'Diamond',
      'Weight' => '365 - 375 grams',
      'Balance' => 'High (Power)',
      'Core' => 'MultiEVA Dual Density',
      'Frame' => '100% Carbon Tube',
      'Surface' => 'Fibrix Hybrid Fiber',
      'Player Level' => 'Advanced / Pro'
    ]
  ],
  [
    'id' => 2,
    'name' => 'Adipower Multiweight',
    'brand' => 'adidas',
    'category' => 'Racquets',
    'price' => 22490,
    'oldPrice' => 24990,
    'rating' => '4.8',
    'reviews' => 28,
    'tag' => 'New',
    'image' => 'https://images.unsplash.com/photo-1628769444093-18f9f2f028ab?auto=format&fit=crop&w=1000&q=85',
    'gallery' => [
      'https://images.unsplash.com/photo-1628769444093-18f9f2f028ab?auto=format&fit=crop&w=1000&q=85',
      'https://images.unsplash.com/photo-1622163642998-1ea32b0bbc67?auto=format&fit=crop&w=1000&q=85'
    ],
    'description' => 'Unleash your full potential with the Adidas Adipower Multiweight. Featuring customizable weight & balance system technology, this racquet enables custom tuning for maximum head speed and power.',
    'specs' => [
      'Shape' => 'Diamond Oversize',
      'Weight' => '355 - 365 (+12g system)',
      'Balance' => 'Even / High Custom',
      'Core' => 'EVA High Memory',
      'Frame' => 'Carbon Aluminized 15K',
      'Surface' => 'Dual Exoskeleton',
      'Player Level' => 'Advanced'
    ]
  ],
  [
    'id' => 3,
    'name' => 'Hack 03 2026',
    'brand' => 'Bullpadel',
    'category' => 'Racquets',
    'price' => 19990,
    'oldPrice' => 21990,
    'rating' => '4.9',
    'reviews' => 37,
    'tag' => 'Player pick',
    'image' => 'https://images.unsplash.com/photo-1613918431703-aa50889e3c8a?auto=format&fit=crop&w=1000&q=85',
    'gallery' => [
      'https://images.unsplash.com/photo-1613918431703-aa50889e3c8a?auto=format&fit=crop&w=1000&q=85',
      'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=1000&q=85'
    ],
    'description' => 'The official racquet of Paquito Navarro. Built for maximum attack power, featuring the innovative Air React Channel system for aerodynamic advantage and instant response.',
    'specs' => [
      'Shape' => 'Diamond',
      'Weight' => '365 - 375 grams',
      'Balance' => 'High',
      'Core' => 'MultiEVA',
      'Frame' => 'Tricarbon 3D',
      'Surface' => 'Hesacore Grip Included',
      'Player Level' => 'Professional'
    ]
  ],
  [
    'id' => 4,
    'name' => 'Jet Premura 2',
    'brand' => 'Babolat',
    'category' => 'Shoes',
    'price' => 10990,
    'oldPrice' => 12490,
    'rating' => '4.7',
    'reviews' => 18,
    'tag' => 'Sale',
    'image' => 'https://images.unsplash.com/photo-1552346154-21d32810aba3?auto=format&fit=crop&w=1000&q=85',
    'gallery' => [
      'https://images.unsplash.com/photo-1552346154-21d32810aba3?auto=format&fit=crop&w=1000&q=85',
      'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1000&q=85'
    ],
    'description' => '100% Padel specific shoe developed with Michelin rubber soles. Ultra flexible, breathable, and designed specifically for lateral padel court traction and court agility.',
    'specs' => [
      'Category' => 'Padel Shoes',
      'Outsole' => 'Michelin Padel Tread Pattern',
      'Upper' => 'Matryx EVO Breathable Mesh',
      'Cushioning' => 'KPRS-X EVA System',
      'Weight' => '320 grams (Size 42)',
      'Fit' => 'Standard Ergonomic'
    ]
  ],
  [
    'id' => 5,
    'name' => 'Court Pro Backpack',
    'brand' => 'Wilson',
    'category' => 'Bags',
    'price' => 6490,
    'oldPrice' => 7490,
    'rating' => '4.8',
    'reviews' => 21,
    'tag' => 'New',
    'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1000&q=85',
    'gallery' => [
      'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=1000&q=85'
    ],
    'description' => 'Premium padel backpack holding up to 2 racquets with padded Thermoguard protection, separate ventilated shoe compartment, and accessory organizer pockets.',
    'specs' => [
      'Capacity' => '2 Racquets + Gear',
      'Dimensions' => '48 x 33 x 22 cm',
      'Compartments' => 'Thermal Racquet Pocket, Shoe Pocket, Laptop Sleeve',
      'Material' => '100% Recycled Polyester'
    ]
  ],
  [
    'id' => 6,
    'name' => 'Pro Padel Balls x3',
    'brand' => 'Head',
    'category' => 'Balls',
    'price' => 790,
    'oldPrice' => 950,
    'rating' => '4.8',
    'reviews' => 56,
    'tag' => 'Court essential',
    'image' => 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=1000&q=85',
    'gallery' => [
      'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=1000&q=85'
    ],
    'description' => 'Official pressure-controlled padel balls offering high bounce consistency, enhanced needle felt durability, and lively court performance on all artificial grass courts.',
    'specs' => [
      'Can Size' => '3 Pressurized Balls',
      'Felt Type' => 'Premium Smart Felt',
      'Approval' => 'International Padel Federation (FIP)',
      'Court Type' => 'All Surface Padel Courts'
    ]
  ]
];

// Match requested product or default to first
$reqName = strtolower(trim($_GET['name'] ?? ''));
$reqId = (int)($_GET['id'] ?? 0);

$product = null;
if ($reqId > 0) {
  foreach ($allProducts as $item) {
    if ($item['id'] === $reqId) { $product = $item; break; }
  }
}
if (!$product && $reqName !== '') {
  foreach ($allProducts as $item) {
    if (strtolower($item['name']) === $reqName || str_contains(strtolower($item['name']), $reqName)) {
      $product = $item;
      break;
    }
  }
}
if (!$product) {
  $product = $allProducts[0];
}

$navCartButtonId = 'openCart';
$navCartCountId = 'count';
$navSearchValue = '';

ob_start();
require __DIR__ . '/components/navigation.php';
$reusableNavigation = ob_get_clean();

$discountPercent = $product['oldPrice'] ? round((($product['oldPrice'] - $product['price']) / $product['oldPrice']) * 100) : 0;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($product['name']) ?> | TennisHub Padel</title>
  <meta name="description" content="<?= htmlspecialchars(substr($product['description'], 0, 150)) ?>">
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
    body.cart-open { overflow: hidden; }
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

    /* ---- Navigation structural rules ---- */
    .nav { background: #fff; position: sticky; top: 0; z-index: 20; box-shadow: 0 1px 0 #dce3df; }
    .nav-main, .nav-links, .shell { max-width: 1370px; margin: auto; }
    .nav-main { height: 78px; display: flex; align-items: center; gap: 42px; padding: 0 25px; }
    .logo { font-size: 29px; font-weight: 900; letter-spacing: -1.7px; white-space: nowrap; }
    .logo em { font-style: normal; color: #397672; }
    .search { flex: 1; background: #f0f3f1; border-radius: 24px; color: #75858a; padding: 10px 17px; font-size: 16px; }
    .search input { width: 100%; border: 0; background: transparent; outline: 0; font: inherit; }
    .bag-btn { border: 0; background: none; cursor: pointer; color: var(--ink); font-weight: 800; font-size: 14px; padding: 0; }
    .nav-links {
      display: flex; gap: 27px; justify-content: center;
      border-top: 1px solid var(--line); padding: 14px 20px;
      font-size: 14px; letter-spacing: .5px; font-weight: 800;
      font-family: monospace;
      background: #081e57;
      position: relative; overflow: visible;
    }
    .nav-links > a, .nav-item > a { display: flex; align-items: center; gap: 7px; color: #fff; white-space: nowrap; }
    .nav-links a:first-child { color: var(--lime); }

    .crumb { background: #eef2ef; padding: 14px 25px; color: #547075; font: 11px 'DM Mono'; border-bottom: 1px solid var(--line); }
    .crumb div { max-width: 1200px; margin: auto; }

    .pdp-container { max-width: 1200px; margin: 35px auto 70px; padding: 0 25px; }
    .pdp-grid { display: grid; grid-template-columns: 1.1fr 1fr; gap: 45px; align-items: start; }

    /* Gallery */
    .pdp-gallery { display: flex; flex-direction: column; gap: 15px; }
    .main-image-box { position: relative; width: 100%; height: 480px; border-radius: 10px; overflow: hidden; background: #e6eae8; border: 1px solid var(--line); }
    .main-image-box img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
    .main-image-box:hover img { transform: scale(1.04); }
    .main-image-box .pdp-tag { position: absolute; top: 16px; left: 16px; font-size: 11px; z-index: 2; }

    .thumbs-row { display: flex; gap: 12px; }
    .thumb-btn { width: 85px; height: 85px; border-radius: 6px; border: 2px solid transparent; overflow: hidden; cursor: pointer; background: #e6eae8; padding: 0; transition: border-color 0.2s; }
    .thumb-btn.active, .thumb-btn:hover { border-color: var(--ink); }
    .thumb-btn img { width: 100%; height: 100%; object-fit: cover; }

    /* Product Info Details */
    .pdp-details { display: flex; flex-direction: column; }
    .pdp-brand { font: 600 12px 'DM Mono', monospace; letter-spacing: 0.1em; color: #14605e; text-transform: uppercase; margin: 0 0 8px; }
    .pdp-title { font-size: 44px; line-height: 0.92; font-weight: 900; letter-spacing: -1.2px; text-transform: uppercase; margin: 0 0 14px; }
    
    .rating-line { display: flex; align-items: center; gap: 10px; font-family: 'DM Mono', monospace; font-size: 12px; color: #14605e; margin-bottom: 20px; }
    .rating-line i { color: #f59e0b; }

    .price-box { display: flex; align-items: baseline; gap: 14px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--line); }
    .current-price { font-size: 36px; font-weight: 900; color: var(--ink); }
    .original-price { font-size: 20px; color: #859498; text-decoration: line-through; font-weight: 600; }
    .savings-badge { background: #e53935; color: #fff; font-size: 12px; font-weight: 800; padding: 3px 8px; border-radius: 4px; }

    .stock-status { font-family: 'DM Mono', monospace; font-size: 12px; color: #2e7d32; display: flex; align-items: center; gap: 7px; margin-bottom: 22px; font-weight: 500; }

    .pdp-desc { font-family: Arial, Helvetica, sans-serif; font-size: 15px; line-height: 1.5; color: var(--muted); margin: 0 0 25px; }

    /* Specs quick tags */
    .spec-tags { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 30px; }
    .spec-pill { background: #eaf0ed; border: 1px solid #d2ded8; border-radius: 6px; padding: 8px 14px; font-size: 13px; font-weight: 700; color: var(--ink); }
    .spec-pill span { font-weight: 500; color: var(--muted); font-size: 11px; display: block; font-family: 'DM Mono'; }

    /* Actions */
    .pdp-actions { display: flex; gap: 14px; align-items: center; margin-bottom: 35px; }
    .qty-picker { display: flex; align-items: center; border: 1px solid var(--line); border-radius: 6px; background: #fff; height: 50px; }
    .qty-btn { width: 40px; height: 100%; border: 0; background: none; font-size: 18px; font-weight: 800; cursor: pointer; color: var(--ink); }
    .qty-btn:hover { background: #f0f3f1; }
    .qty-input { width: 45px; border: 0; text-align: center; font-size: 16px; font-weight: 800; outline: none; background: transparent; }

    .add-bag-btn { flex: 1; height: 50px; font-size: 16px; font-weight: 800; letter-spacing: 0.5px; background: var(--ink); color: #fff; border: 0; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; transition: background 0.2s; }
    .add-bag-btn:hover { background: #0e3d50; }

    .wish-pdp-btn { width: 50px; height: 50px; border-radius: 6px; border: 1px solid var(--line); background: #fff; color: var(--ink); display: grid; place-items: center; font-size: 18px; cursor: pointer; transition: background 0.2s, color 0.2s; }
    .wish-pdp-btn.on, .wish-pdp-btn:hover { background: var(--lime); border-color: var(--lime); color: var(--ink); }

    /* Tabs & Details Table */
    .pdp-tabs-section { margin-top: 60px; border-top: 1px solid var(--line); padding-top: 40px; }
    .tab-buttons { display: flex; gap: 25px; border-bottom: 2px solid var(--line); margin-bottom: 30px; }
    .tab-btn { background: none; border: 0; padding: 12px 0; font-size: 18px; font-weight: 800; text-transform: uppercase; color: var(--muted); cursor: pointer; border-bottom: 3px solid transparent; margin-bottom: -2px; transition: color 0.2s, border-color 0.2s; }
    .tab-btn.active { color: var(--ink); border-color: var(--ink); }

    .tab-content { display: none; }
    .tab-content.active { display: block; }

    .specs-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .specs-table tr:nth-child(even) { background: #f4f7f5; }
    .specs-table td { padding: 14px 18px; font-size: 15px; border-bottom: 1px solid var(--line); }
    .specs-table td:first-child { font-weight: 800; width: 220px; color: var(--ink); text-transform: uppercase; font-size: 13px; font-family: 'DM Mono', monospace; }

    /* ---- Related Products & Card Styles ---- */
    .related-section { margin-top: 70px; padding-top: 50px; border-top: 1px solid var(--line); }
    .related-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 25px; }

    .product { background: #f2f1ea; border-radius: 8px; padding: 13px; position: relative; transition: transform .22s, box-shadow .22s; animation: rise .6s both; }
    .product:hover { transform: translateY(-5px); box-shadow: 0 15px 27px #06253219; }
    .product-image { height: 225px; display: block; position: relative; overflow: hidden; border-radius: 5px; }
    .product-image img { height: 100%; width: 100%; object-fit: cover; transition: transform .35s; }
    .product:hover .product-image img { transform: scale(1.05); }
    .tag { position: absolute; top: 9px; left: 9px; background: #fff; padding: 5px 7px; border-radius: 3px; font: 500 9px 'DM Mono'; letter-spacing: .04em; }
    .wish { position: absolute; right: 9px; top: 9px; border: 0; background: #fff; width: 31px; height: 31px; border-radius: 50%; cursor: pointer; color: var(--ink); }
    .wish.on { background: var(--lime); }
    .p-type { font: 500 9px 'DM Mono'; letter-spacing: .08em; color: #497372; margin: 16px 0 6px; }
    .product h3 { font-size: 27px; line-height: .94; margin: 0; }
    .product h3 a { color: inherit; text-decoration: none; }
    .price-line { display: flex; gap: 9px; align-items: center; margin-top: 10px; font-size: 19px; font-weight: 700; }
    .old { color: #889498; text-decoration: line-through; font-size: 15px; }
    .rating { font: 500 10px 'DM Mono'; color: #14605e; margin-top: 10px; }
    .quick-add { width: 100%; border: 0; background: var(--ink); color: #fff; padding: 10px; margin-top: 13px; border-radius: 3px; cursor: pointer; font-size: 13px; font-weight: 800; letter-spacing: .5px; transition: .2s; }
    .quick-add:hover { background: #164350; }

    /* ---- Cart Drawer ---- */
    .cart-overlay { position: fixed; inset: 0; background: #021a2475; z-index: 40; opacity: 0; visibility: hidden; transition: .25s; }
    .cart-overlay.show { opacity: 1; visibility: visible; }
    .cart { position: fixed; right: 0; top: 0; width: min(420px, 100%); height: 100dvh; background: #fff; z-index: 41; transform: translateX(100%); transition: transform .3s; padding: 26px; display: flex; flex-direction: column; }
    .cart.show { transform: none; }
    .cart-head { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--line); padding-bottom: 18px; }
    .cart-head h2 { font-size: 32px; margin: 0; }
    .close { border: 0; background: none; font-size: 27px; cursor: pointer; }
    .cart-items { flex: 1; overflow: auto; padding: 8px 0; }
    .empty { color: #697d81; font-size: 18px; text-align: center; padding: 55px 0; }
    .cart-item { display: flex; gap: 12px; padding: 13px 0; border-bottom: 1px solid var(--line); }
    .cart-item img { width: 70px; height: 70px; border-radius: 4px; object-fit: cover; }
    .cart-item h3 { font-size: 19px; margin: 0; }
    .cart-item p { margin: 5px 0; font-size: 15px; }
    .remove { border: 0; background: none; padding: 0; color: #a03d32; cursor: pointer; font-size: 12px; }
    .cart-bottom { border-top: 1px solid var(--line); padding-top: 16px; }
    .total { display: flex; justify-content: space-between; font-size: 21px; font-weight: 800; margin-bottom: 13px; }
    .checkout { width: 100%; border: 0; background: var(--lime); padding: 14px; font-size: 15px; font-weight: 800; cursor: pointer; }
    .toast { position: fixed; bottom: 24px; left: 50%; transform: translate(-50%, 30px); background: var(--ink); color: #fff; padding: 12px 17px; border-radius: 4px; font-size: 15px; z-index: 50; opacity: 0; transition: .25s; }
    .toast.show { opacity: 1; transform: translate(-50%, 0); }

    @keyframes rise { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }

    @media (max-width: 850px) {
      .nav-main { height: 65px; padding: 0 18px; gap: 14px; }
      .logo { font-size: 22px; }
      .search { display: none; }
      .nav-links { justify-content: flex-start; overflow: auto; white-space: nowrap; gap: 20px; font-size: 12px; }
      .pdp-grid { grid-template-columns: 1fr; gap: 30px; }
      .main-image-box { height: 350px; }
      .pdp-title { font-size: 34px; }
      .tab-buttons { gap: 15px; overflow-x: auto; white-space: nowrap; }
      .tab-btn { font-size: 14px; }
      .related-grid { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
</head>
<body>

  <div class="top">FREE SHIPPING ABOVE Rs. 2,999 <b>*</b> EXPERT RACQUET GUIDANCE <b>*</b> SECURE CHECKOUT</div>

  <?= $reusableNavigation ?>

  <div class="crumb">
    <div class="shell">
      <a href="index.php">HOME</a> / 
      <a href="products.php?category=<?= urlencode($product['category']) ?>"><?= strtoupper($product['category']) ?></a> / 
      <?= strtoupper(htmlspecialchars($product['name'])) ?>
    </div>
  </div>

  <main class="pdp-container">
    <div class="pdp-grid">
      <!-- Media Gallery -->
      <div class="pdp-gallery">
        <div class="main-image-box">
          <img id="pdpMainImg" src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
          <?php if (!empty($product['tag'])): ?>
            <span class="pdp-tag badge badge-dark"><?= htmlspecialchars($product['tag']) ?></span>
          <?php endif; ?>
        </div>
        <?php if (!empty($product['gallery']) && count($product['gallery']) > 1): ?>
          <div class="thumbs-row">
            <?php foreach ($product['gallery'] as $idx => $imgUrl): ?>
              <button type="button" class="thumb-btn <?= $idx === 0 ? 'active' : '' ?>" onclick="switchPdpImage('<?= htmlspecialchars($imgUrl) ?>', this)">
                <img src="<?= htmlspecialchars($imgUrl) ?>" alt="Thumbnail <?= $idx + 1 ?>">
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Product Information -->
      <div class="pdp-details">
        <p class="pdp-brand"><?= htmlspecialchars($product['brand']) ?> / <?= htmlspecialchars($product['category']) ?></p>
        <h1 class="pdp-title"><?= htmlspecialchars($product['name']) ?></h1>
        
        <div class="rating-line">
          <div>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
            <i class="fa-solid fa-star"></i>
          </div>
          <span><?= htmlspecialchars($product['rating']) ?> (<?= htmlspecialchars($product['reviews']) ?> reviews)</span>
        </div>

        <div class="price-box">
          <span class="current-price"><?= money($product['price']) ?></span>
          <?php if ($product['oldPrice']): ?>
            <span class="original-price"><?= money($product['oldPrice']) ?></span>
            <span class="savings-badge">SAVE <?= $discountPercent ?>%</span>
          <?php endif; ?>
        </div>

        <div class="stock-status">
          <i class="fa-solid fa-circle-check"></i> In Stock &amp; Ready to Ship (100% Genuine Guarantee)
        </div>

        <p class="pdp-desc"><?= htmlspecialchars($product['description']) ?></p>

        <!-- Spec Pills -->
        <?php if (!empty($product['specs'])): ?>
          <div class="spec-tags">
            <?php $i = 0; foreach ($product['specs'] as $label => $val): if ($i++ >= 4) break; ?>
              <div class="spec-pill">
                <span><?= htmlspecialchars($label) ?></span>
                <?= htmlspecialchars($val) ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Quantity & Add to Bag -->
        <div class="pdp-actions">
          <div class="qty-picker">
            <button class="qty-btn" type="button" onclick="adjustQty(-1)">-</button>
            <input class="qty-input" type="text" id="pdpQty" value="1" readonly>
            <button class="qty-btn" type="button" onclick="adjustQty(1)">+</button>
          </div>

          <button class="add-bag-btn" type="button" id="pdpAddBagBtn"
                  data-name="<?= htmlspecialchars($product['name']) ?>"
                  data-price="<?= htmlspecialchars($product['price']) ?>"
                  data-image="<?= htmlspecialchars($product['image']) ?>">
            <i class="fa-solid fa-bag-shopping"></i> ADD TO BAG
          </button>

          <button class="wish-pdp-btn wish" type="button" data-name="<?= htmlspecialchars($product['name']) ?>" aria-label="Save to wishlist">
            <i class="fa-solid fa-heart"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Details & Specifications Tabs -->
    <section class="pdp-tabs-section">
      <div class="tab-buttons">
        <button class="tab-btn active" onclick="switchTab('specsTab', this)">Technical Specifications</button>
        <button class="tab-btn" onclick="switchTab('overviewTab', this)">Description &amp; Care</button>
        <button class="tab-btn" onclick="switchTab('shippingTab', this)">Shipping &amp; Returns</button>
      </div>

      <div class="tab-content active" id="specsTab">
        <?php if (!empty($product['specs'])): ?>
          <table class="specs-table">
            <tbody>
              <?php foreach ($product['specs'] as $key => $value): ?>
                <tr>
                  <td><?= htmlspecialchars($key) ?></td>
                  <td><?= htmlspecialchars($value) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>

      <div class="tab-content" id="overviewTab">
        <p class="pdp-desc" style="max-width: 800px; font-size: 16px;">
          <?= htmlspecialchars($product['description']) ?>
        </p>
        <ul style="line-height: 1.8; color: var(--muted); font-size: 15px;">
          <li>Engineered with tournament-grade frame resilience.</li>
          <li>Optimized weight distribution for fast court movement and precision control.</li>
          <li>Always store inside a protective thermal cover away from extreme temperatures.</li>
        </ul>
      </div>

      <div class="tab-content" id="shippingTab">
        <ul style="line-height: 1.8; color: var(--muted); font-size: 15px;">
          <li><strong>Free Express Shipping:</strong> Available on all orders above Rs. 2,999 across India.</li>
          <li><strong>Dispatch Time:</strong> Orders placed before 2:00 PM IST ship the same day.</li>
          <li><strong>Easy Returns:</strong> 7-day hassle-free returns on unplayed gear with original packaging.</li>
        </ul>
      </div>
    </section>

    <!-- Related Products -->
    <section class="related-section">
      <div class="section-heading">
        <p class="eyebrow">RECOMMENDED FOR YOU</p>
        <h2>Related Padel Gear</h2>
      </div>
      <div class="related-grid">
        <?php 
          $related = array_filter($allProducts, fn($item) => $item['name'] !== $product['name']);
          foreach (array_slice($related, 0, 4) as $idx => $relItem): 
            $product = $relItem;
            $cardIndex = $idx;
            include __DIR__ . '/components/product-card.php';
          endforeach; 
        ?>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/components/footer.php'; ?>
  <?php 
    $cartOverlayId = 'cartOverlay';
    $cartDrawerId = 'cart';
    $cartItemsId = 'cartItems';
    $cartTotalId = 'cartTotal';
    $cartCloseId = 'closeCart';
    include __DIR__ . '/components/cart-drawer.php'; 
  ?>

  <script>
    // Gallery switcher
    function switchPdpImage(src, btn) {
      document.getElementById('pdpMainImg').src = src;
      document.querySelectorAll('.thumb-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    }

    // Tabs switcher
    function switchTab(tabId, btn) {
      document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
      document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      document.getElementById(tabId).classList.add('active');
      btn.classList.add('active');
    }

    // Quantity selector
    function adjustQty(delta) {
      const input = document.getElementById('pdpQty');
      let val = parseInt(input.value) || 1;
      val += delta;
      if (val < 1) val = 1;
      if (val > 10) val = 10;
      input.value = val;
    }

    // Bag & Drawer integration
    let cart = JSON.parse(localStorage.getItem('tennishubBag') || '[]');
    const cartEl = document.querySelector('#cart');
    const overlay = document.querySelector('#cartOverlay');
    const items = document.querySelector('#cartItems');
    const total = document.querySelector('#cartTotal');
    const count = document.querySelector('#bagCount');
    const toast = document.querySelector('#toast');

    function renderCart() {
      localStorage.setItem('tennishubBag', JSON.stringify(cart));
      if (count) count.textContent = cart.reduce((a, x) => a + x.qty, 0);
      if (total) total.textContent = 'Rs. ' + cart.reduce((a, x) => a + x.price * x.qty, 0).toLocaleString('en-IN');
      if (items) {
        items.innerHTML = cart.length ? cart.map((x, i) => `
          <div class="cart-item">
            <img src="${x.image}" alt="${x.name}">
            <div>
              <h3>${x.name}</h3>
              <p>Rs. ${x.price.toLocaleString('en-IN')} x ${x.qty}</p>
              <button class="remove" onclick="removeItem(${i})">Remove</button>
            </div>
          </div>
        `).join('') : '<p class="empty">Your bag is ready for its first point.</p>';
      }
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

    function showToast(msg) {
      if (!toast) return;
      toast.textContent = msg;
      toast.classList.add('show');
      setTimeout(() => toast.classList.remove('show'), 2200);
    }

    window.removeItem = i => { cart.splice(i, 1); renderCart(); };

    // PDP Add to Bag Click
    const pdpAddBtn = document.getElementById('pdpAddBagBtn');
    if (pdpAddBtn) {
      pdpAddBtn.onclick = () => {
        const qty = parseInt(document.getElementById('pdpQty').value) || 1;
        const itemData = {
          name: pdpAddBtn.dataset.name,
          price: +pdpAddBtn.dataset.price,
          image: pdpAddBtn.dataset.image
        };
        let found = cart.find(x => x.name === itemData.name);
        if (found) {
          found.qty += qty;
        } else {
          cart.push({ ...itemData, qty });
        }
        renderCart();
        showToast(itemData.name + ' added to bag');
        openCart();
      };
    }

    const bagBtn = document.querySelector('#bagButton') || document.querySelector('#openCart');
    if (bagBtn) bagBtn.onclick = openCart;

    const closeBtn = document.querySelector('#closeCart');
    if (closeBtn) closeBtn.onclick = closeCart;
    if (overlay) overlay.onclick = closeCart;

    renderCart();
  </script>
</body>
</html>
