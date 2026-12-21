---
id: customise.possession-conditions
title: Add meg, milyen állapotban vannak a dolgaid
description: Állítsd be azokat az állapotokat, amelyekben egy vagyontárgy lehet, a legjobbtól a legrosszabbig, mindegyiket a saját színével.
slug: add-meg-milyen-allapotban-vannak-a-dolgaid
section: sablonok-es-testreszabas
last_updated: 2026-12-20
---

# Add meg, milyen állapotban vannak a dolgaid

A vagyontárgyak állapota megmondja, milyen állapotban van egy dolog: **Új**, **Használt**, **Törött**. A @doc(customise.possession-types, "típus") megmondja, mi a dolog, a @doc(customise.locations, "helyszín") megmondja, hol van, a @doc(customise.possession-tags, "kulcsszó") megmondja, amire emlékezni szeretnél vele kapcsolatban, az állapot pedig azt, hogyan viselte az idő. Az állapotok a fiókodhoz tartoznak, így minden széf ugyanazt a listát használja.

Nyisd meg a beállításaidat, és a **Javak** alatt válaszd a **Javak állapotai** lehetőséget.

A fiókod hattal indul, a legjobbtól a legrosszabbig: **Új**, **Szinte új**, **Használt**, **Kopott**, **Sérült** és **Törött**. Azon a nyelven vannak megírva, amelyet a fiókod létrehozásakor használtál, és bármelyiket módosíthatod, áthelyezheted vagy törölheted.

Egy vagyontárgynak még nincs saját állapota. A listát akkor kínáljuk fel, amikor egy @doc(customise.possession-maintenance, "karbantartási munka") előtti és utáni állapotot rögzíted, valamint azt az állapotot, amelyben egy @doc(customise.possession-loans, "kölcsönzés") során elment és visszajött.

## Állapot hozzáadása

::::steps
:::step title="Nevezd el"
Az **Állapot hozzáadása** alatt írd be a `Hibátlan` szót a **Név** mezőbe. Egy állapot neve legfeljebb 50 karakter hosszú lehet.

::screenshot{label="A Javak állapotai képernyő, az Állapot hozzáadása űrlappal az Újtól a Törötté tartó állapotok listája fölött" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Válaszd ki az ikonját és a színét"
Válaszd az **Ikon** gombot egy jel kiválasztásához, vagy a **Nincs ikon** lehetőséget, ha nem kell ikon. Válaszd a **Szín** gombot, hogy kiválaszd a nyolc szín egyikét. Az alatta látható előnézet azt mutatja, hogyan fog kinézni az állapot.
:::

:::step title="Add hozzá"
Válaszd az **Állapot hozzáadása** gombot, vagy nyomd meg az Entert. Az állapot a lista végére kerül, a következő cím alatt: **Az állapotaid**.
:::
::::

Két állapotnak nem lehet ugyanaz a neve, még eltérő kis- és nagybetűkkel írva sem: ha a **Használt** szerepel a listában, a `használt` nevet elutasítja a rendszer.

## Rakd sorrendbe őket

A lista a legjobbtól a legrosszabbig tart, és a sorrend a tiéd. Húzd az állapotot a fogantyújánál fogva máshová, vagy használd a **Mozgatás felfelé** és **Mozgatás lefelé** gombjait, amelyek billentyűzetről is működnek. Mozgatás után a fókusz azon az állapoton marad, amelyet áthelyeztél.

## Állapot módosítása vagy törlése

Válaszd a **Szerkesztés** gombot egy állapotnál, ha át akarod nevezni, vagy meg akarod változtatni az ikonját vagy a színét, majd a **Módosítások mentése** gombot. A **Mégsem** gomb vagy az Escape billentyű úgy hagyja, ahogy volt. Az állapot megtartja a helyét a listában.

Válaszd a **Törlés** gombot egy állapotnál, és erősítsd meg. A törlés nem vonható vissza, és az utána következő állapotok feljebb csúsznak, hogy bezáródjon a hézag. Ha mind a hatot törlöd, nem kerülnek vissza.

## Az API-ból vagy egy asszisztenssel

Mindez, ami ezen a képernyőn elvégezhető, az [API-referencia](/docs/api) segítségével és egy csatlakoztatott asszisztenssel is megoldható, ahogy az [MCP-útmutató](/docs/mcp) elmagyarázza.
