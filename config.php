<?php
// =============================================
// config.php — Database + Security Settings
// =============================================

// ── Database settings (غيري هذي حسب السيرفر) ──
define('DB_HOST', 'localhost');
define('DB_NAME', 'flora_bloom');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ── Session settings ──
define('SESSION_LIFETIME', 3600); // ساعة واحدة

// ── Security ──
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_MINUTES', 15);

// ─────────────────────────────────────────────
// PDO Connection — Prepared Statements فقط
// (هذا يمنع SQL Injection بشكل كامل)
// ─────────────────────────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false, // مهم — يمنع SQL Injection
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // لا تعرض رسالة الخطأ للمستخدم (تمنع كشف معلومات الداتابيس)
            die('خطأ في الاتصال بقاعدة البيانات.');
        }
    }
    return $pdo;
}

// ─────────────────────────────────────────────
// Security Helper Functions
// ─────────────────────────────────────────────

// منع XSS — نظّف كل مدخل قبل عرضه
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// تنظيف المدخلات النصية
function sanitize(string $input): string {
    return trim(strip_tags($input));
}

// توليد CSRF token
function generateCSRF(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// التحقق من CSRF token
function verifyCSRF(string $token): bool {
    return isset($_SESSION['csrf_token']) &&
           hash_equals($_SESSION['csrf_token'], $token);
}

// هل المستخدم مسجل دخول؟
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

// هل المستخدم admin؟
function isAdmin(): bool {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// ─────────────────────────────────────────────
// Session & Security Headers
// ─────────────────────────────────────────────
session_set_cookie_params([
    'lifetime' => SESSION_LIFETIME,
    'path'     => '/',
    'secure'   => false, // غيري إلى true على HTTPS
    'httponly' => true,  // يمنع JavaScript من قراءة الكوكي (XSS protection)
    'samesite' => 'Strict',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
