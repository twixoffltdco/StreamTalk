# StreamTalk 2.6.0 Pro

## Реализовано в клиенте
| Модуль | Что сделано | Блокер |
|--------|-------------|--------|
| RTMP Live CDN | Конфиг ingest/play/key + copy for OBS | Нужен **внешний** RTMP/HLS сервер |
| Co-Create | Приглашения, список, POST API | Серверный co_create_invite |
| Insights | Запрос creator_stats, показ **реальных** цифр | API creator_stats |
| Fan Clubs | Вступление локально + API hook | Сервер fanclub_* |
| Events | Создание/список + API hook | event_create |
| Captions | WebVTT tracks + SpeechRecognition | Качество ASR на устройстве |
| Live Clips | MediaRecorder 8s, download/upload | upload API |
| Voice cloud | MediaRecorder + sl.upload upload_voice | **upload_voice на сервере** |

## Не симулируем
«RTMP CDN работает» без медиасервера, «AI Insights» без данных, «Voice cloud» без storage.
