# SeenStore - Setup Instructions

## خطوات الإعداد السريع

### 1. إعداد قاعدة البيانات

#### الطريقة الأولى: استخدام ملف الإعداد التلقائي (موصى به)
1. افتح المتصفح واذهب إلى: `http://localhost/seenstore/setup_database.php`
2. سيتم إنشاء قاعدة البيانات والجداول تلقائياً
3. سيتم إدراج المنتجات التلقائياً

#### الطريقة الثانية: استخدام phpMyAdmin
1. افتح phpMyAdmin: `http://localhost/phpmyadmin`
2. أنشئ قاعدة بيانات جديدة باسم `seenstore`
3. استورد ملف `database_setup.sql` أو نفذ الأوامر يدوياً

### 2. إعداد مستخدم قاعدة البيانات

في phpMyAdmin، نفذ الأوامر التالية:

```sql
CREATE USER IF NOT EXISTS 'app_user'@'localhost' IDENTIFIED BY '123456';
GRANT ALL PRIVILEGES ON seenstore.* TO 'app_user'@'localhost';
FLUSH PRIVILEGES;
```

**ملاحظة:** إذا كان MySQL على port مختلف (مثل 3306 بدلاً من 3307)، قم بتعديل `db_connect.php`:
- غير `127.0.0.1:3307` إلى `127.0.0.1:3306` أو `localhost`

### 3. التحقق من الإعدادات

افتح `http://localhost/seenstore/test_db.php` للتحقق من الاتصال بقاعدة البيانات.

### 4. المشاكل الشائعة وحلولها

#### المشكلة: "Database connection failed"
**الحل:**
- تأكد من أن MySQL يعمل في XAMPP
- تحقق من رقم الـ Port (عادة 3306 أو 3307)
- تأكد من وجود قاعدة البيانات `seenstore`
- تأكد من وجود المستخدم `app_user` مع الصلاحيات المناسبة

#### المشكلة: "Products not showing"
**الحل:**
- تأكد من وجود بيانات في جدول `products`
- افتح `http://localhost/seenstore/get_products.php` للتحقق من البيانات
- تحقق من console المتصفح (F12) للأخطاء

#### المشكلة: "Register/Login not working"
**الحل:**
- تأكد من وجود جدول `users`
- تحقق من أن `register.php` و `login.php` يعملان
- افتح Developer Tools (F12) واذهب إلى Network tab لرؤية الأخطاء

### 5. ملفات مهمة

- `setup_database.php` - إعداد قاعدة البيانات تلقائياً
- `test_db.php` - اختبار الاتصال بقاعدة البيانات
- `database_setup.sql` - ملف SQL لإنشاء قاعدة البيانات يدوياً
- `db_connect.php` - إعدادات الاتصال بقاعدة البيانات

### 6. البنية الأساسية

```
/seenstore
├── index.html          # الصفحة الرئيسية
├── products.html      # صفحة المنتجات
├── login.html         # صفحة تسجيل الدخول
├── register.php       # معالج التسجيل
├── login.php          # معالج تسجيل الدخول
├── get_products.php   # API للمنتجات (JSON)
├── get_products_xml.php # API للمنتجات (XML)
├── db_connect.php     # اتصال قاعدة البيانات
└── setup_database.php # إعداد قاعدة البيانات
```

### 7. اختبار النظام

1. افتح `http://localhost/seenstore/index.html`
2. يجب أن ترى المنتجات
3. جرب التسجيل بحساب جديد
4. جرب تسجيل الدخول
5. جرب إضافة منتج للسلة

---

**ملاحظة:** إذا استمرت المشاكل، تأكد من:
- XAMPP يعمل (Apache + MySQL)
- رقم الـ Port صحيح
- قاعدة البيانات موجودة
- الجداول موجودة وتحتوي على بيانات




