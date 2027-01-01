# Valyuta API

| Holat | HTTP | Javob |
|---|---|---|
| Kalit yo‘q/noto‘g‘ri | 403 | `status=false` |
| Noto‘g‘ri count | 400 | `status=false` |
| Provayder xatosi | 502 | `status=false` |
| Muvaffaqiyat | 200 | `status=true`, `result` |

Kripto yozuvi: `id`, `title`, `symbol`, `price`. `price` satr va beshta kasr xonasiga ega. Symbol filtri: USDT, TON, NOT, SOL, LTC, BTC, ETH, BNB.

Botning eski UI qismi ayrim narxlarni indeks orqali oladi. Provayder tartibi o‘zgarsa ko‘rsatilgan symbol va narx mosligi buzilishi mumkin; symbol bo‘yicha xaritalash keyingi ishdir. API kaliti URL loglarida yashirilsin.
