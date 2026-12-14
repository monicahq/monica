---
id: customise.possession-provenance
title: Rögzítsd, honnan származik egy vagyontárgy
description: Rögzítsd, hol készült egy vagyontárgy, kik birtokolták vagy tartották, és mi igazolja, abban a sorrendben, ahogy történt.
slug: rogzitsd-honnan-szarmazik-egy-vagyontargy
section: sablonok-es-testreszabas
last_updated: 2026-11-20
---

# Rögzítsd, honnan származik egy vagyontárgy

Az egyik @doc(customise.possessions, "vagyontárgyad") eredete a története: hol készült, kik birtokolták, ki őrizte egy ideig, és mi igazolja. A történet minden pillanata egy esemény, és az eseményeket abban a sorrendben olvasod, ahogy történtek.

Monica Geller megőrzi a nagyanyja gyűrűjét. New Yorkban készült 1940 körül, a nagyanyja 1985-ben az anyjára hagyta, az anyja pedig 2001-ben az esküvőjére neki ajándékozta. Egy ékszerész 2026-ban hitelesítette. Ez négy esemény: egy származás, egy öröklés, egy ajándék és egy hitelesítés.

Nyiss meg egy vagyontárgyat, és válaszd az **Eredet** lehetőséget a szakaszai listájában. A mellette lévő szám megmondja, hány eseményt tartalmaz.

## Mi tartozik ide, és mi nem

Az eredet azt rögzíti, ki tartotta a vagyontárgyat, és honnan tudni. Pénzt nem tartalmaz. Ha egy pillanat pénzbe került, például egy vásárlás, rögzítsd az árat @doc(customise.possession-transactions, "tranzakcióként"), és kapcsold hozzá az eseményt. Az esemény ekkor megmutatja a tranzakció összesenjét, és az árat soha nem kell kétszer beírni.

Eseményt használj mindenre, ami a történetet meséli: a származásra, egy vásárlásra, egy ajándékra, egy öröklésre, egy eladásra, egy valaki másnál töltött időszakra, egy elvesztésre és előkerülésre, egy bizonyítványra, egy kiállításra, egy katalógusban való említésre.

## Olvasd a történetet

A szakasz teteje összegzi az eseményeket:

- **Származás**: hol készült a vagyontárgy, a származási eseményből kiolvasva, a dátumával és azzal, hogy ellenőrzött-e.
- **Tulajdonosi lánc**: hány tulajdonos ismert, sorrendben megnevezve. A tulajdonjogi események **Kinek** mezőiből származnak.
- **Ellenőrzött**: hány eseményt támaszt alá egy feljegyzés, és hány alapul csupán emlékezeten.

Az események ezután következnek, a legrégebbi elöl. Az az esemény, amelynek ismeretlen a dátuma, jár utoljára. Mindegyik megadja a dátumát, a típusát, hogy ellenőrzött-e, a címét, kitől kinek és hol került át, valamint a leírását, hivatkozási számát és forrás hivatkozását, ha van. A kapcsolt esemény a tranzakcióját és a költségét is megmutatja; válaszd ki, hogy megnyisd a **Tranzakciók** nézetet.

Válaszd a **Minden esemény**, **Tulajdonlás**, **Őrzés** vagy **Hitelesség** lehetőséget a lista fölött, hogy egyszerre csak egy fajtát lásd.

## Esemény hozzáadása

::::steps
:::step title="Nyisd meg az űrlapot"
Az **Eredet** alatt válaszd az **Esemény hozzáadása** gombot.

::screenshot{label="Az Eljegyzési gyűrű Eredet oldala, az Esemény hozzáadása gombbal és három felsorolt eseménnyel" src="1-possessions.provenance.index.webp"}
:::

:::step title="Mondd meg, mi történt"
Válassz egy típust a **Típus** mezőben, majd adj neki címet a **Cím** mezőben, ha szeretnél. Üresen hagyva az esemény a típusa nevét kapja.
:::

:::step title="Mondd meg, mikor, olyan pontosan, ahogy tudod"
Válaszd ki a pontosságot ebben a mezőben: **A dátum pontossága**: pontos dátum, hónap és év, év, egy év körül vagy ismeretlen. A dátummező ehhez igazodik, és az egy év körüli esemény így olvasható: „Körülbelül 1940”.

::screenshot{label="Az eredet-esemény űrlapja kitöltve az eljegyzési gyűrű származásával, amelyet New Yorkban kézzel készítettek 2000 körül" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Mondd meg, ki és hol"
Töltsd ki a **Kitől**, **Kinek** és **Elhelyezkedés** mezőt, a leírást arról, mi történt és honnan tudni, egy hivatkozási számot és egy forrás hivatkozást.
:::

:::step title="Kapcsold hozzá és mentsd el"
Válassz egy tranzakciót a **Kapcsolt tranzakció** mezőben, ha a pillanat pénzbe került, pipáld ki az **Ezt az eseményt ellenőrizték** jelölőnégyzetet, ha egy dokumentum, egy feljegyzés vagy egy szakértő megerősíti, majd válaszd az **Esemény hozzáadása** gombot.
:::
::::

Csak a típus és a dátum pontossága kötelező. A pusztán családi emlékezet ellenőrizetlen marad: pipáld ki a jelölőnégyzetet, miután egy feljegyzés alátámasztja.

## Esemény módosítása vagy törlése

Válaszd a **Szerkesztés** gombot egy eseménynél a javításához. Ha a dátuma változik, az új helyére kerül a listában.

Válaszd a **Törlés** gombot a tévedésből rögzített esemény eltávolításához. A tranzakció, amelyhez kapcsolva van, a **Tranzakciók** között marad.

:::warning
Az esemény törlése nem vonható vissza.
:::

Válaszd újra a **Törlés** gombot a megerősítéshez, vagy a **Megtartás** gombot, hogy úgy hagyd, ahogy volt. A tranzakció törlése megtartja a hozzá kapcsolt eseményeket, a kapcsolat nélkül. A vagyontárgy törlése az eseményeit is törli.

## Az API-ból vagy egy asszisztenssel

Az események az [API-referencia](/docs/api) segítségével és egy csatlakoztatott asszisztenssel is felsorolhatók, rögzíthetők, módosíthatók és törölhetők, ahogy az [MCP-útmutató](/docs/mcp) elmagyarázza.
