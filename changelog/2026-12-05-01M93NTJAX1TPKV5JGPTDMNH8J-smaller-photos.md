---
id: 01M93NTJAX1TPKV5JGPTDMNH8J
title: Photos you add to a contact now take less space
type: improvement
area: Contacts
published_at: 2026-12-05T18:00:32Z
---
Until now, a photo added to a contact was stored exactly as uploaded, often several megabytes straight from a phone. Now a photo larger than 2560 pixels on its longest side is scaled down to that size and saved as WebP, which drops its EXIF data, such as where it was taken. Documents are never changed. A photo that would not get smaller, an animated image, or another format such as HEIC is kept as it is. Administrators who want to keep every original can set `MONICA_PHOTO_MAX_SIDE_IN_PIXELS=0`.
