# MENAPEDS Summit & Academy 2027 — Delegate Registration

Laravel app that shows the RegPlus **Delegate** registration form and submits it to the RegPlus API.

- API docs: https://registration.vehub.live/RegPlusApi/docs/
- Config: copy `.env.example` to `.env` and fill DB (PostgreSQL) + `REGPLUS_*` values.
- `REGPLUS_CATEGORY_ID` = Delegate category; its first active ticket is booked (or pin `REGPLUS_SUBCATEGORY_ID`).
- Form fields, required flags and options come live from RegPlus (`GET /events/{id}/form`), cached for `EVENT_CACHE_TTL` seconds. Hit `/clear-cache` after changing the form in RegPlus.

```bash
composer install
php artisan key:generate   # first time only
php artisan migrate
```
