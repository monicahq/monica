---
id: admin.other-areas
title: Önnur svæði stjórnendasvæðisins
description: Flettu upp til hvers aðstoð, skýrslur frá aðstoðarmönnum, endurgjöf um breytingaskrá og greiðslur eru, hvað kveikir á hverju og hvað þú getur gert þar.
slug: onnur-svaedi-stjornendasvaedisins
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-06
---

# Önnur svæði stjórnendasvæðisins

Fjögur svæði stjórnendasvæðisins skipta aðeins máli á sumum uppsetningum. Fyrir hvert þeirra segir þessi síða til hvers það er, hvað kveikir á því og hvað þú getur gert þar.

*Fyrir stjórnendur uppsetningar.*

@doc(admin.overview) kynnir stjórnendasvæðið í heild. Sérhver breyting sem þú gerir á svæðunum hér að neðan er skrifuð í **Stjórnendaannáll**.

## Beiðnir um aðstoð

**Til hvers:** að lesa og svara því sem fólk sendir úr **Hjálp og aðstoð**, í valmyndinni undir myndinni þeirra. Gagnlegt á hverri uppsetningu þar sem stjórnandinn er ekki sá eini sem notar hana.

**Kveikt á með:** `MONICA_SUPPORT_ENABLED=true` í umhverfinu. Slökkt er á því sjálfgefið og því er ekki hægt að breyta af **Stillingar þjónustunnar**. Á meðan slökkt er á því eru þetta svæði og allir aðstoðarskjáir fjarverandi og beiðnir sem þegar voru skrifaðar eru geymdar. Fólk sér færsluna aðeins þegar uppsetningin hefur að minnsta kosti einn virkan stjórnanda, svo beiðni bíði aldrei eftir engum.

**Hvað þú getur gert:**

- **Lesa biðröðina.** Sýnirnar eru **Til afgreiðslu**, **Bíður eftir notandanum**, **Leyst** og **Allt**. Nýjar beiðnir, og svör frá fólki sem þú beiðst eftir, lenda í **Til afgreiðslu**. Þú getur leitað og síað eftir **Flokkur**, **GitHub** og **Aldur**.
- **Svara.** Opnaðu beiðni og skrifaðu undir **Svara**. Svarið er sent manneskjunni í tölvupósti og sýnt í beiðnum hennar, undirritað með nafni þínu. **Færðu hana síðan í** velur stöðuna sem beiðnin tekur þegar þú velur **Senda svar**.
- **Skilja eftir innri minnispunkt.** Veldu **Innri minnispunktur**, skrifaðu og veldu síðan **Bæta við minnispunkti**. Aðeins stjórnendur sjá hann og manneskjunni er aldrei sagt að hann sé til.
- **Breyta stöðunni.** Veldu eina undir **Staða** og veldu **Flutningur**. **Stöðusaga** geymir hver flutti hana og hvenær.
- **Tengja GitHub-issue.** Undir **Tengd GitHub-issue** skaltu skrifa issue-ið sem `owner/repository#number` eða líma vistfang þess og velja síðan **Tengill**. Það þarf engan GitHub-aðgang eða lykil: Monica geymir tilvísunina og hefur aldrei samband við GitHub. Manneskjan sér tengd issue á beiðni sinni. **Fjarlægja tengingu** tekur eitt af.
- **Lesa viðhengi.** Skrár sem manneskjan sendi birtast undir skilaboðum hennar og þú getur sótt þær. Svar getur ekki borið skrá.

**Um þessa beiðni** sýnir aðganginn, aðgang hans, tungumál hans, útgáfu Monicu, hversu mikið aðgangurinn geymir og hvenær hann var stofnaður, með **Opna þennan aðgang**.

## Skýrslur frá aðstoðarmönnum

**Til hvers:** að lesa vandamálin sem gervigreindaraðstoðarmaður rakst á við vinnu í aðgangi einhvers. Þegar verkfæri í Monicu bilar, vantar eða er illa lýst getur aðstoðarmaðurinn sent skýrslu með verkfærinu `submit-feedback`.

**Kveikt á með:** engu. Svæðið er alltaf til staðar og það er tómt þar til aðstoðarmaður sendir skýrslu. Skýrslur eru áfram á uppsetningunni þinni og eru hvergi sendar annað, svo svæðið er gagnlegt hvar sem fólk tengir aðstoðarmann.

