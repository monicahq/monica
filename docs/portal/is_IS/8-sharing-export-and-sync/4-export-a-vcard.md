---
id: export.vcard
title: Fluttu tengilið út sem vCard
description: Sæktu einn tengilið sem .vcf-skrá sem hvaða heimilisfangaskrá sem er getur flutt inn, til að afhenda hann einu sinni.
slug: fluttu-tengilid-ut-sem-vcard
section: deiling-utflutningur-og-samstilling
last_updated: 2026-12-20
---

# Fluttu tengilið út sem vCard

vCard er lítil skrá, sem endar á `.vcf`, sem hvaða heimilisfangaskrá sem er getur lesið: tengiliðaforritið í síma, tölvupóstforrit eða annað eintak af Monicu. Fluttu einn tengilið út þegar þú vilt afhenda hann einu sinni, eða geyma afrit af einhverjum áður en þú eyðir honum.

## Fluttu tengilið út

::::steps
:::step title="Opnaðu tengiliðinn"
Opnaðu síðu manneskjunnar sem þú vilt flytja út, svo sem Joey Tribbiani.
:::

:::step title="Fluttu út"
Opnaðu valmyndina við hliðina á **Breyta tengilið** og veldu **Flytja út sem vCard**. Vafrinn þinn sækir skrá sem heitir eftir tengiliðnum, svo sem `joey-tribbiani.vcf`.

::screenshot{label="Efst á síðu Joey Tribbiani, með hnappnum Breyta tengilið og valmyndarhnappinum við hliðina" src="1-contacts.show.webp"}
:::

:::step title="Opnaðu hana annars staðar"
Opnaðu skrána í tækinu eða forritinu sem á að taka við tengiliðnum. Flestar heimilisfangaskrár flytja hana inn strax.
:::
::::

## Hvað skráin geymir

Skráin geymir það sem heimilisfangaskrá skilur: nafnið, gælunafnið, afmælisdaginn og aðrar árlegar dagsetningar, netföngin, símanúmerin, póstföngin, vefsíðuna, flokkana og myndina. Allt annað sem þú skrifaðir í Monicu, svo sem minnispunktar, tengsl og athafnir, verður eftir í Monicu.

:::warning
Skráin inniheldur reiti sem þú merktir viðkvæma. Hver sem fær hana getur lesið þá. Til að deila aðeins sumum upplýsingum skaltu nota @doc(sharing.create-link, "deilitengil") í staðinn.
:::

## Fleiri en einn tengiliður

- **Hópur.** Á síðu hóps skaltu opna valmyndina við hliðina á **Bæta við manneskju** og velja **Flytja út sem vCard**. Skráin geymir vCard-kort hópsins sjálfs og síðan eitt kort fyrir hverja manneskju í honum.
- **Heil hvelfing eða allur aðgangurinn þinn.** **Útflutningur** í stillingunum þínum, eða **Flytja út þessa hvelfingu** í stillingum hvelfingarinnar, undirbýr Monica-útflutning, `.json` skrá en ekki vCard, sem þú getur sótt í sjö daga.

Til að flytja inn skrá með tengiliðum skaltu fylgja @doc(import.vcard). Til að flytja tengiliði inn úr síma, eða halda síma og hvelfingu í takti allan tímann, skaltu setja upp [CardDAV og CalDAV](/docs/carddav). Það virkar í báðar áttir.

## Næstu skref

- @doc(integrations.overview, "Tengdu Monica við önnur verkfæri") fyrir samfellda samstillingu.
