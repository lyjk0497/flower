<?php
$pageTitle = 'Flora Bloom — متجر الأزهار الفاخرة';
require_once __DIR__ . '/includes/header.php';

$db = getDB();
$featured = $db->query("SELECT * FROM products WHERE is_featured = 1 ORDER BY id DESC LIMIT 8")->fetchAll();
$categories = $db->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>

<main style="position:relative;z-index:1;">

<!-- ══ HERO ══ -->
<section class="hero-section" style="
  background: linear-gradient(135deg, #FDFAF5 0%, #FAF3E8 60%, #F5E6E8 100%);
  padding: 80px 0 60px;
  overflow: hidden;
  position: relative;
">
  <!-- Gold decorative circles -->
  <div style="position:absolute;top:-80px;left:-80px;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,.12),transparent 70%);"></div>
  <div style="position:absolute;bottom:-60px;right:-60px;width:250px;height:250px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,.1),transparent 70%);"></div>

  <div class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:center;">
    <div class="fade-up">
      <div style="display:inline-flex;align-items:center;gap:8px;background:var(--cream);border:1px solid rgba(201,168,76,.3);padding:8px 18px;border-radius:50px;font-size:.85rem;font-weight:700;color:var(--gold-dark);margin-bottom:20px;">
        🌸 مجموعة ربيع 2025
      </div>
      <h1 style="font-family:'Amiri',serif;font-size:clamp(2.2rem,4vw,3.4rem);font-weight:700;line-height:1.2;color:var(--charcoal);margin-bottom:18px;">
        أجمل الأزهار<br>
        <span style="color:var(--gold-dark);position:relative;">
          لأجمل اللحظات
          <svg viewBox="0 0 200 12" style="position:absolute;bottom:-6px;right:0;width:100%;opacity:.5"><path d="M0 6 Q50 0 100 6 Q150 12 200 6" stroke="#C9A84C" stroke-width="2.5" fill="none"/></svg>
        </span>
      </h1>
      <p style="font-size:1.05rem;color:var(--gray-mid);margin-bottom:36px;line-height:1.8;">
        زهور طازجة يومياً — تنسيقات فاخرة لكل مناسبة<br>شحن سريع لباب بيتك 🚚
      </p>
      <div style="display:flex;gap:14px;flex-wrap:wrap;">
        <a href="/flowershop/pages/shop.php" class="btn btn-gold">🌺 تسوق الآن</a>
        <a href="/flowershop/pages/contact.php" class="btn btn-outline">تواصل معنا</a>
      </div>
      <div style="display:flex;gap:28px;margin-top:40px;">
        <div><strong style="display:block;font-size:1.5rem;color:var(--gold-dark);">500+</strong><span style="font-size:.82rem;color:var(--gray-mid);">نوع زهور</span></div>
        <div style="width:1px;background:var(--blush-deep);"></div>
        <div><strong style="display:block;font-size:1.5rem;color:var(--gold-dark);">10k+</strong><span style="font-size:.82rem;color:var(--gray-mid);">عميل سعيد</span></div>
        <div style="width:1px;background:var(--blush-deep);"></div>
        <div><strong style="display:block;font-size:1.5rem;color:var(--gold-dark);">24h</strong><span style="font-size:.82rem;color:var(--gray-mid);">توصيل سريع</span></div>
      </div>
    </div>

    <!-- Hero mascot -->
    <div style="text-align:center;" class="float">
      <svg viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg" width="320" height="320">
        <!-- Big bouquet -->
        <!-- Stems -->
        <line x1="150" y1="200" x2="135" y2="260" stroke="#6BA882" stroke-width="5" stroke-linecap="round"/>
        <line x1="150" y1="200" x2="150" y2="265" stroke="#6BA882" stroke-width="5" stroke-linecap="round"/>
        <line x1="150" y1="200" x2="165" y2="260" stroke="#6BA882" stroke-width="5" stroke-linecap="round"/>
        <!-- Wrap -->
        <path d="M115 220 Q150 235 185 220 L175 270 Q150 278 125 270Z" fill="#F0C040" opacity=".8"/>
        <path d="M115 220 Q150 235 185 220 L180 255 Q150 265 120 255Z" fill="#E2C97E"/>
        <!-- Leaves -->
        <ellipse cx="118" cy="195" rx="20" ry="10" fill="#6BA882" transform="rotate(-35 118 195)"/>
        <ellipse cx="182" cy="190" rx="20" ry="10" fill="#6BA882" transform="rotate(35 182 190)"/>
        <!-- Rose 1 (center) -->
        <circle cx="150" cy="140" r="28" fill="#E8889A"/>
        <circle cx="150" cy="140" r="20" fill="#D4687C"/>
        <circle cx="150" cy="140" r="12" fill="#C4506A"/>
        <circle cx="150" cy="140" r="6"  fill="#A83050"/>
        <!-- Rose 2 (right) -->
        <circle cx="190" cy="155" r="22" fill="#F5C6CE"/>
        <circle cx="190" cy="155" r="15" fill="#EDAAB8"/>
        <circle cx="190" cy="155" r="8"  fill="#E090A0"/>
        <!-- Rose 3 (left) -->
        <circle cx="110" cy="155" r="22" fill="#F9E4B0"/>
        <circle cx="110" cy="155" r="15" fill="#F0C040"/>
        <circle cx="110" cy="155" r="8"  fill="#E0A820"/>
        <!-- Flower 4 (top right) -->
        <circle cx="175" cy="120" r="16" fill="#C4A0D4"/>
        <circle cx="175" cy="120" r="10" fill="#A880C0"/>
        <!-- Flower 5 (top left) -->
        <circle cx="125" cy="118" r="16" fill="#98D4A8"/>
        <circle cx="125" cy="118" r="10" fill="#70B880"/>
        <!-- Mascot face on center rose -->
        <circle cx="146" cy="136" r="4" fill="#2A2118"/>
        <circle cx="154" cy="136" r="4" fill="#2A2118"/>
        <circle cx="147" cy="135" r="1.5" fill="white"/>
        <circle cx="155" cy="135" r="1.5" fill="white"/>
        <path d="M143 145 Q150 152 157 145" stroke="#2A2118" stroke-width="2" fill="none" stroke-linecap="round"/>
        <!-- Blush -->
        <circle cx="141" cy="143" r="5" fill="#FFB6C1" opacity=".5"/>
        <circle cx="159" cy="143" r="5" fill="#FFB6C1" opacity=".5"/>
        <!-- Sparkles -->
        <text x="60"  y="130" font-size="20" opacity=".7">✨</text>
        <text x="225" y="120" font-size="18" opacity=".6">🌟</text>
        <text x="230" y="180" font-size="14" opacity=".5">💫</text>
        <text x="50"  y="175" font-size="16" opacity=".5">⭐</text>
      </svg>
    </div>
  </div>
</section>

<!-- ══ FEATURES ══ -->
<section style="background:var(--white);padding:40px 0;border-top:1px solid rgba(201,168,76,.1);border-bottom:1px solid rgba(201,168,76,.1);">
  <div class="container" style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;text-align:center;">
    <?php foreach([
      ['🌸','زهور طازجة يومياً','نستلم شحنات يومية من أجود المزارع'],
      ['🚚','توصيل سريع','خلال 24 ساعة لباب بيتك'],
      ['💝','تغليف فاخر','هدايا معبأة باحترافية'],
      ['⭐','ضمان الجودة','استبدال مجاني إذا لم تعجبك'],
    ] as $f): ?>
    <div class="fade-up" style="padding:20px 16px;">
      <div style="font-size:2rem;margin-bottom:10px;"><?= $f[0] ?></div>
      <h4 style="font-weight:700;color:var(--charcoal);margin-bottom:5px;font-size:.95rem;"><?= e($f[1]) ?></h4>
      <p style="font-size:.82rem;color:var(--gray-mid);"><?= e($f[2]) ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ══ FEATURED PRODUCTS ══ -->
<section class="section">
  <div class="container">
    <h2 class="section-title">🌺 المنتجات المميزة</h2>
    <div class="gold-line"></div>
    <div class="grid-4">
      <?php foreach($featured as $i => $p): ?>
      <div class="product-card fade-up" style="animation-delay:<?= $i * 0.07 ?>s;">
        <div class="card-badges">
          <span class="badge badge-featured">⭐ مميز</span>
          <?php if($p['original_price']): ?>
            <span class="badge badge-sale">-<?= round((1-$p['price']/$p['original_price'])*100) ?>%</span>
          <?php endif; ?>
        </div>
        <div class="card-img-wrap">
          <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['name']) ?>" class="card-img"
               onerror="this.src='https://images.unsplash.com/photo-1487530811176-3780de880c2d?w=400'"/>
          <div class="card-overlay">
            <a href="/flowershop/pages/shop.php?add=<?= (int)$p['id'] ?>" class="quick-add">🛒 أضف للسلة</a>
          </div>
        </div>
        <div class="card-info">
          <div class="card-cat"><?= e($p['category']) ?></div>
          <h3 class="card-name"><?= e($p['name']) ?></h3>
          <div class="card-price">
            <span class="price-now"><?= number_format($p['price'],2) ?> $</span>
            <?php if($p['original_price']): ?>
              <span class="price-was"><?= number_format($p['original_price'],2) ?> $</span>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;">
      <a href="/flowershop/pages/shop.php" class="btn btn-gold">عرض كل المنتجات 🌸</a>
    </div>
  </div>
</section>

<!-- ══ PROMO BANNER ══ -->
<section style="background:linear-gradient(135deg,#2A2118 0%,#4A3828 100%);padding:60px 28px;text-align:center;">
  <div class="container">
    <h2 style="font-family:'Amiri',serif;font-size:2rem;color:var(--gold-light);margin-bottom:12px;">🎁 اطلب الآن واحصل على توصيل مجاني</h2>
    <p style="color:rgba(255,255,255,.7);margin-bottom:28px;">لكل الطلبات فوق 50$</p>
    <a href="/flowershop/pages/shop.php" class="btn btn-gold" style="font-size:1.05rem;padding:15px 36px;">تسوق الآن 🌺</a>
  </div>
</section>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
