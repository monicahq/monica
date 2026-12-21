---
id: security.password
title: Breyttu, settu eða fjarlægðu lykilorðið
description: Breyttu lykilorðinu þegar þú þekkir það, settu eitt ef aðgangurinn á ekkert, eða fjarlægðu það og treystu á aðrar leiðir til að skrá þig inn.
slug: breyttu-settu-eda-fjarlaegdu-lykilordid
section: adgangurinn-thinn-og-oryggi
last_updated: 2026-12-20
---

# Breyttu, settu eða fjarlægðu lykilorðið

Opnaðu stillingarnar þínar og veldu **Öryggi og aðgangur**. Undir **Innskráning**, opnaðu **Lykilorð**. Þar sést hvað á við um aðganginn þinn: eyðublað til að breyta því, eyðublað til að setja eitt, eða leið til að fjarlægja það. Hver breyting biður þig fyrst um að staðfesta að þetta sért þú, með lykilorðinu, aðgangslykli eða tengli sem Monica sendir þér í tölvupósti, og eftir það lætur Monica þig í friði í þrjár klukkustundir sjálfgefið.

Veldu lykilorð sem þú notar hvergi annars staðar. Langt lykilorð er betra en flókið.

## Breyta lykilorðinu

::::steps
:::step title="Sláðu inn það núverandi"
Skrifaðu það í **Núverandi lykilorð**.

::screenshot{label="Hlutinn Lykilorð í öryggisstillingunum, með reitum fyrir núverandi, nýtt og staðfest lykilorð og hnappinn Sparaðu" src="1-settings.security.index.webp"}
:::

:::step title="Sláðu inn það nýja"
Skrifaðu það í **Nýtt lykilorð** og aftur í **Staðfesta nýtt lykilorð**. Það þarf að vera að minnsta kosti 12 stafir, með há- og lágstöfum, tölustaf og tákni, og má ekki vera lykilorð sem er þekkt úr gagnaleka.
:::

:::step title="Vistaðu"
Veldu **Sparaðu**.
:::
::::

Monica segir **Lykilorðinu þínu hefur verið breytt.** Þú ert áfram innskráð og nýja lykilorðið er það sem þú skrifar næst. Monica sendir þér tölvupóst með efninu **Lykilorðinu þínu í Monica var breytt**. **Síðast breytt** undir eyðublaðinu segir hvenær þú breyttir því síðast.

Breyting á lykilorðinu skráir þig út í öllum öðrum vöfrum þar sem þú varst innskráð. Tengd forrit og API-lyklar halda áfram að virka.

Ef þú gleymdir núverandi lykilorði skaltu fylgja @doc(signin.forgot-password) í staðinn.

## Setja lykilorð

Aðgangur sem var búinn til með utanaðkomandi þjónustu eða aðgangslykli á ekkert lykilorð. Línan **Lykilorð** segir þá **Ekki stillt**, og þegar hún er opnuð segir hún **Þessi aðgangur á ekkert lykilorð.** Til að bæta einu við skaltu skrifa það í **Nýtt lykilorð** og **Staðfesta nýtt lykilorð**, samkvæmt sömu reglum, og velja **Setja lykilorð**.

Monica segir **Lykilorðið þitt er sett.** og sendir þér tölvupóst með efninu **Lykilorð var sett á Monica-aðganginn þinn**.

## Fjarlægja lykilorðið

Lykilorð er það eina sem einhver getur veitt út úr þér með gabbi. Ef þú skráir þig inn með aðgangslykli, eða með utanaðkomandi þjónustu, geturðu verið án þess.

::::steps
:::step title="Byrjaðu"
Veldu **Fjarlægja lykilorðið**.
:::

:::step title="Staðfestu"
Lestu viðvörunina og veldu svo **Fjarlægja lykilorðið** aftur. Til að hætta við skaltu velja **Halda lykilorðinu mínu**.
:::
::::

Monica segir **Lykilorðið þitt hefur verið fjarlægt.** og sendir þér tölvupóst með efninu **Lykilorðið þitt í Monica var fjarlægt**. Aðgangslyklarnir þínir, tengd þjónusta og tengill sem sendur er á netfangið þitt skrá þig enn inn. Þú getur sett lykilorð aftur hvenær sem er.

Valkosturinn birtist aðeins þegar aðgangurinn á aðra leið inn. Monica hafnar því annars, til dæmis: **Bættu fyrst við aðgangslykli. Að fjarlægja lykilorðið án hans myndi skilja eftir ekkert nema tengil sendan í tölvupósti.**
