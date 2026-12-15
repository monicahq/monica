---
id: customise.possession-locations
title: Rögzítsd, hol tartod a vagyontárgyat
description: Rögzítsd, hol őrzik most a vagyontárgyat, helyezd át máshová, és kövesd, hol járt eddig mindenütt.
slug: rogzitsd-hol-tartod-a-vagyontargyat
section: sablonok-es-testreszabas
last_updated: 2026-11-20
---

# Rögzítsd, hol tartod a vagyontárgyat

A dolgok mozognak. Egy óra egy hétre az ékszerészhez kerül, egy festmény a folyosóról a dolgozószobába költözik, egy doboznyi levél raktárba kerül, amíg távol vagy. Az egyik @doc(customise.possessions, "vagyontárgyad") **Helyszínek** szakasza két kérdésre felel: hol van most, és hol volt eddig?

Chandler és Joey csocsóasztala 1996-tól a nappalijukban állt, 2004-ben a raktárba került, amikor kiköltöztek, és 2005-ben visszakerült Joey új lakásába. Ez három tartózkodás: egy a nappaliban, egy a raktárban, és egy Joey-nál, ahol az asztal most van.

Nyiss meg egy vagyontárgyat, és válaszd a **Helyszínek** lehetőséget a szakaszai listájában. A mellette lévő szám megmondja, hány tartózkodása van.

## Tartózkodások és helyszínek

A tartózkodás egy hely és azok a napok, amelyeket a vagyontárgy ott töltött. A hely az egyik @doc(customise.locations, "helyszíned"), amelyet egyszer állítasz be a beállításokban, és minden vagyontárgy megosztja. A szakasz tetején lévő **Helyszínek kezelése** megnyitja őket.

Az a tartózkodás, amelyhez nincs távozási nap, a nyitott tartózkodás: ahol a vagyontárgy most van. Egy vagyontárgynak legfeljebb egy van. Ez a helyszín látszik a **Minden javak** nézetben és a vagyontárgy oldalán is, így a kettő sosem mond ellent egymásnak.

## Olvasd le, hol van és hol volt

Ha a vagyontárgynak van nyitott tartózkodása, a **Jelenleg itt őrzik:** megmutatja a helyszínt a körülötte lévő helyekkel, például `Central Perk › Hátsó szoba`, és a legközelebbi olyan hely címét, amelynek van. Alatta az **Ettől** megadja az érkezés napját, az **Ott töltött idő** azt, mennyi ideje van ott, a **Miért van ott** pedig az általad megadott okot.

Ha egyetlen tartózkodás sem nyitott, a szakasz azt mondja, hogy a vagyontárgyat most sehol sem őrzik.

A **Minden tartózkodás** következik, a legújabbal elöl, azzal, hány tartózkodás van és hány helyszínen. Minden tartózkodás megadja a helyszínét, az időszakát, mennyi ideig tartott, az okát és a jegyzetét. A nyitottnál az áll: **Most itt van**. Ha két tartózkodás között semmit sem rögzítettek, a köztük lévő sor megmondja, mennyi ideig.

## Helyezd át máshová

A vagyontárgy áthelyezése lezárja azt a tartózkodást, ahol most van, és ugyanazon a napon megnyitja a következőt.

::::steps
:::step title="Nyisd meg az űrlapot"
A **Helyszínek** alatt válaszd az **Áthelyezés máshová** gombot.

::screenshot{label="Az Eljegyzési gyűrű Helyszínek oldala, az Áthelyezés máshová gombbal és a Házam Hálószobájában töltött tartózkodásával" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Válaszd ki, hová kerül"
Válassz egy helyszínt az **Áthelyezés ide** alatt. Mindegyik azokkal a helyekkel együtt látszik, amelyekben található, így a két azonos nevű polc megkülönböztethető.
:::

:::step title="Mondd meg, mikor és miért"
Az **Átkerült** a mai nappal indul; módosítsd, ha az áthelyezés korábban történt. Add meg az okot az **Ok** mezőben és egy jegyzetet a **Jegyzet** mezőben, ha érdemes megjegyezni. Az űrlap alatti sor megmondja, melyik tartózkodás zárul, és melyik nyílik.
:::

:::step title="Mentsd el az áthelyezést"
Válaszd az **Áthelyezés** gombot.
:::
::::

Az áthelyezést elutasítja a rendszer, ha a vagyontárgy már abban a helyszínben van, vagy ha a napja korábbi, mint a nyitott tartózkodás kezdete. Ebben a második esetben inkább a nyitott tartózkodást javítsd.

Ha egy helyszínt a @doc(customise.possessions, "vagyontárgy hozzáadásakor") választasz, az megnyitja az első tartózkodását, a hozzáadás napján. A vagyontárgy szerkesztő űrlapján a helyszín módosítása az aznapra datált áthelyezés, a törlése pedig aznap lezárja a nyitott tartózkodást.

## Javíts egy tartózkodást

Az emlékezet nem mindig pontos. Válaszd a **Javítás** gombot egy tartózkodásnál, hogy módosítsd a helyszínét, az érkezése napját, a távozása napját, az okát vagy a jegyzetét. Hagyd üresen az **Érkezett** mezőt, ha nem tudod a napot.

Egy tartózkodás javítása csak azt a tartózkodást módosítja. Az előtte és utána lévők megtartják a dátumaikat, ezért javítsd őket is, ha változtak. A múltbeli tartózkodásnak mindig van távozási napja. A nyitottnak nincs: helyezd át a vagyontárgyat, hogy lezárd.

## Törölj egy tartózkodást

Válaszd a **Törlés** gombot a tévedésből rögzített tartózkodásnál. Az időszaka ekkor rögzítetlenként látszik, és maga a helyszín megmarad a helyszíneid között. A nyitott tartózkodás törlése után a vagyontárgynak nincs jelenlegi helyszíne, amíg át nem helyezed.

:::warning
A tartózkodás törlése nem vonható vissza.
:::

Válaszd újra a **Törlés** gombot a megerősítéshez, vagy a **Megtartás** gombot, hogy úgy hagyd, ahogy volt. A vagyontárgy törlése a tartózkodásait is törli.

## A történettel rendelkező helyszín nem törölhető

Az a helyszín, amelyre bármely tartózkodás hivatkozik, a jelenlegi vagy egy korábbi, nem törölhető a helyszíneid közül, így a vagyontárgyaid története soha nem vész el véletlenül. A beállítások megmondják, hány tartózkodás van ott. Előbb javítsd vagy töröld ezeket a tartózkodásokat.

## Az API-ból vagy egy asszisztenssel

A tartózkodások az [API-referencia](/docs/api) segítségével és egy csatlakoztatott asszisztenssel is felsorolhatók, áthelyezhetők, javíthatók és törölhetők, ahogy az [MCP-útmutató](/docs/mcp) elmagyarázza.
