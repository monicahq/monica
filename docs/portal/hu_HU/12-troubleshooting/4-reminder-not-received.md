---
id: troubleshoot.reminder-not-received
title: Egy emlékeztető nem érkezett meg
description: Menj végig az ellenőrzéseken sorrendben, az emlékeztető dátumától és időzónájától a csatornáidig, hogy kiderüljön, miért nem érkezett meg.
slug: egy-emlekezteto-nem-erkezett-meg
section: hibaelharitas
last_updated: 2026-09-29
---

# Egy emlékeztető nem érkezett meg

Menj végig ezeken az ellenőrzéseken sorrendben. Mindegyik megmondja, hol nézd meg. A @doc(reminders.how-they-work) elmagyarázza a teljes utat az emlékeztetőtől a postaládádig.

## 1. Megvan az emlékeztető, és aktív?

Nyisd meg a névjegy oldalát, majd az **Emlékeztetők** panel alján ezt: **Az összes emlékeztető erről: …**. Nyisd meg az emlékeztetőt.

- **Az oldala azt mondja, hogy le van állítva**, például: **Semmi sem megy ki, amíg a rekord törölve van** vagy **Ennek az emlékeztetőnek nincs követendő dátuma**. A névjegyét törölték, vagy a dátumot, amelyet olvasott, törölték vagy levették a sablonról. A @doc(reminders.answer) felsorol minden esetet, és hogy mit tegyél.
- **A dátum még nincs listázva.** A Monica minden éjjel megtervezi a következő hónapok dátumait. Egy messzi napra most hozzáadott emlékeztető dátuma lehet, hogy még nem látszik.

## 2. Megválaszolták már a dátumot?

Amint egy dátumnál megjelölték az **Eszembe jutott** vagy az **Elfelejtettem** lehetőséget, többé semmi nem megy ki rá. Nézd meg az emlékeztető **Előzmények** részét.

## 3. A megfelelő nap és idő volt?

Az emlékeztető a napján érkezik, a helyi idejében, a saját időzónájában, és soha nem előbb. Egy New York-i 9:00-ra beállított emlékeztető Párizsban 15:00-kor érkezik. Nyisd meg az emlékeztetőt a **Szerkesztés** gombbal, hogy lásd az **Időzóna** mezőt, ahogy a @doc(reminders.create) elmagyarázza.

## 4. Be van kapcsolva és működik egy csatorna?

Nyisd meg a beállításaidat, és válaszd az **Értesítések** lehetőséget.

- **Minden csatorna ki van kapcsolva.** A Monica rögzíti az emlékeztetőt, de semmit nem küld. Kapcsolj be egyet.
- **Egy csatorna azt mondja, hogy ki lett kapcsolva.** Egymás után többször nem jutott át rajta semmi, ezért a Monica felhagyott a használatával, és e-mailt küldött neked. Hárítsd el az okot, és kapcsold vissza. Lásd a @doc(notifications.channels) oldalt.
- **Válaszd a Teszt küldése lehetőséget** egy csatornán. Ha a teszt megérkezik, a csatorna működik.

## 5. Kiment?

A beállításaidban válaszd a **Naplók**, majd az **Elküldött e-mailek** lehetőséget. Az emlékeztető e-mailje az emlékeztető szövege alatt szerepel. Ha ott van, a gond a Monica és a postaládád között van: lásd a @doc(troubleshoot.no-email) oldalt.

Most is küldhetsz magadnak egy másolatot: a széf **Emlékeztetők** részében válaszd az emlékeztetőn a **Több**, majd a **Küldj nekem egy tesztet** lehetőséget.

## 6. Csendes órák és napi összefoglaló

Ha az API-n keresztül csendes órákat vagy napi összefoglalót állítottál be, egy emlékeztető megvárhatja a csendes órák végét, vagy az összefoglalóban érkezhet meg, az általad választott órában.

## Annak, aki a példányt üzemelteti

Az emlékeztetőkhöz két dolognak kell folyamatosan futnia:

- **Az ütemező**, percenként. Minden éjjel megtervezi a dátumokat, és öt percenként elküldi, ami esedékes.
- **Egy sorfeldolgozó**, amely a `high` és a `low` sort szolgálja ki.

Ha az ütemező nem fut, soha egyetlen emlékeztető sem megy ki, a tesztüzenetek pedig továbbra is működnek, ezért könnyű nem észrevenni.
