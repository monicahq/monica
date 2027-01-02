---
id: import.vcard
title: Fluttu inn vCard-skrá
description: Komdu með tengiliði úr .vcf-skrá inn í hvelfingu, sjáðu fyrst hvað skráin geymir og veldu hvað verður um fólk sem hvelfingin á þegar.
slug: fluttu-inn-vcard-skra
section: deiling-utflutningur-og-samstilling
last_updated: 2026-12-20
---

# Fluttu inn vCard-skrá

vCard-skrá, sem endar á `.vcf`, er það sem sími, póstþjónusta eða annað tengiliðaforrit flytur út. Hún geymir einn tengilið eða marga. Monica les hana, sýnir hvað hún geymir og bætir tengiliðunum í hvelfingu þegar þú staðfestir.

Þú getur hafið innflutninginn á tveimur stöðum:

- **Af síðunni Fólk í hvelfingu.** Tengiliðirnir fara í þá hvelfingu og enginn spyr þig hvert.
- **Af skjánum Flytja inn í stillingunum þínum.** Þú velur hvelfinguna, eða nefnir nýja, þegar skráin hefur verið lesin.

## Áður en þú byrjar

- **Leið til að staðfesta að það sért þú.** Þegar þú velur **Lesa þessa skrá** biður Monica þig um að staðfesta að það sért þú, með lykilorðinu þínu, aðgangslykli eða tengli sem er sendur á netfangið þitt.
- **Hvelfing fyrir tengiliðina, eða pláss fyrir nýja.** Fría leiðin takmarkar hversu marga tengiliði og hvelfingar aðgangur geymir, eins og @doc(reference.limits) telur upp. Ef skráin færi yfir takmark neitar Monica að byrja og segir hvert þeirra það er.

## Fluttu skrána inn í hvelfingu

::::steps
:::step title="Opnaðu innflutninginn úr hvelfingunni"
Opnaðu hvelfinguna og síðan **Fólk**. Í valmyndinni við hliðina á **Bæta við manneskju** skaltu velja **Flytja inn vCard-skrá**. Skjárinn nefnir hvelfinguna sem tengiliðirnir fara í.
:::

:::step title="Veldu skrána"
Veldu `.vcf`-skrána þína og veldu **Lesa þessa skrá**. Ekkert er skrifað enn. Monica telur hversu marga tengiliði skráin geymir og hversu mörg netföng, símanúmer, heimilisföng og myndir þeir bera.
:::

:::step title="Byrjaðu innflutninginn"
Hvelfingin er sýnd og er ekki hægt að breyta. Veldu **Hefja innflutninginn**. Þegar honum lýkur færðu tölvupóst og skjárinn sýnir hversu margir tengiliðir komu yfir og hvaða spjöldum var sleppt.
:::
::::

Þessi leið tekur aðeins við vCard-skrá. Útflutningi úr Monicu sem sendur er úr hvelfingu er hafnað þegar hann hefur verið lesinn og ástæðan vísar þér á skjáinn Flytja inn í stillingunum þínum.

## Fluttu skrána inn úr stillingunum

::::steps
:::step title="Opnaðu innflutningsskjáinn"
Opnaðu **Stillingar** og síðan **Flytja inn**. Skjárinn telur upp hverja tegund skrár sem hann tekur við: útflutning úr Monica 4 og útflutning úr Monica, báðar sem enda á `.json`, og vCard-skrá, sem endar á `.vcf`.
:::

:::step title="Veldu skrána"
Veldu `.vcf`-skrána þína og veldu **Lesa þessa skrá**. Ekkert er skrifað enn og Monica telur upp hvað skráin geymir.
:::

:::step title="Veldu hvelfinguna"
Veldu hvelfingu sem er til, eða nefndu nýja. vCard-skrá spyr aldrei hver tengiliðurinn sé þú, þar sem hún nefnir engan.
:::

:::step title="Byrjaðu innflutninginn"
Veldu **Hefja innflutninginn**. Þegar honum lýkur færðu tölvupóst og skjárinn sýnir hversu margir tengiliðir komu yfir og hvaða spjöldum var sleppt.
:::
::::

## Þegar fólk er þegar í hvelfingunni

Hver innfluttur tengiliður man auðkenni spjaldsins sem hann kom af. Þegar hvelfingin geymir þegar tengiliði sem búnir voru til úr spjöldum þessarar skrár segir Monica hversu marga og spyr einu sinni um þá alla:

- **Sleppa þeim.** Þetta er valið sem er þegar valið.
- **Bæta þeim aftur við sem nýjum tengiliðum.** Hvert par birtist þá á skjánum Tvítök, þar sem þú getur sameinað þau.

Innflutningur bætir aðeins við tengiliðum. Hann breytir aldrei tengilið sem hvelfingin á þegar, sameinar honum ekkert né kemur í hans stað.

## Hvað kemur yfir

Hvert nafn, netfang, símanúmer, póstfang, afmælisdagur og innbyggð mynd kemur yfir. Það sem sniðmát tengiliðarins hefur engan reit fyrir helst á spjaldi tengiliðsins og skýrslan telur það. Mynd sem gefin er upp sem vefslóð er ekki sótt og skýrslan telur hana sem ekki flutta yfir.

Sumum spjöldum er sleppt og skýrslan telur upp hvert þeirra með stöðu þess í skránni og nafninu sem það bar:

- spjald sem er skemmt eða afskorið;
- spjald án nafns, stofnunar, gælunafns, netfangs eða símanúmers;
- hópaspjald, sem telur upp önnur spjöld sem meðlimi.

Hvert spjald skrárinnar er annaðhvort flutt inn eða talið upp, svo ekkert hverfur þegjandi.

## Afturkalla innflutning

Á meðan innflutningurinn skrifar skaltu velja **Stöðva innflutninginn** og svo **Stöðva og afturkalla hann** til að fjarlægja allt sem hann skrifaði. Aðgangurinn þinn er skilinn eftir eins og hann var áður en innflutningurinn hófst.

## Næstu skref

- @doc(export.vcard) til að taka tengilið út sem skrá.
- @doc(import.monica-classic) til að flytja úr Monica Classic.
