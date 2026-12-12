# tatnet: контент недоступен

Причина: SPA на streamtalkweb.tatnet.app, API на domtv.blyz.ru — CORS/SSL/403, /api на tatnet отдаёт index.html.

Нужен proxy /st-api -> https://domtv.blyz.ru/ и в config.js: proxyBase: "/st-api"

FreeSoft: https://freesoft.ru/android/streamlive-mobile
