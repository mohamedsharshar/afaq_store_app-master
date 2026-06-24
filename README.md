<p align="center">
  <h1 align="center">🛒 Afaq Store App</h1>
  <p align="center">
    منصة متجر إلكتروني متكاملة مبنية بـ Laravel 12 + Filament 3 + Livewire
    <br />
    <strong>A Full-Featured E-Commerce Platform</strong>
  </p>
</p>

---

## 📋 نظرة عامة | Overview

**Afaq Store** هو تطبيق متجر إلكتروني شامل يدعم اللغة العربية والإنجليزية، مبني على بنية **Modular Architecture** باستخدام `nwidart/laravel-modules`. يتضمن لوحة تحكم إدارية قوية عبر **Filament 3**، وواجهة موقع عامة بـ **Livewire**، و**REST API** كامل للتطبيقات المحمولة عبر **Laravel Passport**.

---

## ⚡ التقنيات المستخدمة | Tech Stack

| التقنية                    | الإصدار | الوصف                                     |
| --------------------------------- | -------------- | ---------------------------------------------- |
| **PHP**                     | ^8.2           | لغة البرمجة الأساسية         |
| **Laravel**                 | 12.x           | إطار العمل الخلفي               |
| **Filament**                | 3.x            | لوحة التحكم الإدارية         |
| **Livewire**                | 3.x            | مكونات تفاعلية للواجهة     |
| **Laravel Modules**         | 12.x           | البنية المعيارية (Modular)      |
| **Laravel Passport**        | *              | مصادقة API عبر OAuth2                 |
| **Spatie Permission**       | 6.x            | إدارة الأدوار والصلاحيات |
| **Filament Shield**         | 3.x            | صلاحيات لوحة التحكم           |
| **Spatie Media Library**    | 11.x           | إدارة الملفات والوسائط     |
| **Astrotomic Translatable** | 11.x           | دعم تعدد اللغات                   |
| **Tailwind CSS**            | 3.x            | تصميم الواجهة                      |
| **Vite**                    | 8.x            | بناء الـ Assets                         |
| **SQLite**                  | -              | قاعدة البيانات (افتراضي)   |

---

## 🏗️ البنية المعيارية | Modular Architecture

المشروع مبني على 3 موديولات رئيسية:

```
Modules/
├── Admin/          # لوحة التحكم الإدارية (Filament 3)
│   ├── Filament/
│   │   ├── Resources/    # 20 ريسورس (منتجات، طلبات، عملاء، الخ)
│   │   ├── Clusters/     # تجميع الريسورسات
│   │   └── AdminPlugin.php
│   ├── Database/
│   ├── Policies/
│   └── Routes/
│
├── Api/            # REST API للموبايل (Passport OAuth2)
│   ├── Http/
│   │   └── Controllers/  # 12 كونترولر
│   └── Routes/
│       └── api.php       # جميع الـ API endpoints
│
└── Site/           # الموقع العام (Livewire + Blade)
    ├── Http/
    │   └── Controllers/  # 7 كونترولر
    ├── Livewire/
    │   └── Site/         # مكونات Livewire
    └── Routes/
        └── web.php       # روابط الموقع
```

---

## 📦 Filament Admin Resources

لوحة التحكم تحتوي على الريسورسات التالية:

| الريسورس                | الوصف                                                |
| ------------------------------- | --------------------------------------------------------- |
| `ProductResource`             | إدارة المنتجات (متعدد اللغات)     |
| `CategoryResource`            | إدارة الأقسام والأقسام الفرعية |
| `OrdersResource`              | إدارة الطلبات والحالات                |
| `CustomersResource`           | إدارة العملاء                                 |
| `UserResource`                | إدارة المستخدمين                           |
| `CouponResource`              | إدارة كوبونات الخصم                      |
| `SaleResource`                | إدارة العروض والتخفيضات              |
| `WeeklyDiscountResource`      | خصومات أسبوعية                               |
| `BlogResource`                | إدارة المدونة                                 |
| `AdvertisingResource`         | إدارة الإعلانات والسلايدر          |
| `SlidersResource`             | إدارة السلايدرات                           |
| `BookingResource`             | إدارة الحجوزات                               |
| `ChatRoomResource`            | إدارة غرف الدردشة                          |
| `ContactUsResource`           | رسائل اتصل بنا                                |
| `NotifcationMessagesResource` | إدارة الإشعارات                             |
| `SettingMsResource`           | إعدادات الموقع                               |
| `SocialMediaResource`         | روابط التواصل الاجتماعي              |
| `StaticPageResource`          | الصفحات الثابتة                             |
| `ArtMinResource`              | الأقسام الإدارية                           |
| `PurchasesResource`           | المشتريات                                        |

---

## 🔐 نظام الأدوار | Roles System

| الدور                      | `role_id` | الصلاحيات                                                       |
| ------------------------------- | ----------- | ------------------------------------------------------------------------ |
| **Admin** (مدير)      | `1`       | الوصول الكامل + لوحة تحكم Filament                   |
| **User** (مستخدم)   | `2`       | التسوق، الطلبات، المفضلة، الملف الشخصي |
| **Preparer** (محضّر) | `3`       | تجهيز الطلبات، اقتراح البدائل                  |

