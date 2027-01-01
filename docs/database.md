# Baza tuzilishi

`config.php` `milliy` va `panel` jadvallarini `CREATE TABLE IF NOT EXISTS` bilan yaratadi. Bu mavjud jadval ustunlarini migratsiya qilmaydi.

`milliy`: chat ID, biznes ulanishi, balans, referral, reply/typing/AI bayroqlari, tarif, GPT limitlari, muddat va joriy dialog qadami. `panel`: admin, bot holati, referral miqdori.

`akk<chat_id>` Business ulanishida yaratiladi. Kelajakda umumiy savol-javob jadvali, foydalanuvchi foreign key’i, indekslar va atomik tranzaksiyalar kerak. Charset `utf8mb4`; uzun identifikatorlar va mavjud `varchar(12)` ustunlari mosligi tekshirilsin.
