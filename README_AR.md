# نظام إدارة علاقات العملاء (CRM) - Laravel CRM System

نظام متكامل لإدارة علاقات العملاء مبني باستخدام إطار عمل Laravel 10، يوفر جميع الأدوات اللازمة لإدارة العملاء والصفقات والمهام وجهات الاتصال بكفاءة عالية.

## المميزات الرئيسية

### 1. إدارة العملاء (Customers Management)
- إنشاء وتحديث وحذف العملاء
- تتبع معلومات العميل الكاملة (الاسم، البريد الإلكتروني، الهاتف، الشركة، العنوان)
- تصنيف العملاء (نشط، غير نشط، عميل محتمل)
- عرض جميع الصفقات والمهام المرتبطة بكل عميل

### 2. إدارة الصفقات (Deals Management)
- إنشاء وتتبع الصفقات مع العملاء
- تحديد مراحل الصفقة (عميل محتمل، عرض، تفاوض، مكتسب، خسر)
- حساب احتمالية الفوز بالصفقة
- تتبع القيمة الإجمالية للصفقات
- تحديد تواريخ الإغلاق المتوقعة

### 3. إدارة المهام (Tasks Management)
- إنشاء وتعيين المهام للعملاء والصفقات
- تحديد أولويات المهام (منخفضة، متوسطة، عالية، عاجلة)
- تتبع حالة المهام (قيد الانتظار، قيد التنفيذ، مكتملة، ملغاة)
- تحديد تواريخ الاستحقاق والتذكيرات

### 4. إدارة جهات الاتصال (Contacts Management)
- إضافة وإدارة جهات الاتصال في كل عميل
- تخزين معلومات التواصل الكاملة
- تحديد الوظيفة والقسم لكل جهة اتصال
- إضافة ملاحظات وتعليقات

### 5. لوحة التحكم (Dashboard)
- عرض إحصائيات شاملة عن العملاء والصفقات والمهام
- رسوم بيانية لتوزيع الصفقات حسب المراحل
- تتبع المهام حسب الأولويات
- عرض البيانات الحديثة والتقارير السريعة

### 6. نظام المصادقة والصلاحيات (Authentication & Authorization)
- نظام تسجيل دخول آمن
- إدارة الأدوار والصلاحيات
- أدوار مختلفة: مسؤول، مدير، مستخدم عادي، عارض
- صلاحيات مفصلة لكل عملية

## المتطلبات

- PHP 8.1 أو أعلى
- MySQL 5.7 أو أعلى
- Composer
- Node.js و npm (اختياري للأصول الثابتة)

## التثبيت

### 1. استنساخ المستودع

```bash
git clone https://github.com/axistore80-coder/laravel-crm-system.git
cd laravel-crm
```

### 2. تثبيت المكتبات

```bash
composer install
```

### 3. إعداد ملف البيئة

```bash
cp .env.example .env
php artisan key:generate
```

### 4. إعداد قاعدة البيانات

حرر ملف `.env` وأضف بيانات قاعدة البيانات:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_crm
DB_USERNAME=root
DB_PASSWORD=
```

### 5. تشغيل الـ Migrations والـ Seeders

```bash
php artisan migrate
php artisan db:seed
```

### 6. إنشاء حساب مسؤول

```bash
php artisan tinker
```

ثم قم بتنفيذ:

```php
$user = App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
]);

$adminRole = App\Models\Role::where('name', 'admin')->first();
$user->roles()->attach($adminRole);
```

### 7. تشغيل الخادم

```bash
php artisan serve
```

ثم توجه إلى `http://localhost:8000`

## البنية الأساسية للمشروع

```
laravel-crm/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CustomerController.php
│   │   │   ├── DealController.php
│   │   │   ├── TaskController.php
│   │   │   ├── ContactController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Customer.php
│   │   ├── Deal.php
│   │   ├── Task.php
│   │   ├── Contact.php
│   │   ├── User.php
│   │   ├── Role.php
│   │   └── Permission.php
│   └── Policies/
│       ├── CustomerPolicy.php
│       ├── DealPolicy.php
│       ├── TaskPolicy.php
│       └── ContactPolicy.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── RoleSeeder.php
│       └── PermissionSeeder.php
├── resources/
│   └── views/
│       ├── customers/
│       ├── deals/
│       ├── tasks/
│       ├── contacts/
│       └── dashboard.blade.php
├── routes/
│   ├── web.php
│   └── api.php
└── ...
```

## النماذج (Models)

### Customer Model
يمثل العميل ويحتوي على:
- المعلومات الأساسية (الاسم، البريد الإلكتروني، الهاتف)
- معلومات الشركة والعنوان
- الحالة (نشط، غير نشط، عميل محتمل)
- العلاقات مع الصفقات والمهام وجهات الاتصال

