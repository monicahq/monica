---
id: reminders.how-they-work
title: Hogyan jutnak el hozzád az emlékeztetők
description: Tudd meg, mikor megy ki egy emlékeztető, miért tartja meg a saját időzónáját, és mi késleltetheti.
slug: hogyan-jutnak-el-hozzad-az-emlekeztetok
section: emlekeztetok-es-ertesitesek
last_updated: 2026-09-29
---

# Hogyan jutnak el hozzád az emlékeztetők

Pontosan mikor szólnak neked, melyik csatornán, és mi tarthat vissza egy emlékeztetőt.

## Egy emlékeztető és a dátumai

Az emlékeztető egy szabály: „Chandler születésnapja, minden évben április 8-án, 9:00-kor New York-i idő szerint”. Minden nap, amelyre a szabály esik, külön dátum, amelyre külön válaszolsz. Az ismétlődő emlékeztetőnek sok dátuma van, az egyszeri emlékeztetőnek egyetlen.

A Monica nem tárol egyszerre minden jövőbeli dátumot. Minden éjjel megtervezi azokat a dátumokat, amelyek az előttünk álló hónapokra esnek, alapértelmezés szerint 90 napra, és az idő múlásával többet ad hozzá. Ezért mutatja a széf **Emlékeztetők** oldala a következő néhány hónapot, nem a következő tíz évet.

Amikor módosítod egy emlékeztető ütemezését, a Monica törli a megtervezett dátumokat, és az új szabályból újakat tervez. A már megválaszolt dátumok úgy maradnak, ahogy voltak.

## A napon

Egy dátum a helyi idejében esedékes, az emlékeztető saját időzónájában. A Monica néhány percenként elküld mindent, ami esedékessé vált, egyszer minden bekapcsolt csatornán. A 9:00-ra szóló emlékeztető ezért 9:00-kor érkezik, vagy néhány perccel utána.

A nap előtt semmi sem megy ki. A Monica soha nem figyelmeztet egy héttel egy születésnap előtt: ha időt szeretnél hagyni az ajándékvásárlásra, adj hozzá egy második emlékeztetőt egy héttel korábbra.

## Miért tartja meg egy emlékeztető a saját időzónáját

Minden emlékeztető abban az időzónában van beállítva, amelyet hozzáadáskor választottál, és megtartja. Ha New Yorkból Londonba költözöl, Chandler születésnapi emlékeztetője továbbra is 9:00-kor érkezik New York-i idő szerint, ami Londonban 14:00. A Monica ezt azért teszi, hogy egy helyhez kötött dátum soha ne csússzon el amiatt, hogy utaztál vagy módosítottál egy beállítást. Szerkeszd az emlékeztetőt, hogy másik zónát adj neki.

## Amikor egy csatorna kudarcot vall

Ha egy csatorna nem fogad el egy értesítést, a Monica újra próbálkozik, alapértelmezés szerint összesen legfeljebb háromszor. Ha az adott csatornán többször egymás után semmi sem jut át, alapértelmezés szerint ötször, a Monica kikapcsolja a csatornát, és e-mailt küld neked **A Telegram ki lett kapcsolva** tárggyal, vagy annak a csatornának a nevével, amelyik hibázott, és megmondja, mi volt a válasz. Semmi sem vész el: állítsd helyre a beállításokat, kapcsold vissza a csatornát, és újra szállít értesítéseket. A @doc(notifications.channels) megmutatja, hol.

Az ezen az oldalon szereplő számok alapértelmezett értékek. Aki a használt Monicát üzemelteti, módosíthatja őket.

## Csendes órák és napi összefoglaló

A Monica visszatarthatja az értesítéseket csendes órák alatt, például éjszaka, és elküldheti őket, amikor azok az órák véget érnek. Egy nap értesítéseit egyetlen összefoglalóba is összefoghatja, amelyet a választott órában küld, egy-egy üzenet helyett.

Mindkettő ma az [API](/docs/api) segítségével állítható be. Az alkalmazás egyetlen képernyője sem módosítja őket még.

## Mi állít le egy emlékeztetőt

- **Megválaszolod a dátumot.** Minden, ami még küldésre vár ahhoz a dátumhoz, elvész. A @doc(reminders.answer) elmagyarázza a válaszokat.
- **Törlöd az emlékeztetőt.** Semmi több nem megy ki.
- **A névjegy törölve.** Az emlékeztetői vele együtt leállnak.
- **A dátum, amelyet olvasott, eltűnik.** A születésnapi emlékeztető leáll, amikor a születésnapot törlik, és újat lehet építeni, amikor újra beírod a dátumot. Akkor is leáll, amikor a mező lekerül a névjegy sablonjáról, és magától újraindul, amikor a mező visszatér.
- **Egyetlen csatorna sincs bekapcsolva.** A Monica tovább rögzíti az emlékeztetőidet, és te csak akkor látod őket, amikor megnyitod az alkalmazást.

## Következő lépések

- @doc(notifications.channels, "Válaszd ki, hogyan értesülsz").
- @doc(reminders.create, "Emlékeztető beállítása").
