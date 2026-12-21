---
id: admin.configuration
title: Breyttu stillingum uppsetningar af stjórnendasvæðinu
description: Breyttu stillingu uppsetningarinnar af stjórnendasvæðinu, settu hana aftur á gildi uppsetningarinnar, lestu viðvaranirnar og skráðu Telegram-vélmennið.
slug: breyttu-stillingum-uppsetningar-af-stjornendasvaedinu
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-20
---

# Breyttu stillingum uppsetningar af stjórnendasvæðinu

Skjárinn **Stillingar þjónustunnar** leyfir þér að breyta hegðun uppsetningarinnar án skipanalínu og án endurræsingar. Þessi síða sýnir hvernig þú breytir stillingu, hvernig þú setur hana til baka og hvað skjárinn segir þér á leiðinni.

*Fyrir stjórnendur uppsetningar.*

Sérhver stilling á þessum skjá á sér líka umhverfisbreytu. @doc(hosting.configuration) telur þær allar upp, með sjálfgefnum gildum. Notaðu skjáinn þegar þú vilt breytingu núna og umhverfið þegar þú vilt hafa hana skráða með restinni af uppsetningunni.

## Opnaðu skjáinn

Veldu **Stjórnendasvæði** í efri stikunni og síðan **Stillingar þjónustunnar**, undir **Uppsetning** á hliðarstikunni. Ef þú sérð ekki **Stjórnendasvæði** ertu ekki stjórnandi enn: sjá @doc(admin.first-administrator).

Stillingunum er raðað í hópa: **Þetta tilvik**, **Aðgangar**, **Innskráning**, **Innskráning gegnum utanaðkomandi þjónustu**, **Áminningar og tilkynningar**, **Skrár**, **API**, **Nýjungar** og **Útsendingarþjónustur**. Undir þeim kemur spjaldið **Telegram-vélmenni** og, þegar eitthvað er í því, **Ekki lengur í notkun**.

## Hvað hver stilling sýnir

Hver stilling er ein lína, með setningu sem segir hvað hún ákvarðar og reit sem geymir gildið sem uppsetningin fylgir núna. Við hlið þeirra:

