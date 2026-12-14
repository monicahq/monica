---
id: reference.field-types
title: Mezőtípusok
description: Nézd meg a mezők minden fajtáját, amelyet egy sablon tartalmazhat, a rövid szövegtől az e-mailekig és telefonszámokig, és mit tárol mindegyik.
slug: mezotipusok
section: referencia
last_updated: 2026-12-05
---

# Mezőtípusok

A mezők minden fajtája, amelyet hozzáadhatsz egy sablonhoz, azon a néven, amelyet a szerkesztő mutat. A @doc(templates.change) elmagyarázza, hogyan adj hozzá egyet.

## Választ tartalmazó mezők

| Típus | Mit tartalmaz | Megjegyzések |
| --- | --- | --- |
| **Rövid szöveg** | Egy sor szöveg, az általad megadott hosszig | |
| **Hosszú szöveg** | Több sor, bármihez, ami bekezdést igényel | |
| **Szám** | Egy szám, saját minimummal, maximummal és tizedesjegyekkel | |
| **Időtartam** | Egy időtartam, percben beírva, és hetekben, napokban, órákban és percekben mutatva | Egy perctől egy évig. Ami visszatér, például háromhavonta egy látogatás, az emlékeztető |
| **Igen vagy nem** | Egyetlen jelölőnégyzet | |
| **URL** | Egy webcím | Mentés előtt ellenőrzi |
| **E-mail** | Egy e-mail-cím, és hogy mire való, például **Otthon** vagy **Munka** | Mentés előtt ellenőrzi. Azonosíthat valakit, a másodpéldányok kiszúrásához |
| **Telefon** | Egy telefonszám, úgy tárolva, ahogy írták, és hogy mire való | Azonosíthat valakit, a másodpéldányok kiszúrásához |
| **Cím** | Utca, város, irányítószám és ország egy blokkban, és hogy mire való | |
| **Legördülő lista** | Egy opció egy értéklistából, zárt menüben | Értéklista kell hozzá |
| **Választógombok** | Egy opció egy értéklistából, mind látható egyszerre | Értéklista kell hozzá. Öt opció alatt a legjobb |
| **Többszörös választás** | Több opció ugyanabból az értéklistából | Értéklista kell hozzá |
| **Dátum** | Egy pontos nap | Emlékeztetőt vezérelhet |
| **Ismétlődő dátum** | Egy nap, amely minden évben visszatér, például egy születésnap | Az év lehet ismeretlen. Emlékeztetőt vezérelhet |
| **Rekordkapcsolat** | Mutató egy másik rekordra, például egy háziállat gondozójára | Te választod meg, milyen fajta rekordra mutathat |
| **Fájl** | Bármilyen feltöltés, az elfogadott fájltípusokra korlátozva | Beleszámít a tárhelybe |
| **Kép** | Egy feltöltés, amely képként jelenik meg a rekordon. Úgy marad, ahogy feltöltötték, hacsak aki a Monicádat üzemelteti, nem állított be méretet: az ennél nagyobb JPEG-, PNG- vagy WebP-fénykép ekkor erre a méretre lesz kicsinyítve, és WebP-ként mentve, az EXIF-adatai nélkül | Beleszámít a tárhelybe |
| **Profilkép** | Az az egyetlen fénykép, amely a rekord tetején látszik | Beleszámít a tárhelybe |

## Csoportosító vagy elrendező mezők

| Típus | Mit csinál |
| --- | --- |
| **Ismétlődő csoport** | Mezők csoportja, amelyet újra és újra kitöltenek, például több e-mail vagy több gondozó. Az ismétlődő csoport nem lehet egy másik ismétlődő csoportban |
| **Címsor** | Egy cím egy szakaszon belül |
| **Elválasztó** | Egy vonal két mezőcsoport között |
| **Súgószöveg** | Egy megjegyzés annak, aki kitölti a szakaszt |

## Minden mező opciói

- **Kötelező**: a szakasz nélküle nem menthető.
- **Bizalmas**: rejtve van a képernyőn, amíg meg nem jelenítik, és kimarad a megosztási hivatkozásokból, hacsak nem veszik bele. Lásd a @doc(concepts.privacy) oldalt.
- **Kiemelt**: a rekord fejlécében is látszik, a szakaszában is.
- **Súgószöveg** és **Helykitöltő szöveg**: útmutatás annak, aki kitölti.

A mező típusa a hozzáadás után rögzített. Módosításához távolítsd el a mezőt, és adj hozzá másikat.

## Még nem érhető el

A szerkesztő olyan típusokat is felsorol, amelyek **Később** jelöléssel vannak ellátva, és még nem választhatók: **Szabad címkék**, **Pontosított kapcsolat**, **Pénz**, **Teljes név**, **Értékelés**, **Formázott szöveg**, **Szín**, **Földrajzi hely** és **Számított érték**.
