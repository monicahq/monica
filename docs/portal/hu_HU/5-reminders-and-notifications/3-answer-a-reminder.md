---
id: reminders.answer
title: Emlékeztetőre válaszolás
description: Mondd meg a Monicának, hogy emlékeztél-e vagy elfelejtetted, amikor eljön egy emlékeztető napja, és találd meg, mi esedékes vagy mi következik.
slug: emlekeztetore-valaszolas
section: emlekeztetok-es-ertesitesek
last_updated: 2027-01-01
---

# Emlékeztetőre válaszolás

Amikor eljön egy emlékeztető napja, mondd meg a Monicának, megtetted-e, amiről szólt. A válaszod lezárja azt a dátumot, leállít mindent, ami még küldésre vár hozzá, és megmarad, hogy idővel láthasd, kivel tartasz kapcsolatot.

## Hol várnak az emlékeztetők

Minden dátum, amelyre egy emlékeztető esik, három helyen vár a válaszodra:

- **A névjegy oldalán.** Az **Áttekintés** fül **Emlékeztetők** panelje felsorolja a dátumait a **Mind**, **Lejárt**, **Ma** és **Közelgő** alatt.
- **A névjegy emlékeztetőinek oldalán.** Válaszd a panel alján az **Az összes emlékeztető erről: Chandler** hivatkozást. Ez hozzáad egy **Előzmények** részt a már megválaszolt dátumokról, és megmutatja, hányra emlékeztél és hányat felejtettél el az elmúlt 12 hónapban.
- **A széfben.** A széf oldalsávjában válaszd az **Emlékeztetők** pontot. A **Közelgő** felsorol minden még hátralévő dátumot a széfben, a lejártakkal elöl. A **Csoportosítás** alatt válaszd a **Mikor megy ki** vagy a **Névjegy** lehetőséget.

::screenshot{label="A széf Emlékeztetők képernyője a Közelgő fülön, egy lejárt, Chandler Bingről szóló emlékeztetővel, amely az Eszembe jutott és az Elfelejtettem gombot mutatja, utána a közelgő emlékeztetőkkel" src="1-reminders.index.webp"}

A széf **Emlékeztetők** oldalának két másik füle is van. Az **Elküldve** a már kézbesített emlékeztetőket sorolja fel, és hogy melyik csatornán. Az **Előzmények** a megadott válaszaidat sorolja fel.

## Kérdezd meg egy asszisztenst, mi következik

A Monicához csatlakoztatott asszisztens egyszerre meg tudja válaszolni ugyanazt a kérdést, mint a széf irányítópultja: „Mit kell megjegyeznem ma és ezen a héten a Barátok széfemben?” Felsorolja, mi lejárt, mi esik a mai napra, és mi jön a következő hét napban, a széf minden névjegyére és csoportjára. Kérj hosszabb időszakot, legfeljebb egy évet, és messzebb néz előre.

Ha csak a születésnapokról kérdeznél, mondd ki: „Kinek van ma születésnapja, és kinek lesz hamarosan?” Az asszisztens ekkor azokat a születésnapokat is megtalálja, amelyekhez senki sem kért emlékeztetőt, és megmondja, hány évesek lesznek az emberek, ha a születési év ismert. A bizalmasnak jelölt mezőbe írt születésnap rejtve marad az asszisztens előtt.

Olvasd el a @doc(integrations.overview) oldalt egy asszisztens csatlakoztatásához. Egy szkript ugyanezt megkérdezheti az [API](/docs/api) segítségével.

## Válaszolj egy dátumra

A dátumon válaszd a két válasz egyikét:

- **Eszembe jutott**, ha megtetted, amiről az emlékeztető szólt. Magáról a napról választhatod.
- **Elfelejtettem**, ha a nap elmúlt. A következő naptól választhatod.

A Monica kiírja: **Eszedbe jutottként megőrizve.** vagy **Elfelejtettként megőrizve.**, és áthelyezi a dátumot az előzményekbe.

A válasz végleges. Miután megválaszoltál egy dátumot, nem módosíthatod a választ, és semmi, ami még küldésre várt ahhoz a dátumhoz, nem megy ki. Maga az emlékeztető folytatódik: egy évente ismétlődő születésnap jövőre visszatér, új dátummal, amelyre válaszolhatsz.

A megválaszolatlanul hagyott dátum a **Lejárt** alatt marad. Nem akadályozza meg a következő dátumok érkezését.

Egy emlékeztető minden alkalommal feladatot is létrehozhat, ahogy a @doc(tasks.overview) oldal elmagyarázza. A dátum és a feladat külön zárul le: a dátum megválaszolása nem fejezi be a feladatot, és a feladat befejezése nem válaszol a dátumra.

## Amikor egy emlékeztető leáll

Egy emlékeztető magától leállhat, és az oldala ilyenkor megmondja, miért:

- **Semmi sem megy ki, amíg a rekord törölve van.** A névjegy, amelyről szól, törölve lett.
- **Ennek az emlékeztetőnek nincs követendő dátuma.** Egy mezőből olvasott dátumot, és a dátum törölve lett. Írd be újra a dátumot a névjegyen, az **Emlékeztess erre a dátumra** bejelölve, hogy új emlékeztetőt építs.
- **Ennek az emlékeztetőnek nincs olvasható mezője.** A mező, amelyet olvasott, le lett véve a névjegy sablonjáról. Tedd vissza a mezőt, és az emlékeztető magától újraindul.
- **Semmi sem megy ki, amíg a feladat le van zárva.** A feladatot, amelyről szól, befejezték vagy visszavonták. Nyisd meg újra a feladatot, és a még hátralévő dátumok visszatérnek.

## Következő lépések

- Olvasd el a @doc(reminders.how-they-work) oldalt, hogy pontosan tudd, mikor ér el egy emlékeztető.
- @doc(reminders.create, "Állíts be másik emlékeztetőt").
