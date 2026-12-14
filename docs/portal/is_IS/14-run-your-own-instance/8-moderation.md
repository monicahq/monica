---
id: admin.moderation
title: Yfirfarðu innsendingar á markaðstorgið
description: Lestu það sem einhver sendi á markaðstorgið, hleyptu því í vörulistann eða hafnaðu því með ástæðu, og vittu hvað höfundurinn fær að vita.
slug: yfirfardu-innsendingar-a-markadstorgid
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-05
---

# Yfirfarðu innsendingar á markaðstorgið

Ekkert kemst á markaðstorg uppsetningarinnar þinnar áður en stjórnandi hefur lesið það. Þessi síða sýnir hvar innsendingar bíða, hvernig þú samþykkir eða hafnar einni og hvað höfundurinn fær.

*Fyrir stjórnendur uppsetningar.*

@doc(marketplace.overview, "Markaðstorgið") er opinberi vörulistinn yfir sniðmát og hluta sem fólk smíðaði og býður öllum öðrum á uppsetningunni.

## Biðröðin er tóm í bili

Fólk getur ekki sent neitt inn enn. Skjárinn þar sem einhver deilir sniðmáti segir **Ekki er enn opið fyrir að skrifa skráningu** og engin stilling uppsetningarinnar opnar það fyrr. Þar til birting er smíðuð sýnir **Yfirferð markaðstorgs** **Ekkert bíður**, og allt hér að neðan lýsir því sem þú munt gera þegar innsendingar berast.

Vörulistinn sjálfur er haldinn aftur af rofanum `marketplace`. @doc(admin.flags) útskýrir hvernig kveikt er á rofa.

## Hvar innsendingar bíða

Veldu **Yfirferð markaðstorgs** á stjórnendasvæðinu, undir **Til afgreiðslu**. **Yfirlit** segir líka hversu margar innsendingar bíða, með tengli sem heitir **Opna yfirferð**.

Listinn geymir hverja útgáfu sem bíður ákvörðunar, þá elstu fyrst. Hver höfundur sendir útgáfu af skráningu, svo skráning sem er þegar í vörulistanum kemur aftur hingað í hvert sinn sem höfundur hennar sendir nýja útgáfu. Lína gefur nafn skráningarinnar, höfund hennar, flokk, útgáfunúmer, daginn sem hún var send og hversu lengi hún hefur beðið.

## Lestu innsendingu

::::steps
:::step title="Opnaðu innsendinguna"
Veldu **Lesa það** á línu hennar. Efst á skjánum eru endurtekin höfundurinn, flokkurinn, útgáfan og dagurinn sem hún var send.
:::

:::step title="Lestu það sem höfundurinn segir"
**Hvað höfundurinn segir** geymir **Samantekt** og **Lýsing** sem fólk mun lesa í vörulistanum. Þegar höfundurinn útskýrði uppfærslu sýnir **Hvað breyttist í þessari útgáfu** hana.
:::

:::step title="Lestu það sem fólk mun setja upp"
**Hvað fólk mun setja upp** sýnir uppbygginguna sem þessi útgáfa afritar inn í aðgang, nákvæmlega eins og hún var send. Hún er sýnd sem uppbyggður texti (JSON), ekki sem forskoðun á sniðmátinu. Athugaðu að hún samræmist lýsingunni og að enginn reitur geymi eitthvað sem ætti ekki að vera opinbert.
:::

:::step title="Taktu ákvörðun"
**Ákvörðun þín** geymir valkostina tvo sem er lýst hér að neðan.
:::
::::

:::warning
Ákvörðun er endanleg. Þegar útgáfa er samþykkt eða henni hafnað segir skjárinn aðeins hver ákvað og stjórnendasvæðið hefur enga leið til að afturkalla það.
:::

## Hleyptu henni í vörulistann

Veldu **Hleypa því í vörulistann**. Monica staðfestir með **Það er í vörulistanum.**

- Útgáfan verður sú sem fólk setur upp úr vörulistanum, frá þeirri stundu.
- Enginn sem hefur eldri útgáfu er færður. Afrit sem einhver setti þegar upp helst nákvæmlega eins og það er.
- Höfundurinn fær tölvupóst með titli sem er nafn skráningarinnar fylgt af **er á markaðstorginu**. Hann nefnir útgáfuna sem var samþykkt og ber hnapp, **Skoða það á markaðstorginu**.

## Hafnaðu henni

Skrifaðu ástæðuna í **Hvers vegna því er hafnað** og veldu síðan **Hafna þessari útgáfu**. Ástæðan er nauðsynleg og höfundurinn les hana orðrétt, svo skrifaðu það sem þarf að laga.

Til dæmis sendir Ross Geller útgáfu 2 af sniðmáti sem heitir Safnsamstarfólk, og einn reitur biður um heimilisfang sem lýsingin nefnir aldrei. Þú gætir skrifað: „Reiturinn Heimilisfang er ekki nefndur í lýsingunni. Fjarlægðu hann eða útskýrðu til hvers hann er, og sendu síðan nýja útgáfu.“

- Útgáfan helst utan vörulistans.
- Þegar eldri útgáfa sömu skráningar er þegar í vörulistanum helst hún þar og fólk heldur áfram að setja hana upp.
- Höfundurinn fær tölvupóst sem segir að útgáfan hafi ekki verið samþykkt og sýnir ástæðu þína. Hann segir líka að ekkert sem höfundurinn smíðaði hafi verið snert og ekkert fjarlægt af aðgangi höfundarins.

Höfundurinn svarar höfnun með því að senda nýja útgáfu, sem kemur aftur í þessa biðröð.

## Hvað er geymt

Báðar ákvarðanir eru skrifaðar í **Stjórnendaannáll**, með nafni þínu, útgáfunúmeri og nafni skráningarinnar. Skráningin geymir líka nafn stjórnandans sem ákvað, sem er það sem annar stjórnandi sér þegar hann opnar útgáfu sem er þegar ákveðin.

## Næstu skref

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
