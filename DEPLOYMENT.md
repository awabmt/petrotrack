# دليل النشر - Petrotrack

هذا الدليل يوضح كيفية رفع تطبيق Petrotrack إلى **جوجل بلاي** و**Laravel** على **Hostinger**.

---

## الجزء الأول: نشر Laravel على Hostinger

### 1. متطلبات Hostinger

- استضافة **Business** أو **Premium** (أو VPS إذا أردت تحكم أكبر)
- PHP 8.2 أو أحدث
- MySQL
- SSH (للوصول عبر Terminal)

### 2. إعداد قاعدة البيانات

1. في لوحة Hostinger: **Databases** → **MySQL Databases**
2. إنشاء قاعدة بيانات جديدة
3. إنشاء مستخدم وربطه بقاعدة البيانات
4. حفظ: `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

### 3. رفع الملفات

**طريقة A: عبر FTP (FileZilla)**

1. ربط الملفات من مجلد المشروع إلى `public_html` أو المجلد المخصص
2. **مهم**: رفع محتويات المشروع بحيث يكون `public` هو واجهة الموقع

**الهيكل المطلوب على Hostinger:**

```
public_html/
├── app/
├── bootstrap/
├── config/
├── database/
├── lang/
├── public/          ← هذا المجلد يجب أن يكون جذر الموقع
│   ├── index.php
│   ├── .htaccess
│   └── ...
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
├── artisan
└── composer.json
```

**إذا كان `public_html` هو الجذر مباشرة:**

- انسخ محتويات مجلد `public` إلى `public_html`
- عدّل `public_html/index.php`:
  ```php
  require __DIR__.'/../vendor/autoload.php';
  $app = require_once __DIR__.'/../bootstrap/app.php';
  ```
  (المسار يعتمد على مكان المجلدات)

**طريقة B: عبر SSH (مُفضَّل)**

```bash
# الاتصال
ssh u123456789@petrotrack.org

# إنشاء مجلد ورفع الملفات (مثلاً عبر Git)
cd domains/petrotrack.org
git clone https://github.com/your-repo/petrotrack.git .
# أو: قم برفع أرشيف zip وفك الضغط

# تثبيت المتطلبات
composer install --no-dev --optimize-autoloader

# نسخ .env
cp .env.example .env

# توليد المفتاح
php artisan key:generate
```

### 4. ملف .env للإنتاج

```env
APP_NAME="PETRO TRACK"
APP_ENV=production
APP_KEY=base64:xxxx  # يتم توليده عبر php artisan key:generate
APP_DEBUG=false
APP_URL=https://petrotrack.org
APP_TIMEZONE=Africa/Khartoum
APP_LOCALE=ar

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u123456789_petrotrack
DB_USERNAME=u123456789_user
DB_PASSWORD=your_password

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
```

### 5. إعداد Laravel

```bash
# تشغيل migrations
php artisan migrate --force

# إنشاء رابط التخزين
php artisan storage:link

# تحسين الأداء
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 6. بناء أصول الواجهة (Vite)

```bash
npm ci
npm run build
```

### 7. صلاحيات المجلدات

```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 8. إعداد .htaccess (إذا لزم)

تأكد أن `public/.htaccess` يحتوي على:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

### 9. CORS (لتطبيق الجوال)

في `.env`:

```env
# للتطبيق الجوال: السماح لجميع المصادر (طلبات التطبيق لا under نفس القواعد)
CORS_ALLOWED_ORIGINS=*
CORS_SUPPORTS_CREDENTIALS=true
```

تطبيقات الجوال لا ترسل عادة `Origin`، لكن بعض المسارات قد تحتاج CORS. استخدام `*` يضمن عدم حظر الطلبات.

---

## الجزء الثاني: رفع التطبيق على جوجل بلاي

### 1. إنشاء حساب مطور

1. اذهب إلى [Google Play Console](https://play.google.com/console)
2. سجّل حساب مطور (رسوم لمرة واحدة حوالي $25)

### 2. إنشاء مفتاح التوقيع (Keystore)

```bash
cd C:\xampp\htdocs\New folder\petrotrack\attendant_app

keytool -genkey -v -keystore upload-keystore.jks -keyalg RSA -keysize 2048 -validity 10000 -alias petrotrack
```

احفظ كلمة المرور في مكان آمن. ضع `upload-keystore.jks` داخل مجلد `attendant_app` (نفس مستوى مجلد android).

### 3. إعداد key.properties

```bash
cd attendant_app\android
copy key.properties.example key.properties
```

عدّل `key.properties`:

```properties
storePassword=كلمة_مرور_المفتاح
keyPassword=كلمة_مرور_المفتاح
keyAlias=petrotrack
storeFile=upload-keystore.jks
```

**مهم:** لا ترفع `key.properties` أو `upload-keystore.jks` إلى Git.

### 4. تحديث رابط API في التطبيق

عدّل `attendant_app/lib/config/api_config.dart` أو استخدم `--dart-define` عند البناء:

```bash
flutter build appbundle --dart-define=API_BASE_URL=https://petrotrack.org/api/v1
```

### 5. بناء التطبيق للإنتاج

```bash
cd attendant_app

# تثبيت الحزم
flutter pub get

# بناء AAB (مطلوب لجوجل بلاي)
flutter build appbundle --dart-define=API_BASE_URL=https://petrotrack.org/api/v1
```

الملف الناتج: `build/app/outputs/bundle/release/app-release.aab`

### 6. إعداد التطبيق في Play Console

1. **Create app** → اختر الاسم والصورة
2. **App content**:
   - سياسة الخصوصية (Required)
   - مدى استهداف التطبيق (مثلاً للبالغين)
   - إعلانات: إذا لم يكن التطبيق يعرض إعلانات حدد "No"
3. **Store listing**:
   - العنوان القصير (30 حرف)
   - الوصف الكامل (4000 حرف)
   - صورة الأيقونة 512×512
   - لقطة شاشة واحد على الأقل (هاتف)
4. **Release** → **Create new release** → ارفع ملف `.aab`

### 7. معلومات التطبيق المطلوبة

- **Package name:** `com.petrotrack.petrotrack_attendant`
- **App category:** Business أو Tools
- **Content rating:** املأ استبيان المحتوى

---

## ملخص الأوامر السريعة

### Laravel (Hostinger)

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache
```

### تطبيق Flutter (جوجل بلاي)

```bash
cd attendant_app
flutter build appbundle --dart-define=API_BASE_URL=https://petrotrack.org/api/v1
```

---

## استكشاف الأخطاء

### Laravel

- **500 Error:** تأكد من `APP_DEBUG=false` و`LOG_LEVEL=error`، راجع `storage/logs/laravel.log`
- **Database connection:** تحقق من `DB_*` في `.env`
- **Storage link:** نفّذ `php artisan storage:link`

### التطبيق

- **الاتصال بالخادم:** الافتراضي `https://petrotrack.org/api/v1` - للتطوير استخدم `--dart-define=API_BASE_URL=http://10.0.2.2:8000/api/v1`
- **CORS:** تأكد أن Laravel يسمح بالطلبات من التطبيق
