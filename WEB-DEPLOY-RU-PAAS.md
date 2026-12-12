# StreamTalk Web — подготовка к российскому PaaS (без деплоя)

Веб **не публикуем** на этом этапе. Только готовность архитектуры.

## Environment variables
- `STREAMTALK_API_BASE` — базовый URL API-зеркала
- `STREAMTALK_PUBLIC_URL` — публичный URL web
- `STREAMTALK_FREESOFT_URL` — страница StreamTalk на FreeSoft (не GetYours)
- `STREAMTALK_APP_PACKAGE=app.streamtalk`
- `STREAMTALK_DEEP_LINK` — app link / intent URL

Секреты API **только** на сервере, не в JS/APK.

## SPA routing
```
try_files $uri $uri/ /index.html;
```

## HTTPS
Обязателен для App Links и cookie session.

## API
Статика web + proxy `/api/` на существующее зеркало StreamTalk либо CORS с зеркала.

## App open + fallback
1. Пользователь нажимает «Открыть приложение»
2. Intent / App Link
3. Если не открылось — FreeSoft URL из env

## Не делать сейчас
Публичный деплой, привязка к одному PaaS, выдуманные FreeSoft URL.
