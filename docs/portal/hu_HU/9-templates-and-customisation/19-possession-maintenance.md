---
id: customise.possession-maintenance
title: Rögzítsd a vagyontárgyon végzett munkát
description: Rögzítsd a vagyontárgyon végzett munkát, egy bejegyzéssel munkánként, és nézd meg, mikor esedékes a következő.
slug: rogzitsd-a-vagyontargyon-vegzett-munkat
section: sablonok-es-testreszabas
last_updated: 2026-11-20
---

# Rögzítsd a vagyontárgyon végzett munkát

A karbantartási bejegyzés megmondja, milyen munkát végeztek egy @doc(customise.possessions, "vagyontárgyadon"), ki végezte, és mikor kell újra elvégezni. Minden bejegyzés egy munka egy példányon: egy átvizsgálás, egy tisztítás, egy javítás, egy restaurálás. A bejegyzések listája annak a története, hogyan gondoztak a vagyontárgyat.

Rachel Green 2026. március 12-én 40 $-ért szervizeltette a nagyanyja óráját egy órásmesterrel. **Kopott** állapotban ment be, és **Szinte új** állapotban jött vissza, az órásmester pedig azt kéri, hogy egy év múlva mutassa meg újra. Rachel egyetlen karbantartási bejegyzést ad hozzá erre a munkára. Amikor jövőre visszaviszi az órát, újat ad hozzá.

Nyiss meg egy vagyontárgyat, és válaszd a **Karbantartás** lehetőséget a szakaszai listájában, az **Eredet** és a **Kölcsönzések** között. A mellette lévő szám megmondja, hány bejegyzést tartalmaz.

## Mit tartalmaz egy bejegyzés

- **Típus**: milyen fajta munka volt. Válassz az **Átvizsgálás**, **Tisztítás**, **Szervizelés**, **Javítás**, **Restaurálás**, **Alkatrészcsere**, **Állagmegóvás** vagy **Egyéb** közül. Minden típusnak saját színe van a listában.
- **Cím**: mit csináltak, néhány szóban, például `Éves szerviz` vagy `Új szíj`.
- **Elvégezte**: a személy vagy a műhely, aki a munkát végezte, szövegként megírva.
- **Elvégezve**: a nap, amikor a munkát elvégezték. Nem lehet a jövőben.
- **Költség** és **Pénznem**: mennyibe került a munka. A költséghez pénznem kell, és nem lehet nullánál kisebb.
- **Állapot előtte** és **Állapot utána**: milyen állapotban volt a vagyontárgy a munka előtt és után. Együtt megmutatják, mit változtatott a munka.
- **Következő esedékesség**: a nap, amikor a munkát újra el kell végezni. Nem lehet korábbi, mint a nap, amikor a munkát elvégezték.
- **Leírás**: mit találtak és mit csináltak, olyan részletesen, amilyen részletesen szeretnéd.

Az állapotok a fiókodéi, abban a sorrendben listázva, amelyben a @doc(customise.possession-conditions, "Javak állapotai") között megadtad őket. Nevezz át ott egy állapotot, és minden bejegyzés az új nevet mutatja. Törölj egyet, és az azt megnevező bejegyzések azon az oldalon **Nincs rögzítve** feliratot mutatnak.

A költség csak a bejegyzésen van tárolva. Nem számít bele a vagyontárgy @doc(customise.possession-transactions, "tranzakcióiba"), sem a bejelentett értékébe, és soha nem számítódik át másik pénznemre. Ha azt szeretnéd, hogy a pénz a tranzakciók között is megjelenjen, rögzíts egy tranzakciót is.

## Bejegyzés hozzáadása

::::steps
:::step title="Nyisd meg az űrlapot"
A **Karbantartás** alatt válaszd a **Karbantartási bejegyzés** gombot. Az **Új karbantartási bejegyzés** űrlap megnyílik a lista fölött.

::screenshot{label="Az Eljegyzési gyűrű Karbantartás oldala, a Karbantartási bejegyzés gombbal és a felsorolt tisztítással és karmok ellenőrzésével" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Mondd meg, mit csináltak"
Válassz egy típust a **Típus** mezőben, írj egy címet a **Cím** mezőbe, és add meg a napot az **Elvégezve** mezőben.
:::

:::step title="Add meg a részleteket, amelyeket tudsz"
Töltsd ki az **Elvégezte**, a **Költség** és a **Pénznem**, az **Állapot előtte** és **Állapot utána**, a **Következő esedékesség** napja és a **Leírás** mezőt, ha ismered őket.

::screenshot{label="A karbantartási bejegyzés űrlapja kitöltve az eljegyzési gyűrű tisztításával és karmainak ellenőrzésével, a költségével, állapotaival és következő esedékes dátumával" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Mentsd el"
Válaszd a **Bejegyzés hozzáadása** gombot. A bejegyzés bekerül a listába, és a **Karbantartás** melletti szám követi.
:::
::::

A típus, a cím és az elvégzés napja kötelező. Minden más üresen hagyható, és később hozzáadható.

## Olvasd a listát

A legutóbbi munka jár elöl. Ha két munkát ugyanazon a napon végeztek, az, amelyet utoljára adtál hozzá, jár elöl.

Minden bejegyzés megadja a típusát, a címét, a költségét (vagy **Nincs költség**), ki végezte, a napot, amikor elvégezték, az állapotot előtte és utána (például **Kopott → Szinte új**), a napot, amikor következő esedékes (vagy **Nincs ütemezve**), és a leírását.

## Amikor egy munka esedékessége lejárt

A legutóbbi bejegyzés **Lejárt** jelölést kap, ha a következő esedékességi dátuma elmúlt. Ha a következő esedékesség napja ma van, a bejegyzés holnapig nem számít lejártnak.

Csak a legutóbbi bejegyzés lehet lejárt. Egy későbbi munka felülírja a korábbi ütemezését: ha az óra februárban volt esedékes szervizre, és Rachel márciusban szervizeltette, a februári dátum már nem számít, csak a márciusban megadott dátum.

## Javítás vagy törlés

Minden munka külön bejegyzés. Amikor a munkát újra elvégzik, adj hozzá új bejegyzést a régi szerkesztése helyett, hogy a történet teljes maradjon.

Hiba javításához válaszd a **Szerkesztés** gombot a bejegyzésnél. A **Karbantartási bejegyzés szerkesztése** űrlap megnyílik kitöltve. Módosítsd, amit szükséges, és válaszd a **Módosítások mentése** gombot. A lista sorrendje és a **Lejárt** jelölés követi a változást.

:::warning
A bejegyzés törlése nem vonható vissza, és a karbantartási történet elveszíti azt a munkát.
:::

Válaszd a **Törlés** gombot, olvasd el a figyelmeztetést, majd válaszd újra a **Törlés** gombot, vagy a **Megtartás** gombot, hogy úgy hagyd, ahogy volt. A vagyontárgy törlése a karbantartási bejegyzéseit is törli.

## Ami még nincs kész

Dokumentumokat, például a műhely számláját vagy bizonyítványát, még nem lehet csatolni a karbantartási bejegyzéshez. Egyelőre írd le a leírásba, ami fontos belőlük.

## Az API-ból vagy egy asszisztenssel

A karbantartási bejegyzések az [API-referencia](/docs/api) segítségével és egy csatlakoztatott asszisztenssel is felsorolhatók, hozzáadhatók, módosíthatók és törölhetők, ahogy az [MCP-útmutató](/docs/mcp) elmagyarázza.
