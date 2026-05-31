<?php
$pageTitle = 'تسجيل الدخول — Flora Bloom';
require_once __DIR__ . '/../includes/config.php';

// Already logged in
if (isLoggedIn()) {
    header('Location: /flowershop/index.php');
    exit;
}

$error   = '';
$success = '';
$mode    = isset($_GET['mode']) && $_GET['mode']==='register' ? 'register' : 'login';

// ── Handle POST ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF check
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'طلب غير صالح، أعد المحاولة.';
    } else {

        $db = getDB();
        $mode = sanitize($_POST['mode'] ?? 'login');

        // ── REGISTER ──
        if ($mode === 'register') {
            $username = sanitize($_POST['username'] ?? '');
            $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';

            if (mb_strlen($username) < 3 || mb_strlen($username) > 30) {
                $error = 'اسم المستخدم بين 3 و 30 حرف';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'بريد إلكتروني غير صالح';
            } elseif (strlen($password) < 8 || !preg_match('/(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
                $error = 'كلمة المرور 8 أحرف على الأقل وتحتوي حرف كبير وصغير ورقم';
            } elseif ($password !== $confirm) {
                $error = 'كلمتا المرور غير متطابقتين';
            } else {
                // Check existing (parameterized — safe from SQL injection)
                $stmt = $db->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
                $stmt->execute([$email, $username]);
                if ($stmt->fetch()) {
                    $error = 'البريد أو اسم المستخدم مستخدم مسبقاً';
                } else {
                    $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
                    $stmt = $db->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
                    $stmt->execute([$username, $email, $hash]);
                    $success = 'تم إنشاء حسابك بنجاح! سجل الدخول الآن 🎉';
                    $mode = 'login';
                }
            }

        // ── LOGIN ──
        } else {
            $email    = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($password)) {
                $error = 'بيانات غير صالحة';
            } else {
                // Parameterized query — يمنع SQL Injection
                $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                // Check lockout
                if ($user && $user['locked_until'] && new DateTime() < new DateTime($user['locked_until'])) {
                    $remaining = ceil((strtotime($user['locked_until']) - time()) / 60);
                    $error = "الحساب مقفل. انتظر {$remaining} دقيقة.";
                } else {
                    // Constant-time comparison (يمنع Timing Attack)
                    $dummy = '$2y$12$invalidhashfortimingprotection00000';
                    $valid = $user
                        ? password_verify($password, $user['password_hash'])
                        : password_verify($password, $dummy);

                    if (!$user || !$valid) {
                        // رسالة عامة — لا تكشف إذا كان الخطأ في البريد أو كلمة المرور
                        $error = 'بيانات الدخول غير صحيحة';
                        if ($user) {
                            $attempts = $user['failed_attempts'] + 1;
                            if ($attempts >= MAX_LOGIN_ATTEMPTS) {
                                $lockUntil = date('Y-m-d H:i:s', strtotime('+' . LOCKOUT_MINUTES . ' minutes'));
                                $db->prepare("UPDATE users SET failed_attempts=?, locked_until=? WHERE id=?")
                                   ->execute([$attempts, $lockUntil, $user['id']]);
                                $error = 'تم قفل الحساب لـ ' . LOCKOUT_MINUTES . ' دقيقة بسبب محاولات متكررة';
                            } else {
                                $db->prepare("UPDATE users SET failed_attempts=? WHERE id=?")
                                   ->execute([$attempts, $user['id']]);
                            }
                        }
                    } else {
                        // ✅ Login success
                        $db->prepare("UPDATE users SET failed_attempts=0, locked_until=NULL WHERE id=?")->execute([$user['id']]);
                        session_regenerate_id(true); // يمنع Session Fixation
                        $_SESSION['user_id']  = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['role']     = $user['role'];
                        header('Location: /flowershop/index.php');
                        exit;
                    }
                }
            }
        }
    }
}

