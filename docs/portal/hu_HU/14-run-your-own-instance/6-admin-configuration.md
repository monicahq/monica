---
id: admin.configuration
title: Példánybeállítások módosítása a rendszergazdai területről
description: Módosíts egy példánybeállítást a rendszergazdai területről, állítsd vissza a telepítés értékére, olvasd el a figyelmeztetéseket, és regisztráld a Telegram-botot.
slug: peldanybeallitasok-modositasa
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-20
---

# Példánybeállítások módosítása a rendszergazdai területről

A **Példány beállításai** képernyőn terminál és újraindítás nélkül módosíthatod, hogyan viselkedik a példányod. Ez az oldal megmutatja, hogyan módosíthatsz egy beállítást, hogyan állíthatod vissza, és mit mond a képernyő közben.

*A példány rendszergazdáinak.*

A képernyő minden beállításának van egy környezeti változója is. A @doc(hosting.configuration) mindet felsorolja az alapértelmezett értékével. A képernyőt akkor használd, ha azonnali változtatást szeretnél, a környezetet pedig akkor, ha a telepítésed többi részével együtt le akarod írni.

## Nyisd meg a képernyőt

Válaszd a felső sávban a **Rendszergazdai terület** lehetőséget, majd az oldalsávban a **Példány** alatt a **Példány beállításai** pontot. Ha nem látod a **Rendszergazdai terület** gombot, még nem vagy rendszergazda: lásd a @doc(admin.first-administrator) oldalt.

A beállítások csoportokba vannak rendezve: **Ez a példány**, **Fiókok**, **Bejelentkezés**, **Bejelentkezés külső szolgáltatóval**, **Emlékeztetők és értesítések**, **Fájlok**, **API**, **Újdonságok** és **Kimenő szolgáltatások**. Alattuk jön a **Telegram-bot** panel, és ha van benne valami, a **Már nincs használatban**.

## Mit mutat egy beállítás

Minden beállítás egy sor, egy mondattal arról, mit dönt el, és egy mezővel, amely azt az értéket tartalmazza, amelyet a példányod most követ. Mellettük:

- **Környezeti változó**: annak a változónak a neve, amely az értéket adja, amíg itt senki nem módosította, például `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Visszaállítás**: ez a gomb csak akkor van ott, ha az értéket ezen a képernyőn módosították. Az a beállítás, amelynél nincs ott, még a telepítés értékével fut.
- Egy ilyen mondat: „Ezt a példányt 5 értékkel telepítették. Az az érték már nem érvényes.”, amikor az itt mentett érték eltér a környezetben lévőtől.

## Módosíts egy beállítást

Tegyük fel, hogy a bejelentkezési hivatkozások túl gyorsan lejárnak a példányod felhasználóinak. Alapértelmezés szerint egy hivatkozás 5 percig működik, te 15 percet szeretnél.

::::steps
:::step title="Keresd meg a beállítást"
A **Bejelentkezés** alatt keresd meg ezt: „Meddig használható egy bejelentkezési hivatkozás.”
:::

:::step title="Írd be az új értéket"
Cseréld az értéket `15` értékre, majd válaszd a **Mentés** lehetőséget. A be- vagy kikapcsolható beállításnál mező helyett **Igen** és **Nem** áll.
:::

:::step title="Erősítsd meg, hogy te vagy az"
Az **Erősítsd meg, hogy te vagy az** nevű kártya a jelszavadat kéri. Használhatsz azonosítókulcsot is, ha van, vagy választhatod a **Küldj egy megerősítő hivatkozást** lehetőséget, hogy e-mailben kapj egy hivatkozást. A megerősítés után a Monica elmenti a beállítást. Egy ideig nem kérdez újra.
:::
::::

A módosítás minden fiókra érvényes. A következő oldaltól, amelyet bárki megnyit, már ez irányít, a háttérmunka pedig körülbelül egy percen belül átveszi. A már futó munka a régi értékkel fejeződik be.

A Monica elutasítja az értelmetlen értéket, és a mező alatt megmondja, miért. A számnak legalább 1 értékű egész számnak kell lennie. Az API alapértelmezett oldalmérete nem lehet nagyobb a legnagyobb oldalnál, az ingyenes tárhelykorlát pedig nem lehet nagyobb a fizetősnél.

## Állíts vissza egy beállítást

Az itt mentett érték erősebb a környezeti változónál, amíg tárolva van. A környezet szerkesztése addig nem hat arra a beállításra, amíg el nem távolítod a tárolt értéket.

Az eltávolításhoz válaszd a **Visszaállítás** lehetőséget, majd a **Visszaállítás** megerősítő gombot, és erősítsd meg, hogy te vagy az. A példány visszatér ahhoz az értékhez, amelyet a telepítése ad, és a **Visszaállítás** gomb eltűnik.

## Titkok

A képernyő soha nem mutat vissza egy titkot, például a levelezőkiszolgálód jelszavát. A mező üres marad, és a képernyő csak ennyit mond: „Titok van beállítva. Soha nem jelenik meg újra.” vagy „Nincs titok beállítva.”

A titok cseréjéhez írd be az újat, például `your-new-secret`, és mentsd el. Az üres mező mentése változatlanul hagyja a titkot. Az itt tárolt titok elvetéséhez válaszd a **Törlés** lehetőséget, majd a **Törlés** megerősítő gombot. Ha a környezet ad titkot, a példány újra azt használja.

## Beállítások, amelyeket itt nem módosíthatsz

Az a beállítás, amelyet nem módosíthatsz, a képernyőn marad, alatta az indokkal:

- „A példány telepítése határozza meg.” A beállítás magát a telepítést írja le. Az, hogy a példány önállóan üzemeltetett-e, az egyetlen ilyen beállítás, és kizárólag a környezet dönt róla.
- „Nem érhető el ezen a kiszolgálón, mert a csomagja nincs telepítve.” A beállítás olyasmihez tartozik, amelyhez opcionális csomag kell: a Telegramhoz, a szöveges üzenetekhez, vagy az egyik külső bejelentkezési szolgáltatóhoz. Telepítsd előbb a csomagot.

## Figyelmeztetések kockázatos módosítás előtt

Néhány módosítás elvesz valamit. Ezeknél a **Mentés** első kattintása figyelmeztetést mutat, és a folytatáshoz újra a **Mentés** lehetőséget választod.

| Módosítás | Mi történik |
| --- | --- |
| A bejelentkezési hivatkozások kikapcsolása | A már elküldött hivatkozások nem működnek tovább, és akinél van egy, annak másik módon kell bejutnia. |
| A regisztráció megnyitása | Bárki, aki eléri a példányt, létrehozhat fiókot, amíg újra le nem zárod. |
| A vélemények kikapcsolása | Senki sem oszthat meg vagy szerkeszthet többé véleményt. |
| Az értesítések rövidebb ideig tartása | A régebbi értesítéseket a következő takarítás véglegesen eltávolítja. |
| A csatolatlan fájlok kevesebb napig tartása | A régebben leválasztott fájlok eltávolíthatók, és egy rekord visszaállítása már nem hozza vissza őket. |
| A Telegram-bot tokenjének vagy titkának cseréje | A Telegram addig nem éri el a példányt, amíg újra nem regisztrálod a botot. |

A Telegram-figyelmeztetés csak addig jelenik meg, amíg a bot regisztrálva van és naprakész.

## A Telegram-bot panel

Az emberek úgy csatlakoztatják a Telegramot, hogy beszélnek egy bottal, és a Telegram csak akkor továbbítja, amit mondanak, ha ismeri a példányod címét. A **Telegram-bot** panel megmondja a Telegramnak ezt a címet.

A panel megmutatja, hogy a bot regisztrálva van-e, és mióta, valamint **A Telegramnak megadott cím** értékét. Ha a regisztráció óta valami megváltozott (a példány címe, a bot tokenje vagy a titok), azt mondja, hogy a regisztráció elavult, és kéri, hogy regisztrálj újra.

:::note
A Telegramhoz a `laravel-notification-channels/telegram` csomag kell, amelyet a Docker-kép nem tartalmaz. Enélkül a három Telegram-beállítás csak olvasható, és a panel gombjai nem csinálnak semmit.
:::

1. A **Kimenő szolgáltatások** alatt mentsd el a botod tokenjét.
2. Válaszd a **Titok létrehozása** lehetőséget. A Monica eltárol egy új véletlen titkot, amellyel a Telegram igazolja a hívásait. Te soha nem látod. Ha egy regisztráció az aktuális titokra támaszkodik, egy figyelmeztetés kéri, hogy a **Titok létrehozása** lehetőséget másodszor is válaszd.
3. Válaszd a **Regisztrálás a Telegramnál** lehetőséget, és erősítsd meg, hogy te vagy az.

Ha a **Regisztrálás a Telegramnál** nem érhető el, a panel megmondja, mi hiányzik: „Előbb állítsd be a bot tokenjét.”, „Előbb állítsd be a titkot.”, vagy hogy a Telegram csak olyan HTTPS-címet hív, amelyet az internetről elér. Ha a bot címe üres, a regisztráció kitölti abból, amit a Telegram jelent.

Az **Ellenőrzés a Telegramnál** nem módosít semmit, és csak a tokent igényli. Megmondja, hová küld most üzeneteket a Telegram (ehhez a példányhoz, máshová vagy sehová), és hogy az utolsó kézbesítés sikertelen volt-e. A titkot nem tudja megerősíteni, mert a Telegram nem árulja el, melyiket tárolja.

## Már nem használt értékek

Ha a Monica egy újabb verziója elhagy egy beállítást, az általad hozzá mentett érték tárolva marad, de már semmi nem olvassa. A Monica megőrzi, és név szerint a **Már nincs használatban** alatt listázza, így egy frissítés soha nem távolítja el csendben egyetlen döntésedet sem.

A képernyő rendbetételéhez válaszd az **Eltávolítás** lehetőséget, majd az **Eltávolítás** megerősítő gombot, és erősítsd meg, hogy te vagy az. Ez nem változtat semmit a példány működésén.

## Mi kerül feljegyzésre

Minden módosítás, minden visszaállított érték, minden eltávolított érték és a bot minden regisztrációja bekerül a **Rendszergazdai napló** bejegyzései közé. Egy titoknál a napló azt rögzíti, hogy megváltozott, azt soha, hogy mit tartalmaz.

## Következő lépések

- @doc(hosting.configuration) minden beállításhoz és az alapértelmezett értékéhez.
- @doc(admin.flags) egy még fejlesztés alatt álló képesség kiadásához.
- @doc(admin.overview) a rendszergazdai terület többi részéhez.
