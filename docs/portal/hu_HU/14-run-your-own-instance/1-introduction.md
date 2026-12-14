---
id: hosting.introduction
title: Saját példány üzemeltetése
description: Ismerd meg, miből áll a Monica egy példánya, mi változik, ha sajátot üzemeltetsz, és melyik feladathoz melyik oldalt olvasd.
slug: sajat-peldany-uzemeltetese
section: sajat-peldany-uzemeltetese
last_updated: 2026-12-06
---

# Saját példány üzemeltetése

A Monica nyílt forráskódú, és egy másolatát futtathatod a saját szervereden. Ezt a másolatot hívjuk példánynak. Ezek az oldalak annak szólnak, aki ilyet üzemeltet.

*Önállóan üzemeltetett példány üzemeltetőinek.*

## Ugyanaz a termék, korlátok nélkül

A saját példányod ugyanaz a Monica, mint a monicahq.com. Semmilyen funkciót nem tartogatunk a felhőben futó változatnak, és ez az egész útmutató a példányod felhasználóira is vonatkozik.

A korlátok változnak. Amint egy példányt önállóan üzemeltetettként jelentesz be, a rajta lévő fióknak nincs korlátja a széfek, a névjegyek és a tárhely terén, semmit sem kínálunk eladásra, és az MI-asszisztenseket sem lassítjuk. A @doc(reference.limits) felsorol minden számot, és megmondja, melyiket módosíthatod.

:::note
Egy példány addig nem önállóan üzemeltetett, amíg ezt meg nem mondod a `MONICA_SELF_HOSTED` `true` értékre állításával. Enélkül a monicahq.com ingyenes csomagjának korlátai érvényesek minden fiókra. Lásd: @doc(hosting.configuration).
:::

## Két szerep

Ezek az oldalak két embernek szólnak, akik gyakran ugyanaz a személy.

- **Az üzemeltető** a szervert futtatja: telepíti a Monicát, beállítja a környezetét, működésben és mentve tartja.
- **A rendszergazda** fiókkal rendelkezik a példányon, és rendszergazdai hozzáférése van. A Monicán belül, a rendszergazdai területen dolgozik, és soha nincs szüksége parancssorra.

Minden oldal az első bekezdése alatt megmondja, hogy a kettő közül kinek szól.

## Miből áll egy példány

- **A webalkalmazás.** Maga a Monica, PHP-ban írva, amely a böngészőnek, az API-nak és a vele szinkronizáló telefonoknak válaszol.
- **Egy adatbázis.** SQLite, MySQL, MariaDB vagy PostgreSQL. Ebben van minden, amit az emberek rögzítenek.
- **Egy sorfeldolgozó.** Egy folyamat, amely a háttérben végez munkát, például e-mailt küld, hogy senkinek se kelljen várnia rá egy képernyőn.
- **Egy ütemező.** Egy folyamat, amely megadott időpontokban indít munkát. Ötpercenként kézbesíti az esedékes értesítéseket, és minden éjjel rendet rak.
- **Kimenő e-mail.** A Monica bejelentkezési hivatkozásokat, biztonsági értesítéseket és emlékeztetőket küld e-mailben. Amíg nem állítasz be levelezőszolgáltatást, minden e-mailt a naplójába ír, és nem küld el semmit.
- **Fájltárolás.** Az emberek által csatolt fájlok és fotók, alapértelmezés szerint a szerver lemezén, vagy S3-kompatibilis tárolóban.
- **Egy keresőmotor.** Nem kötelező. Nélküle a Monica a saját adatbázisában keres.

## A licenc

A Monica a GNU Affero General Public License 3. vagy későbbi verziója (`AGPL-3.0-or-later`) alatt jelent meg. Futtathatod, tanulmányozhatod és módosíthatod. Ha másokkal is használatba adsz egy általad módosított változatot, a licenc előírja, hogy kínáld fel nekik a módosításaid forráskódját. A teljes szöveg a tároló `LICENSE.md` fájljában található.

## A példányod beállítása

1. @doc(hosting.configuration). Minden beállítás, amelyet a környezetén keresztül adsz meg a Monicának.
2. @doc(hosting.install). Telepíts egy példányt Docker Compose-szal vagy a forráskódból.

## A példányod igazgatása

3. @doc(admin.first-administrator). Senki sem rendszergazda, amíg te ki nem jelölsz valakit.
4. @doc(admin.overview). Mit tehet egy rendszergazda, és mit nem tehet soha.
5. @doc(admin.configuration). Módosíts egy beállítást a szerver érintése nélkül.
6. @doc(admin.accounts). Tárhely, hozzáférés, deaktiválás és törlés.
7. @doc(admin.moderation). Nézd át, amit az emberek beküldenek a piactérre.
8. @doc(admin.flags). Döntsd el, kinek jelenik meg egy még készülő képesség.
9. @doc(admin.other-areas). Támogatási kérések, ügynökjelentések, a változásnapló visszajelzései és a számlázás.

:::note
Ez a rész még íródik. Egyelőre nem foglalkozik az e-mailekkel, a fájltárolással, a bejelentkezési lehetőségekkel, a kereséssel, a mentésekkel, a frissítésekkel és a megfigyeléssel.
:::