### Deal Model
يمثل الصفقة ويحتوي على:
- عنوان الصفقة والوصف
- القيمة المالية
- المرحلة الحالية
- احتمالية الفوز
- تواريخ الإغلاق

### Task Model
يمثل المهمة ويحتوي على:
- عنوان المهمة والوصف
- الأولوية والحالة
- تاريخ الاستحقاق
- الارتباط بالعميل أو الصفقة

### Contact Model
يمثل جهة الاتصال ويحتوي على:
- الاسم الكامل والبريد الإلكتروني والهاتف
- الوظيفة والقسم
- الارتباط بالعميل

### User Model
يمثل المستخدم ويحتوي على:
- بيانات المصادقة
- الملف الشخصي
- الأدوار والصلاحيات

### Role Model
يمثل الدور ويحتوي على:
- اسم الدور
- الوصف
- الصلاحيات المرتبطة

### Permission Model
يمثل الصلاحية ويحتوي على:
- اسم الصلاحية
- الوصف

## المسارات الرئيسية (Routes)

### المسارات المحمية (Authenticated Routes)

```
GET    /dashboard                 - عرض لوحة التحكم
GET    /customers                 - قائمة العملاء
POST   /customers                 - إنشاء عميل جديد
GET    /customers/create          - نموذج إنشاء عميل
GET    /customers/{id}            - عرض تفاصيل العميل
GET    /customers/{id}/edit       - نموذج تعديل العميل
PUT    /customers/{id}            - تحديث العميل
DELETE /customers/{id}            - حذف العميل

GET    /deals                     - قائمة الصفقات
POST   /deals                     - إنشاء صفقة جديدة
GET    /deals/create              - نموذج إنشاء صفقة
GET    /deals/{id}                - عرض تفاصيل الصفقة
GET    /deals/{id}/edit           - نموذج تعديل الصفقة
PUT    /deals/{id}                - تحديث الصفقة
DELETE /deals/{id}                - حذف الصفقة

GET    /tasks                     - قائمة المهام
POST   /tasks                     - إنشاء مهمة جديدة
GET    /tasks/create              - نموذج إنشاء مهمة
GET    /tasks/{id}                - عرض تفاصيل المهمة
GET    /tasks/{id}/edit           - نموذج تعديل المهمة
PUT    /tasks/{id}                - تحديث المهمة
DELETE /tasks/{id}                - حذف المهمة

GET    /contacts                  - قائمة جهات الاتصال
POST   /contacts                  - إنشاء جهة اتصال جديدة
GET    /contacts/create           - نموذج إنشاء جهة اتصال
GET    /contacts/{id}             - عرض تفاصيل جهة الاتصال
GET    /contacts/{id}/edit        - نموذج تعديل جهة الاتصال
PUT    /contacts/{id}             - تحديث جهة الاتصال
DELETE /contacts/{id}             - حذف جهة الاتصال
```

## الأدوار والصلاحيات

### الأدوار المتاحة

1. **Admin (مسؤول)**
   - الوصول الكامل إلى جميع الميزات
   - إمكانية إدارة المستخدمين والأدوار

2. **Manager (مدير)**
   - إمكانية عرض وتعديل البيانات
   - لا يمكن حذف البيانات

3. **User (مستخدم عادي)**
   - إمكانية عرض وإنشاء وتعديل البيانات الخاصة به
   - لا يمكن حذف البيانات

4. **Viewer (عارض)**
   - إمكانية عرض البيانات فقط
   - لا يمكن التعديل أو الحذف

## الاختبارات

لتشغيل الاختبارات:

```bash
php artisan test
```

## المساهمة

نرحب بمساهماتكم! يرجى:

1. عمل Fork للمستودع
2. إنشاء فرع للميزة الجديدة (`git checkout -b feature/AmazingFeature`)
3. Commit التغييرات (`git commit -m 'Add some AmazingFeature'`)
4. Push إلى الفرع (`git push origin feature/AmazingFeature`)
5. فتح Pull Request

## الترخيص

هذا المشروع مرخص تحت رخصة MIT. انظر ملف LICENSE للمزيد من التفاصيل.

## الدعم

للحصول على الدعم أو الإبلاغ عن المشاكل، يرجى فتح Issue على GitHub.

## الملاحظات المهمة

- تأكد من تثبيت جميع المكتبات قبل تشغيل المشروع
- استخدم قاعدة بيانات منفصلة للاختبار
- تأكد من تشغيل الـ Migrations قبل استخدام التطبيق
- استخدم Seeders لإضافة البيانات الأولية

## المؤلف

تم إنشاء هذا المشروع بواسطة فريق التطوير.

---

**آخر تحديث:** مارس 2026
