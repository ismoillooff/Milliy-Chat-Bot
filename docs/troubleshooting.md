# Muammolar va yechimlar

| Belgisi | Tekshiruv |
|---|---|
| Webhook 403 | Telegram `secret_token` va `WEBHOOK_SECRET` aynan mosmi, proksi headerni saqlayaptimi? |
| Bot konfiguratsiyasi 503 | Token va musbat admin ID PHP-FPM muhitiga uzatilganmi? |
| Baza xatosi | mysqli mavjudmi, DB_SERVER va kirish huquqlari to‘g‘rimi, baza yaratilganmi? |
| Jadval allaqachon mavjud | Boshlang‘ich ikki jadval repeatable; dinamik `akk` jadvali uchun alohida migratsiya kerak bo‘lishi mumkin. |
| AI javobsiz | AI_ENDPOINT sozlanganmi, HTTPSmi va JSON `message` qaytaryaptimi? |
| Valyuta 403 | RATES_API_KEY bot va adapter tomonida bir xilmi? |
| Valyuta 502 | Provayder javobi va allow_url_fopen sozlamasini tekshiring. |
| Business javob yo‘q | Bot akkauntga ulanganmi, huquqlari va update turlari ruxsat etilganmi? |
| PHP warning | Legacy handler ayrim update maydonlarini mavjud deb oladi; tegishli null tekshiruvini qo‘shing. |

Loglarni ulashishdan oldin token, private URL parametrlari, foydalanuvchi matni va to‘lov identifikatorlarini yashiring. Batafsil qolgan cheklovlar: [limitations.md](limitations.md).
