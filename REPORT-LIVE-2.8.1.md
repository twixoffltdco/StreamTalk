# LIVE + Подписки 2.8.1

## LIVE list
- live_list first, dedupe by peer_id
- cache last successful list
- refresh button + 45s poll
- distinguish geo/API errors from empty
- open stream uses card peer_id (not list index)

## Подписки strip
- follows + stories users
- match live_list by username/user_id
- red LIVE ring + LIVE badge only if real live entry
- tap LIVE → that peer_id only
- tap else → profile/stories
- grid uses video id not only slug

## DOM TV
unchanged: server 403 geo/VPN on home
