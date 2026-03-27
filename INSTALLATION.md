# دليل التثبيت والإعداد - Laravel CRM System

هذا الدليل يوضح خطوات التثبيت والإعداد الكاملة لنظام CRM.

## المتطلبات الأساسية

تأكد من توفر المتطلبات التالية على نظامك:

- **PHP**: 8.1 أو أعلى
- **MySQL**: 5.7 أو أعلى (أو MariaDB 10.2+)
- **Composer**: أحدث إصدار
- **Git**: لاستنساخ المستودع
- **Node.js**: اختياري (للأصول الثابتة)

## خطوات التثبيت

### الخطوة 1: استنساخ المستودع

```bash
git clone https://github.com/axistore80-coder/laravel-crm-system.git
cd laravel-crm
```

### الخطوة 2: تثبيت المكتبات PHP

```bash
composer install
```

هذا سيثبت جميع المكتبات المطلوبة المحددة في ملف `composer.json`.

### الخطوة 3: إنشاء ملف البيئة

انسخ ملف `.env.example` إلى `.env`:

```bash
cp .env.example .env
```

### الخطوة 4: توليد مفتاح التطبيق

```bash
php artisan key:generate
```

هذا سيولد مفتاح فريد لتطبيقك.

### الخطوة 5: إعداد قاعدة البيانات

#### أ) إنشاء قاعدة البيانات

استخدم MySQL أو أداة إدارة قواعد البيانات لإنشاء قاعدة بيانات جديدة:

```sql
CREATE DATABASE laravel_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### ب) تحديث ملف .env

افتح ملف `.env` وحدث بيانات قاعدة البيانات:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_crm
DB_USERNAME=root
DB_PASSWORD=your_password
```

### الخطوة 6: تشغيل الـ Migrations

```bash
php artisan migrate
```

هذا سينشئ جميع الجداول المطلوبة في قاعدة البيانات.

### الخطوة 7: تشغيل الـ Seeders

```bash
php artisan db:seed
```

هذا سيضيف البيانات الأولية مثل الأدوار والصلاحيات.

### الخطوة 8: إنشاء حساب المسؤول

استخدم Tinker لإنشاء حساب مسؤول:

```bash
php artisan tinker
```

ثم قم بتنفيذ الأوامر التالية:

```php
$user = App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('password123'),
]);

$adminRole = App\Models\Role::where('name', 'admin')->first();
$user->roles()->attach($adminRole);

exit
```

### الخطوة 9: تشغيل خادم التطوير

```bash
php artisan serve
```

سيبدأ خادم التطوير على `http://localhost:8000`

## التحقق من التثبيت

1. افتح المتصفح وتوجه إلى `http://localhost:8000`
2. سجل الدخول باستخدام:
   - البريد الإلكتروني: `admin@example.com`
   - كلمة المرور: `password123`
3. يجب أن ترى لوحة التحكم

## إعدادات إضافية (اختيارية)

### تثبيت المكتبات الأمامية

إذا كنت تريد تثبيت المكتبات الأمامية:

```bash
npm install
npm run dev
```

### إعادة تعيين قاعدة البيانات

إذا أردت إعادة تعيين قاعدة البيانات:

```bash
php artisan migrate:refresh --seed
```

**تحذير:** هذا سيحذف جميع البيانات!

### إنشاء بيانات وهمية للاختبار

يمكنك إنشاء Seeder مخصص لإضافة بيانات وهمية:

```bash
php artisan make:seeder DemoDataSeeder
```

## استكشاف الأخطاء

### خطأ: "No application encryption key has been specified"

الحل: قم بتشغيل `php artisan key:generate`

### خطأ: "SQLSTATE[HY000]: General error: 1030 Got error"

الحل: تأكد من أن MySQL يعمل بشكل صحيح

### خطأ: "Class not found"

الحل: قم بتشغيل `composer dump-autoload`

### خطأ: "Migrations table not found"

الحل: تأكد من تشغيل `php artisan migrate`

## الخطوات التالية

بعد التثبيت الناجح:

1. اقرأ ملف README.md للمزيد من المعلومات
2. استكشف البنية الأساسية للمشروع
3. ابدأ بإضافة بيانات جديدة
4. خصص النظام حسب احتياجاتك

## الدعم

إذا واجهت أي مشاكل:

1. تحقق من ملف السجل: `storage/logs/laravel.log`
2. تأكد من تثبيت جميع المتطلبات
3. فتح Issue على GitHub

---

**ملاحظة:** تأكد من تغيير كلمة المرور الافتراضية بعد التثبيت الأول!
