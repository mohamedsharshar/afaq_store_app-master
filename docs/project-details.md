# 📖 توثيق مشروع Afaq Store App

## فهرس المحتويات

1. [نظرة عامة على المشروع](#-نظرة-عامة-على-المشروع)
2. [نظام المصادقة والأدوار](#-نظام-المصادقة-والأدوار)
3. [حسابات الدخول الافتراضية](#-حسابات-الدخول-الافتراضية)
4. [الوصول إلى لوحة تحكم الأدمن](#-الوصول-إلى-لوحة-تحكم-الأدمن)
5. [الوصول إلى الموقع العام](#-الوصول-إلى-الموقع-العام)
6. [الوصول إلى الـ API](#-الوصول-إلى-الـ-api)
7. [Auth Guards](#-auth-guards)
8. [تفاصيل الموديولات](#-تفاصيل-الموديولات)
9. [نظام الصلاحيات (Filament Shield)](#-نظام-الصلاحيات-filament-shield)
10. [إدارة البيانات التجريبية (Seeders)](#-إدارة-البيانات-التجريبية-seeders)
11. [إعداد بيئة التطوير](#-إعداد-بيئة-التطوير)
12. [ملاحظات فنية مهمة](#-ملاحظات-فنية-مهمة)

---

## 🏪 نظرة عامة على المشروع

**Afaq Store App** هو تطبيق متجر إلكتروني متكامل يدعم:

- **الموقع العام (Site)**: واجهة تسوق للمستخدمين ببناء Livewire + Blade
- **لوحة التحكم (Admin Panel)**: إدارة كاملة للمتجر عبر Filament 3
- **REST API**: واجهة برمجية للتطبيقات المحمولة عبر Laravel Passport
- **تعدد اللغات**: عربي (افتراضي) + إنجليزي
- **نظام أدوار متعدد**: أدمن، مستخدم، محضّر طلبات

---

## 🔐 نظام المصادقة والأدوار

### الأدوار المتاحة في النظام

المشروع يعتمد على حقل `role_id` في جدول `users` لتحديد دور المستخدم:

| الدور                                       | `role_id` | `type`     | الوصف                  | الصلاحيات                                                                          |
| ------------------------------------------------ | ----------- | ------------ | --------------------------- | ------------------------------------------------------------------------------------------- |
| 🔴**Admin** (مدير النظام)        | `1`       | `admin`    | المدير الرئيسي | وصول كامل لكل شيء + لوحة تحكم Filament                                |
| 🟢**User** (مستخدم عادي)         | `2`       | `user`     | العميل/المشتري | التسوق، الطلبات، المفضلة، العناوين، الملف الشخصي |
| 🟡**Preparer** (محضّر الطلبات) | `3`       | `preparer` | موظف تجهيز         | استلام الطلبات، تجهيزها، اقتراح بدائل للمنتجات     |

### كيف يتم تحديد الأدوار؟

```php
// في app/Models/User.php
public const ADMIN = 1;
public const USER = 2;
public const PREPARER = 3;
```

### من يقدر يدخل لوحة تحكم Filament؟

```php
// في app/Models/User.php
public function canAccessPanel($panel): bool
{
    return in_array($this->role_id, [
        self::ADMIN,  // role_id = 1 فقط
    ]);
}
```

> ⚠️ **ملاحظة**: فقط المستخدمين اللي `role_id = 1` يقدروا يدخلوا لوحة التحكم.

---

## 🔑 حسابات الدخول الافتراضية

### ✅ حساب الأدمن (Admin)

هذا الحساب بيتم إنشاؤه تلقائياً عند تشغيل `php artisan db:seed`:

```
📧 البريد الإلكتروني:  admin@admin.com
🔒 كلمة المرور:       password
🏷️ الدور:             Admin (role_id = 1)
👤 الاسم:             Admin User
```

### ✅ تسجيل حساب مستخدم جديد (User)

يمكنك إنشاء حساب مستخدم عادي عبر:

1. **من الموقع**: اذهب إلى `http://localhost:8000/register`
2. **من الـ API**: `POST /api/v1/auth/register`

### ✅ إنشاء حساب محضّر (Preparer)

المحضّر يتم إنشاؤه من لوحة التحكم الإدارية:

1. ادخل لوحة التحكم بحساب الأدمن
2. اذهب إلى Users Resource
3. أنشئ مستخدم جديد بـ `role_id = 3`

---

## 🖥️ الوصول إلى لوحة تحكم الأدمن

### الرابط

```
http://localhost:8000/admin
```

### خطوات الدخول

1. افتح المتصفح واذهب إلى `http://localhost:8000/admin`
2. هيظهر لك صفحة تسجيل دخول Filament
3. أدخل بيانات الأدمن:
   - **Email**: `admin@admin.com`
   - **Password**: `password`
4. اضغط **Sign in**
5. هيتم توجيهك إلى **Dashboard** الرئيسية

### ماذا ستجد في لوحة التحكم؟

بعد تسجيل الدخول، ستجد في القائمة الجانبية:

| القسم                      | الوظيفة                                                                   |
| ------------------------------- | -------------------------------------------------------------------------------- |
| **Dashboard**             | لوحة البيانات الرئيسية                                       |
| **Products**              | إدارة المنتجات (إضافة، تعديل، حذف)                   |
| **Categories**            | إدارة الأقسام والأقسام الفرعية                        |
| **Orders**                | إدارة الطلبات وتتبع حالاتها                              |
| **Customers**             | إدارة العملاء المسجلين                                       |
| **Users**                 | إدارة المستخدمين والأدوار                                 |
| **Coupons**               | إنشاء وإدارة كوبونات الخصم                                |
| **Sales**                 | إنشاء وإدارة العروض والتخفيضات                        |
| **Weekly Discounts**      | الخصومات الأسبوعية                                              |
| **Blog**                  | إدارة المدونة والمقالات                                     |
| **Advertising / Sliders** | إدارة الإعلانات والسلايدرات                             |
| **Booking**               | إدارة الحجوزات                                                      |
| **Chat Rooms**            | إدارة غرف الدردشة                                                 |
| **Contact Us**            | عرض رسائل اتصل بنا                                                |
| **Notifications**         | إدارة الإشعارات                                                    |
| **Settings**              | إعدادات الموقع العامة                                         |
| **Social Media**          | روابط التواصل الاجتماعي                                     |
| **Static Pages**          | الصفحات الثابتة (من نحن، سياسة الإرجاع، الخ) |

### نظام الصلاحيات في لوحة التحكم

المشروع يستخدم **Filament Shield** لإدارة الصلاحيات:

```bash
# إعداد Shield لأول مرة
php artisan shield:install

# إنشاء صلاحيات لجميع الريسورسات
php artisan shield:generate --all

# إعطاء صلاحيات Super Admin لمستخدم
php artisan shield:super-admin --user=1
```

---

## 🌐 الوصول إلى الموقع العام

### الروابط الرئيسية

| الرابط                            | الوصف                        |
| --------------------------------------- | --------------------------------- |
| `http://localhost:8000/`              | الصفحة الرئيسية     |
| `http://localhost:8000/login`         | تسجيل الدخول           |
| `http://localhost:8000/register`      | التسجيل                    |
| `http://localhost:8000/products`      | صفحة المنتجات         |
| `http://localhost:8000/categories`    | الأقسام                    |
| `http://localhost:8000/sales`         | العروض والتخفيضات |
| `http://localhost:8000/blogs`         | المدونة                    |
| `http://localhost:8000/about-us`      | من نحن                       |
| `http://localhost:8000/contact-us`    | اتصل بنا                   |
| `http://localhost:8000/return-policy` | سياسة الإرجاع         |
| `http://localhost:8000/carts`         | سلة التسوق               |
| `http://localhost:8000/lang/ar`       | تبديل للعربية         |
| `http://localhost:8000/lang/en`       | تبديل للإنجليزية   |

### صفحات المستخدم (تحتاج تسجيل دخول)

| الرابط                                | الوصف                         |
| ------------------------------------------- | ---------------------------------- |
| `http://localhost:8000/user/dashbaord`    | لوحة تحكم المستخدم |
| `http://localhost:8000/user/profile`      | الملف الشخصي            |
| `http://localhost:8000/user/profile/edit` | تعديل الملف الشخصي |
| `http://localhost:8000/user/orders`       | طلباتي                       |
| `http://localhost:8000/user/wishlist`     | المفضلة                     |
| `http://localhost:8000/user/addresses`    | عناويني                     |
| `http://localhost:8000/user/add_address`  | إضافة عنوان              |
| `http://localhost:8000/logout`            | تسجيل الخروج            |

---

## 📡 الوصول إلى الـ API

### Base URL

```
http://localhost:8000/api/v1
```

### المصادقة (Authentication)

الـ API يستخدم **Laravel Passport** (OAuth2 Bearer Token):

#### 1. تسجيل حساب جديد

```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "user@test.com",
    "password": "password",
    "password_confirmation": "password"
  }'
```

#### 2. تسجيل الدخول والحصول على Token

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@admin.com",
    "password": "password"
  }'
```

**الاستجابة ستحتوي على:**

```json
{
  "token": "eyJ0eXAiOiJKV1Qi...",
  "user": { ... }
}
```

#### 3. استخدام الـ Token في الطلبات المحمية

```bash
curl -X GET http://localhost:8000/api/v1/auth/profile \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

### الـ Endpoints العامة (بدون مصادقة)

```
GET  /api/v1/get_categories         # الأقسام
GET  /api/v1/get_products            # المنتجات
GET  /api/v1/search_products         # بحث المنتجات
GET  /api/v1/filter_products         # فلترة المنتجات
GET  /api/v1/show_product/{id}       # تفاصيل منتج
GET  /api/v1/get_offers              # العروض
GET  /api/v1/weekly_discount         # الخصم الأسبوعي
GET  /api/v1/about_us                # من نحن
POST /api/v1/contact_us              # اتصل بنا
GET  /api/v1/return_policy           # سياسة الإرجاع
GET  /api/v1/sliders                 # السلايدرات
GET  /api/v1/active_coupons          # الكوبونات النشطة
POST /api/v1/validate_coupon         # التحقق من كوبون
```

### الـ Endpoints المحمية (تحتاج Bearer Token)

```
# الملف الشخصي
POST /api/v1/update_profile          # تعديل الملف الشخصي
POST /api/v1/update_location         # تحديث الموقع
POST /api/v1/update_password         # تغيير كلمة المرور

# الطلبات
POST /api/v1/save_order              # إنشاء طلب
GET  /api/v1/orders                  # طلباتي
GET  /api/v1/orders/{id}             # تفاصيل طلب

# المفضلة
POST /api/v1/toggle_favorite         # تبديل المفضلة
GET  /api/v1/get_favorites           # المنتجات المفضلة

# العناوين
GET  /api/v1/addresses               # عناويني
POST /api/v1/addresses               # إضافة عنوان
DEL  /api/v1/addresses/{id}          # حذف عنوان

# الإشعارات
GET  /api/v1/notifications           # الإشعارات
GET  /api/v1/notifications/unread-count  # عدد الغير مقروءة

# المحضّر (Preparer)
GET  /api/v1/available-orders                    # الطلبات المتاحة
POST /api/v1/orders/{id}/start-preparation       # بدء التجهيز
POST /api/v1/orders/{id}/complete-preparation    # إنهاء التجهيز
POST /api/v1/orders/{id}/propose-alternatives    # اقتراح بدائل
POST /api/v1/orders/{type}/{id}                  # إجراء على طلب
```

---

## 🛡️ Auth Guards

المشروع يستخدم 3 guards مختلفة للمصادقة:

| Guard    | Driver   | الاستخدام                             |
| -------- | -------- | ---------------------------------------------- |
| `web`  | Session  | لوحة تحكم Filament (الأدمن)      |
| `site` | Session  | الموقع العام (التسوق)         |
| `api`  | Passport | REST API (التطبيقات المحمولة) |

### كيف يعمل الفصل بين Guards؟

- **لوحة التحكم** (`/admin`): تستخدم guard `web` وبتتحقق من `canAccessPanel()` → يعني لازم `role_id = 1`
- **الموقع** (`/login`, `/register`): يستخدم guard `site` → أي مستخدم يقدر يسجل ويدخل
- **الـ API** (`/api/v1/...`): يستخدم guard `api` عبر Passport Bearer Token

---

## 📦 تفاصيل الموديولات

### 1. Admin Module (لوحة التحكم)

- **المسار**: `Modules/Admin/`
- **التقنية**: Filament 3 + Filament Shield
- **الريسورسات**: 20 ريسورس لإدارة كل أجزاء المتجر
- **الوصول**: `/admin` (يحتاج حساب أدمن)

### 2. API Module (واجهة التطبيقات)

- **المسار**: `Modules/Api/`
- **التقنية**: Laravel Passport + REST Controllers
- **الكونترولرات**: 12 كونترولر
- **الوصول**: `/api/v1/...` (بعضها يحتاج Bearer Token)
- **المصادقة**: OAuth2 عبر Passport

### 3. Site Module (الموقع العام)

- **المسار**: `Modules/Site/`
- **التقنية**: Livewire + Blade + Controllers
- **الكونترولرات**: 7 كونترولر
- **الوصول**: `/` (الصفحة الرئيسية)
- **المصادقة**: Session عبر guard `site`

---

## 🛡️ نظام الصلاحيات (Filament Shield)

المشروع يستخدم `bezhansalleh/filament-shield` مع `spatie/laravel-permission` لإدارة الصلاحيات في لوحة التحكم.

### إعداد الصلاحيات

```bash
# تثبيت Shield وإنشاء دور Super Admin
php artisan shield:install

# إنشاء صلاحيات لكل الريسورسات تلقائياً
php artisan shield:generate --all

# تعيين مستخدم كـ Super Admin
php artisan shield:super-admin --user=1
```

### أنواع الصلاحيات لكل ريسورس

لكل ريسورس في Filament يتم إنشاء الصلاحيات التالية:

- `view_any_[resource]` - عرض القائمة
- `view_[resource]` - عرض التفاصيل
- `create_[resource]` - إنشاء
- `update_[resource]` - تعديل
- `delete_[resource]` - حذف
- `delete_any_[resource]` - حذف متعدد
- `force_delete_[resource]` - حذف نهائي
- `force_delete_any_[resource]` - حذف نهائي متعدد
- `restore_[resource]` - استعادة
- `restore_any_[resource]` - استعادة متعددة
- `reorder_[resource]` - إعادة ترتيب

---

## 🌱 إدارة البيانات التجريبية (Seeders)

### تشغيل جميع الـ Seeders

```bash
php artisan db:seed
```

### الـ Seeders المتوفرة

| الـ Seeder         | الوصف                                          | الترتيب |
| --------------------- | --------------------------------------------------- | -------------- |
| `UserSeeder`        | إنشاء حساب الأدمن الافتراضي | 1              |
| `SocialMediaSeeder` | روابط التواصل الاجتماعي        | 2              |
| `SettingMsSeeder`   | إعدادات الموقع                         | 3              |
| `StaticPageSeeder`  | الصفحات الثابتة                       | 4              |
| `CategoriesSeeder`  | الأقسام والأقسام الفرعية      | 5              |
| `ProductsSeeder`    | المنتجات التجريبية                 | 6              |
| `CouponsSeeder`     | كوبونات الخصم                           | 7              |
| `SaleSeeder`        | العروض والتخفيضات                   | 8              |

### Seeders إضافية (غير مشمولة في DatabaseSeeder)

يمكنك تشغيلها يدوياً:

```bash
php artisan db:seed --class=AboutSeeder
php artisan db:seed --class=BlogSeeder
php artisan db:seed --class=BlogTagSeeder
php artisan db:seed --class=BlogCommentSeeder
php artisan db:seed --class=BrandsSeeder
php artisan db:seed --class=CounterSeeder
php artisan db:seed --class=ReturnPolicySeeder
php artisan db:seed --class=ServiceSeeder
php artisan db:seed --class=SubCategorySeeder
php artisan db:seed --class=WeeklyDiscountSeeder
php artisan db:seed --class=WhyWeBestSeeder
```

---

## ⚙️ إعداد بيئة التطوير

### 1. إعداد قاعدة البيانات

**SQLite (افتراضي)**:

```env
DB_CONNECTION=sqlite
```

الملف: `database/database.sqlite`

**MySQL (بديل)**:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=afaq_store
DB_USERNAME=root
DB_PASSWORD=
```

### 2. إعداد Passport للـ API

```bash
php artisan passport:install
php artisan passport:keys
```

### 3. إعداد OneSignal (اختياري)

في ملف `config/onesignal.php`:

```php
return [
    'appId' => env('ONESIGNAL_APP_ID'),
    'reset_api_key' => env('ONESIGNAL_REST_API_KEY'),
    'send_2android' => true,
    'send_2ios' => true,
];
```

### 4. تشغيل المشروع

```bash
# الطريقة السريعة (الكل مع بعض)
composer dev

# أو يدوياً
php artisan serve          # السيرفر على http://localhost:8000
npm run dev                # Vite لبناء الـ Assets
php artisan queue:listen   # معالج الـ Queue
```

### 5. أوامر مفيدة

```bash
# مسح الـ Cache
php artisan optimize:clear

# إعادة بناء الـ Autoload
composer dump-autoload

# تشغيل الـ Migrations
php artisan migrate

# التراجع عن آخر Migration
php artisan migrate:rollback

# إعادة بناء قاعدة البيانات من الصفر
php artisan migrate:fresh --seed

# عرض الـ Routes
php artisan route:list
```

---

## ⚠️ ملاحظات فنية مهمة

### 1. هيكل المستخدم

- جدول `users` يحتوي على حقل `role_id` لتحديد الدور
- حقل `type` يحدد نوع المستخدم (`admin`, `user`, `preparer`)
- حقل `status` يحدد حالة المستخدم (`pending`, `needs_review`, `active`, `suspended`, `banned`)
- حقل `is_active` يحدد إذا المستخدم نشط أم لا
- المستخدم يدعم الـ Soft Delete (الحذف المؤقت)

### 2. تعدد اللغات

- اللغة الافتراضية: **العربية** (`ar`)
- الموديلات المترجمة تستخدم Astrotomic Translatable مع جداول `_translations`
- تبديل اللغة عبر: `GET /lang/{ar|en}` (يحفظ في Session + Cookie)

### 3. رفع الملفات

- المشروع يستخدم **Spatie Media Library** لإدارة الملفات
- الصور تُحفظ في `storage/app/public/`
- لا تنسى تشغيل: `php artisan storage:link`

### 4. الإشعارات

- إشعارات داخل التطبيق عبر جدول `notifications`
- إشعارات Push عبر **OneSignal** (اختياري)

### 5. BigBlueButton (اختياري)

- المشروع يدعم غرف الاجتماعات عبر BigBlueButton
- الإعدادات في `config/bigbluebutton.php`

---

## 📞 الدعم

لأي استفسارات أو مشاكل:

1. افتح Issue في GitHub
2. راجع التوثيق في مجلد `docs/`
3. تفقد الـ Logs في `storage/logs/laravel.log`

---

> 📅 آخر تحديث: يونيو 2026
