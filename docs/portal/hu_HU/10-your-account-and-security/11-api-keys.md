---
id: security.api-keys
title: API-kulcs létrehozása
description: Hozz létre kulcsot, amellyel egy szkript, egy MI-asszisztens vagy a telefonod címjegyzéke a nevedben járhat el, és tudd meg, miért mutatja a Monica csak egyszer.
slug: api-kulcsok
section: fiok-es-biztonsag
last_updated: 2026-11-20
---

# API-kulcs létrehozása

Az API-kulcs lehetővé teszi, hogy egy szkript, egy MI-asszisztens vagy a telefonod névjegyalkalmazása a nevedben járjon el, pontosan azzal a hozzáféréssel, amellyel te rendelkezel. A @doc(integrations.overview) elmagyarázza, melyikre van szükséged.

## Kulcs létrehozása

::::steps
:::step title="Nyisd meg a biztonsági beállításokat"
Nyisd meg a beállításaidat, válaszd a **Biztonság és hozzáférés** pontot, nyisd meg az **API-kulcsok** részt a **Mi jár el a nevedben** alatt, és válaszd a **Kulcs létrehozása** gombot.

::screenshot{label="A biztonsági beállítások API-kulcsok szakasza egy Kulcs létrehozása gombbal és még egyetlen kulcs nélkül" src="1-settings.security.index.webp"}
:::

:::step title="Nevezd el"
A **Név** mezőbe írj olyasmit, amit egy év múlva is felismersz, például `Telefon címjegyzéke`, vagy a szkript nevét.
:::

:::step title="Mondd meg, mi fogja használni"
A **Mi fogja használni ezt a kulcsot** mezőben válaszd a **Saját szkript** vagy az **MI-asszisztens** lehetőséget. Ez csak abban segít, hogy megkülönböztesd a kulcsaidat a listán és a naplóidban. Semmit nem változtat azon, hogy a kulcs mihez fér hozzá.
:::

:::step title="Döntsd el, mi legyen a bizalmas mezőkkel"
Hagyd kikapcsolva az **Ez a kulcs olvashassa az érzékenynek jelölt mezők értékeit** beállítást, hacsak egy eszköznek nincs rájuk szüksége. A telefon címjegyzékét a rajta lévő többi alkalmazás is olvashatja.
:::

:::step title="Hozd létre"
Válaszd a **Kulcs létrehozása** gombot. A Monica előbb megkéri, hogy erősítsd meg, te vagy az.
:::
::::

:::warning
Másold ki a kulcsot most, a **Másolás a vágólapra** gombbal. A Monica csak most tudja megmutatni: csak egy összekevert változatát őrzi meg. Ha elveszted, vond vissza, és hozz létre másikat.
:::

A kulcs magától soha nem jár le. A lista megmutatja, mikor hozták létre és mikor használták utoljára.

## Használat a telefonodon

Nyisd meg a **Névjegy- és naptáralkalmazások** részt az **API-kulcsok** után, hogy lásd a címet. A telefonod vagy a számítógéped névjegyalkalmazásában ezt a címet használd, az e-mail-címedet, és jelszóként egy API-kulcsot. A fiókod jelszava ott nem működik. A [CardDAV és CalDAV](/docs/carddav) eszközönként végigvezet rajta.

Szkriptekhez az [API-referencia](/docs/api) elmagyarázza, hogyan küldd el a kulcsot.

## Kulcs visszavonása

Válaszd a **Visszavonás** gombot a kulcson, majd erősítsd meg. Minden, ami még használja, azonnal leáll, és a kulcs nem állítható vissza.