**Hvað skýrsla geymir:** tegund (**Villa**, **Verkfæri vantar**, **Óljós lýsing** eða **Endurbót**), alvarleika (**Stöðvar verkið**, **Krefst krókaleiðar** eða **Lítið**), **Um hvað einstaklingurinn bað** (umorðað af aðstoðarmanninum, án nafna eða smáatriða úr hvelfingunni), **Hvað aðstoðarmaðurinn reyndi**, **Hvað fór úrskeiðis** og **Tillaga að lagfæringu** sem enginn hefur athugað. Manneskjan sem aðstoðarmaðurinn vann fyrir sér eina línu um það í eigin annál.

**Hvað þú getur gert:** síað eftir stöðu, **Tegund** og **Alvarleiki**. Skýrslu með stöðuna **Nýtt** má flytja með **Samþykkja** eða **Afgreiða**, samþykkta með **Merkja sem lagað** eða **Afgreiða**, og lagaða eða afgreidda með **Opna aftur**. **Bæta við minnispunkti** skilur eftir minnispunkt fyrir hina stjórnendurna. **Afrita sem Markdown** afritar alla skýrsluna, til dæmis til að líma í issue.

## Endurgjöf um breytingaskrá

**Til hvers:** að lesa athugasemdirnar og atkvæðin sem fólk skilur eftir á Nýjungum, listanum yfir breytingar sem eru gerðar á Monicu.

**Kveikt á með:** `MONICA_CHANGELOG_ENABLED=true`, slökkt sjálfgefið, eða sömu stillingu undir **Nýjungar** í **Stillingar þjónustunnar** (sjá @doc(admin.configuration)). Á meðan slökkt er á því eru Nýjungar, tengill þeirra og þetta svæði fjarverandi. Athugasemdir og atkvæði eru geymd. Þau eru áfram á uppsetningunni þinni, svo skynsamlegt er að kveikja á því aðeins ef þú vilt heyra í fólkinu sem notar hana.

**Hvað þú getur gert:**

- **Yfirfara.** Nýjar athugasemdir bíða undir **Til yfirferðar** þar til þú velur **Merkja sem yfirfarið**. Hinar sýnirnar eru **Einka**, **Falið** og **Allar athugasemdir**.
- **Svara.** Svar við opinberri athugasemd er sýnt undir henni fyrir alla, undirritað með nafni þínu og merkinu **Stjórnandi**. Svar við einkaathugasemd er sent höfundi hennar í tölvupósti og enginn annar sér það. Svar merkir athugasemdina líka sem yfirfarna.
- **Fela.** **Fela í Nýjungum** tekur opinbera athugasemd af síðunni fyrir alla nema höfund hennar. **Sýna aftur** setur hana til baka. Að fela athugasemd merkir hana líka sem yfirfarna. Ekki er hægt að fela einkaathugasemd, þar sem enginn annar sér hana.
- **Lesa atkvæðin.** **Atkvæði** telur upp breytingarnar sem voru birtar síðustu 30 daga með því hversu margir líkar eða líkar ekki við hverja.

## Greiðslur

**Til hvers:** að athuga að uppsetning sem selur aðgang geti tekið við greiðslu í gegnum Stripe. Það á við á monicahq.com og á engri venjulegri uppsetningu sem er rekin á eigin netþjóni.

**Kveikt á með:** svæðið er alltaf sýnt. Þegar `MONICA_SELF_HOSTED` er true, sem er það sem fordæmisskráin fyrir umhverfið stillir, segir skjárinn aðeins **Þetta tilvik tekur ekki við greiðslum, svo ekkert er að sýna um Stripe.** Það gildi er stillt í umhverfinu og er aðeins til lestrar í **Stillingar þjónustunnar**. Án breytunnar hegðar Monica sér eins og uppsetning sem selur aðgang.

**Hvað það sýnir að öðrum kosti:**

- **Hvað er í sölu.** Hvert tilboð og upphæð þess í hverjum gjaldmiðli, lesið úr Stripe. Uppsetningin les þennan vörulista aftur einu sinni á klukkustund. **Lesa vörulistann aftur** les hann strax, svo verð sem er breytt í Stripe nær til hvers verðskjás án þess að bíða.
- **Staðfestingar frá Stripe.** Hvort Stripe hefur virkan endapunkt fyrir þessa uppsetningu, hvaða staðfestingar það sendir ekki og hversu margar bárust síðustu 7 og 30 daga.
- **Hvað innheimta skilar.** Hversu margir aðgangar hafa fullan aðgang og í gegnum hvað, staða áskrifta, endurgreiðslna og deilumála síðustu 30 daga, og greiðslur eftir mánuðum.

**Athuga aftur** keyrir alla athugunina einu sinni enn.

## Næstu skref

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
