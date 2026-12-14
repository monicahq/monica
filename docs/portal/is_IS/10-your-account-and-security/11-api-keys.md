---
id: security.api-keys
title: Búðu til API-lykil
description: Búðu til lykil sem leyfir skriftuforriti, gervigreindaraðstoðarmanni eða tengiliðaskrá símans að koma fram fyrir þína hönd, og lærðu hvers vegna Monicu sýnir hann aðeins einu sinni.
slug: budu-til-api-lykil
section: adgangurinn-thinn-og-oryggi
last_updated: 2026-11-20
---

# Búðu til API-lykil

API-lykill leyfir skriftuforriti, gervigreindaraðstoðarmanni eða tengiliðaforritinu í símanum þínum að koma fram fyrir þína hönd, með nákvæmlega þeim aðgangi sem þú hefur. @doc(integrations.overview) útskýrir hver þeirra þú þarft.

## Búa til lykil

::::steps
:::step title="Opnaðu öryggisstillingarnar"
Opnaðu stillingarnar þínar, veldu **Öryggi og aðgangur**, opnaðu **API-lyklar** undir **Hvað kemur fram fyrir þína hönd** og veldu **Búa til lykil**.

::screenshot{label="Hlutinn API-lyklar í öryggisstillingunum, með hnappnum Búa til lykil og engum lyklum enn" src="1-settings.security.index.webp"}
:::

:::step title="Nefndu hann"
Í **Nafn**, skrifaðu eitthvað sem þú þekkir eftir ár, til dæmis `Símaskrá` eða heiti skriftuforritsins.
:::

:::step title="Segðu hvað mun nota hann"
Í **Hvað mun nota þennan lykil**, veldu **Eigið skriftuforrit** eða **Gervigreindaraðstoðarmaður**. Þetta greinir aðeins lyklana þína í sundur á listanum og í annálunum. Það breytir engu um það sem lykillinn nær til.
:::

:::step title="Ákveddu með viðkvæma reiti"
Láttu **Leyfa þessum lykli að lesa gildi reita sem eru merktir viðkvæmir** vera slökkt nema tæki þurfi á þeim að halda. Önnur forrit í símanum geta lesið tengiliðaskrá hans.
:::

:::step title="Búðu hann til"
Veldu **Búa til lykil**. Monica biður þig fyrst um að staðfesta að þetta sért þú.
:::
::::

:::warning
Afritaðu lykilinn núna, með **Afrita á klippiborðið**. Þetta er eina skiptið sem Monica getur sýnt hann: hún geymir aðeins afbakaða útgáfu. Ef þú týnir honum skaltu afturkalla hann og búa til annan.
:::

Lykill rennur aldrei út af sjálfu sér. Listinn sýnir hvenær hver lykill var búinn til og síðast notaður.

## Nota hann í símanum

Opnaðu **Tengiliða- og dagatalsforrit**, á eftir **API-lyklar**, til að sjá vistfangið. Í tengiliðaforriti símans eða tölvunnar skaltu nota það vistfang, netfangið þitt og API-lykil sem lykilorð. Lykilorð aðgangsins þíns virkar ekki þar. [CardDAV og CalDAV](/docs/carddav) fer yfir hvert tæki fyrir sig.

Fyrir skriftuforrit útskýrir [API-handbókin](/docs/api) hvernig lykillinn er sendur.

## Afturkalla lykil

Veldu **Afturkalla** við lykilinn og staðfestu svo. Allt sem notar hann hættir strax að virka og ekki er hægt að endurheimta lykilinn.
