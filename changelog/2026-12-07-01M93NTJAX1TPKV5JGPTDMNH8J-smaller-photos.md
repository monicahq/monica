---
id: 01M93NTJAX1TPKV5JGPTDMNH8J
title: Photos added to a contact can now be made smaller
type: improvement
area: Contacts
published_at: 2026-12-07T13:42:23Z
---
Until now, a photo added to a contact was stored exactly as uploaded, often several megabytes straight from a phone. Now whoever runs your Monica can choose a size with `MONICA_PHOTO_MAX_SIDE_IN_PIXELS`, such as 2560. A photo larger than that is then scaled down to it and saved as WebP, which drops its EXIF data, such as where it was taken, and the original is not kept. Documents are never changed. A photo that would not get smaller, an animated image, or another format such as HEIC is kept as it is. Without that setting, nothing changes and every photo is kept as uploaded.
