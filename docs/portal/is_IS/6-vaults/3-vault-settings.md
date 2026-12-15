---
id: vaults.settings
title: Breyttu nafni, lit, sjálfgefnu sniðmáti og hlutum hvelfingar
description: Endurnefndu hvelfingu, breyttu lit hennar og lýsingu, veldu sniðmátið sem nýir tengiliðir í henni byggja á og veldu hvaða hluta hún sýnir.
slug: breyttu-nafni-lit-sjalfgefnu-snidmati-og-hlutum-hvelfingar
section: hvelfingar
last_updated: 2026-11-25
---

# Breyttu nafni, lit, sjálfgefnu sniðmáti og hlutum hvelfingar

Hver hvelfing hefur sínar eigin stillingar: hvað hún heitir, lit hennar, sniðmátið sem nýir tengiliðir í henni byggja á og hvaða hluta hún sýnir.

Þessar stillingar eru undir flipanum **Almennt**. Flipinn **Ruslafata** við hliðina geymir það sem þú eyddir úr hvelfingunni: @doc(vaults.trash) útskýrir hann.

Til að opna þær ferðu í hvelfinguna og velur **Stillingar hvelfingar** í hliðarstikunni.

::screenshot{label="Skjárinn Stillingar hvelfingar fyrir hvelfinguna Einkamál, með Hvað þessi hvelfing heitir, Á hverju nýr tengiliður byggir, Hvað þessi hvelfing sýnir og Eyða þessari hvelfingu" src="1-vaults.settings.index.webp"}

## Endurnefndu hana eða breyttu lit hennar

::::steps
:::step title="Breyttu upplýsingunum"
Í **Hvað þessi hvelfing heitir** breytirðu **Nafn**, **Lýsing** eða **Litur**.
:::

:::step title="Vistaðu"
Veldu **Vista breytingar** undir því spjaldi.
:::
::::

Monica segir **Hvelfingin hefur verið vistuð.** Nýja nafnið og liturinn birtast strax í hvelfingaskiptinum og í **Hvelfingarnar þínar**. Ekkert breytist inni í hvelfingunni.

## Veldu á hverju nýr tengiliður byggir

Sniðmát ákveður hvaða flipa, hluta og reiti síða tengiliðar hefur. Hver hvelfing hefur eitt sjálfgefið sniðmát fyrir nýja tengiliði og **Bæta við manneskju** notar það nema þú veljir annað á eyðublaðinu. @doc(concepts.model) útskýrir sniðmát.

::::steps
:::step title="Veldu sniðmátið"
Í **Á hverju nýr tengiliður byggir** opnarðu **Sjálfgefið sniðmát**. Listinn flokkar birtar útgáfur hvers tengiliðasniðmáts þíns og merkir nýjustu útgáfuna **(nýjust)**.
:::

:::step title="Vistaðu"
Veldu **Vista breytingar** undir því spjaldi.
:::
::::

Monica segir **Sniðmátið hefur verið vistað.** Aðeins tengiliðir sem þú bætir við héðan í frá byggja á því: tengiliðir sem eru þegar í hvelfingunni halda sniðmátinu sem þeir voru skrifaðir á. Til að færa einn þeirra á aðra útgáfu, sjá @doc(contacts.edit).

Aðeins birtar útgáfur birtast í listanum. Drög sem þú ert enn að vinna í eru ekki í boði fyrr en þú birtir þau.

Ef þú eyðir sniðmáti sem hvelfing notar sem sjálfgefið verður hvelfingin eftir án þess. Eyðublaðið fyrir nýjan tengilið segir þá **Þessi hvelfing hefur ekkert sniðmát sem nýir tengiliðir byggja á** þar til þú velur annað sjálfgefið hér.

## Veldu hvaða hluta hvelfingin sýnir

Hliðarstika hvelfingar hefur þrjá hluta fyrir neðan **Yfirlit**, **Áminningar** og **Stillingar hvelfingar**:

| Hluti | Hvað hann geymir |
| --- | --- |
| **Fólk** | Tengiliði hvelfingarinnar, tegundir færslna sem þú fannst upp og hópa hennar |
| **Hlutir** | Eigur hvelfingarinnar. Hann birtist aðeins þegar aðgangurinn þinn hefur eignategund |
| **Þekking** | Minnispunkta og lista hvelfingarinnar |

Ef þú notar aldrei einn þeirra í þessari hvelfingu geturðu falið hann.

::::steps
:::step title="Snúðu rofunum"
Í **Hvað þessi hvelfing sýnir** slekkurðu á hverjum hluta sem þú notar ekki. Orðið við hlið hvers rofa segir **Sýnt** eða **Falið**.
:::

:::step title="Vistaðu"
Veldu **Vista breytingar** undir því spjaldi.
:::
::::

Monica segir **Hvelfingin hefur verið vistuð.** Földu hlutarnir fara úr hliðarstiku þessarar hvelfingar og falinn hluti **Fólk** fer einnig úr leitinni: fólkið í þessari hvelfingu finnst ekki í leit hennar, né þegar þú leitar í öllum hvelfingum. Hliðarstikur hinna hvelfinganna þinna verða ekki fyrir áhrifum.

Að fela hluta eyðir engu og er aldrei leið til að halda einhverju leyndu:

- Tengiliður, eign eða minnispunktur opnast samt frá tengli, áminningu eða bókamerki.
- API og aðstoðarmennirnir sem þú tengir lesa og breyta samt öllu í hlutanum.
- Að kveikja aftur á rofanum og vista kemur hlutanum aftur eins og hann var.

## Næstu skref

- @doc(vaults.delete, "Eyddu hvelfingu") sem þú þarft ekki lengur.
- @doc(contacts.add, "Bættu við manneskju") með nýja sjálfgefna sniðmátinu.
