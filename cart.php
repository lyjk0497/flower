<?php
$pageTitle = 'سلة التسوق — Flora Bloom';
require_once __DIR__ . '/../includes/header.php';

if (!isLoggedIn()) {
    header('Location: /flowershop/pages/login.php');
    exit;
}

$db  = getDB();
$msg = '';

// ── Remove item ──────────────────────────────────────
if (isset($_GET['remove'])) {
    $cid = (int)$_GET['remove'];
    // Always filter by user_id too — prevents removing other users' items
    $db->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?")->execute([$cid, $_SESSION['user_id']]);
    $msg = 'تمت الإزالة من السلة';
}

// ── Update quantity ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $msg = 'طلب غير صالح';
    } else {
        foreach ($_POST['qty'] ?? [] as $cid => $qty) {
            $cid = (int)$cid;
            $qty = max(1, min(10, (int)$qty));
            $db->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?")->execute([$qty, $cid, $_SESSION['user_id']]);
        }
        $msg = 'تم تحديث السلة ✅';
    }
}

// ── Get cart items (JOIN with products) ─────────────
$stmt = $db->prepare("
    SELECT c.id, c.quantity, p.name, p.price, p.image_url, p.category
    FROM cart c JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
    ORDER BY c.added_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$items = $stmt->fetchAll();
$total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
$csrf  = generateCSRF();
?>

<main style="position:relative;z-index:1;padding:40px 0 80px;">
<div class="container">
  <h1 style="font-family:'Amiri',serif;font-size:2rem;color:var(--charcoal);margin-bottom:28px;">🛒 سلة التسوق</h1>

  <?php if($msg): ?>
  <div class="alert alert-success">✅ <?= e($msg) ?></div>
  <?php endif; ?>

  <?php if(empty($items)): ?>
  <!-- Empty state with mascot -->
  <div style="text-align:center;padding:80px 20px;">
    <div class="float" style="margin-bottom:20px;">
      <svg viewBox="0 0 140 140" xmlns="http://www.w3.org/2000/svg" width="130" height="130">
        <circle cx="70" cy="70" r="60" fill="#FAF3E8"/>
        <text x="70" y="80" text-anchor="middle" font-size="42">🛒</text>
        <circle cx="52" cy="55" r="7" fill="#BDB5AD"/>
        <circle cx="88" cy="55" r="7" fill="#BDB5AD"/>
        <path d="M48 80 Q70 74 92 80" stroke="#BDB5AD" stroke-width="3" fill="none" stroke-linecap="round"/>
      </svg>
    </div>
    <h3 style="font-size:1.5rem;font-weight:800;color:var(--charcoal);margin-bottom:8px;">سلتك فارغة!</h3>
    <p style="color:var(--gray-mid);margin-bottom:24px;">أضيفي بعض الأزهار الجميلة لسلتك 🌸</p>
    <a href="/flowershop/pages/shop.php" class="btn btn-gold">تسوق الآن 🌺</a>
  </div>

  <?php else: ?>
  <div style="display:grid;grid-template-columns:1fr 320px;gap:24px;">

    <!-- Items -->
    <div>
      <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"/>
        <input type="hidden" name="update_cart" value="1"/>
        <?php foreach($items as $item): ?>
        <div class="fade-up" style="background:white;border-radius:var(--radius-lg);padding:18px;display:flex;align-items:center;gap:16px;box-shadow:var(--shadow-sm);margin-bottom:12px;border:1.5px solid transparent;transition:all .2s;">
          <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['name']) ?>"
               style="width:85px;height:85px;object-fit:cover;border-radius:var(--radius-md);background:var(--blush);"
               onerror="this.src='https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=200'"/>
          <div style="flex:1;">
            <div style="font-size:.75rem;font-weight:700;color:var(--gold);text-transform:uppercase;letter-spacing:1px;"><?= e($item['category']) ?></div>
            <h4 style="font-size:1rem;font-weight:700;color:var(--charcoal);margin:3px 0;"><?= e($item['name']) ?></h4>
            <div style="font-size:1.1rem;font-weight:800;color:var(--gold-dark);"><?= number_format($item['price'],2) ?> $</div>
          </div>
          <div style="display:flex;align-items:center;gap:6px;">
            <label style="font-size:.82rem;color:var(--gray-mid);">الكمية:</label>
            <input type="number" name="qty[<?= (int)$item['id'] ?>]"
                   value="<?= (int)$item['quantity'] ?>" min="1" max="10"
                   style="width:56px;padding:7px;border:1.5px solid #E8DFD0;border-radius:var(--radius-sm);text-align:center;font-family:'Cairo',sans-serif;font-size:.9rem;outline:none;"/>
          </div>
          <div style="font-size:1.15rem;font-weight:800;color:var(--gold-dark);min-width:70px;text-align:center;">
            <?= number_format($item['price'] * $item['quantity'], 2) ?> $
          </div>
          <a href="?remove=<?= (int)$item['id'] ?>"
             onclick="return confirm('هل تريدين إزالة هذا المنتج؟')"
             style="width:34px;height:34px;border-radius:50%;background:var(--blush);display:flex;align-items:center;justify-content:center;color:var(--rose);font-size:1rem;transition:all .2s;"
             onmouseover="this.style.background='#FFE5E5'" onmouseout="this.style.background='var(--blush)'">✕</a>
        </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-outline" style="margin-top:8px;">🔄 تحديث السلة</button>
      </form>
    </div>

    <!-- Summary -->
    <div style="background:white;border-radius:var(--radius-lg);padding:26px;box-shadow:var(--shadow-md);height:fit-content;position:sticky;top:80px;border:1px solid rgba(201,168,76,.15);">
      <div style="text-align:center;margin-bottom:16px;" class="float">
        <svg viewBox="0 0 100 90" xmlns="http://www.w3.org/2000/svg" width="80" height="72">
          <circle cx="50" cy="45" r="38" fill="#FAF3E8"/>
          <text x="50" y="58" text-anchor="middle" font-size="30">🎉</text>
          <circle cx="37" cy="38" r="5" fill="#2A2118"/>
          <circle cx="63" cy="38" r="5" fill="#2A2118"/>
          <path d="M34 55 Q50 65 66 55" stroke="#2A2118" stroke-width="2.5" fill="none" stroke-linecap="round"/>
        </svg>
      </div>
      <h3 style="font-size:1.15rem;font-weight:800;color:var(--charcoal);margin-bottom:18px;text-align:center;">ملخص الطلب</h3>
      <div style="display:flex;justify-content:space-between;font-size:.9rem;color:var(--gray-mid);margin-bottom:10px;">
        <span>المنتجات (<?= count($items) ?>)</span>
        <span><?= number_format($total,2) ?> $</span>
      </div>
      <div style="display:flex;justify-content:space-between;font-size:.9rem;color:var(--gray-mid);margin-bottom:16px;padding-bottom:16px;border-bottom:1.5px solid var(--cream);">
        <span>التوصيل</span>
        <span style="color:var(--success);font-weight:700;">مجاني 🚚</span>
      </div>
      <div style="display:flex;justify-content:space-between;font-size:1.1rem;font-weight:800;color:var(--charcoal);margin-bottom:20px;">
        <span>الإجمالي</span>
        <span style="color:var(--gold-dark);"><?= number_format($total,2) ?> $</span>
      </div>
      <button class="btn btn-gold" style="width:100%;justify-content:center;font-size:1rem;"
              onclick="alert('سيتم إضافة الدفع قريباً! 🌸')">
        إتمام الشراء 🎉
      </button>
      <a href="/flowershop/pages/shop.php" style="display:block;text-align:center;margin-top:14px;color:var(--gold-dark);font-size:.88rem;font-weight:600;">← متابعة التسوق</a>
    </div>
  </div>
  <?php endif; ?>
</div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
