# API endpoints for StreamTalk Pro (deploy on mirror)

Implement in native_streamtalk.php / native_messenger.php as needed:

- POST co_create_invite {username, title}
- GET creator_stats → {views, likes, followers, videos}
- POST fanclub_join {channel_id}
- POST event_create {title, starts_at, description}
- POST upload_voice (multipart) on native_messenger.php
- RTMP: not PHP — needs nginx-rtmp / media server; client stores ingest URL only
