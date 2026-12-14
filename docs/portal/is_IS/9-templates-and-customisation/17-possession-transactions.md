---
id: customise.possession-transactions
title: Skráðu hvað skipti um hendur
description: Skráðu í hvert sinn sem peningar eða eignarhald skiptu um hendur vegna eignar, og sjáðu hvernig öflun hennar er lesin úr þeim.
slug: skradu-hvad-skipti-um-hendur
section: snidmat-og-sersnid
last_updated: 2026-11-20
---

# Skráðu hvað skipti um hendur

Færsla er stund þegar peningar eða eignarhald skiptu um hendur vegna einnar af @doc(customise.possessions, "eignum") þínum: dagurinn sem þú keyptir hana, sendingarkostnaðurinn sem þú borgaðir, arfurinn sem kom henni til þín, salan sem tók hana burt.

Monica Geller keypti hrærivél fyrir $299 auk $24 í skatt, borgaði $15 fyrir að láta senda hana og greiddi síðar $40 viðgerðargjald. Þegar þetta er skráð sem færslur segir síða eignarinnar henni hvenær hún eignaðist hana, hvað hún kostaði hana og hvað hún hefur kostað síðan.

Opnaðu eign og veldu **Færslur** á listanum yfir hluta hennar. Talan við hliðina segir hversu margar hún geymir.

## Hvers vegna þetta skiptir máli

Fyrstu kaup, skipti, gjöf sem tekið var við eða arfur er **öflun** eignarinnar. Efst í hlutanum er hún lesin til baka:

- **Aflað**: dagurinn, og hvernig og frá hverjum.
- **Öflunarverð**: heildarupphæð þeirrar færslu, í gjaldmiðli hennar.
- **Kostnaður frá**: gjöld, skattar, sending og annað fé sem var eytt frá þeim degi, að frádreginni endurgreiðslu.

Ekkert er afritað á eignina sjálfa, þannig að leiðrétting færslunnar leiðréttir allt þrennt. Línurnar **Aflað** og **Frá** í flipanum **Yfirlit** á eigninni eru lesnar úr sömu færslu.

Upphæðir eru aldrei umreiknaðar. Kostnaður í öðrum gjaldmiðli en öflunin er ekki talinn með í **Kostnaður frá**, og línan undir honum segir hversu margir voru undanskildir.

## Skráðu færslu

::::steps
:::step title="Opnaðu eyðublaðið"
Veldu **Bæta við færslu** í **Færslur**.

::screenshot{label="Síðan Færslur fyrir trúlofunarhringinn, með hnappinn Bæta við færslu og Tiffany-kaupin á listanum" src="1-possessions.transactions.index.webp"}
:::

:::step title="Segðu hvað gerðist"
Veldu **Tegund**. Kaup, sala, skipti, gjöf sem tekið var við, gjöf sem gefin var og arfur breyta því hver á hlutinn. Endurgreiðsla, gjald, skattur, sending og annað flytur aðeins peninga. Næsti reitur tekur nafn sem passar, til dæmis **Seljandi** fyrir kaup.
:::

:::step title="Sláðu inn tölurnar"
Fylltu út **Upphæð**, **Skattur**, **Gjöld** og **Sending** sem þú þekkir og veldu **Mynt** sem þær eru í. Línan fyrir neðan leggur þær saman jafnóðum. Fylltu út **Samtals** aðeins þegar raunveruleg heildarupphæð er önnur en sú summa.
:::

:::step title="Vistaðu hana"
Bættu við dagsetningu, tilvísunarnúmeri, tengli þar sem hægt er að sannreyna hana eða minnispunkti ef þú vilt, og veldu síðan **Bæta við færslu**.
:::
::::

Aðeins tegundin er nauðsynleg, og gjaldmiðill þegar þú slærð inn tölu. Arfur sem er munaður án dagsetningar eða verðs er samt þess virði að skrá: hann stendur sem **Dagsetning óþekkt** og telst sá elsti.

## Lestu listann

Listinn sýnir nýjustu færsluna fyrst. **Eigendaskipti** sýnir kaup, sölu, gjafir, skipti og arf. **Allar færslur** bætir við gjöldum, sköttum, sendingu og endurgreiðslum. Hver færsla gefur heildarupphæð sína og hvernig hún fékkst, tölurnar fjórar, minnispunktinn, tilvísunina og tengilinn, og hvenær hún var færð inn og síðast breytt. Öflunin ber merkið **Öflun**.

## Geymdu reikninginn eða kvittunina

Veldu skrá undir **Reikningur eða kvittun** meðan þú bætir við færslu, eða undir **Hengja við reikning eða kvittun** á færslu sem þegar er skráð, og veldu síðan **Hengja**. Hvert skjal sýnir nafn sitt, tegund og stærð, og opnast þegar þú velur það. Skjal telst með í geymslurými aðgangsins þíns.

Til að taka eitt af skaltu velja **Fjarlægja** við hlið þess og staðfesta. Þegar færslu er eytt fara skjöl hennar með.

## Leiðréttu færslu eða eyddu henni

Veldu **Breyta** á færslu til að opna hana í eyðublaðinu, breyttu því sem þarf og veldu **Vista breytingar**.

:::warning
Ekki er hægt að afturkalla eyðingu færslu. Þegar hún var öflunin tekur næstu elstu kaup, skipti, gjöf sem tekið var við eða arfur sæti hennar, og viðvörunin nefnir hana áður en þú staðfestir.
:::

Veldu **Eyða**, lestu viðvörunina og veldu síðan **Eyða** aftur, eða **Halda því** til að skilja hana eftir eins og hún var. Þegar eign er eytt fara færslur hennar með. @doc(customise.possession-provenance, "Upprunaatburður") tengdur færslu sem er eytt helst, án tengilsins.

## Eignir skráðar áður en færslur komu til

Eign sem var áður skráð sem keypt, gjöf, erfð eða gerð núna geymir eina færslu sem segir það, á þeirri dagsetningu sem hún bar og með nafni þess sem hún kom frá. Hún hefur engar tölur, þar sem engar voru skráðar: breyttu henni til að bæta við verðinu.

## Úr API eða frá aðstoðarmanni

Einnig er hægt að birta lista yfir færslur, skrá þær, breyta þeim og eyða þeim, og hengja skjöl við og fjarlægja þau, í gegnum [API-handbókina](/docs/api) og með aðstoðarmanni sem er tengdur eins og [MCP-leiðbeiningarnar](/docs/mcp) útskýra.
