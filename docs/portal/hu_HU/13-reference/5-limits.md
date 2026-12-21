---
id: reference.limits
title: Korlátok és alapértékek
description: Nézd meg a Monica által használt összes számot, például a jelszó hosszát, a hivatkozások élettartamát és a tárhelyet, és hogy ki módosíthatja őket.
slug: korlatok
section: referencia
last_updated: 2026-12-20
---

# Korlátok és alapértékek

Minden szám, amellyel a Monica dolgozik. A **Ki módosíthatja** megmondja, hogy mindenhol ugyanaz-e, vagy azt állítja be, aki a Monicádat üzemelteti, a rendszergazda konfigurációs képernyőjén vagy a példány konfigurációjában. Ha egy képernyő vagy egy e-mail megad egy számot, az a szám érvényes rád.

## Bejelentkezés

| Mi | Alapérték | Ki módosíthatja |
| --- | --- | --- |
| Jelszó | Legalább 12 karakter, kis- és nagybetűkkel, egy számmal és egy szimbólummal, és nem lehet olyan, amely ismert adatszivárgásból származik. Legalább 8 karakter egy olyan példányon, amely nem éles üzemben fut | Rögzített |
| Emlékezz rám | 400 nap | Rendszergazda |
| Bejelentkezési hivatkozás | Egyszer működik, 5 percig | Rendszergazda, aki ki is kapcsolhatja a hivatkozásokat |
| Hivatkozás új jelszó választásához | 60 percig működik, percenként egy új hivatkozás | Rögzített |
| Hivatkozás az e-mail-címed megerősítéséhez | 60 percig működik | Rögzített |
| Rossz jelszavak szünet előtt | 5 ugyanarra a címre ugyanarról a helyről | Rögzített |
| Kérések hivatkozásra, új jelszóra, megerősítésre vagy kétlépcsős kódra | 6 percenként | Rögzített |
| Helyreállítási kódok | 8 kód, egyenként 10 karakter, mindegyik egyszer | Rögzített |
| Megerősítés, hogy te vagy az, bizalmas módosítás előtt | 3 óráig érvényes | A példány konfigurációja |

## Az ingyenes csomag a monicahq.com oldalon

| Mi | Alapérték | Ki módosíthatja |
| --- | --- | --- |
| Széfek | 1 | Rendszergazda |
| Névjegyek, az összes széfben | 30, a hiányos névjegyeket és a téged képviselő névjegyet nem számítva | Rendszergazda |
| Tárhely | 100 MB | Rendszergazda |
| Tárhely teljes hozzáféréssel | 10 GB | Rendszergazda |

Azon a példányon, amelyet valaki a saját szerverén üzemeltet, ezek a korlátok nincsenek.

## Fájlok és fényképek

| Mi | Alapérték | Ki módosíthatja |
| --- | --- | --- |
| Egy fájl | Legfeljebb 10 MB | Rendszergazda |
| Egy személy vagy a saját fényképed | JPEG, PNG vagy WebP, legfeljebb 5 MB | Rögzített |
| Egy képmezőhöz hozzáadott fénykép | Úgy marad, ahogy feltöltötték. Megadott méretre kicsinyíthető, és WebP-ként menthető | A példány konfigurációja |
| A rekordjától leválasztott fájl | 30 napig megmarad, mielőtt törlik | Rendszergazda |

## Emlékeztetők és értesítések

| Mi | Alapérték | Ki módosíthatja |
| --- | --- | --- |
| Előre betervezett dátumok | 90 nap | Rendszergazda |
| Az esedékes dolgok ellenőrzése | 5 percenként | Rögzített |
| Egy értesítés kézbesítési kísérletei | 3 | Rendszergazda |
| Hibák, mielőtt egy csatornát kikapcsolnak | 5 egymás után | Rendszergazda |
| Kód a telefonszám igazolásához | 6 számjegy, 10 percig érvényes, 5 próbálkozás, 3 küldés | A példány konfigurációja |
| Az alkalmazásban megőrzött értesítések | 12 hónap | Rendszergazda |
| Egy ismétlődő emlékeztető időköze | Legfeljebb 99 hét, hónap vagy év | Rögzített |

## Megosztás

| Mi | Alapérték | Ki módosíthatja |
| --- | --- | --- |
| Mikor szűnik meg működni egy megosztási hivatkozás | 7 nap, 30 nap, 3 hónap múlva, vagy soha | Rögzített |
| Egy megosztási hivatkozás látogatásai | Végleg megőrizve | A példány konfigurációja |

## Szkriptek, telefonok és asszisztensek

| Mi | Alapérték | Ki módosíthatja |
| --- | --- | --- |
| API- és telefonszinkronizálási kérések | 60 percenként személyenként, közösen | Rögzített |
| MI-asszisztens kérései | 60 percenként minden API-kulcsra vagy csatlakoztatott asszisztensre a monicahq.com oldalon, korlát nélkül egy másvalaki által üzemeltetett példányon | A példány konfigurációja |
| Elemek oldalanként az API-ban | 25, és legfeljebb 100 | Rendszergazda |
| API-kulcsok | Soha nem járnak le | Rögzített |

## Nyelvek

A Monica 33 nyelven érhető el. Lásd a @doc(account.preferences) oldalt.
