<?php
$pageTitle = 'تواصل معنا — Flora Bloom';
require_once __DIR__ . '/../includes/header.php';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'طلب غير صالح';
    } else {
        $name    = mb_substr(sanitize($_POST['name']    ?? ''), 0, 100);
        $email   = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
        $message = mb_substr(sanitize($_POST['message'] ?? ''), 0, 1000);

        if (mb_strlen($name) < 2) {
            $error = 'الاسم مطلوب';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'بريد إلكتروني غير صالح';
        } elseif (mb_strlen($message) < 10) {
            $error = 'الرسالة يجب أن تكون 10 أحرف على الأقل';
        } else {
            $db = getDB();
            // Parameterized INSERT — يمنع SQL injection
            $db->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)")
               ->execute([$name, $email, $message]);
            $success = 'شكراً لك! وصلتنا رسالتك وسنرد عليك قريباً 🌸';
        }
    }
}
$csrf = generateCSRF();
?>

<main style="position:relative;z-index:1;padding:60px 0 80px;">
<div class="container" style="max-width:960px;">
  <h1 class="section-title fade-up">💌 تواصل معنا</h1>
  <p class="section-sub fade-up">نحن هنا لمساعدتك في كل مناسبة</p>
  <div class="gold-line"></div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start;">

    <!-- Contact form -->
    <div style="background:white;border-radius:var(--radius-lg);padding:36px;box-shadow:var(--shadow-md);border:1px solid rgba(201,168,76,.12);" class="fade-up">
      <h2 style="font-family:'Amiri',serif;font-size:1.5rem;color:var(--charcoal);margin-bottom:24px;">أرسلي رسالة 🌸</h2>

      <?php if($success): ?><div class="alert alert-success">✅ <?= e($success) ?></div><?php endif; ?>
      <?php if($error):   ?><div class="alert alert-error">  ❌ <?= e($error)   ?></div><?php endif; ?>

      <form method="POST" style="display:flex;flex-direction:column;gap:18px;" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"/>

        <div class="field">
          <label>اسمك الكريم</label>
          <div class="input-wrap">
            <span class="icon">👤</span>
            <input type="text" name="name" placeholder="اسمك هنا..." maxlength="100" required
                   value="<?= isset($_POST['name']) ? e(sanitize($_POST['name'])) : '' ?>"/>
          </div>
        </div>

        <div class="field">
          <label>البريد الإلكتروني</label>
          <div class="input-wrap">
            <span class="icon">📧</span>
            <input type="email" name="email" placeholder="example@email.com" required
                   value="<?= isset($_POST['email']) ? e(sanitize($_POST['email'])) : '' ?>"/>
          </div>
        </div>

        <div class="field">
          <label>رسالتك</label>
          <div class="input-wrap">
            <span class="icon" style="top:14px;align-self:flex-start;">💬</span>
            <textarea name="message" placeholder="اكتبي رسالتك هنا..." maxlength="1000" rows="5" required><?= isset($_POST['message']) ? e(sanitize($_POST['message'])) : '' ?></textarea>
          </div>
        </div>

        <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center;padding:14px;font-size:1rem;">
          إرسال الرسالة 💌
        </button>
      </form>
    </div>

    <!-- Info + mascot -->
    <div class="fade-up" style="display:flex;flex-direction:column;gap:20px;">
      <div style="text-align:center;" class="float">
        <svg viewBox="0 0 200 180" xmlns="http://www.w3.org/2000/svg" width="200" height="180">
          <!-- Envelope -->
          <rect x="20" y="55" width="160" height="110" rx="12" fill="white" stroke="#E2C97E" stroke-width="2.5"/>
          <path d="M20 67 L100 115 L180 67" stroke="#E2C97E" stroke-width="2.5" fill="none"/>
          <line x1="20" y1="165" x2="72" y2="120" stroke="#E2C97E" stroke-width="2"/>
          <line x1="180" y1="165" x2="128" y2="120" stroke="#E2C97E" stroke-width="2"/>
          <!-- Flower on envelope -->
          <circle cx="100" cy="85" r="14" fill="#F5C6CE"/>
          <circle cx="100" cy="85" r="9"  fill="#E8889A"/>
          <circle cx="100" cy="85" r="5"  fill="#F0C040"/>
          <!-- Eyes -->
          <circle cx="96" cy="83" r="2.2" fill="#2A2118"/>
          <circle cx="104" cy="83" r="2.2" fill="#2A2118"/>
          <path d="M93 89 Q100 94 107 89" stroke="#2A2118" stroke-width="1.8" fill="none" stroke-linecap="round"/>
          <!-- Stars -->
          <text x="25"  y="45" font-size="16" opacity=".6">✨</text>
          <text x="158" y="42" font-size="14" opacity=".5">🌸</text>
          <text x="165" y="140" font-size="12" opacity=".4">💫</text>
        </svg>
      </div>

      <?php foreach([
        ['📞', 'الهاتف', '+964 770 000 0000'],
        ['📧', 'البريد الإلكتروني', 'hello@floralbloom.com'],
        ['📍', 'العنوان', 'بغداد، العراق'],
        ['🕐', 'أوقات العمل', 'السبت - الخميس: 9 صباحاً - 9 مساءً'],
      ] as $info): ?>
      <div style="background:white;border-radius:var(--radius-md);padding:18px 20px;box-shadow:var(--shadow-sm);display:flex;align-items:center;gap:14px;border:1px solid rgba(201,168,76,.1);">
        <span style="font-size:1.5rem;width:40px;text-align:center;"><?= $info[0] ?></span>
        <div>
          <div style="font-size:.78rem;font-weight:700;color:var(--gold);text-transform:uppercase;letter-spacing:1px;"><?= e($info[1]) ?></div>
          <div style="font-size:.92rem;color:var(--charcoal);font-weight:600;"><?= e($info[2]) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
