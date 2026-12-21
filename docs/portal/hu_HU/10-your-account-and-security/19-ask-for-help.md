---
id: account.support
title: Kérj segítséget
description: Írj a Monicát üzemeltető embereknek az alkalmazásból, kövesd a válaszukat, és zárd le a kérést, ha megoldódott.
slug: segitseg-kerese
section: fiok-es-biztonsag
last_updated: 2026-12-20
requires: support
---

# Kérj segítséget

Ha valami elromlott, zavaros, vagy hiányzik, anélkül írhatsz a Monicát üzemeltető embereknek, hogy elhagynád. A felhőben futó változatnál ez mi vagyunk. Azon a példányon, amelyet valaki neked üzemeltet, az, aki adminisztrálja.

Nyisd meg a képed alatti menüt, és válaszd a **Súgó és támogatás** pontot. Ha a menüpont nincs ott, akkor aki ezt a példányt üzemelteti, nem kapcsolta be a támogatást, vagy még senki nem adminisztrálja, így nincs kinek írni.

## Kérés küldése

1. Válaszd ki, miben kell segítség: egy kívánt funkció, egy számlázási kérdés, e-mailek, amelyek nem érkeznek meg, valami, amit zavarosnak találsz, vagy valami, amiről úgy gondolod, hogy elromlott. Az oldal ezután néhány tippet ad az ilyen kéréshez.
2. Írd be a **Téma** mezőbe a rövid összefoglalót, amelyet később is felismersz.
3. Magyarázd el, mi történik. Minél több összefüggést adsz meg, például mit tettél, mit vártál, és mi történt helyette, annál gyorsabban tud valaki segíteni.
4. Csatolj fájlokat, ha segítenek, például egy képernyőképet vagy egy számlát. Legfeljebb ötöt küldhetsz, egyenként legfeljebb 10 MB méretben, képként, PDF-ként vagy szövegként.
5. Válaszd az **Üzenet küldése** gombot.

A következő képernyő megmutatja a kérés számát, például **MON-482913**. Őrizd meg, ha később írsz a kérésről. Az elküldött üzeneted másolata megérkezik a postaládádba.

A támogatásnak küldött fájlok nem számítanak bele a fiókod tárhelyébe.

## Az üzeneted formázása

A kérés, a válasz és minden azt követő üzenet használhat Markdownt, néhány egyszerű jelet, amelyekből az üzenet elküldése után formázás lesz. Segít, ha lépéseket írsz le, vagy hibaüzenetet illesztesz be, de az egyszerű mondatok is ugyanúgy működnek.

| Írd be | Ezt kapod |
| --- | --- |
| `## What happened` | címsor |
| `- The vault` | felsorolásjel |
| `1. Open the vault` | számozott lépés |
| `> The reminder never came` | idézet |
| `**before Friday**` | félkövér szöveg |
| `` `Error 500` `` | rövid kódrészlet |
| `[the page](https://www.example.com)` | hivatkozás |

Hosszabb hibaüzenet vagy napló beillesztéséhez tegyél fölé egy három visszafelé dőlő aposztrófból (` ``` `) álló sort, és alá egy másikat. Ami köztük van, pontosan úgy jelenik meg, ahogy beillesztetted.

Egy beírt webcím, például `https://www.example.com`, magától hivatkozássá válik. A HTML úgy jelenik meg, ahogy beírtad, a kép pedig a címére mutató hivatkozásként látszik, nem képként.

## Kérés követése

A **Kéréseid** felsorol mindent, amit kértél, legfelül a legutóbbi tevékenységgel. A **Nyisd ki** azt tartalmazza, ami még folyamatban van, a **Megoldva** megőrzi a régi válaszokat, hogy keresés nélkül megtaláld őket a postaládádban.

Minden kérés megmutatja, hol tart:

- **Támogatásra vár**: ember még nem válaszolt.
- **Válasz a támogatástól**: valaki válaszolt, és rád vár.
- **Megoldva**: nincs szükség többre.

Amikor valaki válaszol, a választ e-mailben is megkapod, a kérésre mutató hivatkozással.

## Válasz vagy lezárás

Nyisd meg a kérést, írj ide: **A válaszod**, szükség esetén csatolj fájlokat, és válaszd a **Válasz küldése** gombot. Visszakerül a támogatási csapathoz.

:::note
Az e-mailre adott válasz senkihez nem jut el. Mindig a kérés oldaláról válaszolj.
:::

Ha megkaptad, amire szükséged volt, válaszd a **Megoldottként jelölés** gombot. Ha a probléma visszatér, írj ugyanabban a kérésben: ugyanazzal a számmal újra megnyílik.

## Az API-ból vagy egy asszisztensből

Minden, ami ezen az oldalon áll, az API-n keresztül és egy MCP-n át csatlakoztatott asszisztensből is lehetséges, kivéve a fájlküldést asszisztensből. Az API-referencia a **Támogatási kérések** alatt írja le.
