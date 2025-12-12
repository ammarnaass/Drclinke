# نظام إدارة عيادة العظام - Ortho Clinic Management System

نظام متكامل لإدارة عيادة جراحة العظام مبني باستخدام Laravel 10 و MySQL مع دعم كامل للغة العربية والإنجليزية.

## 🌟 المميزات الرئيسية

### 1. إدارة المرضى
- إضافة وتعديل وحذف بيانات المرضى
- رقم طبي فريد لكل مريض
- سجل طبي شامل يتضمن:
  - التشخيصات والأدوية
  - الصور الشعاعية (X-ray, CT, MRI)
  - العمليات السابقة
  - الملفات والمستندات الطبية
- بيانات التأمين الصحي
- معلومات الطوارئ

### 2. إدارة المواعيد
- حجز وإدارة المواعيد
- تقويم يومي/أسبوعي/شهري
- أنواع المواعيد: استشارة، متابعة، عملية، طوارئ
- حالات المواعيد: مجدول، مؤكد، مكتمل، ملغي
- نظام تنبيهات تلقائي (SMS/Email)
- التحقق من توفر الأطباء

### 3. إدارة الأطباء والفريق الطبي
- ملفات شخصية للأطباء
- التخصصات والمؤهلات
- جدول العمل وساعات الدوام
- رسوم الاستشارة
- تتبع المواعيد والعمليات

### 4. إدارة العمليات الجراحية
- تسجيل العمليات الجراحية
- تفاصيل العملية (النوع، التاريخ، الطبيب، النتائج)
- متابعة ما بعد العملية
- فريق المساعدين والتمريض
- التكاليف والملاحظات

### 5. نظام الفواتير والمدفوعات
- إنشاء فواتير تلقائية
- طرق دفع متعددة: نقدي، بطاقة، تحويل بنكي، تأمين
- تتبع المدفوعات
- الفواتير المعلقة والمتأخرة
- تصدير الفواتير بصيغة PDF

### 6. التقارير والإحصاءات
- تقارير المرضى (حسب العمر، الجنس، الحالة)
- تقارير المواعيد (حسب الطبيب، النوع، الحالة)
- تقارير العمليات الجراحية
- تقارير مالية شاملة
- إحصاءات الأمراض الشائعة
- تصدير بصيغ PDF وExcel

### 7. نظام الصلاحيات
- **مدير النظام (Admin)**: صلاحيات كاملة
- **طبيب (Doctor)**: إدارة مرضاه ومواعيده وعملياته
- **ممرض (Nurse)**: عرض المرضى والمواعيد والعمليات
- **موظف استقبال (Receptionist)**: إدارة المرضى والمواعيد والفواتير

### 8. سجل النشاطات (Audit Trail)
- تتبع جميع العمليات في النظام
- سجل تفصيلي لنشاط المستخدمين
- عنوان IP ووكيل المستخدم

### 9. واجهة مستخدم حديثة
- تصميم عصري وسهل الاستخدام
- متوافق مع جميع الأجهزة (Responsive)
- دعم كامل للغة العربية (RTL)
- رسوم بيانية وإحصاءات تفاعلية
- ألوان متدرجة جذابة

### 10. الأمان
- حماية ضد XSS, CSRF, SQL Injection
- تشفير كلمات المرور
- نظام صلاحيات متقدم
- جلسات آمنة

## 📋 المتطلبات التقنية

- PHP >= 8.1
- MySQL >= 5.7 أو PostgreSQL
- Composer
- Node.js & NPM (للواجهة الأمامية)

## 🚀 التثبيت

### 1. استنساخ المشروع
```bash
git clone [repository-url]
cd ortho-clinic-management
```

### 2. تثبيت التبعيات
```bash
composer install
npm install
npm run build
```

### 3. إعداد البيئة
```bash
cp .env.example .env
php artisan key:generate
```

### 4. تكوين قاعدة البيانات
قم بتعديل ملف `.env` وأضف بيانات قاعدة البيانات:
```
DB_DATABASE=ortho_clinic_db
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. تشغيل المايجريشنز والبذور
```bash
php artisan migrate --seed
```

### 6. تشغيل المشروع
```bash
php artisan serve
```

الآن يمكنك الوصول للنظام عبر: `http://localhost:8000`

