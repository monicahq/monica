---
id: customise.value-lists
title: Módosítsd a lista által kínált lehetőségeket
description: Adj hozzá, nevezz át vagy vonj ki a forgalomból egy mező által kínált lehetőségeket, például névjegykategóriákat és telefoncímkéket.
slug: modositsd-a-lista-altal-kinalt-lehetosegeket
section: sablonok-es-testreszabas
last_updated: 2026-12-14
---

# Módosítsd a lista által kínált lehetőségeket

Az értéklista egy mező által kínált lehetőségeket tartalmazza. A névjegy **Kategória** mezője a **Névjegykategóriák** közül választ, a telefonszám címkéje a **Telefoncímkék** közül, és így tovább. Nevezd át az értékeket a ténylegesen használt szavakra, adj hozzá sajátot, és rendezd őket a kívánt sorrendbe.

Nyisd meg a beállításaidat, és a **Névjegyek és típusok** alatt válaszd az **Értéklisták** elemet.

::screenshot{label="Az Értéklisták képernyő, a mellékelt listákkal, például Nemek, Névjegykategóriák és Telefoncímkék, mindegyik az értékeivel" src="1-settings.valueLists.index.webp"}

## Érték hozzáadása

Tegyük fel, hogy szeretnél egy kategóriát a Central Perkből ismert embereknek. A **Névjegykategóriák** alatt válaszd az **Érték hozzáadása** gombot, írd be a `Central Perk törzsvendégek` nevet ide: **Az érték neve**, és válaszd a **Hozzáadás** gombot. A Monica ezt mondja: **Az érték hozzáadva.**, a lista végén. Húzd oda, ahol szeretnéd: az értékek abban a sorrendben kínálódnak, amelybe rendezted őket.

## Érték átnevezése

Válaszd a **Szerkesztés** gombot az értéknél, és írd be az új nevet. Minden, ami felkínálja, és minden névjegy, amelynek már megvan, azonnal az új nevet mutatja.

## Válaszd ki a kedvenc országaidat

A cím országát a világ összes országának listájából választod, mindegyik a te nyelveden megnevezve. Az **Országok** listád dönti el, melyek állnak elöl: ezek a kedvenceid, így a leggyakrabban használt országok mindig egy billentyűleütésnyire vannak. A mezőbe gépelés szűkíti a listát, így a `jap` megtalálja Japánt, akár kedvenc, akár nem.

Kedvenc hozzáadásához válaszd az **Érték hozzáadása** gombot az **Országok** alatt, válaszd ki az országot az **Ország** mezőben, és válaszd a **Hozzáadás** gombot. Az olvasó nyelvén van megnevezve, így a Monica Litvániát mutat neked, és Lituanie nevet annak, aki franciául olvas. A listában már szereplő ország nem adható hozzá kétszer.

A Monica az országot arra is használja, hogy úgy rendezze el a címet, ahogy az adott ország írja: Franciaországban az irányítószám a város előtt, az Egyesült Államokban a város, az állam és a ZIP-kód egy sorban.

Olyan helyhez, amely nem ország, például egy régióhoz, amelyet országként szeretnél kezelni, írd be a nevét az **Ország** mezőbe, és válaszd a lista végén a **Hozzáadás** gombot, amely után ez a név áll. Pontosan úgy jelenik meg, ahogy leírtad, és az ottani cím a részeit abban a sorrendben tartja, ahogy beírtad. A cím országa ugyanígy működik: az olyan név, amely egyetlen országnak sem felel meg, mégis rögzíthető, ahogy írták.

:::note
Az a cím, amelyet azelőtt mentettek, hogy minden országból választhattál volna, megtartja a benne lévő országot, úgy mutatva, ahogy írták, amíg másikat nem választasz.
:::

## Válaszd ki a pénznemeket, amelyekben számolsz

Minden összeg, amelyet egy @doc(customise.possessions, "vagyontárgyra") rögzítesz, a bejelentett értékétől egy kölcsön óvadékáig, egy pénznemben van számolva. A **Pénznemek** listád dönti el, melyeket kínálja fel neked a Monica, a sorrendjében, így a mindennap használt pénznemek elöl maradnak, a soha nem használtak pedig az útból.

Tegyük fel, hogy Ross rúpiában vett egy maszkot egy indonéziai ásatáson. A **Pénznemek** alatt válaszd az **Érték hozzáadása** gombot, kezdd el gépelni: `rúpia` a **Pénznem** mezőben, válaszd az **Indonéz rúpia** lehetőséget, és válaszd a **Hozzáadás** gombot. Attól fogva a vagyontárgyak minden összege számolható benne. Bármelyik ma használatos pénznem hozzáadható, mindegyik csak egyszer.

A pénznemet kiválasztod, és nem begépeled, mert a Monicának tudnia kell, melyik pénznemet jelenti egy érték: az olvasó nyelvén nevezi meg, és úgy írja az összegeket, ahogy az a pénznem íródik. Az az érték, amelyet névként gépeltél be, mielőtt pénznemet választhattál volna, ezt jelzi szerkesztéskor, és megkérdezi, melyik pénznemet jelenti. Amíg nem választasz, a vagyontárgyak nem számolhatók benne.

A **Felkínálás megszüntetése** egy pénznemnél távol tartja az új összegektől. Minden már benne számolt összeg megtartja, és a rekord szerkesztése továbbra is felkínálja.

:::note
Az összegeket a Monica sosem váltja át. Az euróban és dollárban számoló széf mindegyikben egy összesítést mutat.
:::

## Érték kivonása a forgalomból

Hogy mit tehetsz, az attól függ, használja-e valami az értéket. Minden érték megmondja: **még nem használt**, **egyszer használva**, vagy hányszor használják.

- **Az érték, amelyet semmi sem használ**, törölhető. Válaszd a **Törlés**, majd az **Érték törlése** gombot.
- **A használatban lévő érték** nem törölhető, hogy a már leírtak közül egyik se veszítse el a válaszát. Válaszd inkább a **Felkínálás megszüntetése** gombot. Nem kínálódik fel többé az új válaszokban, és minden névjegy, amelynek már megvan, megtartja. A **Felkínálás újra** visszahozza oda, ahol volt.

## Saját listák

A **Lista hozzáadása** gombbal készíthetsz saját listát, például arról, hogyan ismertél meg valakit. A sablon egy mezője ezután ebből választhatja a lehetőségeit, ahogy a @doc(templates.change) mutatja.

Az általad készített lista átnevezhető vagy törölhető, és a törlése törli az értékeit is. Mielőtt törölnél egyet, ellenőrizd, hogy a sablonjaid egyetlen mezője sem választ belőle: a Monica ezt nem ellenőrzi helyetted. A fiókoddal érkezett listák nem törölhetők, mert maga a Monica olvas belőlük.

## Következő lépések

- @doc(templates.change, "Adj hozzá egy mezőt"), amely a te listádból választ.
