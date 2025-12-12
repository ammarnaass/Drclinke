# دليل النشر - Deployment Guide

## 🚀 نشر النظام على بيئة الإنتاج

### المتطلبات الأساسية

#### Server Requirements
- Ubuntu 20.04+ أو CentOS 7+
- PHP 8.1 أو أحدث
- MySQL 5.7+ أو PostgreSQL 10+
- Nginx أو Apache
- Composer
- Node.js & NPM
- Git

#### Server Specifications (Minimum)
- **CPU**: 2 Cores
- **RAM**: 4GB
- **Storage**: 50GB SSD
- **Bandwidth**: 100 Mbps

#### Recommended Specifications
- **CPU**: 4+ Cores
- **RAM**: 8GB+
- **Storage**: 100GB+ SSD
- **Bandwidth**: 1 Gbps

---

## 📦 طريقة النشر على Ubuntu

### الخطوة 1: تحديث النظام

```bash
sudo apt update && sudo apt upgrade -y
```

### الخطوة 2: تثبيت PHP 8.1

```bash
sudo apt install software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-mbstring php8.1-xml php8.1-bcmath php8.1-curl php8.1-gd php8.1-zip -y
```

### الخطوة 3: تثبيت MySQL

```bash
sudo apt install mysql-server -y
sudo mysql_secure_installation

# إنشاء قاعدة البيانات
sudo mysql -u root -p
```

```sql
CREATE DATABASE ortho_clinic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ortho_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON ortho_clinic_db.* TO 'ortho_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### الخطوة 4: تثبيت Composer

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer
```

### الخطوة 5: تثبيت Node.js & NPM

```bash
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install nodejs -y
```

### الخطوة 6: تثبيت Nginx

```bash
sudo apt install nginx -y
sudo systemctl start nginx
sudo systemctl enable nginx
```

### الخطوة 7: نشر التطبيق

```bash
# الانتقال لمجلد الويب
cd /var/www

# استنساخ المشروع
sudo git clone https://github.com/yourusername/ortho-clinic-management.git
cd ortho-clinic-management

# ضبط الصلاحيات
sudo chown -R www-data:www-data /var/www/ortho-clinic-management
sudo chmod -R 755 /var/www/ortho-clinic-management

# تثبيت التبعيات
sudo -u www-data composer install --optimize-autoloader --no-dev
sudo -u www-data npm install
sudo -u www-data npm run build

# إعداد البيئة
sudo -u www-data cp .env.example .env
sudo -u www-data nano .env  # قم بتحديث البيانات

# توليد مفتاح التطبيق
sudo -u www-data php artisan key:generate

# تشغيل المايجريشنز
sudo -u www-data php artisan migrate --seed

# إنشاء رابط التخزين
sudo -u www-data php artisan storage:link

# تحسين الأداء
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

### الخطوة 8: إعداد Nginx

```bash
sudo nano /etc/nginx/sites-available/ortho-clinic
```

أضف التكوين التالي:

```nginx
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;
    root /var/www/ortho-clinic-management/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

تفعيل الموقع:

```bash
sudo ln -s /etc/nginx/sites-available/ortho-clinic /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### الخطوة 9: إعداد SSL (Let's Encrypt)

```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d your-domain.com -d www.your-domain.com
```

### الخطوة 10: إعداد الجدولة (Cron)

```bash
sudo crontab -e -u www-data
```

أضف السطر التالي:

```cron
* * * * * cd /var/www/ortho-clinic-management && php artisan schedule:run >> /dev/null 2>&1
```

### الخطوة 11: إعداد Queue Worker (اختياري)

إنشاء systemd service:

```bash
sudo nano /etc/systemd/system/ortho-queue.service
```

```ini
[Unit]
Description=Ortho Clinic Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/ortho-clinic-management
ExecStart=/usr/bin/php /var/www/ortho-clinic-management/artisan queue:work --sleep=3 --tries=3
Restart=always

