# توثيق API - Laravel CRM System

هذا الملف يحتوي على توثيق كامل لجميع نقاط نهاية API في النظام.

## مقدمة

يوفر نظام CRM مجموعة شاملة من نقاط نهاية API RESTful للتعامل مع جميع العمليات الأساسية.

## المصادقة

جميع نقاط النهاية (ما عدا المسارات العامة) تتطلب مصادقة. استخدم بيانات اعتماد المستخدم للتسجيل.

## المسارات الأساسية

### العملاء (Customers)

#### الحصول على قائمة العملاء
```
GET /customers
```

**المعاملات:**
- `page` (اختياري): رقم الصفحة (افتراضي: 1)
- `per_page` (اختياري): عدد العناصر في الصفحة (افتراضي: 15)

**الاستجابة:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "أحمد محمد",
      "email": "ahmed@example.com",
      "phone": "966501234567",
      "company": "شركة الأمل",
      "status": "active",
      "created_at": "2026-03-27T10:00:00Z"
    }
  ],
  "links": {
    "first": "...",
    "last": "...",
    "prev": null,
    "next": "..."
  }
}
```

#### إنشاء عميل جديد
```
POST /customers
```

**البيانات المطلوبة:**
```json
{
  "name": "أحمد محمد",
  "email": "ahmed@example.com",
  "phone": "966501234567",
  "company": "شركة الأمل",
  "address": "الرياض",
  "city": "الرياض",
  "country": "السعودية",
  "postal_code": "12345",
  "notes": "ملاحظات إضافية",
  "status": "active"
}
```

#### عرض تفاصيل عميل
```
GET /customers/{id}
```

#### تحديث عميل
```
PUT /customers/{id}
```

**البيانات:**
نفس بيانات الإنشاء

#### حذف عميل
```
DELETE /customers/{id}
```

### الصفقات (Deals)

#### الحصول على قائمة الصفقات
```
GET /deals
```

**المعاملات:**
- `page` (اختياري): رقم الصفحة
- `stage` (اختياري): تصفية حسب المرحلة

**الاستجابة:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "صفقة البيع الكبرى",
      "description": "وصف الصفقة",
      "amount": 50000.00,
      "customer_id": 1,
      "stage": "negotiation",
      "probability": 75,
      "expected_close_date": "2026-04-30",
      "created_at": "2026-03-27T10:00:00Z"
    }
  ]
}
```

#### إنشاء صفقة جديدة
```
POST /deals
```

**البيانات المطلوبة:**
```json
{
  "title": "صفقة البيع الكبرى",
  "description": "وصف الصفقة",
  "amount": 50000.00,
  "customer_id": 1,
  "stage": "lead",
  "probability": 25,
  "expected_close_date": "2026-04-30"
}
```

#### تحديث صفقة
```
PUT /deals/{id}
```

#### حذف صفقة
```
DELETE /deals/{id}
```

### المهام (Tasks)

#### الحصول على قائمة المهام
```
GET /tasks
```

**المعاملات:**
- `page` (اختياري): رقم الصفحة
- `status` (اختياري): تصفية حسب الحالة
- `priority` (اختياري): تصفية حسب الأولوية

**الاستجابة:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "متابعة العميل",
      "description": "وصف المهمة",
      "status": "pending",
      "priority": "high",
      "due_date": "2026-03-30T14:00:00Z",
      "customer_id": 1,
      "deal_id": 1,
      "completed_at": null,
      "created_at": "2026-03-27T10:00:00Z"
    }
  ]
}
```

#### إنشاء مهمة جديدة
```
POST /tasks
```

**البيانات المطلوبة:**
```json
{
  "title": "متابعة العميل",
  "description": "وصف المهمة",
  "status": "pending",
  "priority": "high",
  "due_date": "2026-03-30T14:00:00Z",
  "customer_id": 1,
  "deal_id": 1
}
```

#### تحديث مهمة
```
PUT /tasks/{id}
```

#### حذف مهمة
```
DELETE /tasks/{id}
```

### جهات الاتصال (Contacts)

#### الحصول على قائمة جهات الاتصال
```
GET /contacts
```

**الاستجابة:**
```json
{
  "data": [
    {
      "id": 1,
      "first_name": "أحمد",
      "last_name": "محمد",
      "email": "ahmed@example.com",
      "phone": "966501234567",
      "job_title": "مدير المبيعات",
      "department": "المبيعات",
      "customer_id": 1,
      "notes": "ملاحظات",
      "created_at": "2026-03-27T10:00:00Z"
    }
  ]
}
```

#### إنشاء جهة اتصال جديدة
```
POST /contacts
```

**البيانات المطلوبة:**
```json
{
  "first_name": "أحمد",
  "last_name": "محمد",
  "email": "ahmed@example.com",
  "phone": "966501234567",
  "job_title": "مدير المبيعات",
  "department": "المبيعات",
  "customer_id": 1,
  "notes": "ملاحظات"
}
```

#### تحديث جهة اتصال
```
PUT /contacts/{id}
```

#### حذف جهة اتصال
```
DELETE /contacts/{id}
```

### لوحة التحكم (Dashboard)

#### الحصول على إحصائيات لوحة التحكم
```
GET /dashboard
```

**الاستجابة:**
```json
{
  "total_customers": 50,
  "active_customers": 40,
  "total_deals": 25,
  "won_deals": 10,
  "total_deal_value": 500000.00,
  "total_tasks": 100,
  "completed_tasks": 75,
  "pending_tasks": 20,
  "total_contacts": 150,
  "deals_by_stage": [
    {
      "stage": "lead",
      "count": 10,
      "total": 100000.00
    }
  ],
  "tasks_by_priority": [
    {
      "priority": "high",
      "count": 30
    }
  ]
}
```

## رموز الخطأ

| الكود | الوصف |
|------|-------|
| 200 | نجح |
| 201 | تم الإنشاء بنجاح |
| 400 | طلب غير صحيح |
| 401 | غير مصرح |
| 403 | محظور |
| 404 | غير موجود |
| 422 | بيانات غير صحيحة |
| 500 | خطأ في الخادم |

## أمثلة الاستخدام

### مثال 1: إنشاء عميل جديد

```bash
curl -X POST http://localhost:8000/customers \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "name": "أحمد محمد",
    "email": "ahmed@example.com",
    "phone": "966501234567",
    "company": "شركة الأمل",
    "status": "active"
  }'
```

### مثال 2: الحصول على قائمة الصفقات

```bash
curl -X GET "http://localhost:8000/deals?stage=negotiation" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### مثال 3: تحديث مهمة

```bash
curl -X PUT http://localhost:8000/tasks/1 \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "status": "completed",
    "priority": "high"
  }'
```

## ملاحظات مهمة

1. جميع التواريخ بصيغة ISO 8601
2. جميع المبالغ المالية بصيغة عشرية (مثال: 50000.00)
3. يتم استخدام Pagination تلقائياً في قوائم البيانات
4. جميع المسارات تتطلب مصادقة ما عدا الصفحة الرئيسية

## الصلاحيات المطلوبة

| العملية | الصلاحية المطلوبة |
|--------|------------------|
| عرض العملاء | view_customers |
| إنشاء عميل | create_customers |
| تعديل عميل | edit_customers |
| حذف عميل | delete_customers |
| عرض الصفقات | view_deals |
| إنشاء صفقة | create_deals |
| تعديل صفقة | edit_deals |
| حذف صفقة | delete_deals |

---

**آخر تحديث:** مارس 2026
