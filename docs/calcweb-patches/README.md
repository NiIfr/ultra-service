# پچ پیشنهادی CalcWeb برای [ultrafact_order]

این فایل‌ها از شاخه محلی `cursor/order-link-shortcode-ca19` کپی شده‌اند (پوش مستقیم به NiIfr/CalcWeb از این محیط ممکن نبود).

اعمال روی افزونه نصب‌شده:

1. `OrderShortcode.php` را در `wp-content/plugins/ultrafact/public/` کپی کنید.
2. در `includes/Plugin.php` بعد از `( new Frontend\Shortcode() )->hooks();` این خط را اضافه کنید:
   `( new Frontend\OrderShortcode() )->hooks();`
3. اختیاری: `Callbacks.php` را با نسخه اینجا جایگزین کنید تا `?ultrafact_result=` به برگه سفارش هدایت شود.
4. استایل‌های `.uf-order*` از `assets/css/frontend.css` نسخه ۱.۳.۰ را ادغام کنید.
5. نسخه افزونه را به ۱.۳.۰ برسانید.

بدون این پچ، قالب اولترا سرویس همچنان کار می‌کند و برای صفحه سفارش fallback نشان می‌دهد.