---

## 🚀 التثبيت والإعداد | Installation

### المتطلبات الأساسية

- PHP >= 8.2
- Composer
- Node.js & NPM
- SQLite (أو MySQL/PostgreSQL)

### خطوات التثبيت

```bash
# 1. استنساخ المشروع
git clone <repository-url> afaq-store
cd afaq-store

# 2. تثبيت حزم PHP
composer install

# 3. تثبيت حزم JavaScript
npm install

# 4. نسخ ملف البيئة
cp .env.example .env

# 5. إنشاء مفتاح التطبيق
php artisan key:generate

# 6. إنشاء ملف قاعدة البيانات (SQLite)
touch database/database.sqlite

# 7. تشغيل الـ Migrations
php artisan migrate

# 8. تشغيل الـ Seeders (بيانات تجريبية + حساب الأدمن)
php artisan db:seed

# 9. إعداد Passport
php artisan passport:install

# 10. إعداد صلاحيات Filament Shield
php artisan shield:install

# 11. بناء الـ Assets
npm run build
```

### تشغيل المشروع

```bash
# تشغيل السيرفر + Queue + Vite معاً
composer dev

# أو تشغيل كل واحد على حدة
php artisan serve          # السيرفر http://localhost:8000
npm run dev                # Vite dev server
php artisan queue:listen   # معالج الـ Queue
```

---

## 🌐 الروابط الرئيسية | Main URLs

| الرابط                         | الوصف                                 |
| ------------------------------------ | ------------------------------------------ |
| `http://localhost:8000/`           | الصفحة الرئيسية للموقع |
| `http://localhost:8000/admin`      | لوحة التحكم (Filament)           |
| `http://localhost:8000/login`      | تسجيل الدخول (الموقع)     |
| `http://localhost:8000/register`   | التسجيل (الموقع)              |
| `http://localhost:8000/api/v1/...` | REST API                                   |

---

## 🔑 حسابات الدخول الافتراضية | Default Accounts

> ⚠️ **تنبيه**: هذه حسابات تجريبية. يرجى تغيير كلمات المرور في بيئة الإنتاج.

### حساب الأدمن (لوحة التحكم)

```
Email:    admin@admin.com
Password: password
URL:      http://localhost:8000/admin
```

---

## 📡 REST API

الـ API متاح على المسار `/api/v1/` ويستخدم **Laravel Passport** للمصادقة.

### Endpoints الرئيسية

<details>
<summary>🔓 المصادقة (Auth)</summary>

| Method | Endpoint                  | الوصف                   |
| ------ | ------------------------- | ---------------------------- |
| POST   | `/api/v1/auth/register` | تسجيل حساب جديد |
| POST   | `/api/v1/auth/login`    | تسجيل الدخول      |
| GET    | `/api/v1/auth/profile`  | الملف الشخصي 🔒   |
| POST   | `/api/v1/auth/logout`   | تسجيل الخروج 🔒   |

</details>

<details>
<summary>📦 المنتجات (Products)</summary>

| Method | Endpoint                      | الوصف                  |
| ------ | ----------------------------- | --------------------------- |
| GET    | `/api/v1/get_products`      | جميع المنتجات   |
| GET    | `/api/v1/search_products`   | بحث المنتجات     |
| GET    | `/api/v1/filter_products`   | فلترة المنتجات |
| GET    | `/api/v1/show_product/{id}` | تفاصيل منتج       |
| GET    | `/api/v1/weekly_discount`   | الخصم الأسبوعي |

</details>

<details>
<summary>📂 الأقسام (Categories)</summary>

| Method | Endpoint                               | الوصف              |
| ------ | -------------------------------------- | ----------------------- |
| GET    | `/api/v1/get_categories/{id?}`       | الأقسام          |
| GET    | `/api/v1/categories/show/{id}`       | تفاصيل قسم     |
| GET    | `/api/v1/get_category_products/{id}` | منتجات القسم |

</details>

<details>
<summary>🛒 الطلبات (Orders) 🔒</summary>

| Method | Endpoint                | الوصف              |
| ------ | ----------------------- | ----------------------- |
| POST   | `/api/v1/save_order`  | حفظ طلب جديد  |
| GET    | `/api/v1/orders`      | جميع الطلبات |
| GET    | `/api/v1/orders/{id}` | تفاصيل طلب     |

</details>

<details>
<summary>💝 المفضلة (Favorites) 🔒</summary>

| Method | Endpoint                    | الوصف                      |
| ------ | --------------------------- | ------------------------------- |
| POST   | `/api/v1/toggle_favorite` | تبديل المفضلة       |
| GET    | `/api/v1/get_favorites`   | المنتجات المفضلة |

</details>

<details>
<summary>🏠 العناوين (Addresses) 🔒</summary>

| Method | Endpoint                   | الوصف            |
| ------ | -------------------------- | --------------------- |
| GET    | `/api/v1/addresses`      | العناوين      |
| POST   | `/api/v1/addresses`      | إضافة عنوان |
| DELETE | `/api/v1/addresses/{id}` | حذف عنوان     |

