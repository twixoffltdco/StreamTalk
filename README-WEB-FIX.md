# Почему на tatnet все 3 зеркала «недоступно»

## Факты (проверка 2026-12-12)
1. UI на https://streamtalkweb.tatnet.app/ грузится (JS 2.4.3+).
2. Запросы с origin `streamtalkweb.tatnet.app` к:
   - `https://domtv.blyz.ru`
   - `https://streamlivetv.freedev.app`
   - `https://streamliveru.web1337.net`
   **не имеют** заголовка `Access-Control-Allow-Origin` → браузер **блокирует** чтение ответа (CORS).
3. С серверных IP зеркала часто отдают HTML с `aes.js` (антибот), а не JSON.

Это **не** лечится правками только фронта на tatnet без одного из:

## Вариант A — CORS на API (лучший)
Залить на **каждое** зеркало в `/api/`:
- `cors_headers.php`
В начале каждого `native_*.php` (или auto_prepend):
```php
require __DIR__ . '/cors_headers.php';
```
Разрешён origin: `https://streamtalkweb.tatnet.app`

## Вариант B — web на том же домене что API
Скопировать папку `www` например в:
`https://domtv.blyz.ru/web/`
Открывать web **оттуда** — CORS не нужен (same-origin).

## Вариант C — proxy на tatnet
```
location /st-api/ {
  proxy_pass https://domtv.blyz.ru/;
  proxy_set_header Host domtv.blyz.ru;
  proxy_ssl_server_name on;
}
```
В `config.js`: `proxyBase: '/st-api'`

Без A/B/C лента в браузере с tatnet **не заработает** — это ограничение браузера, не «сломанный» UI.
