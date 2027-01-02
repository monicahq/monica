---
id: templates.import-export
title: Oszd meg a sablont fájlként
description: Exportálj egy sablont vagy egyetlen szakaszt fájlként, és hozd be egy másik fiókba vagy példányba.
slug: oszd-meg-a-sablont-fajlkent
section: sablonok-es-testreszabas
last_updated: 2026-12-20
---

# Oszd meg a sablont fájlként

Exportálj egy sablont vagy egyetlen szakaszt fájlként, és hozd be egy másik fiókba, a monicahq.com oldalon vagy bármely másik példányon. Használd arra, hogy egy általad készített sablont új fiókba vigyél, egyetlen embernek add oda, vagy megőrizd egy olyan szerkezet másolatát, amelynek a kialakítása sokáig tartott.

## Mit tartalmaz a fájl

A fájl csak a szerkezetet tartalmazza: minden oldalt, szakaszt és mezőt, az általad kialakított sorrendben, valamint az értéklistákat, amelyekből a mezők választanak. Sosem tartalmaz névjegyeket, jegyzeteket, emlékeztetőket, fájlokat vagy fotókat. A **Becenév** nevű mező exportálódik, a benne leírt becenevek nem.

:::note
A címkék is átkerülnek. Ha egy mezőt valakiről neveztél el, nevezd át, mielőtt a fájl elhagyja a gépedet.
:::

## Sablon exportálása

Csak a közzétett verzióval rendelkező sablon exportálható.

::::steps
:::step title="Nyisd meg a megosztás képernyőt"
Nyisd meg a sablont a beállításaidban, nyisd meg az **Új verzió létrehozása** menüjét, és válaszd a **Megosztás a piactéren** lehetőséget, amely **A sablon exportálása** feliratú, ha a piactér nincs megnyitva a fiókodon. A képernyő címe **A(z) Barátok megosztása**, a sablonod nevével, és két megosztási módot kínál.
:::

:::step title="Nyisd meg a fájlt"
A **Fájl exportálása** alatt válaszd a **Nézd meg, mi van benne** lehetőséget, hogy előbb elolvasd a fájlt, vagy ezt: **A sablon exportálása**, hogy egyből exportálj.

::screenshot{label="Az Egyszerű névjegy megosztási képernyője, a Fájl exportálása és a Közzététel a piactéren résszel, valamint azzal, ami mindkét esetben sosem hagyja el a gépedet" src="1-settings.templateShare.index.webp"}
:::

:::step title="Tartsd meg"
A mentéséhez válaszd ezt: **A fájl letöltése**, vagy ezt: **Másolás a vágólapra**.
:::
::::

A fájl egy JSON-fájl, amelynek a neve a sablon nevéből és a verziójából áll, például `baratok-v1.json`.

## Egy szakasz exportálása

A közzétett szakasz önmagában is utazhat, hogy hozzáadják egy olyan sablonhoz, amellyel valaki már rendelkezik. A szakaszon a szerkesztőben válaszd az **Ennek a szakasznak a megosztása** lehetőséget, majd exportáld ugyanúgy.

## Sablon behozatala

::::steps
:::step title="Nyisd meg a behozatal képernyőt"
A **Sablonok** alatt válaszd a **Fájl behozása** lehetőséget.
:::

:::step title="Illeszd be a fájlt"
Nyisd meg a `.json` fájlt egy szövegszerkesztőben, másold ki az egészet, és illeszd be **A fájl** mezőbe, a külső kapcsos zárójelekkel együtt.

::screenshot{label="A Sablon behozatala képernyő, a fájl beillesztésére szolgáló mezővel és A fájl ellenőrzése gombbal" src="2-settings.templateImport.new.webp"}
:::

:::step title="Ellenőrizd"
Válaszd ezt: **A fájl ellenőrzése**. A Monica elolvassa, anélkül hogy bármit behozna, és vagy ezt mondja: **Ez a fájl behozható**, a felvett névvel, a szerkezetével és az általa hozott értéklistákkal, vagy ezt: **Ez a fájl nem hozható be**, az okkal.
:::

:::step title="Hozd be"
Válaszd a **Behozás piszkozatként** gombot.
:::
::::

A Monica ezt mondja: **A sablon behozva.** Piszkozatként érkezik, és semmi sem kínálódik fel egyetlen névjegynek sem, amíg közzé nem teszed, ahogy a @doc(templates.change) mutatja. A behozatal sosem érinti a már meglévő névjegyeket.

## Amikor a fájl találkozik azzal, amid már van

- **A név** úgy marad, ahogy van, még ha már van is ilyen nevű sablonod. Az azonosítóhoz számot adunk, ha foglalt, például `baratok-2`.
- **Az értéklista**, amely már megvan nálad ugyanazzal a kulccsal, újra felhasználódik, nem jön létre kétszer.
- **A profil fajtája**, amely már megvan nálad, újra felhasználódik. A hiányzó létrejön.
- **Szakaszok** mindig újonnan jönnek létre.

## Egy szakasz behozatala

A szakasz egy piszkozat oldalára kerül be. Nyisd meg a piszkozatot a szerkesztőben, lépj arra az oldalra, ahová tartozik, és válaszd a **Szakasz behozása** lehetőséget. A többi úgy működik, mint a sablonnál: beillesztés, ellenőrzés, majd **Tedd erre az oldalra**. Az oldal végére kerül.

## Következő lépések

- Olvasd el a @doc(marketplace.overview) oldalt a mindenkivel való megosztásról.
