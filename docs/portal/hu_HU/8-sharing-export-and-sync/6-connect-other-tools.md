---
id: integrations.overview
title: A Monica összekapcsolása más eszközökkel
description: Válassz a telefonos szinkronizálás, az API és egy MI-asszisztens között, hogy más szoftverek is elérhessék a rekordjaidat.
slug: a-monica-osszekapcsolasa-mas-eszkozokkel
section: megosztas-exportalas-es-szinkronizalas
last_updated: 2026-12-18
---

# A Monica összekapcsolása más eszközökkel

A Monica három módot kínál arra, hogy más szoftverek elérjék, amit rögzítettél. Abban különböznek, hogy ki használja őket, és mit tehetnek. Az alább hivatkozott útmutatók tartalmazzák a részleteket; ez az oldal a választásban segít.

## A telefonod és a számítógéped: CardDAV és CalDAV

Ezt akkor használd, ha a Monica névjegyeit a már használt névjegy- és naptár-alkalmazásokban szeretnéd látni.

- A **Névjegyek** mindkét irányban szinkronizálódnak. Minden széf címjegyzékként jelenik meg. A telefonodon hozzáadott személy megjelenik a Monicában, a Monicában végzett módosítás pedig eljut a telefonodra.
- A **Naptárak** csak olvashatók. Minden széf kínál egy naptárat az ismétlődő dátumairól, például a születésnapokról, és egy listát a válaszra váró emlékeztetőkről, a feladatlistákat támogató alkalmazásokhoz.

Állítsd be a [CardDAV-ot és a CalDAV-ot](/docs/carddav).

## Saját szkriptjeid: az API

Ezt akkor használd, ha olyan programot írsz, amely olvassa vagy módosítja a rekordjaidat, például hogy embereket importálj egy másik rendszerből. Az API JSON-nal válaszol, a szkript pedig egy API-kulccsal jelentkezik be, amelyet a beállításaidban hozol létre. Egy kulcs csak akkor éri el a bizalmasnak jelölt mezőket, ha a létrehozásakor bejelölöd az **Ez a kulcs olvashassa az érzékenynek jelölt mezők értékeit** lehetőséget, ahogy a @doc(security.api-keys) mutatja.

Olvasd el az [API-referenciát](/docs/api).

## Egy MI-asszisztens: MCP

Ezt akkor használd, ha azt szeretnéd, hogy egy asszisztens, például a Claude vagy a ChatGPT egy beszélgetésben embereket keressen, újakat adjon hozzá, vagy alakítsa a sablonjaidat. Az asszisztens API-kulccsal csatlakozik, vagy úgy, hogy a nevedben bejelentkezik a Monicába. Egy asszisztenst bármikor lecsatlakoztathatsz a beállításaidból.

A monicahq.com-on a Claude és a ChatGPT is rendelkezik hivatalos Monica-bővítménnyel: nyisd meg [a Claude bővítményét](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) vagy [a ChatGPT bővítményét](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), csatlakoztasd, és jelentkezz be a Monica-fiókodba. Nincs szükség API-kulcsra. A bővítmények csak a monicahq.com-ot érik el. Az olyan példányon, amelyet valaki a saját kiszolgálóján üzemeltet, add hozzá a Monicát az asszisztenshez egyéni összekötőként, ahogy az MCP-útmutató mutatja.

Kövesd az [MCP-útmutatót](/docs/mcp).

## Mi közös mindhármban

- **A te nevedben járnak el.** Amit egy telefon, egy szkript vagy egy asszisztens tesz, az a te nevedben történik, ugyanazokkal a szabályokkal, mint a használt képernyőknél.
- **Csak a fiókodat érik el.** Egy kulcs vagy egy kapcsolat soha nem éri el senki más rekordjait.
- **Van lekérési korlátjuk.** Az API és a CardDAV együtt személyenként percenként 60 lekérést fogad el. A monicahq.com-on az asszisztensnek saját, percenként 60 lekérésből álló korlátja van. Az a példány, amelyet valaki a saját kiszolgálóján üzemeltet, nem szab korlátot az asszisztenseknek.

## Melyiket válaszd

| Ezt szeretnéd | Ezt használd |
| --- | --- |
| A Monica névjegyeit látni a telefonodon | CardDAV |
| A születésnapokat látni a naptár-alkalmazásodban | CalDAV |
| Egyszer embereket importálni egy másik rendszerből | Az API |
| Egyszerű szavakkal kérdezni a névjegyeidről | MCP |
| Egy névjegyet átadni valakinek | Egyiket sem: @doc(export.vcard, "exportálj vCardot") vagy @doc(sharing.create-link, "oszd meg egy hivatkozással") |
