---
id: reminders.answer
title: Svaraðu áminningu
description: Segðu Monica hvort þú mundir eða gleymdir þegar dagur áminningar kemur, og finndu hvað er á eftir áætlun eða framundan.
slug: svardu-aminningu
section: aminningar-og-tilkynningar
last_updated: 2027-01-01
---

# Svaraðu áminningu

Þegar dagur áminningar kemur segirðu Monica hvort þú gerðir það sem hún snerist um. Svarið lokar þeirri dagsetningu, stöðvar allt sem bíður þess að vera sent vegna hennar og er geymt svo þú sjáir með tímanum við hverja þú heldur sambandi.

## Hvar áminningar bíða

Hver dagsetning sem áminning lendir á bíður svars á þremur stöðum:

- **Á síðu tengiliðarins.** Spjaldið **Áminningar** á flipanum **Yfirlit** telur upp dagsetningar hans, undir **Allt**, **Á eftir áætlun**, **Í dag** og **Framundan**.
- **Á áminningasíðu tengiliðarins.** Veldu **Allar áminningar um Chandler** neðst í því spjaldi. Þar bætist við **Saga** yfir dagsetningar sem þegar hefur verið svarað og hún sýnir hversu margar þú mundir og gleymdir síðustu 12 mánuði.
- **Í hvelfingunni.** Í hliðarstiku hvelfingarinnar velurðu **Áminningar**. **Framundan** telur upp hverja dagsetningu sem er enn ókomin í hvelfingunni, þær sem eru á eftir áætlun fyrst. Undir **Flokkað eftir** velurðu **Hvenær það er sent** eða **Tengiliður**.

::screenshot{label="Skjárinn Áminningar í hvelfingunni á flipanum Framundan, með einni áminningu á eftir áætlun um Chandler Bing sem sýnir Ég mundi og Ég gleymdi, og síðan áminningarnar sem eru framundan" src="1-reminders.index.webp"}

**Áminningar** hvelfingarinnar hefur einnig tvo aðra flipa. **Sent** telur upp áminningar sem þegar hafa verið afhentar og á hvaða rás. **Saga** telur upp svörin sem þú gafst.

## Spurðu aðstoðarmann hvað er framundan

Aðstoðarmaður sem er tengdur Monica getur svarað sömu spurningu og yfirlit hvelfingarinnar í einu lagi: „Hvað þarf ég að muna í dag og í þessari viku í hvelfingunni Vinir?“ Hann telur upp það sem er á eftir áætlun, það sem lendir á deginum í dag og það sem kemur næstu sjö daga, fyrir hvern tengilið og hóp hvelfingarinnar. Biddu um lengra tímabil, allt að ári, og hann horfir lengra fram í tímann.

Til að spyrja aðeins um afmælisdaga skaltu segja það: „Hver á afmæli í dag og hver er næstur?“ Aðstoðarmaðurinn finnur þá líka afmælisdagana sem enginn bað um áminningu fyrir og segir þér hvaða aldur hver manneskja nær þegar fæðingarárið er þekkt. Afmælisdagur skrifaður í reit sem er merktur viðkvæmur helst falinn fyrir aðstoðarmanni.

Lestu @doc(integrations.overview) til að tengja aðstoðarmann. Forskrift getur spurt um það sama í gegnum [API](/docs/api).

## Svaraðu dagsetningu

Á dagsetningunni velurðu annað af svörunum tveimur:

- **Ég mundi**, ef þú gerðir það sem áminningin snerist um. Þú getur valið það frá deginum sjálfum.
- **Ég gleymdi**, ef dagurinn leið hjá. Þú getur valið það frá deginum eftir.

Monica segir **Geymt sem munað.** eða **Geymt sem gleymt.** og færir dagsetninguna í söguna.

Svar er endanlegt. Þegar þú hefur svarað dagsetningu geturðu ekki breytt svarinu og ekkert sem beið þess að vera sent vegna hennar fer út. Áminningin sjálf heldur áfram: árlegur afmælisdagur kemur aftur á næsta ári, með nýrri dagsetningu til að svara.

Dagsetning sem þú skilur eftir ósvaraða helst undir **Á eftir áætlun**. Hún kemur ekki í veg fyrir að næstu dagsetningar komi.

Áminning getur líka búið til verkefni í hvert sinn sem hún kemur, eins og @doc(tasks.overview) útskýrir. Dagsetningunni og verkefninu er lokað hvoru í sínu lagi: að svara dagsetningunni lýkur ekki verkefninu og að ljúka verkefninu svarar ekki dagsetningunni.

## Þegar áminning stöðvast

Áminning getur stöðvast sjálfkrafa og síða hennar segir þá hvers vegna:

- **Ekkert er sent á meðan færslan er eydd.** Tengiliðnum sem hún snerist um var eytt.
- **Þessi áminning hefur enga dagsetningu til að fylgja.** Hún las dagsetningu úr reit og dagsetningin var hreinsuð. Skrifaðu dagsetninguna aftur á tengiliðinn, með **Minntu mig á þessa dagsetningu** hakað, til að búa til nýja áminningu.
- **Þessi áminning hefur engan reit til að lesa.** Reitur sem hún las var tekinn af sniðmáti tengiliðarins. Settu reitinn aftur og áminningin byrjar sjálfkrafa aftur.
- **Ekkert er sent á meðan verkefnið er lokað.** Opnaðu verkefnið aftur og dagsetningarnar sem eru enn framundan koma aftur.

## Næstu skref

- Lestu @doc(reminders.how-they-work) til að vita nákvæmlega hvenær áminning berst þér.
- @doc(reminders.create, "Settu áminningu").
