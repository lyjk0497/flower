<?php
$pageTitle = 'المتجر — Flora Bloom';
require_once __DIR__ . '/../includes/header.php';

$db = getDB();

// ── Add to cart ─────────────────────────────────────
if (isset($_GET['add']) && isLoggedIn()) {
    $pid = (int)$_GET['add'];
    if ($pid > 0) {
        // Check product exists
        $stmt = $db->prepare("SELECT id FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        if ($stmt->fetch()) {
            // Check if already in cart
            $stmt = $db->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$_SESSION['user_id'], $pid]);
            $existing = $stmt->fetch();
            if ($existing) {
                $newQty = min($existing['quantity'] + 1, 10);
                $db->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
            } else {
                $db->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)")->execute([$_SESSION['user_id'], $pid]);
            }
            $addSuccess = true;
        }
    }
} elseif (isset($_GET['add']) && !isLoggedIn()) {
    header('Location: /flowershop/pages/login.php');
    exit;
}

// ── Filters (parameterized — safe from SQL injection) ──
$category = sanitize($_GET['cat'] ?? '');
$search   = mb_substr(sanitize($_GET['q'] ?? ''), 0, 50);

$sql    = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category) {
    $sql .= " AND category = ?";
    $params[] = $category;
}
if ($search) {
    $sql .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ?)";
    $term = "%{$search}%";
    $params[] = $term; $params[] = $term; $params[] = $term;
}
$sql .= " ORDER BY is_featured DESC, id DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $db->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>

<main style="position:relative;z-index:1;">

<!-- Shop Header -->
<div style="background:linear-gradient(135deg,#2A2118,#4A3828);padding:50px 28px;">
  <div class="container" style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;">
    <h1 style="font-family:'Amiri',serif;font-size:2rem;color:var(--gold-light);white-space:nowrap;">🌺 المتجر</h1>
    <form method="GET" style="flex:1;display:flex;gap:10px;min-width:240px;">
      <?php if($category): ?><input type="hidden" name="cat" value="<?= e($category) ?>"/><?php endif; ?>
      <div style="flex:1;position:relative;display:flex;align-items:center;">
        <span style="position:absolute;right:14px;font-size:1rem;pointer-events:none;">🔍</span>
        <input type="search" name="q" value="<?= e($search) ?>" placeholder="ابحثي عن زهور..."
          maxlength="50"
          style="width:100%;padding:12px 44px 12px 16px;border-radius:50px;border:none;background:rgba(255,255,255,.12);color:white;font-family:'Cairo',sans-serif;font-size:.95rem;outline:none;"
          onfocus="this.style.background='rgba(255,255,255,.2)'"
          onblur="this.style.background='rgba(255,255,255,.12)'"/>
        <?php if($search): ?><a href="?<?= $category?'cat='.e($category):'' ?>" style="position:absolute;left:12px;color:rgba(255,255,255,.6);font-size:1.1rem;">✕</a><?php endif; ?>
      </div>
      <button type="submit" class="btn btn-gold" style="padding:12px 20px;">بحث</button>
    </form>
  </div>
</div>

<?php if(!empty($addSuccess)): ?>
<div class="container" style="padding-top:16px;">
  <div class="alert alert-success">✅ تمت إضافة المنتج للسلة! <a href="/flowershop/pages/cart.php" style="color:var(--gold-dark);font-weight:700;">عرض السلة →</a></div>
</div>
<?php endif; ?>

<div class="container" style="padding:32px 28px 60px;display:grid;grid-template-columns:220px 1fr;gap:28px;">

  <!-- Sidebar -->
  <aside>
    <div style="background:white;border-radius:var(--radius-lg);padding:20px;box-shadow:var(--shadow-sm);position:sticky;top:80px;">
      <h3 style="font-size:1rem;font-weight:800;color:var(--charcoal);margin-bottom:14px;">🌸 الفئات</h3>
      <a href="/flowershop/pages/shop.php"
         style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:var(--radius-sm);font-size:.9rem;font-weight:600;color:<?= !$category?'white':'var(--gray-mid)' ?>;background:<?= !$category?'linear-gradient(135deg,var(--gold-light),var(--gold))':'none' ?>;margin-bottom:4px;transition:all .2s;">
        الكل
      </a>
      <?php foreach($categories as $cat): ?>
      <a href="/flowershop/pages/shop.php?cat=<?= urlencode($cat) ?><?= $search?'&q='.urlencode($search):'' ?>"
         style="display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:var(--radius-sm);font-size:.9rem;font-weight:600;color:<?= $category===$cat?'white':'var(--gray-mid)' ?>;background:<?= $category===$cat?'linear-gradient(135deg,var(--gold-light),var(--gold))':'none' ?>;margin-bottom:4px;transition:all .2s;text-decoration:none;">
        🌺 <?= e($cat) ?>
      </a>
      <?php endforeach; ?>
    </div>
  </aside>

  <!-- Products -->
  <main>
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;font-size:.9rem;color:var(--gray-mid);">
      <span><?= count($products) ?> منتج</span>
      <?php if($search): ?><span style="background:var(--cream);padding:4px 12px;border-radius:50px;font-weight:600;color:var(--gold-dark);">نتائج: "<?= e($search) ?>"</span><?php endif; ?>
    </div>

    <?php if(empty($products)): ?>
    <div class="empty-state">
      <span class="icon">🌷</span>
      <p>لا توجد نتائج لهذا البحث</p>
      <a href="/flowershop/pages/shop.php" class="btn btn-gold" style="margin-top:16px;">عرض كل المنتجات</a>
    </div>
    <?php else: ?>
    <div class="grid-4" style="grid-template-columns:repeat(auto-fill,minmax(210px,1fr));">
      <?php foreach($products as $i => $p): ?>
      <div class="product-card fade-up" style="animation-delay:<?= $i * 0.06 ?>s;">
        <div class="card-badges">
          <?php if($p['is_featured']): ?><span class="badge badge-featured">⭐ مميز</span><?php endif; ?>
          <?php if($p['original_price']): ?><span class="badge badge-sale">-<?= round((1-$p['price']/$p['original_price'])*100) ?>%</span><?php endif; ?>
        </div>
        <div class="card-img-wrap">
          <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" class="card-img"
               onerror="this.src='https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=400'"/>
          <div class="card-overlay">
            <a href="?<?= $category?'cat='.urlencode($category).'&':'' ?><?= $search?'q='.urlencode($search).'&':'' ?>add=<?= (int)$p['id'] ?>" class="quick-add">🛒 أضف للسلة</a>
          </div>
        </div>
        <div class="card-info">
          <div class="card-cat"><?= e($p['category']) ?></div>
          <h3 class="card-name"><?= e($p['name']) ?></h3>
          <p style="font-size:.8rem;color:var(--gray-mid);margin-bottom:8px;line-height:1.5;"><?= e(mb_substr($p['description'],0,60)) ?>...</p>
          <div class="card-price">
            <span class="price-now"><?= number_format($p['price'],2) ?> $</span>
            <?php if($p['original_price']): ?><span class="price-was"><?= number_format($p['original_price'],2) ?> $</span><?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </main>
</div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
