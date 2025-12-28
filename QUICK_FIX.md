# حل سريع للمشاكل

## الخطوات السريعة:

### 1. افتح صفحة Debug
```
http://localhost/seenstore/debug.php
```
هذه الصفحة ستخبرك بالضبط ما المشكلة.

### 2. اختبر API مباشرة
```
http://localhost/seenstore/get_products.php
```
يجب أن ترى JSON array للمنتجات.

### 3. اختبر AJAX
```
http://localhost/seenstore/test_ajax.html
```
اضغط على الزر لاختبار AJAX.

### 4. تحقق من قاعدة البيانات
افتح phpMyAdmin:
```
http://localhost/phpmyadmin
```
- تأكد من وجود قاعدة بيانات `seenstore`
- تأكد من وجود جدول `user` (ليس `users`)
- تأكد من وجود جدول `products`
- تأكد من وجود بيانات في جدول `products`

### 5. إذا كانت قاعدة البيانات فارغة:
افتح:
```
http://localhost/seenstore/setup_database.php
```

## المشاكل الشائعة:

### المشكلة: "Products not showing"
**الحل:**
1. افتح Console (F12) وابحث عن أخطاء
2. افتح Network tab وابحث عن طلب `get_products.php`
3. تحقق من Response

### المشكلة: "Register/Login not working"
**الحل:**
1. تأكد من أن الجدول اسمه `user` وليس `users`
2. افتح `debug.php` للتحقق من الاتصال
3. تحقق من Console للأخطاء

### المشكلة: "Database connection failed"
**الحل:**
1. تأكد من أن MySQL يعمل في XAMPP
2. جرب تغيير Port في `db_connect.php` من 3306 إلى 3307 أو العكس
3. تأكد من أن قاعدة البيانات موجودة

## ملفات المساعدة:

- `debug.php` - معلومات شاملة عن النظام
- `check_connection.php` - فحص الاتصال بالتفصيل
- `test_ajax.html` - اختبار AJAX
- `test_simple.php` - اختبار بسيط
- `setup_database.php` - إعداد قاعدة البيانات




