---
id: reminders.answer
title: Freagair meabhrúchán
description: Inis do Monica ar chuimhnigh tú nó ar rinne tú dearmad nuair a thagann lá meabhrúcháin, agus faigh cad atá thar téarma nó ag teacht.
slug: freagair-meabhruchan
section: meabhruchain-agus-fograi
last_updated: 2027-01-01
---

# Freagair meabhrúchán

Nuair a thagann lá meabhrúcháin, inis do Monica ar rinne tú an méid a bhain sé leis. Dúnann do fhreagra an dáta sin, stopann sé aon rud atá ag fanacht le seoladh dó, agus coinnítear é ionas gur féidir leat a fheiceáil le himeacht ama cé leo a gcoinníonn tú i dteagmháil.

## Cá bhfanann meabhrúcháin

Fanann gach dáta a dtiteann meabhrúchán air le do fhreagra i dtrí áit:

- **Ar leathanach an teagmhálaí.** Liostaíonn painéal **Meabhrúcháin** an chluaisín **Forbhreathnú** a dátaí, faoi **Uile**, **Thar téarma**, **Inniu** agus **Le teacht**.
- **Ar leathanach meabhrúchán an teagmhálaí.** Roghnaigh **Na meabhrúcháin go léir faoi Chandler** ag bun an phainéil sin. Cuireann sé **Stair** leis de na dátaí a freagraíodh cheana, agus taispeánann sé cé mhéad acu ar chuimhnigh tú orthu agus ar rinne tú dearmad orthu le 12 mhí anuas.
- **Sa taisceadán.** I mbarra taoibh an taisceadáin, roghnaigh **Meabhrúcháin**. Liostaíonn **Ag teacht** gach dáta atá le teacht sa taisceadán, le cinn thar téarma ar dtús. Faoi **Grúpáilte de réir**, roghnaigh **Cathain a sheoltar é** nó **Teagmhálaí**.

::screenshot{label="Scáileán Meabhrúcháin an taisceadáin ar an gcluaisín Ag teacht, le meabhrúchán amháin thar téarma faoi Chandler Bing ag taispeáint Chuimhnigh mé agus Rinne mé dearmad, ansin na meabhrúcháin atá le teacht" src="1-reminders.index.webp"}

Tá dhá chluaisín eile ag **Meabhrúcháin** an taisceadáin freisin. Liostaíonn **Seolta** na meabhrúcháin a seachadadh cheana, agus ar cén cainéal. Liostaíonn **Stair** na freagraí a thug tú.

## Fiafraigh de chúntóir cad atá ag teacht

Is féidir le cúntóir atá ceangailte le Monica an cheist chéanna le painéal an taisceadáin a fhreagairt in aon iarraidh amháin: “Cad atá le cuimhneamh agam inniu agus an tseachtain seo i mo thaisceadán Cairde?” Liostaíonn sé cad atá thar téarma, cad atá le titim inniu agus cad atá ag teacht sna seacht lá amach romhainn, do gach teagmhálaí agus grúpa den taisceadán. Iarr tréimhse níos faide, suas le bliain, agus breathnaíonn sé níos faide chun cinn.

Chun fiafraí faoi laethanta breithe amháin, abair é: “Cé leis a bhfuil lá breithe inniu, agus cé leis atá ag teacht?” Aimsíonn an cúntóir ansin na laethanta breithe nár iarr aon duine meabhrúchán dóibh freisin, agus insíonn sé duit cén aois a bhaineann gach duine amach nuair is eol bliain na breithe. Fanann lá breithe a scríobhadh i réimse marcáilte íogair i bhfolach ón gcúntóir.

Léigh @doc(integrations.overview) chun cúntóir a cheangal. Is féidir le script an cheist chéanna a chur tríd an [API](/docs/api).

## Freagair dáta

Ar an dáta, roghnaigh ceann den dá fhreagra:

- **Chuimhnigh mé**, má rinne tú an méid a bhain an meabhrúchán leis. Is féidir leat é a roghnú ón lá féin.
- **Rinne mé dearmad**, má chuaigh an lá thart. Is féidir leat é a roghnú ón lá dár gcionn.

Deir Monica **Coinnithe mar chuimhnithe.** nó **Coinnithe mar dhearmad.**, agus bogann sí an dáta go dtí an stair.

Tá freagra críochnaitheach. Nuair a fhreagraíonn tú dáta, ní féidir leat an freagra a athrú, agus ní théann aon rud atá ag fanacht le seoladh don dáta sin amach. Leanann an meabhrúchán féin ar aghaidh: tagann lá breithe bliantúil ar ais an bhliain seo chugainn, le dáta nua le freagairt.

Fanann dáta a fhágann tú gan freagra faoi **Thar téarma**. Ní stopann sé na dátaí eile ó theacht.

Is féidir le meabhrúchán tasc a chruthú freisin gach uair a thagann sé, mar a mhíníonn @doc(tasks.overview). Dúntar an dáta agus an tasc ar leithligh: ní chríochnaíonn freagairt an dáta an tasc, agus ní fhreagraíonn críochnú an taisc an dáta.

## Nuair a stopann meabhrúchán

Is féidir le meabhrúchán stopadh leis féin, agus deir a leathanach cén fáth ansin:

- **Ní sheoltar aon rud fad atá an taifead scriosta.** Scriosadh an teagmhálaí a bhaineann sé leis.
- **Níl aon dáta ag an meabhrúchán seo le leanúint.** Léigh sé dáta ó réimse, agus glanadh an dáta. Scríobh an dáta arís ar an teagmhálaí, agus cuir tic i **Cuir an dáta seo i gcuimhne dom**, chun meabhrúchán nua a thógáil.
- **Níl aon réimse ag an meabhrúchán seo le léamh.** Baineadh an réimse a léigh sé de theimpléad an teagmhálaí. Cuir an réimse ar ais, agus tosaíonn an meabhrúchán arís leis féin.
- **Ní sheoltar aon rud fad atá an tasc dúnta.** Athoscail an tasc, agus tiocfaidh na dátaí atá fós le teacht ar ais.

## Na chéad chéimeanna eile

- Léigh @doc(reminders.how-they-work) chun a fháil amach go díreach cathain a shroicheann meabhrúchán thú.
- @doc(reminders.create, "Socraigh meabhrúchán eile").
