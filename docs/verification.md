# Tekshiruv hisoboti

## Qamrov

Foydalanuvchi taqdim etgan uchta PHP fayl ko‘rib chiqildi. Yangi Git tarixi public import va moslashtirish bosqichlarini ifodalaydi. Asl fayllar o‘zgartirilmagan.

## Lokal tekshiruv

- Asosiy bot, baza konfiguratsiyasi, bootstrap, valyuta adapteri va testlar PHP 8.2 sintaksis parseridan o‘tdi.
- Bootstrap uchun 8 ta izolyatsiyalangan tekshiruv PHP 8.2 va 8.3 WebAssembly muhitida o‘tdi.
- Noto‘g‘ri valyuta kaliti har ikki muhitda 403 javobi bilan, tashqi so‘rovdan oldin rad etildi.
- Public manba va butun commit tarixi tokenlar hamda asl konfiguratsiyadagi maxfiy qiymatlarga tekshirildi.

## Chegaralar

Lokal tizimda native PHP CLI o‘rnatilmagan; runtime tekshiruvlari `php-wasm` orqali bajarildi. Native PHP 8.2/8.3 tekshiruvi GitHub Actions’da sozlangan. Jonli Telegram Business, MySQL va Stars bilan integratsion sinov bajarilmagan. Production uchun qolgan ishlar `limitations.md`da keltirilgan.
