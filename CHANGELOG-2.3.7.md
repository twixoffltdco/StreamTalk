# StreamTalk 2.3.7 Next Gen

## Version
- Android versionName 2.3.7 versionCode 31

## Features
1. Co-Creator — hub + existing collab invite/accept
2. Smart Chapters — manual chapters, seek, local+API save
3. Remix Studio — template + link to original
4. Creator Q&A — ask/inbox/answer (API + local fallback)
5. Watch Party — room code, host sync via polling API
6. Creator Dashboard — real local metrics + server if schema matches
7. Draft Manager — folders, search, schedule field, IndexedDB

## Files
- www/nextgen.js (new)
- www/talk.js, extras.js, index.html, live.js
- api/native_nextgen.php

## Tests performed
- node --check nextgen.js, talk.js, extras.js OK
- APK package versionCode 31
- No device emulator run in this environment

## Honest limits
- Watch Party: polling sync, not WebRTC frame-perfect
- Remix does not re-encode video in-app; opens record flow with remix metadata
- Dashboard server stats depend on videos schema on mirror
- Co-Creator deep merge still uses native_streamtalk collab when present
- Chat series (streaks) untouched (2.3.6 messenger API)
