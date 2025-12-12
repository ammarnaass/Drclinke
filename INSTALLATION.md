# دليل التثبيت والإعداد - Ortho Clinic Management System

## 📋 متطلبات النظام

### متطلبات أساسية:
- PHP >= 8.1
- MySQL >= 5.7 أو PostgreSQL >= 10
- Composer (أحدث إصدار)
- Node.js >= 16.x و NPM >= 8.x
- Git

### امتدادات PHP المطلوبة:
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML
- cURL
- GD أو Imagick

## 🚀 خطوات التثبيت

### الخطوة 1: استنساخ المشروع

```bash
git clone https://github.com/yourusername/ortho-clinic-management.git
cd ortho-clinic-management
```

### الخطوة 2: تثبيت التبعيات

#### تثبيت تبعيات PHP:
```bash
composer install
```

#### تثبيت تبعيات JavaScript:
```bash
npm install
```

### الخطوة 3: إعداد ملف البيئة

```bash
cp .env.example .env
```

ثم قم بتعديل ملف `.env` وأضف المعلومات التالية:

```env
APP_NAME="Ortho Clinic Management"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ortho_clinic_db
DB_USERNAME=root
DB_PASSWORD=your_password

# إعدادات البريد الإلكتروني (اختياري)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@orthoclinic.com"

# إعدادات Twilio للرسائل النصية (اختياري)
TWILIO_SID=your_twilio_sid
TWILIO_TOKEN=your_twilio_token
TWILIO_FROM=your_twilio_phone_number
```

### الخطوة 4: توليد مفتاح التطبيق

```bash
php artisan key:generate
```

### الخطوة 5: إنشاء قاعدة البيانات

قم بإنشاء قاعدة بيانات جديدة في MySQL:

```sql
CREATE DATABASE ortho_clinic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### الخطوة 6: تشغيل المايجريشنز والبذور

```bash
php artisan migrate --seed
```

هذا الأمر سيقوم بـ:
- إنشاء جميع الجداول المطلوبة
- إضافة الصلاحيات والأدوار الافتراضية
- إنشاء حساب المدير الأول

### الخطوة 7: إنشاء رابط التخزين

```bash
php artisan storage:link
```

### الخطوة 8: بناء ملفات الواجهة الأمامية

```bash
npm run build
```

للتطوير (مع مراقبة التغييرات):
```bash
npm run dev
```

### الخطوة 9: ضبط الصلاحيات

على Linux/Mac:
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

على Windows (قم بتشغيل كمسؤول):
```bash
icacls storage /grant "IIS_IUSRS:(OI)(CI)F" /T
icacls bootstrap/cache /grant "IIS_IUSRS:(OI)(CI)F" /T
```

### الخطوة 10: تشغيل المشروع

#### باستخدام خادم Laravel المدمج:
```bash
php artisan serve
```

سيعمل التطبيق على: `http://localhost:8000`

#### باستخدام Apache/Nginx:
قم بتوجيه الخادم إلى مجلد `public`

## 👤 بيانات الدخول الافتراضية

بعد التثبيت، يمكنك تسجيل الدخول باستخدام:

**حساب المدير:**
- البريد الإلكتروني: `admin@orthoclinic.com`
- كلمة المرور: `password`

⚠️ **مهم**: قم بتغيير كلمة المرور فوراً بعد أول تسجيل دخول!

## 🔧 إعدادات إضافية

### إعداد الجدولة (Scheduler)

لتفعيل الوظائف المجدولة (مثل إرسال تذكيرات المواعيد)، أضف هذا السطر إلى Cron:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### إعداد الطوابير (Queues)

لاستخدام الطوابير (للعمليات الثقيلة):

1. قم بتعديل `.env`:
```env
QUEUE_CONNECTION=database
```

2. قم بتشغيل الـ Queue Worker:
```bash
php artisan queue:work
```

## 🐳 التثبيت باستخدام Docker

إذا كنت تفضل استخدام Docker:

```bash
# قم ببناء الحاويات
docker-compose up -d

# قم بتثبيت التبعيات
docker-compose exec app composer install
docker-compose exec app npm install && npm run build

# قم بتشغيل المايجريشنز
docker-compose exec app php artisan migrate --seed

# قم بإنشاء رابط التخزين
docker-compose exec app php artisan storage:link
```

## 🔍 حل المشاكل الشائعة

### خطأ "Class not found"
```bash
composer dump-autoload
php artisan clear-compiled
php artisan config:clear
php artisan cache:clear
```

### خطأ في الصلاحيات
```bash
sudo chown -R $USER:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### خطأ في الاتصال بقاعدة البيانات
- تأكد من أن MySQL يعمل
- تحقق من بيانات الاتصال في `.env`
- تأكد من وجود قاعدة البيانات

### خطأ 500 Internal Server Error
- تحقق من سجلات الأخطاء في `storage/logs/laravel.log`
- تأكد من أن `APP_DEBUG=true` في `.env` أثناء التطوير

## 🔄 التحديث

لتحديث النظام لإصدار جديد:

```bash
# احتفظ بنسخة احتياطية من قاعدة البيانات
php artisan backup:run

# احصل على آخر التحديثات
git pull origin main

# حدّث التبعيات
composer install
npm install && npm run build

# قم بتشغيل المايجريشنز الجديدة
php artisan migrate

# امسح الذاكرة المؤقتة
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📊 إنشاء بيانات وهمية للتجربة

لإنشاء بيانات وهمية للتجربة:

```bash
php artisan db:seed --class=DemoDataSeeder
```

## 🌍 تغيير اللغة الافتراضية

في ملف `.env`:
```env
DEFAULT_LOCALE=ar  # للعربية
# أو
DEFAULT_LOCALE=en  # للإنجليزية
```

## 📝 ملاحظات مهمة

1. **النسخ الاحتياطية**: احرص على أخذ نسخ احتياطية دورية من قاعدة البيانات والملفات
2. **الأمان**: قم بتغيير جميع كلمات المرور الافتراضية
3. **SSL**: استخدم HTTPS في بيئة الإنتاج
4. **الصلاحيات**: راجع صلاحيات الملفات والمجلدات
5. **المتطلبات**: تأكد من توفر جميع امتدادات PHP المطلوبة

## 🆘 الحصول على المساعدة

إذا واجهت أي مشاكل:
- راجع ملف `README.md`
- افتح issue على GitHub
- تواصل معنا عبر: support@orthoclinic.com

---

تم التثبيت بنجاح! 🎉
