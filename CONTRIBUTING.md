# Hissa qo‘shish

O‘zgarishdan oldin tegishli handler va `docs/limitations.md`ni o‘qing. Bir PR’da bitta aniq muammoni hal qiling; kutilgan natija va bajarilgan tekshiruvni yozing.

```bash
bash scripts/lint.sh
php tests/bootstrap_test.php
php tests/currency_auth_test.php
python3 scripts/check_public.py
```

Jonli bot tokenlari yoki real to‘lovlar bilan test yozmang. README va environment namunasini kod bilan birga yangilang.
