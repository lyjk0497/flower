# 🌸 Flora Bloom — متجر الأزهار الفاخرة
### PHP + HTML + CSS + MySQL

---

## 🚀 طريقة التشغيل

### المتطلبات
- **XAMPP** (مجاني) — يحتوي PHP + MySQL + Apache

### الخطوات

**1. حمل XAMPP من:** https://www.apachefriends.org

**2. افتح XAMPP Control Panel وشغّل:**
- ✅ Apache
- ✅ MySQL

**3. ضع مجلد المشروع:**
```
C:\xampp\htdocs\flowershop\
```

**4. أنشئ قاعدة البيانات:**
- افتح: http://localhost/phpmyadmin
- اضغط "New" وأنشئ قاعدة بيانات اسمها: `flora_bloom`
- اضغط "Import" وارفع ملف `database.sql`

**5. افتح الموقع:**
```
http://localhost/flowershop/
```

---

## 🔐 بيانات الدخول

| البريد | كلمة المرور |
|--------|-------------|
| admin@floralbloom.com | Admin@12345 |

> ملاحظة: لازم تنشئ المستخدم Admin عبر صفحة التسجيل، أو تضيف كلمة المرور يدوياً عبر phpMyAdmin

---

## 🛡️ الأمان المطبق

| الهجوم | الحماية |
|--------|---------|
| SQL Injection | PDO Prepared Statements — صفر تسلسل نصي |
| XSS | htmlspecialchars() على كل مخرج + strip_tags() على المدخلات |
| CSRF | Token مشفر في كل form |
| Brute Force | قفل الحساب بعد 5 محاولات |
| Timing Attack | password_verify() دائماً حتى بدون مستخدم |
| Session Fixation | session_regenerate_id() بعد Login |
| Clickjacking | X-Frame-Options: DENY |
| Cookie Hijacking | httpOnly + SameSite=Strict |

---

## 📁 هيكل الملفات

```
flowershop/
├── index.php              — الصفحة الرئيسية
├── database.sql           — قاعدة البيانات
├── css/
│   └── style.css          — التصميم الكامل
├── includes/
│   ├── config.php         — الإعدادات + الأمان
│   ├── header.php         — الهيدر
│   └── footer.php         — الفوتر
└── pages/
    ├── login.php          — تسجيل الدخول/التسجيل
    ├── shop.php           — المتجر
    ├── cart.php           — السلة
    ├── contact.php        — تواصل معنا
    └── logout.php         — تسجيل الخروج
```
