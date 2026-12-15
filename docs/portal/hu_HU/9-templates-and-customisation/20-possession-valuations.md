---
id: customise.possession-valuations
title: Rögzítsd, mennyit ér egy vagyontárgy
description: Rögzíts becsléseket arról, mennyit ér egy vagyontárgy, mindegyiket a saját dátumával, és olvasd le, hogyan változott az értéke az évek során.
slug: rogzitsd-mennyit-er-egy-vagyontargy
section: sablonok-es-testreszabas
last_updated: 2026-11-20
---

# Rögzítsd, mennyit ér egy vagyontárgy

Az értékbecslés megmondja, mennyit ért egy @doc(customise.possessions, "vagyontárgyad") egy adott napon, és honnan származik ez az összeg: a saját becslésed, egy szakértői értékbecslés, egy biztosítási bejelentés, egy árverési eredmény, egy hasonló hirdetés vagy egy kapott ajánlat. A dátum szerint legutóbbi értékbecslés az, amennyit a vagyontárgy most ér.

Monica Geller 2019-ben 1500 $-ra becsülte a nagyanyja gyűrűjét, hasonló gyűrűk hirdetései alapján. 2026 márciusában egy ékszerész 2100 $-ra értékelte. Mindkettőt rögzíti, és a szakértői értékbecslés lesz a gyűrű jelenlegi értéke.

Nyiss meg egy vagyontárgyat, és válaszd az **Értékbecslések** lehetőséget a szakaszai listájában. A mellette lévő szám megmondja, hány értékbecslést tartalmaz.

## Miért nem szerkeszthető soha egy értékbecslés

Minden értékbecslés pontosan úgy marad meg, ahogy rögzítetted, így a lista megmutatja, hogyan változott az érték az évek során. Egy összeg javításához rögzíts új értékbecslést a régi módosítása helyett. A jelenlegi előtti dátumú értékbecslés a történetbe kerül, a jelenlegi érték pedig marad, ahol volt.

Használj értékbecslést, valahányszor valaki értéket állapít meg a vagyontárgyra. A **Bejelentett érték**, amelyet egy vagyontárgy hozzáadásakor megadsz, az, amennyibe a pótlása kerülne; miután a vagyontárgynak van értékbecslése, az értékbecslés átveszi a helyét mindenhol, ahol jelenlegi érték látható.

## Olvasd le, mennyit ér

A szakasz teteje visszaolvassa az értéket:

- **Jelenlegi érték**: a legutóbbi értékbecslés összege, a típusával és dátumával.
- **Változás az előzőhöz képest**: mennyivel ment fel vagy le az előtte lévő értékbecslés óta.
- **Biztosítva**: mit fedez az aktív @doc(customise.possession-insurance, "biztosítási bejegyzése"). Ha ez kevesebb a jelenlegi értéknél, megmondja, mennyivel.

Két összeget csak akkor hasonlít össze, ha ugyanabban a pénznemben vannak. Semmi sem számítódik át.

A vagyontárgy **Áttekintés** nézete ugyanezt a jelenlegi értéket mutatja, honnan származik és hogyan változott, egy hivatkozással új rögzítéséhez. A **Biztosítás** szakasz is összehasonlítja vele a biztosítási összeget.

## Értékbecslés rögzítése

::::steps
:::step title="Nyisd meg az űrlapot"
Az **Értékbecslések** alatt válaszd az **Értékbecslés rögzítése** gombot. Választhatod az **Értékbecslés rögzítése** lehetőséget is a **Szerkesztés** melletti menüben, a vagyontárgy tetején.

::screenshot{label="Az Eljegyzési gyűrű Értékbecslések oldala, az Értékbecslés rögzítése gombbal és három értékbecslés történetével" src="1-possessions.valuations.index.webp"}
:::

:::step title="Mondd meg, honnan származik az összeg"
Válassz egy típust a **Típus** mezőben, a **Dátum** mezőben azt a napot, amelyre az összeg vonatkozik, és a **Megbízhatóság** mezőben azt, ha tudod, mennyire biztos: biztos, valószínű vagy bizonytalan.
:::

:::step title="Add meg az összeget"
Töltsd ki az **Összeg** és a **Pénznem** mezőt. Az alattuk lévő sor megmondja, mit változtat az értékbecslés: hogy a jelenlegi érték lesz-e, és mennyivel mozdítja el.
:::

:::step title="Mentsd el"
Ha szeretnéd, add meg, ki adta az összeget, hogyan, egy hivatkozási számot, egy hivatkozást, ahol ellenőrizhető, egy jegyzetet, vagy egy bizonyítványt vagy hirdetést, majd válaszd az **Értékbecslés hozzáadása** gombot.
:::
::::

A típus, a dátum, az összeg és a pénznem kötelező.

## Olvasd a történetet

Az értékbecslések a legújabbal elöl vannak felsorolva, és azt, amelyik a jelenlegi értéket adja, **Jelenlegi érték** jelöli. Mindegyik megadja a típusát, a dátumát, ki adta, az összegét és hogyan változott az előtte lévőhöz képest, majd a megbízhatóságát, a módszerét, a hivatkozási számát, a forrás hivatkozását, a jegyzetét és a hozzá csatolt dokumentumokat.

## Törlés

Csak akkor törölj értékbecslést, ha tévedésből rögzítették, például kétszer adták meg. Válaszd a **Törlés** gombot, és a figyelmeztetés megmondja, mi lesz a jelenlegi érték, miután eltűnt.

:::warning
Az értékbecslés törlése nem vonható vissza, és a hozzá csatolt dokumentumok is vele mennek.
:::

Válaszd újra a **Törlés** gombot a megerősítéshez, vagy a **Megtartás** gombot, hogy úgy hagyd, ahogy volt. A vagyontárgy törlése az értékbecsléseit is törli.

## Az API-ból vagy egy asszisztenssel

Az értékbecslések az [API-referencia](/docs/api) segítségével és egy csatlakoztatott asszisztenssel is felsorolhatók, rögzíthetők és törölhetők, ahogy az [MCP-útmutató](/docs/mcp) elmagyarázza.
