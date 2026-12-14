---
id: security.assistants
title: Stjórnaðu tengdum forritum
description: Sjáðu öll forrit sem þú leyfðir að ná til aðgangsins þíns, Monica-forritið í síma eða gervigreindaraðstoðarmann, og aftengdu þau sem þú notar ekki lengur.
slug: stjornadu-tengdum-forritum
section: adgangurinn-thinn-og-oryggi
last_updated: 2026-12-10
---

# Stjórnaðu tengdum forritum

Sum forrit ná til aðgangsins þíns með því að biðja þig um að skrá þig inn og samþykkja þau, frekar en með API-lykli: Monica-forritið í símanum þínum, eða gervigreindaraðstoðarmaður eins og Claude eða ChatGPT. Hver samþykkt er tenging. Forritið kemur fram fyrir þína hönd þar til það skráir sig út, er ónotað í 30 daga eða þú aftengir það.

Öll forrit skrá sig inn á sama hátt. Monica opnar innskráningarsíðu sína, þú skráir þig inn eins og alltaf og svo spyr Monica **Tengdu** og á eftir kemur heiti forritsins, með vistfanginu sem það sendir þig aftur á. Veldu **Leyfa** aðeins ef tengingin var að þínu frumkvæði, því forrit nefnir sig sjálft. Monica spyr að þessu í hvert skipti sem forrit tengist, jafnvel forrit sem þú leyfðir áður.

Til að tengja forritið í símanum, sjá @doc(security.mobile-app). [MCP-handbókin](/docs/mcp) útskýrir hvernig aðstoðarmaður er tengdur.

## Sjá tengdu forritin

Opnaðu stillingarnar þínar og veldu **Öryggi og aðgangur**. Undir **Hvað kemur fram fyrir þína hönd**, opnaðu **Tengd forrit**. Þar er hver tenging talin upp, sú nýjasta fyrst. Síminn þinn birtist til dæmis sem **Pixel 9**, á eftir **Monica for mobile**, hvað hann má gera, hvenær hann tengdist og hvenær hann var síðast notaður. Aðstoðarmaður birtist undir sínu eigin heiti. Þegar ekkert er tengt segir þar **Ekkert forrit tengt**.

Hver innskráning er tenging út af fyrir sig. Tveir símar eru tvær línur og aðstoðarmaður sem þú tengdir tvisvar er líka tvær línur. Forrit sem notar API-lykil í staðinn er talið upp undir **API-lyklar**. Sjá @doc(security.api-keys).

:::note
Aðstoðarmaður sem þú tengdir áður en tengingar voru settar á lista birtist sem ein lína fyrir allan aðgang hans. Hann heldur áfram að virka og að aftengja hann lokar á allt.
:::

## Aftengja forrit

Gerðu þetta þegar þú týnir síma, selur hann eða notar ekki lengur aðstoðarmann.

:::warning
Forritið missir aðgang strax og þarf að biðja þig aftur áður en það kemst inn á ný.
:::

::::steps
:::step title="Byrjaðu"
Veldu **Aftengja** við forritið.
:::

:::step title="Staðfestu"
Monica segir að forritið missi aðgang strax og að hinar tengingarnar þínar haldist óbreyttar. Veldu **Aftengja**. Monica biður þig fyrst um að staðfesta að þetta sért þú.
:::
::::

Monica segir að forritið sé aftengt. Hinir símarnir þínir, aðstoðarmennirnir og API-lyklarnir halda áfram að virka. Að skrá sig út úr forritinu gerir það sama fyrir þá einu tengingu.

## Þegar aðstoðarmaður tilkynnir vandamál

Þegar verkfæri Monica bilar, vantar eða villir um fyrir aðstoðarmanni getur aðstoðarmaðurinn sent skýrslu til stjórnenda þinnar Monicu, svo þeir geti lagað verkfærið. Hann er beðinn um að lýsa beiðni þinni með eigin orðum og sleppa nöfnum, dagsetningum og öðrum upplýsingum úr hvelfingunum þínum. Skýrslan segir frá hvaða aðgangi hún kom.

Hver skýrsla birtist í annálnum yfir aðganginn þinn og kallið birtist í virkni samþættinga þinna.

## Sjá hvað forrit eða lykill gerði

Opnaðu stillingarnar þínar, veldu **Öryggi og aðgangur**, opnaðu **Tengd forrit** og veldu svo **Skoða virkni samþættinga**. Þar eru taldar upp allar beiðnir sem API-lykill, tengt forrit eða aðstoðarmaður sendi á aðganginn þinn, sú nýjasta fyrst, líka það sem aðeins var lesið og það sem Monica hafnaði. Veldu **Virkni** við lykil eða forrit til að sjá aðeins beiðnir þess.

Hver beiðni segir hvaða lykill eða forrit sendi hana, hvað hún bað um, hvernig hún endaði og hve langan tíma hún tók. Opnaðu hana til að sjá netvistfangið sem hún kom frá og breytingarnar sem hún gerði, sem birtast einnig í @doc(account.logs). Forrit eða lykill sem þú fjarlægðir heldur nafni sínu hér, merkt **Ekki lengur tengt**.

Monica geymir aðeins auðkenni færslnanna sem beiðni nefndi, aldrei það sem hún sendi eða fékk. Beiðnir eru fjarlægðar eftir 90 daga, eða þann tíma sem uppsetning þín ákveður.