</details>

<details>
<summary>🎫 الكوبونات (Coupons)</summary>

| Method | Endpoint                    | الوصف                      |
| ------ | --------------------------- | ------------------------------- |
| POST   | `/api/v1/validate_coupon` | التحقق من كوبون    |
| GET    | `/api/v1/active_coupons`  | الكوبونات النشطة |

</details>

<details>
<summary>📄 الصفحات الثابتة (Static Pages)</summary>

| Method | Endpoint                  | الوصف                |
| ------ | ------------------------- | ------------------------- |
| GET    | `/api/v1/about_us`      | من نحن               |
| POST   | `/api/v1/contact_us`    | اتصل بنا           |
| GET    | `/api/v1/return_policy` | سياسة الإرجاع |
| GET    | `/api/v1/sliders`       | السلايدرات      |

</details>

<details>
<summary>👷 المحضّر (Preparer) 🔒</summary>

| Method | Endpoint                                     | الوصف                    |
| ------ | -------------------------------------------- | ----------------------------- |
| GET    | `/api/v1/available-orders`                 | الطلبات المتاحة |
| POST   | `/api/v1/orders/{id}/start-preparation`    | بدء التجهيز         |
| POST   | `/api/v1/orders/{id}/complete-preparation` | إنهاء التجهيز     |
| POST   | `/api/v1/orders/{id}/propose-alternatives` | اقتراح بدائل       |

</details>

> 🔒 = يحتاج مصادقة (Bearer Token عبر Passport)

---

## 🌍 دعم اللغات | Localization

المشروع يدعم لغتين:

- 🇸🇦 **العربية** (اللغة الافتراضية)
- 🇬🇧 **الإنجليزية**

تبديل اللغة: `GET /lang/{ar|en}`

الموديلات المترجمة تستخدم **Astrotomic Translatable**:

- المنتجات (`Product`)
- الأقسام (`Category`)
- العروض (`Sale`)
- المدونة (`Blog`)
- الإعلانات (`Advertising`)
- إعدادات الموقع (`SettingMs`)

---

## 🗃️ هيكل قاعدة البيانات | Database

المشروع يستخدم **SQLite** افتراضياً (يمكن التحويل لـ MySQL). يحتوي على **57 migration** تشمل:

### الجداول الرئيسية

- `users` - المستخدمين (admin, user, preparer)
- `products` + `product_translations` - المنتجات
- `categories` + `category_translations` - الأقسام
- `orders` + `order_items` - الطلبات
- `coupons` + `coupon_user` - الكوبونات
- `sales` + `product_sale` - العروض
- `blogs` + `blog_tags` + `blog_comments` - المدونة
- `carts` - سلة التسوق
- `favorites` - المفضلة
- `user_addresses` - عناوين المستخدمين
- `notifications` - الإشعارات
- `companies` + `company_details` - الشركات
- `weekly_discount` + `weekly_discount_items` - الخصومات الأسبوعية
- `advertisings` - الإعلانات
- `static_pages` - الصفحات الثابتة
- `setting_ms` - إعدادات الموقع
- `socials` - روابط التواصل الاجتماعي

---

## 🧪 الاختبار | Testing

```bash
# تشغيل الاختبارات
php artisan test

# أو باستخدام Pest
./vendor/bin/pest
```

---

## 📁 هيكل المشروع | Project Structure

```
afaq_store_app/
├── app/
│   ├── Helpers/          # دوال مساعدة (Ms_helper.php)
│   ├── Http/             # Controllers, Middleware
│   ├── Models/           # 40 موديل
│   ├── Policies/         # سياسات الصلاحيات
│   ├── Providers/
│   │   └── Filament/     # AdminPanelProvider
│   ├── Services/         # خدمات الأعمال
│   ├── Traits/           # Traits مشتركة
│   └── View/             # View Components
├── Modules/
│   ├── Admin/            # لوحة التحكم
│   ├── Api/              # REST API
│   └── Site/             # الموقع العام
├── config/               # إعدادات التطبيق
├── database/
│   ├── migrations/       # 57 migration
│   ├── seeders/          # 20 seeder
│   └── database.sqlite   # قاعدة البيانات
├── lang/
│   ├── ar/               # ترجمات عربية
│   └── en/               # ترجمات إنجليزية
├── public/               # الملفات العامة
├── resources/            # Views, CSS, JS
├── routes/               # الروابط الرئيسية
├── storage/              # ملفات التخزين
└── tests/                # الاختبارات
```

---

## 🤝 المساهمة | Contributing

1. Fork المشروع
2. أنشئ Branch جديد (`git checkout -b feature/amazing-feature`)
3. Commit التعديلات (`git commit -m 'Add amazing feature'`)
4. Push إلى الـ Branch (`git push origin feature/amazing-feature`)
5. افتح Pull Request

---

## 📄 الرخصة | License

هذا المشروع مرخص تحت رخصة MIT - راجع ملف [LICENSE](LICENSE) للتفاصيل.

---

<p align="center">
  صنع بـ ❤️ باستخدام Laravel 12 + Filament 3
</p>
