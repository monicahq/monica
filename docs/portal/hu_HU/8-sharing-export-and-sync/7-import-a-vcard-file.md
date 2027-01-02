---
id: import.vcard
title: vCard-fájl importálása
description: Hozd be egy .vcf fájl névjegyeit egy széfbe, nézd meg előre, mit tartalmaz a fájl, és válaszd ki, mi legyen azokkal az emberekkel, akik már megvannak a széfben.
slug: vcard-fajl-importalasa
section: megosztas-exportalas-es-szinkronizalas
last_updated: 2026-12-20
---

# vCard-fájl importálása

A vCard-fájl, `.vcf` kiterjesztéssel, az, amit egy telefon, egy levelezőszolgáltató vagy egy másik névjegykezelő alkalmazás exportál. Egy névjegyet vagy sokat tartalmazhat. A Monica beolvassa, megmutatja, mit tartalmaz, és a megerősítésed után hozzáadja a névjegyeket egy széfhez.

Az importálást két helyen indíthatod:

- **A széf Emberek oldaláról.** A névjegyek abba a széfbe kerülnek, és semmi nem kérdezi, hová.
- **A beállításaid Importálás képernyőjéről.** A fájl beolvasása után te választod ki a széfet, vagy nevezel meg egy újat.

## Mielőtt belekezdesz

- **Mód arra, hogy megerősítsd, te vagy az.** Amikor ezt választod: **A fájl beolvasása**, a Monica megkéri, hogy erősítsd meg, te vagy az, a jelszavaddal, egy azonosítókulccsal vagy az e-mail-címedre küldött hivatkozással.
- **Egy széf a névjegyeknek, vagy hely egy újnak.** Az ingyenes csomag korlátozza, hány névjegyet és széfet tarthat egy fiók, ahogy a @doc(reference.limits) felsorolja. Ha a fájl átlépne egy korlátot, a Monica nem indítja el az importálást, és megmondja, melyiket.

## A fájl importálása egy széfbe

::::steps
:::step title="Nyisd meg az importálást a széfből"
Nyisd meg a széfet, majd az **Emberek** oldalt. A **Valaki hozzáadása** melletti menüben válaszd a **vCard-fájl importálása** lehetőséget. A képernyő megnevezi a széfet, amelybe a névjegyek kerülnek.
:::

:::step title="Válaszd ki a fájlt"
Válaszd ki a `.vcf` fájlodat, majd válaszd ezt: **A fájl beolvasása**. Még semmi nem íródik. A Monica felsorolja, hány névjegyet tartalmaz a fájl, és hány e-mail-cím, telefonszám, cím és fotó tartozik hozzájuk.
:::

:::step title="Indítsd el az importálást"
A széf látható, és nem módosítható. Válaszd ezt: **Az importálás indítása**. Amikor véget ér, e-mailt kapsz, és a képernyő megmutatja, hány névjegy került át, és mely kártyák maradtak ki.
:::
::::

Ez az út csak vCard-fájlt fogad el. A széfből indított importálás a Monica-exportot a beolvasás után elutasítja, és az indoklás a beállításaid Importálás képernyőjére irányít.

## A fájl importálása a beállításokból

::::steps
:::step title="Nyisd meg az importálás képernyőt"
Nyisd meg a **Beállítások**, majd az **Importálás** lehetőséget. A képernyő felsorolja az általa elfogadott fájlfajtákat: egy Monica 4 exportot és egy Monica exportot, mindkettő `.json` kiterjesztéssel, valamint egy vCard-fájlt, `.vcf` kiterjesztéssel.
:::

:::step title="Válaszd ki a fájlt"
Válaszd ki a `.vcf` fájlodat, majd válaszd ezt: **A fájl beolvasása**. Még semmi nem íródik, és a Monica felsorolja, mit tartalmaz a fájl.
:::

:::step title="Válaszd ki a széfet"
Válassz egy meglévő széfet, vagy nevezz meg egy újat. Egy vCard-fájl esetén a Monica nem kérdezi meg, melyik névjegy vagy te, mert a fájl senkit nem nevez meg.
:::

:::step title="Indítsd el az importálást"
Válaszd ezt: **Az importálás indítása**. Amikor véget ér, e-mailt kapsz, és a képernyő megmutatja, hány névjegy került át, és mely kártyák maradtak ki.
:::
::::

## Ha az emberek már a széfben vannak

Minden importált névjegy megjegyzi annak a kártyának az azonosítóját, amelyből származik. Ha a széf már tartalmaz ebből a fájlból készült kártyákból létrejött névjegyeket, a Monica megmondja, hányat, és egyszer kérdez mindegyikről:

- **Hagyja ki őket.** Ez az alapból kiválasztott lehetőség.
- **Adja hozzá őket újra új névjegyként.** Minden pár ilyenkor megjelenik a Duplikátumok képernyőn, ahol összevonhatod őket.

Az importálás csak hozzáad névjegyeket. Soha nem módosít, nem von össze, és nem cserél le egy névjegyet, amely már a széfben van.

## Mi kerül át

Minden név, e-mail-cím, telefonszám, postai cím, születésnap és beágyazott fotó átkerül. Ami számára nincs mező a névjegy sablonjában, az a névjegy kártyáján marad, és a jelentés megszámolja. A webcímként megadott fotót a Monica nem tölti le, és a jelentés olyanként számolja, amely nem került át.

Néhány kártya kimarad, és a jelentés mindegyiket felsorolja a fájlbeli helyével és a nevével, amelyet viselt:

- egy sérült vagy csonka kártya;
- egy kártya, amelyen nincs név, szervezet, becenév, e-mail-cím vagy telefonszám;
- egy csoportkártya, amely más kártyákat sorol fel tagként.

A fájl minden kártyáját vagy importálja, vagy felsorolja, így semmi nem tűnik el csendben.

## Importálás visszavonása

Amíg az importálás ír, válaszd ezt: **Az importálás leállítása**, majd ezt: **Leállítás és visszavonás**, hogy eltávolítsd mindazt, amit írt. A fiókod olyan marad, mint az indulás előtt volt.

## Következő lépések

- @doc(export.vcard), hogy fájlként kivigyél egy névjegyet.
- @doc(import.monica-classic), hogy átköltözz a Monica Classicról.
