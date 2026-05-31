<?php
// includes/header.php
require_once __DIR__ . '/config.php';

// Get cart count for logged in user
$cartCount = 0;
if (isLoggedIn()) {
    try {
        $db  = getDB();
        $stmt = $db->prepare("SELECT COALESCE(SUM(quantity),0) as cnt FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $cartCount = (int)$stmt->fetchColumn();
    } catch (Exception $e) {}
}

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <title><?= e($pageTitle ?? 'Flora Bloom — متجر الأزهار') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&family=Amiri:ital,wght@0,400;0,700;1,400&display=swap"/>
  <link rel="stylesheet" href="/flowershop/css/style.css"/>
  <?= $extraCSS ?? '' ?>
</head>
<body>

<!-- Floating petals background -->
<div id="petals-container" aria-hidden="true"></div>

<!-- ══ NAVBAR ══ -->
<nav class="navbar">
  <div class="nav-inner">
    <a href="/flowershop/index.php" class="nav-brand">
      <span class="brand-icon">🌸</span>
      <span>Flora Bloom</span>
    </a>

    <div class="nav-links">
      <a href="/flowershop/index.php"        class="nav-link <?= $currentPage==='index'   ?'active':'' ?>">الرئيسية</a>
      <a href="/flowershop/pages/shop.php"   class="nav-link <?= $currentPage==='shop'    ?'active':'' ?>">المتجر</a>
      <a href="/flowershop/pages/contact.php"class="nav-link <?= $currentPage==='contact' ?'active':'' ?>">تواصل معنا</a>
    </div>

    <div class="nav-actions">
      <a href="/flowershop/pages/cart.php" class="nav-cart" title="السلة">
        🛒
        <?php if($cartCount > 0): ?>
          <span class="cart-badge"><?= $cartCount ?></span>
        <?php endif; ?>
      </a>

      <?php if(isLoggedIn()): ?>
        <div class="user-info">
          <div class="user-avatar-sm"><?= strtoupper(mb_substr($_SESSION['username'],0,1)) ?></div>
          <span class="desktop-only"><?= e($_SESSION['username']) ?></span>
        </div>
        <a href="/flowershop/pages/logout.php" class="btn btn-outline" style="padding:9px 18px;font-size:.88rem;">خروج</a>
      <?php else: ?>
        <a href="/flowershop/pages/login.php" class="btn btn-gold" style="padding:10px 22px;font-size:.9rem;">دخول 🌸</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<script>
// Floating petals animation (pure JS, no library)
(function(){
  const emojis = ['🌸','🌺','🌼','✨','🌷','💮'];
  const container = document.getElementById('petals-container');
  if(!container) return;
  container.style.cssText='position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden;';
  function createPetal(){
    const el = document.createElement('span');
    el.textContent = emojis[Math.floor(Math.random()*emojis.length)];
    const size = 14 + Math.random()*14;
    const left = Math.random()*100;
    const dur  = 8 + Math.random()*8;
    const delay= Math.random()*10;
    el.style.cssText=`position:absolute;font-size:${size}px;left:${left}%;top:-30px;opacity:0.18;animation:petalFall ${dur}s ${delay}s linear infinite;pointer-events:none;`;
    container.appendChild(el);
  }
  for(let i=0;i<12;i++) createPetal();
})();
</script>
