---
id: customise.possession-tags
title: Jelöld kulcsszavakkal, amid van
description: Hozd létre azokat a szavakat, amelyekkel megjelölöd a vagyontárgyaidat, hogy típusoktól és helyszínektől függetlenül rendezhesd őket.
slug: jelold-kulcsszavakkal-amid-van
section: sablonok-es-testreszabas
last_updated: 2026-11-20
---

# Jelöld kulcsszavakkal, amid van

A vagyontárgy-kulcsszó egy szó, amellyel megjelölöd, amid van, hogy a típustól és az őrzés helyétől függetlenül rendezhesd őket: **Biztosítva**, **Eladásra**, **Törékeny**. A @doc(customise.possession-types, "típus") megmondja, mi a dolog, a @doc(customise.locations, "helyszín") megmondja, hol van; a kulcsszó pedig azt, amire emlékezni szeretnél vele kapcsolatban. A kulcsszavak a fiókodhoz tartoznak, így minden széf ugyanazt a listát használja.

Nyisd meg a beállításaidat, és a **Javak** alatt válaszd a **Javak kulcsszavai** lehetőséget.

Kulcsszavakat akkor adsz egy vagyontárgyhoz, amikor @doc(customise.possessions, "hozzáadod"), és az a kulcsszó, amelyet ott beírsz, de a lista még nem tartalmaz, bekerül a listába.

## Kulcsszó hozzáadása

::::steps
:::step title="Nevezd el"
A **Kulcsszó hozzáadása** alatt írd be a `Biztosítva` szót a **Név** mezőbe. Egy kulcsszó legfeljebb 50 karakter hosszú lehet.

::screenshot{label="A Javak kulcsszavai képernyő, a Kulcsszó hozzáadása űrlappal a hat meglévő kulcsszó listája fölött" src="1-settings.possessionTags.index.webp"}
:::

:::step title="Válaszd ki a színét"
Válassz egyet a nyolc szín közül a **Szín** alatt. Az alatta látható előnézet azt mutatja, hogyan fog kinézni a kulcsszó.
:::

:::step title="Add hozzá"
Válaszd a **Kulcsszó hozzáadása** gombot, vagy nyomd meg az Entert. A kulcsszó bekerül a listába a következő cím alatt: **A kulcsszavaid**, név szerint rendezve.
:::
::::

Két kulcsszónak nem lehet ugyanaz a neve, még eltérő kis- és nagybetűkkel írva sem: ha a **Biztosítva** szerepel a listában, a `biztosítva` nevet elutasítja a rendszer.

## Kulcsszó módosítása vagy törlése

Válaszd a **Szerkesztés** gombot egy kulcsszónál, ha át akarod nevezni vagy meg akarod változtatni a színét, majd a **Módosítások mentése** gombot. A **Mégsem** gomb vagy az Escape billentyű úgy hagyja, ahogy volt. Megengedett, hogy csak a saját neve kis- és nagybetűit változtasd meg.

Válaszd a **Törlés** gombot egy kulcsszónál, és erősítsd meg. A megerősítés megmondja, hány vagyontárgy viseli a kulcsszót; ezek elveszítik, minden másukat megtartják. A törlés nem vonható vissza.

## Az API-ból vagy egy asszisztenssel

Mindez, ami ezen a képernyőn elvégezhető, az [API-referencia](/docs/api) segítségével és egy csatlakoztatott asszisztenssel is megoldható, ahogy az [MCP-útmutató](/docs/mcp) elmagyarázza.
