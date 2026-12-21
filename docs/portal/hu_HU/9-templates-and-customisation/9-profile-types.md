---
id: customise.profile-types
title: Hozz létre profiltípust
description: Hozz létre profiltípust olyan dolgokhoz, amelyek nem emberek, például növényekhez vagy cégekhez, a beépített Állatok mellett.
slug: hozz-letre-profiltipust
section: sablonok-es-testreszabas
last_updated: 2026-12-20
---

# Hozz létre profiltípust

A profil valami olyasmiről vezet nyilvántartást, ami nem ember. A Monica egy fajtával indít, az **Állatok** típussal, és létrehozhatsz másokat, például **Növények** vagy **Cégek** típust. A @doc(profiles.add) elmagyarázza a profilokat, a @doc(concepts.model) pedig azt, hogyan illeszkednek a névjegyekhez.

Nyisd meg a beállításaidat, és a **Névjegyek és típusok** alatt válaszd a **Névjegyek és egyebek** elemet. A **Névjegyek** áll az élen, **Beépített** jelöléssel: ez az a fajta, amelyet minden széf megtart, és nem törölhető.

## Hozz létre profiltípust

::::steps
:::step title="Nyisd meg az űrlapot"
Válaszd a **Profiltípus létrehozása** gombot.
:::

:::step title="Nevezd el"
A **Név, egyes szám** mezőbe írd be: `Növény`, a **Név, többes szám** mezőbe pedig: `Növények`. Az **Azonosító** a névből készül, ha üresen hagyod.

::screenshot{label="A Rekordtípus létrehozása űrlap, az egyes és többes számú névvel, az azonosítóval, az ikon- és színválasztóval, valamint az elérhetőség jelölőnégyzetével" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Válaszd ki, hogyan nézzen ki"
Válassz értéket az **Ikon** és a **Szín** mezőben. Ezek jelölik ezt a profiltípust a széf oldalsávjában.
:::

:::step title="Hozd létre"
Hagyd bekapcsolva a **Létrehozhatók új rekordok ebből a típusból** beállítást, és válaszd a **Típus létrehozása** gombot.
:::
::::

A Monica ezt mondja: **A típus létrehozva.**

:::note
Az új profiltípus minden széf oldalsávjában megjelenik, amint közzétesznek egy sablonját. Addig nincs, amiből egy új profil indulhatna, ezért a típus rejtve marad.
:::

A mentés után a profil megjelenik a listájában, és saját oldalon nyílik meg, ahol elolvashatod és javíthatod. A @doc(profiles.add) megmutatja, hogyan.

## Átrendezés, kikapcsolás vagy törlés

- **Átrendezés.** Húzd a sort, hogy megváltoztasd a sorrendet, amelyben a típusok a széf oldalsávjában megjelennek.
- **Kikapcsolás.** A típusnál kapcsold ki a **Létrehozhatók új rekordok ebből a típusból** beállítást. Senki sem vehet fel újakat, a meglévő profilok megmaradnak.
- **Törlés.** Válaszd az **Ennek a típusnak a törlése**, majd a **Típus törlése** gombot. Ez csak addig működik, amíg ilyen típusú profil nincs. Egyébként a Monica ezt mondja: **A típus még tartalmaz rekordokat, és megmarad.**, és inkább a kikapcsolást javasolja.

## Következő lépések

- @doc(profiles.add, "Vezess nyilvántartást egy házi kedvencről").
