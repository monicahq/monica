---
id: troubleshoot.limit-reached
title: Elértem egy korlátot
description: Keresd meg a korlátot, amelyet a Monica megnevez, amikor nem hajlandó hozzáadni egy széfet, egy névjegyet vagy egy fájlt, és nézd meg, mit tehetsz.
slug: elertem-egy-korlatot
section: hibaelharitas
last_updated: 2026-09-29
---

# Elértem egy korlátot

A Monica visszautasít egy hozzáadást, és megnevez egy korlátot. A legtöbb korlát a monicahq.com ingyenes csomagjához tartozik. Az a példány, amelyet valaki a saját kiszolgálóján üzemeltet, egyikkel sem rendelkezik, kivéve egy fájl méretét és a lekérések ütemét. A @doc(reference.limits) felsorol minden számot.

Semmi sem törlődik a fiókodból, ha elérsz egy korlátot. A Monica csak a következő hozzáadást utasítja el.

## Az ingyenes csomag 1 széfet engedélyez

Megpróbáltál létrehozni egy második széfet. A monicahq.com ingyenes csomagja egyet engedélyez. Szerezz teljes hozzáférést a beállításaid **Számlázás** részében, vagy tarts mindenkit a meglévő széfben. A @doc(vaults.introduction) elmagyarázza, mikor segít egy második széf.

## Az ingyenes csomag 30 névjegyet engedélyez az összes széfben együtt

Megpróbáltál az ingyenes csomagon túl hozzáadni egy névjegyet. A hiányos névjegyek és az a névjegy, amely téged jelent, nem számítanak. Tehetsz így:

- szerezz teljes hozzáférést a beállításaid **Számlázás** részében;
- adj hozzá valakit inkább @doc(contacts.add, "hiányos névjegyként"), ha elég a név;
- vond össze a kétszer rögzített embereket, ahogy a @doc(duplicates.merge) mutatja.

## This file would take the account past the storage it is allowed.

A fotók és fájlok beleszámítanak a fiókod tárhelyébe: 100 MB az ingyenes csomagban, teljes hozzáféréssel több. Távolítsd el a fotókat vagy fájlokat, amelyekre már nincs szükséged, vagy szerezz teljes hozzáférést.

## Egy fájl túl nagy

Egyetlen fájl alapból legfeljebb 10 MB lehet, egy ember fotója legfeljebb 5 MB. Kisebbítsd a fájlt, mielőtt feltöltenéd.

## Túl sok lekérés

Egy szkript, egy telefon vagy egy asszisztens percenként több mint 60 lekérést küldött a nevedben. Az API és a telefonos szinkronizálás ezen a kereten osztozik. Várj egy percet, majd lassítsd a szkriptet. Az [API-referencia](/docs/api) elmagyarázza, hogyan ütemezd a lekéréseket.

## Ha a számok mások

Aki a Monicádat üzemelteti, más korlátokat is megadhat. Ilyenkor a látott üzenet azt a számot mondja, amely rád vonatkozik.
