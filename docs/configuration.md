# Konfiguratsiya

Muhit qiymatlari `getenv()` orqali o‘qiladi. `.env` hujjat va lokal namuna vazifasini bajaradi; avtomatik loader mavjud emas. PHP-FPM’da environment eksporti va `clear_env` xatti-harakatini hosting sozlamalarida tekshiring.

Webhook uchun token, musbat admin ID va bo‘sh bo‘lmagan secret shart. Valyuta API bo‘sh kalit bilan ochilmaydi. AI va rates endpoint bo‘sh bo‘lsa yordamchilar `{}` qaytaradi. Secret qiymatlarni `phpinfo()` yoki log orqali ko‘rsatmang.