- **Umhverfisbreyta**: heiti breytunnar sem leggur til gildið þegar enginn breytti því hér, til dæmis `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Setja til baka**: þessi hnappur er aðeins til staðar þegar gildinu var breytt á þessum skjá. Stilling án hans keyrir enn á gildi uppsetningarinnar.
- Setning eins og „Þetta tilvik var sett upp með 5. Það gildi gildir ekki lengur.“, þegar gildið sem er vistað hér er annað en það í umhverfinu.

## Breyttu stillingu

Segjum að innskráningartenglar renni út of fljótt fyrir fólkið á uppsetningunni þinni. Sjálfgefið virkar tengill í 5 mínútur og þú vilt 15.

::::steps
:::step title="Finndu stillinguna"
Undir **Innskráning** skaltu finna „Hversu lengi innskráningartengill er nothæfur.“
:::

:::step title="Sláðu inn nýja gildið"
Skiptu gildinu út fyrir `15` og veldu síðan **Sparaðu**. Stilling sem er kveikt eða slökkt býður **Já** og **Enga** í stað reits.
:::

:::step title="Staðfestu að þetta sért þú"
Spjald sem heitir **Staðfestu að þetta sért þú** biður um lykilorðið þitt. Þú getur líka notað aðgangslykil ef þú átt einn, eða valið **Senda mér staðfestingartengil** til að fá tengil í tölvupósti. Þegar þú hefur staðfest vistar Monica stillinguna. Ekki er beðið um það aftur í smá stund.
:::
::::

Breytingin gildir um alla aðganga. Hún tekur gildi frá næstu síðu sem einhver opnar og bakgrunnsvinna tekur hana upp innan einnar mínútu. Vinna sem var þegar í gangi lýkur undir gamla gildinu.

Monica hafnar gildi sem gengur ekki upp og segir hvers vegna undir reitnum. Tala verður að vera heil tala, að minnsta kosti 1. Sjálfgefin síðustærð API má ekki vera stærri en stærsta síðan og fría geymslumarkið má ekki vera hærra en það greidda.

## Settu stillingu til baka

Gildi sem er vistað hér gildir fram yfir umhverfisbreytuna svo lengi sem það er geymt. Að breyta umhverfinu hefur engin áhrif á þá stillingu fyrr en þú fjarlægir vistaða gildið.

Til að fjarlægja það skaltu velja **Setja til baka**, síðan **Setja til baka** og staðfesta að þetta sért þú. Uppsetningin fer aftur á gildið sem uppsetning hennar leggur til og hnappurinn **Setja til baka** hverfur.

## Leyndarmál

Leyndarmál, eins og lykilorð póstþjónsins þíns, er aldrei sýnt aftur. Reiturinn helst tómur og skjárinn segir aðeins „Leyndarmál er stillt. Það er aldrei sýnt aftur.“ eða „Ekkert leyndarmál er stillt.“

Til að skipta um leyndarmál skaltu slá inn það nýja, til dæmis `your-new-secret`, og vista. Ef tómur reitur er vistaður helst leyndarmálið óbreytt. Til að sleppa leyndarmáli sem er geymt hér skaltu velja **Hreinsa**, síðan **Hreinsa**. Ef umhverfið leggur til leyndarmál notar uppsetningin það aftur.

## Stillingar sem þú getur ekki breytt hér

Stilling sem þú getur ekki breytt helst á skjánum, með ástæðunni undir sér:

- „Ákvarðað af uppsetningu þessa tilviks.“ Stillingin lýsir uppsetningunni sjálfri. Hvort uppsetning er rekin á eigin netþjóni er eina stillingin af þessu tagi og aðeins umhverfið ákveður hana.
- „Ekki tiltækt á þessum netþjóni því pakkinn er ekki uppsettur.“ Stillingin tilheyrir einhverju sem þarf valfrjálsan pakka: Telegram, smáskilaboðum eða einni af utanaðkomandi innskráningarþjónustunum. Settu pakkann upp fyrst.

## Viðvaranir fyrir áhættusama breytingu

Fáeinar breytingar taka eitthvað burt. Fyrir þær sýnir fyrsti smellur á **Sparaðu** viðvörun og þú velur **Sparaðu** aftur til að halda áfram.

| Breyting | Hvað gerist |
| --- | --- |
| Að slökkva á innskráningartenglum | Tenglar sem þegar voru sendir í tölvupósti hætta að virka og sá sem á einn þarf aðra leið inn. |
| Að opna skráningu | Hver sem nær til uppsetningarinnar getur stofnað aðgang þar til þú lokar henni aftur. |
| Að slökkva á umsögnum | Enginn getur lengur deilt eða breytt umsögn. |
| Að geyma tilkynningar í færri mánuði | Eldri tilkynningar eru fjarlægðar við næstu tiltekt, fyrir fullt og allt. |
| Að geyma ótengdar skrár í færri daga | Skrár sem voru aftengdar fyrr má fjarlægja og endurheimt færslu færir þær ekki lengur aftur. |
| Að skipta um lykil eða leyndarmál Telegram-vélmennisins | Telegram nær ekki lengur til uppsetningarinnar fyrr en þú skráir vélmennið aftur. |

Telegram-viðvörunin birtist aðeins á meðan vélmennið er skráð og uppfært.

## Spjald Telegram-vélmennisins

Fólk tengir Telegram með því að tala við vélmenni og Telegram sendir aðeins áfram það sem það segir þegar það þekkir vistfang uppsetningarinnar þinnar. Spjaldið **Telegram-vélmenni** segir Telegram það vistfang.

Spjaldið sýnir hvort vélmennið er skráð og frá hvenær, og **Vistfang gefið Telegram**. Ef eitthvað breyttist frá skráningunni (vistfang uppsetningarinnar, lykill vélmennisins eða leyndarmálið) segir það að skráningin sé úrelt og biður þig að skrá aftur.

:::note
Telegram þarf pakkann `laravel-notification-channels/telegram`, sem Docker-myndin ber ekki. Án hans eru Telegram-stillingarnar þrjár aðeins til lestrar og hnappar spjaldsins gera ekkert.
:::

1. Vistaðu lykil vélmennisins undir **Útsendingarþjónustur**.
2. Veldu **Búa til leyndarmál**. Monica geymir nýtt handahófskennt leyndarmál, sem Telegram notar til að sanna köll sín. Þú sérð það aldrei. Ef skráning byggir á núverandi leyndarmáli biður viðvörun þig að velja **Búa til leyndarmál** í annað sinn.
3. Veldu **Skrá hjá Telegram** og staðfestu að þetta sért þú.

Þegar **Skrá hjá Telegram** er ekki í boði segir spjaldið hvað vantar: „Stilltu fyrst lykil vélmennisins.“, „Stilltu fyrst leyndarmálið.“, eða að Telegram kallar aðeins á HTTPS-vistfang sem það nær til af internetinu. Ef vistfang vélmennisins er tómt fyllir skráningin það út úr því sem Telegram skilar.

**Athuga hjá Telegram** breytir engu og þarf aðeins lykilinn. Það segir þér hvert Telegram sendir skilaboð núna (til þessarar uppsetningar, annað eða hvergi) og hvort síðasta afhending mistókst. Það getur ekki staðfest leyndarmálið, því Telegram segir ekki hvert þeirra það geymir.

## Gildi sem eru ekki lengur í notkun

Þegar nýrri útgáfa af Monicu sleppir stillingu helst gildi sem þú vistaðir fyrir hana geymt og ekkert les það lengur. Monica geymir það og telur það upp undir **Ekki lengur í notkun** með heiti þess, svo uppfærsla fjarlægir aldrei ákvörðun þína í kyrrþey.

Til að taka til á skjánum skaltu velja **Fjarlægja**, síðan **Fjarlægja það** og staðfesta að þetta sért þú. Það breytir engu um hegðun uppsetningarinnar.

## Hvað er skráð

Sérhver breyting, sérhvert gildi sem er sett til baka, sérhvert gildi sem er fjarlægt og sérhver skráning vélmennisins er skrifuð í **Stjórnendaannáll**. Fyrir leyndarmál segir annállinn að það breyttist og aldrei hvað það geymir.

## Næstu skref

- @doc(hosting.configuration) fyrir allar stillingar og sjálfgefin gildi þeirra.
- @doc(admin.flags) til að gefa út eiginleika sem er enn í smíðum.
- @doc(admin.overview) fyrir restina af stjórnendasvæðinu.
