---
id: customise.possession-types
title: Írd le, amit birtokolsz
description: Állítsd be a birtokolt dolgok fajtáit és az egyes fajták adatait, amelyek a fiókod minden széfjében közösek.
slug: ird-le-amit-birtokolsz
section: sablonok-es-testreszabas
last_updated: 2026-12-20
---

# Írd le, amit birtokolsz

A javaktípus a birtokolt dolgok egy fajtája, például **Könyvek**, **Autók** vagy **Hangszerek**. Megmondja, milyen adatokat hordoz egy ilyen fajtájú dolog: egy szerzőt, egy rendszámot, egy hangolást. A típusok a fiókodhoz tartoznak, így minden széf ugyanazokat látja.

Nyisd meg a beállításaidat, és a **Javak** alatt válaszd a **Javaktípusok** elemet.

## A típusok, amelyekkel indulsz

A fiókod 25 már megírt típussal érkezik, mindegyik hozzá illő mezőkkel és a fajtájához illő ikonnal: **Könyvek**, **Képregények**, **Bakelitlemezek**, **Érmék**, **Bor**, **Autók**, **Kerékpárok**, **Háztartási gépek**, **Elektronika és számítástechnika**, **Bútorok**, **Ékszerek**, **Hangszerek**, **Ingatlanok** és további. Az **Egyéb** típusnak egyáltalán nincs mezője, arra való, ami máshová nem illik.

A regisztrációkor választott nyelven vannak megírva. Ugyanúgy a tieid, mint bármelyik általad létrehozott típus: nevezd át őket, módosítsd a mezőiket, vagy töröld azokat, amelyekre nincs szükséged. A törölt típus nem tér vissza.

A típus a dolgok egy fajtáját írja le. Hogy hol tartod őket, azt a @doc(customise.locations, "helyszínek") külön listája mondja meg, maguk a dolgok pedig a @doc(customise.possessions, "vagyontárgyaid").

## Típus hozzáadása

::::steps
:::step title="Hozd létre"
Válaszd az **Új típus** gombot. Megnyílik egy **Névtelen típus**.
:::

:::step title="Nevezd el"
A **Név** mezőbe írd be: `Irodai felszerelés`, majd lépj ki a mezőből. Válassz színt a **Szín**, ikont az **Ikon** alatt. Az ikon nélküli típus üres oldalt mutat.
:::

:::step title="Add hozzá a mezőit"
Válaszd a **Mező hozzáadása** gombot. Megjelenik egy szöveges mező, nevezd el: `Sorozatszám`. Válaszd újra a **Mező hozzáadása** gombot az `Állapot` számára, állítsd a **Fajta** mezőjét **Választás listából** értékre, és add hozzá az `Új`, a `Használt` és a `Törött` lehetőséget.

::screenshot{label="Az Elektronika és számítástechnika javaktípus, a nevével, színével és ikonjával, valamint a mezőcsoportjaival, azok mezőivel és fajtáival" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Minden módosítás elmentődik, amint elhagyod a mezőt. Nincs megnyomandó gomb.

## Mezők csoportosítása

Ha egy típusnak sok mezője van, gyűjtsd őket egy név alá. Válaszd a **Csoport hozzáadása** gombot, nevezd el `Vásárlás`, majd a csoport plusz gombjával add hozzá belé az `Ár` és a `Bolt` mezőt.

Egy csoportot vagy mezőt a fel és le gombjaival mozgathatsz. A mező a saját csoportjának mezői között mozog, vagy az önálló mezők között.

A csoport eltávolítása megtartja a mezőit. Önálló mezők lesznek, a már meglévők után.

## A mezők fajtái

| Fajta | Mit tartalmaz |
| --- | --- |
| Szöveg | Néhány szó, például egy sorozatszám |
| Szám | Egy mennyiség, például egy teljesítmény |
| Év | Egy év, például az évjárat |
| Dátum | Egy nap, például a garancia vége |
| Igen vagy nem | A két válasz egyike |
| Választás listából | Az általad megírt lehetőségek egyike |
| Értékelés egytől ötig | Egy pontszám |

## Típus megosztása vagy mentése

Válaszd az **Exportálás JSON-ként** lehetőséget egy típuson, hogy lásd a fájlját. Másold ki vagy töltsd le. A fájl a nevet, a színt, az ikont, a csoportokat és a mezőket tartalmazza, és semmit abból, amit egy birtokolt dologról leírtál.

Fájl behozatalához válaszd a **JSON importálása** lehetőséget a típusok listáján, illeszd be a fájlt, és válaszd ezt: **A fájl ellenőrzése**. A Monica felsorol minden problémát, amit talál, mielőtt bármi létrejön. A behozható fájl új típusként érkezik, a már meglévő típusaid pedig változatlanok maradnak.

## Típus törlése

A típus alján válaszd az **Ennek a típusnak a törlése** gombot. A csoportjai és mezői vele együtt törlődnek, és az ilyen típusú összes vagyontárgy is, a benne tárolt adatokkal együtt. Ez nem vonható vissza.
