# StreamTalk Web 2.4.2

Полноценная веб-платформа на базе клиентских модулей StreamTalk (лента, LIVE, профиль, сообщения, музыка, Next Gen, messenger-plus).

## Запуск локально
Откройте `www/index.html` через **HTTP-сервер** (не file://), например:
```
cd www && python3 -m http.server 8080
```

## Конфиг
Файл `www/config.js`:
- `freeSoftUrl` — **точная** страница StreamTalk на FreeSoft (сейчас заглушка `https://freesoft.ru` — замените)
- `deepLink` / `appLink` — открытие Android-приложения
- `apiBase` — опционально зафиксировать API; пусто = выбор зеркала как в приложении

## Баннер
Постоянный `#st-app-banner` (без вечного dismiss):
- «Открыть приложение» → deep link → fallback FreeSoft
- «Скачать на FreeSoft» → FreeSoft

## Деплой (РФ PaaS / VPS)
См. `WEB-DEPLOY-RU-PAAS.md` и `www/_nginx-example.conf`.
SPA: `try_files $uri /index.html`.

## Ограничения браузера
- Нативный Android PiP / MediaProjection — только в APK
- AR-маски зависят от MediaPipe CDN
- Push-уведомления / Bubbles — нативно
- CORS: API должен разрешать origin web или proxy `/api/`

## Состав
Те же JS-модули, что в 2.4.1 (+ config.js, web-shell.js, web.css, manifest).
