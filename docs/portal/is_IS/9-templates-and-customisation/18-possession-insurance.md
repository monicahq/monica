---
id: customise.possession-insurance
title: Skráðu hvernig eign er tryggð
description: Skráðu hver tryggir eign, fyrir hversu mikið og til hvaða tíma, eina skrá fyrir hvert tryggingartímabil.
slug: skradu-hvernig-eign-er-tryggd
section: snidmat-og-sersnid
last_updated: 2026-11-20
---

# Skráðu hvernig eign er tryggð

Tryggingaskrá segir hver tryggir eina af @doc(customise.possessions, "eignum") þínum, fyrir hversu mikið og til hvaða tíma. Hver skrá nær yfir eitt tryggingartímabil, þannig að listi skránna er saga þess hvernig eignin var tryggð.

Monica Geller tryggir hring ömmu sinnar með heimilistryggingunni sinni fyrir $1,900, tilgreindan sérstaklega, til 1. janúar 2027. Þegar tryggingin endurnýjast á nýju verðmæti bætir hún við nýrri skrá og merkir þá gömlu sem útrunna.

Opnaðu eign og veldu **Trygging** á listanum yfir hluta hennar, rétt undir **Færslur**. Talan við hliðina segir hversu margar skrár hún geymir.

## Hvers vegna þetta skiptir máli

Efst í hlutanum er trygging lesin til baka:

- **Tryggt eins og er**: vátryggingarfjárhæð virku skrárinnar, tryggingafélagið og hvort eignin er tilgreind sérstaklega eða undir almennu innbúi heimilisins.
- **Núverandi áætlað verðmæti**: nýjasta @doc(customise.possession-valuations, "verðmat") eignarinnar, eða uppgefið verðmæti hennar meðan hún hefur ekkert, og hvernig það ber sig saman við vátryggingarfjárhæðina.
- **Næsta endurnýjun**: dagurinn sem virka skráin rennur út eða endurnýjast og hversu langt er í hann.

Þegar eignin er tryggð fyrir minna en þetta verðmæti segir viðvörun hversu miklu munar og leggur til að biðja tryggingafélagið að uppfæra vátryggingarfjárhæðina fyrir endurnýjunina. Gildin tvö eru aðeins borin saman þegar þau eru í sama gjaldmiðli. Ekkert er nokkurn tímann umreiknað.

Línan **Tryggt** í flipanum **Yfirlit** á eigninni er lesin úr sömu skrá.

## Bættu við skrá

::::steps
:::step title="Opnaðu eyðublaðið"
Veldu **Bæta við tryggingaskrá** í **Trygging**.

::screenshot{label="Síðan Trygging fyrir trúlofunarhringinn, með hnappinn Bæta við tryggingaskrá og Chubb-tryggingin á listanum" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Nefndu tryggingafélagið og stöðuna"
Skrifaðu **Tryggingafélag** og veldu **Staða**: virk, í bið, útrunnin eða afturkölluð. Staðan er sú sem þú velur. Hún breytist ekki sjálfkrafa þegar lokadagurinn líður.
:::

:::step title="Sláðu inn verðmætið og dagana"
Fylltu út **Vátryggingarfjárhæð** og **Mynt** hennar, og **Eigin áhætta** ef hún er til staðar. Bættu við deginum sem tímabilið **Hefst** og deginum sem það **Lýkur eða endurnýjast**, eða láttu endann vera tóman fyrir tryggingu án lokadags.

::screenshot{label="Eyðublað tryggingaskrárinnar, útfyllt með Chubb-tryggingu trúlofunarhringsins, vátryggingarfjárhæð hennar, mynt, eigin áhættu og upphafsdegi" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Vistaðu hana"
Hakaðu við **Tilgreint sérstaklega í tryggingunni** þegar tryggingin nefnir þessa eign. Bættu við tryggingarnúmeri, því sem hún nær yfir, hverjum á að hringja í hjá tryggingafélaginu eða minnispunkti ef þú vilt, og veldu síðan **Bæta við skrá**.
:::
::::

Tryggingafélagið, staðan og vátryggingarfjárhæðin með gjaldmiðli sínum eru nauðsynleg.

## Lestu listann

Virkar skrár koma fyrst, síðan þær sem eru í bið, útrunnar og afturkallaðar, með nýjasta upphafsdaginn fyrst innan hvers hóps. Hver skrá gefur tryggingafélag sitt og stöðu, það sem hún nær yfir, vátryggingarfjárhæð sína, tryggingarnúmer sitt, tímabil sitt, eigin áhættu sína, hvort hún er tilgreind sérstaklega, hverjum á að hringja í, minnispunktinn og hvenær hún var færð inn og síðast breytt.

## Leiðréttu skrá eða eyddu henni

Þegar trygging endurnýjast á nýrri vátryggingarfjárhæð, eða þú skiptir um tryggingafélag, skaltu bæta við nýrri skrá frekar en að breyta þeirri gömlu. Veldu **Breyta** til að leiðrétta mistök í skrá, breyttu því sem þarf og veldu **Vista breytingar**. Hinar skrárnar eru ekki snertar.

:::warning
Ekki er hægt að afturkalla eyðingu skrár, og saga tryggingarinnar missir það tryggingartímabil.
:::

Veldu **Eyða**, lestu viðvörunina og veldu síðan **Eyða** aftur, eða **Halda því** til að skilja hana eftir eins og hún var. Þegar eign er eytt fara tryggingaskrár hennar með.

## Úr API eða frá aðstoðarmanni

Einnig er hægt að birta lista yfir tryggingaskrár, bæta þeim við, breyta þeim og eyða þeim í gegnum [API-handbókina](/docs/api) og með aðstoðarmanni sem er tengdur eins og [MCP-leiðbeiningarnar](/docs/mcp) útskýra.