[Install]
WantedBy=multi-user.target
```

تفعيل الخدمة:

```bash
sudo systemctl enable ortho-queue
sudo systemctl start ortho-queue
```

---

## 🔒 إعدادات الأمان

### 1. Firewall (UFW)

```bash
sudo ufw allow 22
sudo ufw allow 80
sudo ufw allow 443
sudo ufw enable
```

### 2. تأمين MySQL

```bash
sudo mysql_secure_installation
```

### 3. تعطيل Directory Listing

في ملف `.htaccess`:

```apache
Options -Indexes
```

### 4. حماية ملف .env

```bash
sudo chmod 600 /var/www/ortho-clinic-management/.env
```

---

## 📊 المراقبة والصيانة

### 1. سجلات Laravel

```bash
tail -f /var/www/ortho-clinic-management/storage/logs/laravel.log
```

### 2. سجلات Nginx

```bash
tail -f /var/log/nginx/error.log
tail -f /var/log/nginx/access.log
```

### 3. مراقبة الأداء

```bash
# استخدام htop
sudo apt install htop -y
htop

# استخدام Laravel Telescope (Development)
composer require laravel/telescope --dev
php artisan telescope:install
```

### 4. النسخ الاحتياطي

إنشاء script للنسخ الاحتياطي:

```bash
#!/bin/bash
# backup.sh

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/ortho-clinic"
DB_NAME="ortho_clinic_db"
DB_USER="ortho_user"
DB_PASS="your_password"

# إنشاء مجلد النسخ الاحتياطي
mkdir -p $BACKUP_DIR

# نسخ قاعدة البيانات
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_backup_$DATE.sql

# نسخ الملفات
tar -czf $BACKUP_DIR/files_backup_$DATE.tar.gz /var/www/ortho-clinic-management/storage

# حذف النسخ القديمة (أكثر من 30 يوم)
find $BACKUP_DIR -type f -mtime +30 -delete

echo "Backup completed: $DATE"
```

جدولة النسخ الاحتياطي:

```cron
0 2 * * * /path/to/backup.sh
```

---

## 🔄 التحديث

لتحديث النظام:

```bash
cd /var/www/ortho-clinic-management

# وضع الصيانة
sudo -u www-data php artisan down

# احتفظ بنسخة احتياطية
/path/to/backup.sh

# سحب التحديثات
sudo -u www-data git pull origin main

# تحديث التبعيات
sudo -u www-data composer install --optimize-autoloader --no-dev
sudo -u www-data npm install
sudo -u www-data npm run build

# تشغيل المايجريشنز
sudo -u www-data php artisan migrate --force

# مسح الذاكرة المؤقتة
sudo -u www-data php artisan cache:clear
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache

# رفع الصيانة
sudo -u www-data php artisan up
```

---

## 📞 حل المشاكل

### مشكلة: خطأ 500

```bash
# تحقق من السجلات
tail -f storage/logs/laravel.log

# تأكد من الصلاحيات
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### مشكلة: الاتصال بقاعدة البيانات

```bash
# اختبر الاتصال
php artisan tinker
>>> DB::connection()->getPdo();
```

### مشكلة: الأداء البطيء

```bash
# تحسين Composer
composer dump-autoload --optimize

# تفعيل OPcache
sudo nano /etc/php/8.1/fpm/php.ini

# أضف:
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
opcache.revalidate_freq=60
```

---

## ✅ Checklist قبل النشر

- [ ] تحديث `.env` بالبيانات الصحيحة
- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] تغيير كلمة مرور المدير الافتراضية
- [ ] إعداد SSL
- [ ] إعداد النسخ الاحتياطي
- [ ] إعداد المراقبة
- [ ] اختبار جميع المميزات
- [ ] إعداد Firewall
- [ ] تأمين قاعدة البيانات
- [ ] إعداد سجلات الأخطاء

---

**النظام جاهز للنشر! 🎉**
