# UrbanFit

متجر إلكتروني (E-commerce) لبيع الأحذية، مبني بـ Laravel، فيه واجهة للزبائن للتصفح والشراء، ولوحة تحكم كاملة للأدمن لإدارة المتجر.

## فكرة المشروع

UrbanFit منصة بيع أحذية أونلاين: الزبون بيتصفح المنتجات حسب التصنيف، يضيفها للسلة (مع اختيار المقاس والكمية)، يطبق كوبون خصم، ويكمل الطلب. الأدمن من جهته إله لوحة تحكم منفصلة (`/dashboard`) لإدارة المنتجات والتصنيفات والطلبات والكوبونات ومتابعة العملاء.

## التقنيات المستخدمة

- **Backend:** PHP 8.2+ / Laravel 12
- **Frontend:** Blade Templates + CSS (بدون فرونت إند فريمورك)، Vite + Tailwind CSS 4 لأدوات البناء
- **Database:** Eloquent ORM (افتراضياً SQLite حسب `.env.example`، وقابل للتبديل لأي قاعدة بيانات يدعمها Laravel)
- **المصادقة (Auth):** تسجيل دخول/تسجيل عادي + تسجيل دخول عبر Google (Laravel Socialite)
- **مكتبات واجهة:** Font Awesome (أيقونات)، AOS (أنيميشن ظهور العناصر)، Chart.js (رسوم بيانية بلوحة تحكم الأدمن)
- **أدوات تطوير:** Laravel Pint (تنسيق كود)، Pail (لوجات لحظية)، Sail، PHPUnit للاختبارات

## البنية العامة

المشروع مقسوم لواجهتين رئيسيتين تحت `app/Http/Controllers`:

### 1. واجهة الزبون (`Controllers/User`)
- `landingController` — الصفحة الرئيسية
- `shopController` — صفحة تصفح المنتجات
- `UserProductController` — عرض تفاصيل منتج
- `cartController` — إدارة سلة المشتريات (إضافة/حذف/تفريغ، تطبيق كوبون)
- `orderController` — إنشاء ومتابعة الطلبات
- `profileController` — تعديل بيانات الحساب وكلمة المرور

### 2. لوحة تحكم الأدمن (`Controllers/Admin`)
- `dasboardController` — الصفحة الرئيسية للوحة التحكم (إحصائيات عامة)
- `productController` — CRUD كامل للمنتجات
- `categoryController` — CRUD للتصنيفات
- `couponController` — CRUD لكوبونات الخصم
- `adminOrderController` — عرض الطلبات وتحديث حالتها (قيد المراجعة / مقبول / مرفوض / مرجع)
- `customerController` — عرض قائمة العملاء وتفاصيل كل عميل (عدد الطلبات، عدد المنتجات المشتراة، إجمالي المشتريات — محسوبة مباشرة عبر علاقات Eloquent بدون تخزين أعمدة إضافية)

لوحة الأدمن محمية بـ middleware مزدوج: `auth` + `admin` (يتحقق من عمود `role` بجدول `users`، القيم الممكنة `admin` أو `user`).

## نماذج البيانات (Models) الأساسية

| Model | الوصف |
|---|---|
| `User` | المستخدم (زبون أو أدمن حسب `role`)، إله علاقات `orders`, `cart`, `orderItems` |
| `Product` | المنتج (السعر، الكمية، المقاس، الحالة، مميز أو لا) مرتبط بـ `Category` |
| `ProductImage` | صور إضافية للمنتج |
| `Category` | تصنيف المنتجات |
| `Cart` / `CartItem` | سلة المستخدم ومحتوياتها |
| `Order` / `OrderItem` | الطلب ومحتوياته، مرتبط بكوبون اختياري وعنوان شحن |
| `Coupon` | كوبونات الخصم (نسبة الخصم، حد الاستخدام، عدد مرات الاستخدام) |
| `Brand` | ماركة المنتج |

## التشغيل محلياً

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev   # أو: composer run dev لتشغيل السيرفر + الطابور + اللوجات + Vite مع بعض
```

للدخول على لوحة تحكم الأدمن لازم يكون عند المستخدم `role = admin` بجدول `users`، وبعدها الدخول على مسار `/dashboard`.
