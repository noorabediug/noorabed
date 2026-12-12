# Chirper | مراجعة مشروع Laravel

المصدر [marcusvbrangel/chirper](https://github.com/marcusvbrangel/chirper/tree/6f6819add5d2aeb07f40950db5fba4e6be34e2c5) بترخيص MIT. يربط User وChirp بعلاقتي hasMany وbelongsTo. يتضمن تسجيل الدخول وواجهات Blade وعمليات إنشاء المنشورات وقراءتها وتعديلها وحذفها وسياسة ملكية.

ابدأ من [جدول النتائج](docs/IMPROVEMENTS.md). التقارير التفصيلية تخص مسار المنشورات في بيئة محلية.

## التشغيل

استعمل PHP 8.3 مع SQLite وmbstring وXML وComposer وNode.js 20 وnpm. اختُبر محليًا على PHP 8.4.28 مع تحذيرات تقادم. من مجلد المشروع في Git Bash أو Linux نفّذ

```bash
composer install
npm ci
npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
```

اضبط DB_CONNECTION على sqlite وDB_DATABASE على المسار المطلق لملف database.sqlite داخل .env ثم شغّل

```bash
php artisan migrate
php vendor/bin/phpunit
php vendor/bin/phpunit docs/evidence/FeedProbeTest.php
php artisan serve --host=127.0.0.1
```

افتح http://127.0.0.1:8000/register ثم انتقل إلى /chirps. تستخدم الاختبارات قاعدة مؤقتة مستقلة. لا تستخدم بيانات حقيقية.

## المصادر وطريقة العمل

استخدم Codex تعليمات SKILL.md كقوائم مراجعة على مرحلتين. ثُبّتت أولاً خارج شجرة التطبيق ثم نُسخت إلى .claude/skills مع التراخيص. لا توجد سكربتات تشغيل ضمن المجلدات الخمسة. طُبقت البنود الملائمة لـ Laravel 10.43 وPHPUnit 10 فقط لأن بعض التعليمات تستهدف Laravel 13. لم يُشغّل ماسح مستقل أو وكيل ثانٍ.

- [Asyraf Hussin](https://github.com/AsyrafHussin/agent-skills/tree/6c9bfb8899adc4c00dd9fc37fcd7952079a944ee/skills) للمراجعة الدفاعية وقاعدة البيانات وجودة الكود والاختبارات.
- [me-shaon](https://github.com/me-shaon/agent-skills/tree/1050eba66de1eb9fc136d3ba19323d163e3a4ffc/skills/frontend-performance-review) لأداء الواجهة.

لإعادة القياس قبل التحسين استنسخ السجل في مجلد مستقل وانتقل إلى adf18b6 الذي يضم أداة القياس والكود الأصلي. بعد الإعداد السابق نفّذ DB_CONNECTION=sqlite DB_DATABASE=:memory: php vendor/bin/phpunit docs/evidence/FeedProbeTest.php في Git Bash. كرر على main وقارن وسيط القيم. تختلف الأرقام حسب الجهاز.