## 👤 بيانات الدخول الافتراضية

**المدير:**
- البريد الإلكتروني: `admin@orthoclinic.com`
- كلمة المرور: `password`

## 📁 هيكل المشروع

```
ortho-clinic-management/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DashboardController.php
│   │   │   ├── PatientController.php
│   │   │   ├── AppointmentController.php
│   │   │   ├── DoctorController.php
│   │   │   ├── SurgeryController.php
│   │   │   ├── InvoiceController.php
│   │   │   └── ReportController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Patient.php
│   │   ├── Doctor.php
│   │   ├── Appointment.php
│   │   ├── Surgery.php
│   │   ├── Invoice.php
│   │   └── ...
│   └── Providers/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── dashboard/
│   │   ├── patients/
│   │   ├── appointments/
│   │   ├── doctors/
│   │   ├── surgeries/
│   │   ├── invoices/
│   │   └── reports/
│   └── lang/
│       ├── ar/
│       └── en/
├── routes/
│   ├── web.php
│   └── api.php
└── public/
    └── uploads/
```

## 🔌 API

النظام يوفر REST API كامل للتكامل مع تطبيقات خارجية.

### Authentication
```
POST /api/login
POST /api/register
POST /api/logout
```

### Endpoints الرئيسية
```
GET    /api/patients
POST   /api/patients
GET    /api/patients/{id}
PUT    /api/patients/{id}
DELETE /api/patients/{id}

GET    /api/appointments
POST   /api/appointments
GET    /api/appointments/{id}
PUT    /api/appointments/{id}
DELETE /api/appointments/{id}

GET    /api/doctors
GET    /api/doctors/{id}/schedule
GET    /api/doctors/available

GET    /api/invoices
POST   /api/invoices
GET    /api/invoices/{id}/pdf

GET    /api/dashboard/stats
```

## 🌐 تعدد اللغات

النظام يدعم اللغتين العربية والإنجليزية بالكامل مع:
- واجهة RTL للعربية
- ترجمة كاملة لجميع النصوص
- تبديل سهل بين اللغات

## 📊 قاعدة البيانات

### الجداول الرئيسية:
- `users` - المستخدمين
- `roles` & `permissions` - الصلاحيات
- `patients` - المرضى
- `doctors` - الأطباء
- `appointments` - المواعيد
- `surgeries` - العمليات الجراحية
- `surgery_follow_ups` - متابعة العمليات
- `medical_records` - السجلات الطبية
- `medical_files` - الملفات الطبية
- `prescriptions` - الوصفات الطبية
- `invoices` - الفواتير
- `invoice_items` - بنود الفاتورة
- `payments` - المدفوعات
- `activity_logs` - سجل النشاطات

## 🔒 الأمان

- Laravel Sanctum للمصادقة
- CSRF Protection
- XSS Protection
- SQL Injection Prevention
- Password Hashing (bcrypt)
- Rate Limiting
- Session Security

## 📱 الميزات المستقبلية

- [ ] تطبيق جوال (iOS & Android)
- [ ] نظام دردشة مباشر
- [ ] إشعارات Push
- [ ] تكامل مع أنظمة المختبرات
- [ ] تكامل مع أنظمة الصيدليات
- [ ] نظام حجز أونلاين للمرضى
- [ ] تقارير BI متقدمة
- [ ] نظام إدارة المخزون
- [ ] نظام إدارة الموارد البشرية

## 🤝 المساهمة

المساهمات مرحب بها! يرجى:
1. Fork المشروع
2. إنشاء فرع للميزة الجديدة
3. Commit التغييرات
4. Push للفرع
5. فتح Pull Request

## 📝 الترخيص

هذا المشروع مرخص تحت [MIT License](LICENSE)

## 📧 الدعم

للمساعدة والدعم:
- البريد الإلكتروني: support@orthoclinic.com
- الوثائق: [docs.orthoclinic.com](https://docs.orthoclinic.com)

---

تم بناء هذا النظام بـ ❤️ باستخدام Laravel
