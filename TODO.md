# Laravel CRM System - مشروع نظام إدارة علاقات العملاء

## المهام المطلوبة

### المرحلة 1: إعداد قاعدة البيانات والنماذج
- [ ] إنشاء نموذج Customer (العملاء)
- [ ] إنشاء نموذج Deal (الصفقات)
- [ ] إنشاء نموذج Task (المهام)
- [ ] إنشاء نموذج Contact (جهات الاتصال)
- [ ] إنشاء نموذج User (المستخدمين)
- [ ] إنشاء نموذج Role (الأدوار)
- [ ] إنشاء نموذج Permission (الصلاحيات)

### المرحلة 2: Migrations وقاعدة البيانات
- [ ] كتابة migration للعملاء (customers)
- [ ] كتابة migration للصفقات (deals)
- [ ] كتابة migration للمهام (tasks)
- [ ] كتابة migration لجهات الاتصال (contacts)
- [ ] كتابة migration للمستخدمين (users)
- [ ] كتابة migration للأدوار (roles)
- [ ] كتابة migration للصلاحيات (permissions)
- [ ] كتابة migration لربط الأدوار والصلاحيات (role_permissions)
- [ ] تشغيل جميع الـ migrations

### المرحلة 3: Controllers والعمليات الأساسية
- [ ] إنشاء CustomerController مع CRUD
- [ ] إنشاء DealController مع CRUD
- [ ] إنشاء TaskController مع CRUD
- [ ] إنشاء ContactController مع CRUD
- [ ] إنشاء UserController مع CRUD
- [ ] إنشاء RoleController مع CRUD
- [ ] إنشاء DashboardController للإحصائيات
- [ ] إنشاء AuthController للمصادقة

### المرحلة 4: API Routes والـ Middleware
- [ ] إنشاء routes/api.php مع جميع المسارات
- [ ] إنشاء middleware للمصادقة (AuthMiddleware)
- [ ] إنشاء middleware للصلاحيات (AuthorizeMiddleware)
- [ ] إنشاء middleware للتحقق من الأدوار (RoleMiddleware)
- [ ] تطبيق الـ middleware على المسارات المناسبة

### المرحلة 5: Views والواجهات
- [ ] إنشاء layout رئيسي (app.blade.php)
- [ ] إنشاء صفحة لوحة التحكم (dashboard.blade.php)
- [ ] إنشاء صفحات العملاء (customers/index, create, edit, show)
- [ ] إنشاء صفحات الصفقات (deals/index, create, edit, show)
- [ ] إنشاء صفحات المهام (tasks/index, create, edit, show)
- [ ] إنشاء صفحات جهات الاتصال (contacts/index, create, edit, show)
- [ ] إنشاء صفحات المستخدمين (users/index, create, edit, show)
- [ ] إنشاء صفحات الأدوار (roles/index, create, edit, show)
- [ ] إنشاء صفحة تسجيل الدخول (login.blade.php)
- [ ] إنشاء صفحة التسجيل (register.blade.php)

### المرحلة 6: نظام المصادقة والصلاحيات
- [ ] إعداد نظام المصادقة (Authentication)
- [ ] إعداد نظام الصلاحيات (Authorization)
- [ ] إنشاء Seeders للأدوار والصلاحيات الافتراضية
- [ ] اختبار نظام المصادقة والصلاحيات

### المرحلة 7: لوحة التحكم
- [ ] إنشاء إحصائيات العملاء
- [ ] إنشاء إحصائيات الصفقات
- [ ] إنشاء إحصائيات المهام
- [ ] إنشاء رسوم بيانية للمبيعات
- [ ] إنشاء رسوم بيانية للأداء

### المرحلة 8: التوثيق والاختبارات
- [ ] كتابة اختبارات Unit للنماذج
- [ ] كتابة اختبارات Feature للـ Controllers
- [ ] كتابة اختبارات API
- [ ] كتابة ملف README شامل
- [ ] كتابة توثيق API
- [ ] كتابة دليل التثبيت والإعداد

### المرحلة 9: رفع على GitHub
- [ ] تهيئة مستودع GitHub
- [ ] رفع جميع الملفات
- [ ] كتابة توثيق شاملة
- [ ] إضافة ملف LICENSE
- [ ] إضافة ملف CONTRIBUTING

## ملاحظات
- استخدام Laravel 10
- استخدام MySQL لقاعدة البيانات
- استخدام Blade Templates للواجهات
- اتباع معايير PSR-12 لكتابة الأكواد
- استخدام Eloquent ORM للتعامل مع قاعدة البيانات