$csrf = generateCSRF();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&family=Amiri:wght@400;700&display=swap"/>
  <link rel="stylesheet" href="/flowershop/css/style.css"/>
  <style>
    body { background: linear-gradient(135deg, #FDFAF5 0%, #FAF3E8 50%, #F5E6E8 100%); min-height: 100vh; display: flex; flex-direction: column; }
    #petals-container { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
    .login-page { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 20px; position: relative; z-index: 1; }
    .login-box {
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(20px);
      border-radius: 32px;
      padding: 44px 40px;
      width: 100%; max-width: 460px;
      box-shadow: 0 24px 80px rgba(201,168,76,0.14), 0 4px 16px rgba(42,33,24,0.06);
      border: 1px solid rgba(201,168,76,0.2);
      animation: fadeInUp 0.6s ease both;
    }
    .login-brand { text-align: center; margin-bottom: 6px; }
    .login-brand .icon { font-size: 3rem; display: block; animation: float 3s ease-in-out infinite; }
    .login-brand h1 { font-family: 'Amiri', serif; font-size: 2rem; color: var(--gold-dark); }
    .login-brand p  { color: var(--gray-mid); font-size: 0.9rem; margin-top: 4px; }
    .flower-mascot { text-align: center; margin: 12px 0; }
    .tabs { display: flex; gap: 4px; background: var(--cream); border-radius: 50px; padding: 4px; margin: 20px 0; }
    .tab {
      flex: 1; padding: 11px; border: none; background: transparent;
      border-radius: 50px; font-size: 0.92rem; font-weight: 700;
      color: var(--gray-mid); font-family: 'Cairo', sans-serif;
      transition: all 0.3s; cursor: pointer;
    }
    .tab.active { background: linear-gradient(135deg, var(--gold-light), var(--gold)); color: white; box-shadow: 0 4px 14px rgba(201,168,76,0.4); }
    .login-form { display: flex; flex-direction: column; gap: 16px; }
    .submit-btn { width: 100%; padding: 14px; font-size: 1rem; border-radius: var(--radius-md); margin-top: 4px; }
    .toggle-pass { position: absolute; left: 12px; background: none; border: none; font-size: 1.1rem; cursor: pointer; opacity: 0.6; transition: opacity 0.2s; }
    .toggle-pass:hover { opacity: 1; }
    .demo-hint { text-align: center; margin-top: 16px; font-size: 0.82rem; color: var(--gray-mid); background: var(--cream); padding: 10px 14px; border-radius: var(--radius-sm); border: 1.5px dashed rgba(201,168,76,0.4); }
  </style>
</head>
<body>
<div id="petals-container"></div>

<div class="login-page">
  <div class="login-box">
    <div class="login-brand">
      <span class="icon">🌸</span>
      <h1>Flora Bloom</h1>
      <p>متجر الأزهار الفاخرة</p>
    </div>

    <!-- Flower mascot SVG -->
    <div class="flower-mascot float">
      <svg viewBox="0 0 150 130" xmlns="http://www.w3.org/2000/svg" width="130" height="110">
        <!-- Petals -->
        <ellipse cx="75" cy="42" rx="12" ry="22" fill="#F5C6CE" opacity=".9"/>
        <ellipse cx="75" cy="42" rx="12" ry="22" fill="#F5C6CE" opacity=".9" transform="rotate(45 75 65)"/>
        <ellipse cx="75" cy="42" rx="12" ry="22" fill="#F5C6CE" opacity=".9" transform="rotate(90 75 65)"/>
        <ellipse cx="75" cy="42" rx="12" ry="22" fill="#F5C6CE" opacity=".9" transform="rotate(135 75 65)"/>
        <ellipse cx="75" cy="42" rx="12" ry="22" fill="#FADADD" opacity=".8" transform="rotate(22.5 75 65)"/>
        <ellipse cx="75" cy="42" rx="12" ry="22" fill="#FADADD" opacity=".8" transform="rotate(67.5 75 65)"/>
        <ellipse cx="75" cy="42" rx="12" ry="22" fill="#FADADD" opacity=".8" transform="rotate(112.5 75 65)"/>
        <ellipse cx="75" cy="42" rx="12" ry="22" fill="#FADADD" opacity=".8" transform="rotate(157.5 75 65)"/>
        <!-- Center -->
        <circle cx="75" cy="65" r="18" fill="#F0C040"/>
        <circle cx="75" cy="65" r="14" fill="#E8B030"/>
        <!-- Face -->
        <circle cx="70" cy="63" r="2.8" fill="#2A2118"/>
        <circle cx="80" cy="63" r="2.8" fill="#2A2118"/>
        <circle cx="71" cy="62" r="1"   fill="white"/>
        <circle cx="81" cy="62" r="1"   fill="white"/>
        <?php if(empty($error)): ?>
        <path d="M67 70 Q75 77 83 70" stroke="#2A2118" stroke-width="2.2" fill="none" stroke-linecap="round"/>
        <?php else: ?>
        <path d="M67 74 Q75 68 83 74" stroke="#2A2118" stroke-width="2.2" fill="none" stroke-linecap="round"/>
        <?php endif; ?>
        <!-- Stem -->
        <line x1="75" y1="83" x2="75" y2="118" stroke="#6BA882" stroke-width="4" stroke-linecap="round"/>
        <ellipse cx="60" cy="108" rx="12" ry="7" fill="#6BA882" transform="rotate(-30 60 108)"/>
        <ellipse cx="90" cy="100" rx="12" ry="7" fill="#6BA882" transform="rotate(30 90 100)"/>
        <!-- Sparkles -->
        <text x="18" y="50" font-size="13" opacity=".6">✨</text>
        <text x="118" y="45" font-size="11" opacity=".5">⭐</text>
        <text x="120" y="90" font-size="10" opacity=".4">💫</text>
      </svg>
    </div>

    <!-- Alerts -->
    <?php if($error):   ?><div class="alert alert-error">  ❌ <?= e($error)   ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success">✅ <?= e($success) ?></div><?php endif; ?>

    <!-- Tabs -->
    <div class="tabs">
      <button class="tab <?= $mode==='login'    ?'active':'' ?>" onclick="switchMode('login')">تسجيل الدخول</button>
      <button class="tab <?= $mode==='register' ?'active':'' ?>" onclick="switchMode('register')">حساب جديد</button>
    </div>

    <!-- Form -->
    <form method="POST" class="login-form" id="authForm" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>"/>
      <input type="hidden" name="mode" id="modeInput" value="<?= e($mode) ?>"/>

      <!-- Register only: username -->
      <div class="field" id="usernameField" style="<?= $mode==='login'?'display:none':'' ?>">
        <label>اسم المستخدم</label>
        <div class="input-wrap">
          <span class="icon">👤</span>
          <input type="text" name="username" placeholder="اسمك هنا..." maxlength="30" autocomplete="username"/>
        </div>
      </div>

      <div class="field">
        <label>البريد الإلكتروني</label>
        <div class="input-wrap">
          <span class="icon">📧</span>
          <input type="email" name="email" placeholder="example@email.com" autocomplete="email" required/>
        </div>
      </div>

      <div class="field">
        <label>كلمة المرور</label>
        <div class="input-wrap">
          <span class="icon">🔒</span>
          <input type="password" name="password" id="passInput" placeholder="••••••••" autocomplete="current-password" required/>
          <button type="button" class="toggle-pass" onclick="togglePass()">👁️</button>
        </div>
      </div>

      <!-- Register only: confirm -->
      <div class="field" id="confirmField" style="<?= $mode==='login'?'display:none':'' ?>">
        <label>تأكيد كلمة المرور</label>
        <div class="input-wrap">
          <span class="icon">🔑</span>
          <input type="password" name="confirm_password" placeholder="••••••••" autocomplete="new-password"/>
        </div>
      </div>

      <button type="submit" class="btn btn-gold submit-btn" id="submitBtn">
        <?= $mode==='login' ? '🌸 دخول' : '✨ إنشاء حساب' ?>
      </button>
    </form>

    <?php if($mode==='login'): ?>
    <p class="demo-hint">🧪 تجربة: <strong>admin@floralbloom.com</strong> / <strong>Admin@12345</strong></p>
    <?php endif; ?>
  </div>
</div>

<script>
function switchMode(m){
  document.getElementById('modeInput').value = m;
  document.getElementById('usernameField').style.display = m==='register'?'':'none';
  document.getElementById('confirmField').style.display  = m==='register'?'':'none';
  document.getElementById('submitBtn').textContent = m==='login'?'🌸 دخول':'✨ إنشاء حساب';
  document.querySelectorAll('.tab').forEach((t,i)=>{
    t.classList.toggle('active', (i===0&&m==='login')||(i===1&&m==='register'));
  });
}
function togglePass(){
  const i = document.getElementById('passInput');
  i.type = i.type==='password'?'text':'password';
}
// Petals
(function(){
  const emojis=['🌸','🌺','🌼','✨','🌷'];
  const c=document.getElementById('petals-container');
  if(!c) return;
  c.style.cssText='position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden;';
  for(let i=0;i<14;i++){
    const el=document.createElement('span');
    el.textContent=emojis[i%emojis.length];
    const sz=12+Math.random()*14, l=Math.random()*100, dur=7+Math.random()*8, del=Math.random()*12;
    el.style.cssText=`position:absolute;font-size:${sz}px;left:${l}%;top:-30px;opacity:0.2;animation:petalFall ${dur}s ${del}s linear infinite;`;
    c.appendChild(el);
  }
})();
</script>
</body>
</html>
