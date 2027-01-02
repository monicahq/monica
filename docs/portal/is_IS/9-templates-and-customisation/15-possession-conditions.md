---
id: customise.possession-conditions
title: Segðu í hvaða ástandi hlutirnir þínir eru
description: Settu ástöndin sem eign getur verið í, frá besta til versta, hvert með sínum lit.
slug: segdu-i-hvada-astandi-hlutirnir-thinir-eru
section: snidmat-og-sersnid
last_updated: 2026-12-20
---

# Segðu í hvaða ástandi hlutirnir þínir eru

Ástand eignar segir í hvaða ástandi hlutur er: **Nýtt**, **Notað**, **Bilað**. @doc(customise.possession-types, "Tegund") segir hvað hlutur er, @doc(customise.locations, "staðsetning") segir hvar hann er, @doc(customise.possession-tags, "efnisorð") segir það sem þú vilt muna um hann og ástandið segir hvernig hann hefur staðist tímann. Ástönd tilheyra aðgangnum þínum, þannig að allar hvelfingar nota sama listann.

Opnaðu stillingarnar þínar og veldu **Eignaástönd** undir **Eigur**.

Aðgangurinn þinn byrjar með sex ástöndum, frá því besta til þess versta: **Nýtt**, **Eins og nýtt**, **Notað**, **Slitið**, **Skemmt** og **Bilað**. Þau eru skrifuð á því tungumáli sem þú notaðir þegar þú bjóst til aðganginn og þú getur breytt þeim, fært þau eða eytt hverju sem er.

Eign hefur ekki enn sitt eigið ástand. Listinn er boðinn þegar þú skráir ástandið fyrir og eftir @doc(customise.possession-maintenance, "viðhaldsverk"), og ástandið sem hluturinn fór í @doc(customise.possession-loans, "lán") og kom til baka í.

## Bættu við ástandi

::::steps
:::step title="Gefðu því nafn"
Undir **Bæta við ástandi** skaltu skrifa `Í toppstandi` í **Nafn**. Ástand getur verið allt að 50 stafir.

::screenshot{label="Skjárinn Eignaástönd, með eyðublaðinu Bæta við ástandi fyrir ofan listann yfir ástönd frá Nýtt til Bilað" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Veldu táknmynd og lit"
Veldu **Táknmynd** til að velja tákn, eða **Engin táknmynd** til að hafa ekkert. Veldu **Litur** til að velja einn af litunum átta. Forskoðunin fyrir neðan sýnir ástandið eins og það mun líta út.
:::

:::step title="Bættu því við"
Veldu **Bæta við ástandi** eða ýttu á Enter. Ástandið bætist aftast á listann undir **Ástöndin þín**.
:::
::::

Tvö ástönd geta ekki heitið það sama, jafnvel þótt stórir og litlir stafir séu ólíkir: þegar **Notað** er á listanum er `notað` hafnað.

## Raðaðu þeim

Listinn er raðaður frá því besta til þess versta og röðin er þín. Dragðu ástand í handfanginu á annan stað, eða notaðu hnappana **Færa upp** og **Færa niður**, sem virka líka með lyklaborðinu. Eftir tilfærslu helst fókusinn á ástandinu sem þú færðir.

## Breyttu ástandi eða eyddu því

Veldu **Breyta** á ástandi til að endurnefna það, eða til að breyta táknmyndinni eða litnum, og síðan **Vista breytingar**. **Hætta**, eða Escape-takkinn, skilur það eftir eins og það var. Ástandið heldur sæti sínu á listanum.

Veldu **Eyða** á ástandi og staðfestu. Ekki er hægt að afturkalla eyðinguna og ástöndin á eftir því færast upp til að fylla í skarðið. Ef þú eyðir öllum sex er þeim ekki bætt aftur við.

## Úr API eða frá aðstoðarmanni

Allt sem er á þessum skjá er líka hægt að gera í gegnum [API-handbókina](/docs/api) og með aðstoðarmanni sem er tengdur eins og [MCP-leiðbeiningarnar](/docs/mcp) útskýra.
