---
id: customise.possession-insurance
title: Rögzítsd, hogyan van biztosítva egy vagyontárgy
description: Rögzítsd, ki biztosít egy vagyontárgyat, mekkora összegre és meddig, egy bejegyzéssel biztosítási időszakonként.
slug: rogzitsd-hogyan-van-biztositva-egy-vagyontargy
section: sablonok-es-testreszabas
last_updated: 2026-11-20
---

# Rögzítsd, hogyan van biztosítva egy vagyontárgy

A biztosítási bejegyzés megmondja, ki biztosítja egy @doc(customise.possessions, "vagyontárgyadat"), mekkora összegre és meddig. Minden bejegyzés egy biztosítási időszakot fed le, így a bejegyzések listája annak a története, hogyan volt fedezve a vagyontárgy.

Monica Geller a nagyanyja gyűrűjét az otthonbiztosításával biztosítja 1900 $ összegre, egyedileg megnevezve, 2027. január 1-ig. Amikor a kötvény új értéken megújul, új bejegyzést ad hozzá, a régit pedig lejártnak jelöli.

Nyiss meg egy vagyontárgyat, és válaszd a **Biztosítás** lehetőséget a szakaszai listájában, közvetlenül a **Tranzakciók** alatt. A mellette lévő szám megmondja, hány bejegyzést tartalmaz.

## Miért fontos

A szakasz teteje visszaolvassa a fedezetet:

- **Jelenleg biztosítva**: az aktív bejegyzés biztosítási összege, a biztosító, és hogy a vagyontárgy egyedileg meg van-e nevezve, vagy az otthon általános berendezései közé tartozik.
- **Jelenlegi becsült érték**: a vagyontárgy legutóbbi @doc(customise.possession-valuations, "értékbecslése"), vagy a bejelentett értéke, amíg nincs értékbecslése, és hogyan viszonyul a biztosítási összeghez.
- **Következő megújítás**: a nap, amikor az aktív bejegyzés véget ér vagy megújul, és mennyire van messze.

Ha a vagyontárgy kevesebbre van biztosítva ennél az értéknél, egy figyelmeztetés megmondja, mennyivel, és azt javasolja, kérd meg a biztosítót, hogy a megújítás előtt frissítse a biztosítási összeget. A két értéket csak akkor hasonlítja össze, ha ugyanabban a pénznemben vannak. Semmi sem számítódik át.

A vagyontárgy **Áttekintés** nézete a **Biztosítva** sorát ugyanebből a bejegyzésből olvassa.

## Bejegyzés hozzáadása

::::steps
:::step title="Nyisd meg az űrlapot"
A **Biztosítás** alatt válaszd a **Biztosítási bejegyzés hozzáadása** gombot.

::screenshot{label="Az Eljegyzési gyűrű Biztosítás oldala, a Biztosítási bejegyzés hozzáadása gombbal és a felsorolt Chubb-kötvénnyel" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Nevezd meg a biztosítót és a státuszt"
Írd be a **Biztosító** nevét, és válassz egy státuszt a **Státusz** mezőben: aktív, függőben, lejárt vagy törölt. A státusz az, amit te választasz; magától nem változik, amikor a záró dátum elmúlik.
:::

:::step title="Add meg az összeget és a dátumokat"
Töltsd ki a **Biztosítási összeg** és a **Pénznem** mezőt, és az **Önrész** mezőt, ha van. Add meg a napot, amikor az időszak **Kezdete**, és a napot, amikor **Lejár vagy megújul**, vagy hagyd üresen a végét a lejárat nélküli kötvénynél.

::screenshot{label="A biztosítási bejegyzés űrlapja kitöltve az eljegyzési gyűrű Chubb-kötvényével, a biztosítási összeggel, a pénznemmel, az önrésszel és a kezdő dátummal" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Mentsd el"
Pipáld ki az **Egyedileg megnevezve a kötvényben** jelölőnégyzetet, ha a kötvény megnevezi ezt a vagyontárgyat. Ha szeretnéd, adj meg kötvényszámot, azt, hogy mit fedez, kit kell hívni a biztosítónál, vagy egy jegyzetet, majd válaszd a **Bejegyzés hozzáadása** gombot.
:::
::::

A biztosító, a státusz és a biztosítási összeg a pénznemével kötelező.

## Olvasd a listát

Az aktív bejegyzések járnak elöl, utánuk a függőben lévők, a lejártak és a törölt bejegyzések, mindegyik csoporton belül a legkésőbb kezdődők elöl. Minden bejegyzés megadja a biztosítóját és a státuszát, mit fedez, a biztosítási összegét, a kötvényszámát, az időszakát, az önrészét, hogy egyedileg meg van-e nevezve, kit kell hívni, a jegyzetét, és hogy mikor adták hozzá és módosították utoljára.

## Javítás vagy törlés

Amikor a kötvény új biztosítási összeggel megújul, vagy biztosítót váltasz, adj hozzá új bejegyzést a régi szerkesztése helyett. Válaszd a **Szerkesztés** gombot, ha egy bejegyzés hibáját javítod, módosítsd, amit szükséges, és válaszd a **Módosítások mentése** gombot. A többi bejegyzést ez nem érinti.

:::warning
A bejegyzés törlése nem vonható vissza, és a fedezet története elveszíti azt a biztosítási időszakot.
:::

Válaszd a **Törlés** gombot, olvasd el a figyelmeztetést, majd válaszd újra a **Törlés** gombot, vagy a **Megtartás** gombot, hogy úgy hagyd, ahogy volt. A vagyontárgy törlése a biztosítási bejegyzéseit is törli.

## Az API-ból vagy egy asszisztenssel

A biztosítási bejegyzések az [API-referencia](/docs/api) segítségével és egy csatlakoztatott asszisztenssel is felsorolhatók, hozzáadhatók, módosíthatók és törölhetők, ahogy az [MCP-útmutató](/docs/mcp) elmagyarázza.
