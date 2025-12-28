# SeenStore - دليل التشغيل السريع

## ⚠️ مهم جداً: كيفية فتح الموقع

### ❌ خطأ - لا تفعل هذا:
```
C:\xampp\htdocs\seenstore\index.html  (فتح مباشر من File Explorer)
```

### ✅ صحيح - افعل هذا:
```
http://localhost/seenstore/index.html
```

## المشكلة الحالية:

إذا رأيت خطأ:
```
Cross-Origin Request Blocked: The Same Origin Policy disallows reading the remote resource at file:///
```

**السبب:** أنت تفتح الملفات مباشرة من File System بدلاً من HTTP Server.

## الحل:

### الخطوة 1: تأكد من تشغيل XAMPP
1. افتح XAMPP Control Panel
2. تأكد من أن **Apache** يعمل (يجب أن يكون أخضر)
3. تأكد من أن **MySQL** يعمل (يجب أن يكون أخضر)

### الخطوة 2: افتح الموقع من المتصفح
**لا تفتح الملفات مباشرة!** بدلاً من ذلك:

1. افتح المتصفح (Chrome, Firefox, Edge)
2. اكتب في شريط العنوان:
   ```
   http://localhost/seenstore/
   ```
   أو
   ```
   http://localhost/seenstore/index.html
   ```

### الخطوة 3: إعداد قاعدة البيانات
افتح في المتصفح:
```
http://localhost/seenstore/setup_database.php
```

### الخطوة 4: التحقق من كل شيء
افتح:
```
http://localhost/seenstore/debug.php
```

## روابط مهمة:

- **الصفحة الرئيسية:** `http://localhost/seenstore/index.html`
- **المنتجات:** `http://localhost/seenstore/products.html`
- **تسجيل الدخول:** `http://localhost/seenstore/login.html`
- **Debug:** `http://localhost/seenstore/debug.php`
- **Setup Database:** `http://localhost/seenstore/setup_database.php`

## ملاحظات:

1. **يجب دائماً استخدام `http://localhost/`** وليس `file:///`
2. إذا لم يعمل `localhost`، جرب `127.0.0.1`
3. تأكد من أن Apache يعمل في XAMPP
4. تأكد من أن MySQL يعمل في XAMPP

## إذا استمرت المشكلة:

1. افتح `http://localhost/seenstore/debug.php`
2. أرسل لي النتيجة
3. افتح Console (F12) في المتصفح
4. أرسل لي الأخطاء

---

**تذكر:** دائماً استخدم `http://localhost/seenstore/` وليس فتح الملفات مباشرة!




