# Joylashtirish

1. PHP-FPM va MySQL bilan alohida test muhitini tayyorlang.
2. `.env.example` nomlarini hosting yoki pool darajasida kiriting; PHP `.env`ni o‘qimaydi.
3. Veb-serverda faqat `@MilliyChatBot.php` va kerak bo‘lsa `crypto.php`ni oching. `.git`, `.env`, `config.php`, `bootstrap.php`, `tests/`, `docs/`, `users.txt`, `emoji.txt`ni yoping.
4. HTTPS sertifikat va PHP kengaytmalarini tekshiring.
5. Telegram `setWebhook` metodida URL, `secret_token` va `allowed_updates`ni sozlang.
6. `getWebhookInfo` orqali xatolarni tekshiring va test Business oqimini bajaring.

Kerakli update turlari: `message`, `callback_query`, `business_connection`, `business_message`, `edited_business_message`, `deleted_business_messages`, `pre_checkout_query`, `my_chat_member`. Secret header proksi orqali saqlanishi kerak.
