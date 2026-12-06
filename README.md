# نظام إدارة صالون الحلاقة

نظام ويب لإدارة أعمال صالون الحلاقة، مبني باستخدام Laravel 10 وFilament 3. يوفر لوحة تحكم إدارية سهلة لإدارة العملاء والخدمات والحجوزات والمدفوعات، مع دعم طباعة إيصالات نقاط البيع عبر مكتبة ESC/POS.

## الميزات

- إدارة بيانات العملاء وأرقام الهواتف والملاحظات.
- إدارة الخدمات والأسعار ومدد تقديم الخدمة والوصف.
- إنشاء الحجوزات وربطها بالعميل والخدمة وتحديد وقت البداية والانتهاء والحالة والملاحظات.
- تسجيل المدفوعات وتحديد المبلغ وطريقة الدفع والحالة ووقت الدفع.
- لوحة تحكم إدارية عبر Filament على المسار `/admin`.
- إحصاءات للحجوزات والمدفوعات والخدمات والعملاء.
- واجهة مبنية بواسطة Vite وLaravel.

## التقنيات المستخدمة

- PHP 8.1 أو أحدث
- Laravel 10
- Filament 3
- MySQL أو MariaDB
- Blade وLivewire
- Vite
- PHPUnit
- مكتبة `mike42/escpos-php`

## متطلبات التشغيل

- Laragon أو بيئة PHP مماثلة
- Composer
- Node.js وnpm
- خادم قاعدة بيانات MySQL أو MariaDB

## التثبيت والتشغيل

نفّذ الأوامر التالية من مجلد المشروع:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

أنشئ قاعدة بيانات، ثم حدّث إعدادات الاتصال في ملف `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=اسم_قاعدة_البيانات
DB_USERNAME=root
DB_PASSWORD=
```

شغّل هجرات قاعدة البيانات:

```bash
php artisan migrate
```

أنشئ مستخدمًا إداريا للدخول إلى لوحة التحكم:

```bash
php artisan make:filament-user
```

شغّل خادم Laravel وبناء ملفات الواجهة:

```bash
php artisan serve
npm run dev
```

افتح لوحة الإدارة من:

```text
http://localhost:8000/admin
```

لبناء ملفات الواجهة للإنتاج:

```bash
npm run build
```

## الاختبارات

لتشغيل اختبارات المشروع:

```bash
php artisan test
```

أو:

```bash
vendor/bin/phpunit
```
