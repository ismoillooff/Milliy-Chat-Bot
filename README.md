<div align="center">

# MILLIY CHAT BOT

### Telegram Business · Avtojavob · AI yordamchi · Stars · Admin panel

**PHP va MySQL asosidagi Telegram Business chatbot loyihasi**

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Telegram](https://img.shields.io/badge/Telegram-Business-26A5E4?logo=telegram&logoColor=white)
![Mode](https://img.shields.io/badge/Mode-webhook-1EB53A)

[Manba kodi](https://github.com/ismoillooff/Milliy-Chat-Bot) · [Dasturchi](https://t.me/ismoillooff) · [Portfolio](https://ismoillooff.uz)

</div>

---


## 📖 Loyiha haqida

**Milliy Chat Bot** Telegram Business akkauntiga ulangan bot orqali savol-javoblar, yordamchi buyruqlar, AI so‘rovlari va foydalanuvchi sozlamalarini boshqaradi. Xabarlar PHP webhook orqali olinadi, holat MySQL’da saqlanadi.

Ushbu repo foydalanuvchi taqdim etgan uchta PHP faylining moslashtirilgan public nashridir. Integratsiyalar, Stars va Business oqimlarining jonli ishlashi alohida sinovdan o‘tkazilishi kerak.


## 🧭 Mundarija

- [Imkoniyatlar](#-imkoniyatlar)
- [Arxitektura](#-arxitektura)
- [Tuzilma](#-tuzilma)
- [Talablar](#-texnologiyalar-va-talablar)
- [O‘rnatish](#-ornatish)
- [Muhit](#️-muhit)
- [Business](#-telegram-business)
- [Buyruqlar](#-buyruqlar)
- [API](#-valyuta-api)
- [Tekshiruv](#-tekshiruv)
- [Aloqa](#-dasturchi)


## ✨ Imkoniyatlar

| Qism | Koddagi vazifa |
|---|---|
| Telegram Business | Ulanish, uzilish va Business xabarlarini qabul qilish |
| Avtojavob | Savol-javob qo‘shish, ko‘rish va tahrirlash |
| AI | Sozlanadigan HTTP provayder orqali yordamchi javoblar |
| Sozlamalar | Reply, typing, AI va akkaunt buyruqlarini yoqish/o‘chirish |
| Xabar hodisalari | Tahrirlangan va o‘chirilgan xabarlarga bildirishnoma |
| Valyuta | Kripto va Markaziy bank kurslari uchun JSON adapter |
| Tarif | Oddiy, yulduzli va VIP holatlari, limit va muddatlar |
| Stars | Invoice, successful_payment va admin refund handlerlari |
| Referral | Taklif havolasi va mukofot sozlamasi |
| Admin | Statistika, bot holati va referral miqdori |


## 🏗 Arxitektura

```text
Telegram → HTTPS webhook → @MilliyChatBot.php
                              ├── bootstrap.php → getenv / HTTPS yordamchilari
                              ├── config.php → MySQL
                              ├── Telegram Bot API (cURL)
                              ├── AI_ENDPOINT (ixtiyoriy)
                              └── RATES_ENDPOINT → crypto.php → kurs provayderlari
```

Alohida framework, ORM yoki navbat tizimi mavjud emas. Asosiy handler tarixiy monolit tuzilmani saqlaydi.


## 📁 Tuzilma

```text
Milliy-Chat-Bot/
├── @MilliyChatBot.php      Asosiy webhook va handlerlar
├── config.php              MySQL ulanishi va boshlang‘ich jadvallar
├── crypto.php              Himoyalangan valyuta JSON adapteri
├── bootstrap.php           Muhit va HTTP yordamchilari
├── .env.example            Muhit namunasi
├── docs/                   Texnik yo‘riqnomalar
├── scripts/                Tekshirish buyruqlari
├── tests/                  Izolyatsiyalangan tekshiruvlar
└── .github/                CI va murojaat shablonlari
```


## 🧰 Texnologiyalar va talablar

| Komponent | Talab |
|---|---|
| PHP | 8.2+ tekshiruv maqsadi; to‘liq runtime mosligi tasdiqlanmagan |
| Kengaytmalar | cURL, mysqli, JSON, OpenSSL |
| Baza | MySQL yoki mos MariaDB, `utf8mb4` |
| Tarmoq | HTTPS webhook, Telegram API’ga chiqish |
| PHP sozlamasi | Ixtiyoriy adapterlar uchun `allow_url_fopen=On` |
| Telegram | Bot tokeni va Business ulanish huquqlari |


## 🚀 O‘rnatish

```bash
git clone https://github.com/ismoillooff/Milliy-Chat-Bot.git
cd Milliy-Chat-Bot
cp .env.example .env
# Qiymatlarni to‘ldiring va server jarayoniga eksport qiling.
bash scripts/lint.sh
php tests/bootstrap_test.php
```

`.env` avtomatik yuklanmaydi. PHP-FPM pool yoki hosting panelida o‘zgaruvchilarni sozlang. Baza va foydalanuvchini oldindan yarating. `config.php` boshlang‘ich jadvallarni yaratadi.


## ⚙️ Muhit

| O‘zgaruvchi | Vazifa |
|---|---|
| `TELEGRAM_BOT_TOKEN` | Bot tokeni |
| `TELEGRAM_ADMIN_ID` | Yagona asosiy admin ID |
| `TELEGRAM_LOG_CHAT_ID` | Diagnostika manzili; bo‘sh bo‘lsa admin |
| `WEBHOOK_SECRET` | Telegram secret header qiymati; majburiy |
| `DB_SERVER`, `DB_USERNAME`, `DB_PASSWORD`, `DB_NAME` | MySQL konfiguratsiyasi |
| `AI_ENDPOINT` | `savol` parametrini oladigan ixtiyoriy HTTPS adapter |
| `RATES_ENDPOINT` | Joylashtirilgan `crypto.php` HTTPS manzili |
| `RATES_API_KEY` | Valyuta adapterining maxfiy kaliti |
| `CRYPTO_PROVIDER_URL` | Mos JSON qaytaradigan kripto provayder |


## 🤖 Telegram Business

Botni Telegram Business sozlamalaridagi chatbotlar bo‘limidan ulang. Asosiy kodda bot username’i `MilliyChatBot`; o‘z botingiz username’iga moslang. Ulanishda `business_connection`, xabarlarda `business_message` ishlatiladi.

Botga beriladigan chat huquqlari va shaxsiy ma’lumotlardan foydalanish chegaralarini hisob egasi belgilashi kerak. [Business oqimi](docs/business.md).


## ⌨️ Buyruqlar

| Qayerda | Buyruqlar |
|---|---|
| Shaxsiy chat | `/start`, `/tarif`, `/stars` |
| Business chat | `.help`, `.ping`, `.info`, `.settings` |
| Avtojavob | `.add_message`, `.saved_messages`, `.auto_messages` |
| Yordamchi | `.ai`, `.gpt`, `.crypto`, `.kurs`, `.emoji`, `.custom`, `.dice` |
| Admin | `/panel`, `/stat`, `/bot_on`, `/bot_off`, `/referal`, `/tqaytarish` |

Ko‘p Business buyruqlari `#` prefiksini ham qabul qiladi. Callback tugmalari ayrim oqimlarni davom ettiradi.


## 💬 Avtojavoblar

Savol va javoblar foydalanuvchiga tegishli `akk<chat_id>` jadvalida saqlanadi. Savol matni bo‘yicha mos yozuvlar qidiriladi; bir nechta javob yuborilishi mumkin. Reply va typing holati bazadagi sozlamalarga bog‘liq.

[Avtojavoblar bo‘yicha batafsil](docs/autoreplies.md).


## 🧠 AI integratsiyasi

AI ikki nomlangan rejimda ko‘rsatiladi, lekin manbada ikkisi ham bitta HTTP adapterdan foydalanadi. `AI_ENDPOINT` bo‘sh bo‘lsa tashqi AI so‘rovi yuborilmaydi. Adapter `savol` parametrini oladi va `{"message":"Javob"}` qaytarishi kutiladi.

Provayderga yuboriladigan matnlar va loglarda URL parametrlarini saqlash siyosatini oldindan belgilang. [Adapter tafsiloti](docs/integrations.md).


## 💱 Valyuta API

`crypto.php` `key` parametrini `RATES_API_KEY` bilan tekshiradi. Noto‘g‘ri yoki bo‘sh kalitga HTTP 403 qaytadi. `type=crypto` kripto narxlarini, boshqa qiymat Markaziy bank kurslarini so‘raydi.

```text
GET /crypto.php?type=crypto&count=100&key=<private-key>
```

`count` 1–1000 oralig‘ida. Narx beshta kasr xonasi bilan satr ko‘rinishida qaytariladi. Tashqi provayder mavjudligi kafolatlanmaydi. [API tafsiloti](docs/currency-api.md).


## ⭐ Tariflar va Stars

Tariflar bazadagi limit, boshlanish va tugash vaqti bilan boshqariladi. Kod `pre_checkout_query`, `successful_payment` va refund amallarini o‘z ichiga oladi.

Takroriy webhook’larda to‘lovni qayta qo‘shmaslik, payload va summa mosligi hamda atomik balans yangilanishlari qo‘shimcha ishlab chiqishni talab qiladi. [Stars oqimi](docs/stars.md).


## 🛠 Admin panel

`TELEGRAM_ADMIN_ID` orqali boshqariladi. Eski qo‘shimcha admin identifikatori olib tashlangan. `/panel` klaviaturasi statistika, bot holati va referral sozlamalarini ochadi.

Botni o‘chirish tugmasi bazadagi holatni yangilaydi; barcha handlerlar uchun yagona global blok mavjudligi tasdiqlanmagan. [Admin yo‘riqnomasi](docs/admin.md).


## 🗄 Ma’lumotlar bazasi

`milliy` foydalanuvchi, balans, tarif va parametrlarni, `panel` admin sozlamalarini saqlaydi. Business ulanishida `akk<chat_id>` savol-javob jadvali yaratiladi. `users.txt` va `emoji.txt` lokal runtime fayllaridir va Git’dan chiqarilgan.

SQL matnlari tarixiy interpolatsiya usulida yozilgan; prepared statement’larga o‘tish va dinamik jadval nomlarini tekshirish hali bajarilmagan. [Baza tavsifi](docs/database.md).


## 🌐 Webhook va HTTPS

Webhook faqat `X-Telegram-Bot-Api-Secret-Token` tekshiruvidan keyin ishlaydi. Token, admin yoki secret sozlanmagan bo‘lsa handler so‘rovni rad etadi.

`setWebhook` chaqiruvida HTTPS URL, aynan shu `secret_token` hamda Business va payment update turlarini ko‘rsating. `.env`, `.git`, runtime fayllari va yordamchi PHP fayllarini veb orqali ochmang. [Deploy yo‘riqnomasi](docs/deployment.md).


## ✅ Tekshiruv

```bash
bash scripts/lint.sh
php tests/bootstrap_test.php
php tests/currency_auth_test.php
python3 scripts/check_public.py
```

CI PHP 8.2 va 8.3’da sintaksis va izolyatsiyalangan testlarni bajaradi. Testlar jonli Telegram, MySQL yoki to‘lov hisobidan foydalanmaydi. Bu tekshiruvlar to‘liq Business integratsion sinovini almashtirmaydi.


## 🔐 Xavfsizlik va maxfiylik

Tokenlar va parollar Git tarixiga kiritilmaydi. Boshlang‘ich manbadagi maxfiy qiymatlarni ishlatishdan oldin yangilang. Webhook secret tekshiruvi va valyuta kaliti tekshiruvi qo‘shilgan.

Jonli ishga tushirishdan oldin SQL, callback egasi, Stars idempotentligi, xatoliklar va ruxsatlar tekshiruvi zarur. [SECURITY.md](SECURITY.md) va [cheklovlar](docs/limitations.md).


## 💾 Backup va xizmat

MySQL bazasi va zarur runtime fayllarini maxfiy backup’da saqlang. Tiklashni alohida bazada tekshiring. Repo backup joyi emas; dump, foydalanuvchi identifikatori va payment ma’lumotlarini public issue yoki commit’ga qo‘shmang.

[Backup tartibi](docs/backup.md) · [Muammolar va yechimlar](docs/troubleshooting.md).


## 🤝 Hissa qo‘shish

[CONTRIBUTING.md](CONTRIBUTING.md) bo‘yicha kichik va tekshiriladigan o‘zgarish yuboring. Xatolik hisobotida maxfiy qiymatlarni yashiring. Muhim xavfsizlik xabarlarini public issue orqali yubormang.


## 👨‍💻 Dasturchi

**ismoillooff — Hayotbek Ismoilov**

[GitHub](https://github.com/ismoillooff) · [Telegram](https://t.me/ismoillooff) · [Portfolio](https://ismoillooff.uz)

Ushbu public nashrning sozlamalari, aloqa havolalari va hujjatlari `ismoillooff`ga moslashtirilgan. [Manba va foydalanish huquqlari](NOTICE.md).
