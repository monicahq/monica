---
id: admin.accounts
title: Bainistigh cuntais
description: Aimsigh cuntas ón spás riaracháin, athraigh a theorainn stórais nó a rochtain shaolré, stop a úinéir ó shíniú isteach, athraigh bratach dó, nó scrios go buan é.
slug: bainistigh-cuntais
section: rith-do-asc-fein
last_updated: 2026-12-05
---

# Bainistigh cuntais

Ón spás riaracháin is féidir leat aon chuntas ar d’ásc a aimsiú agus gníomhú air. Téann an leathanach seo trí gach rud is féidir leat a dhéanamh, agus cad a athraíonn sé don duine lena mbaineann an cuntas.

*Do riarthóirí ásc.*

Feiceann tú cad is cuntas ann, ní cad atá laistigh dá thaisceadáin. Míníonn @doc(admin.overview) an teorainn sin. Scríobhtar gach rud a dhéanann tú anseo i loga na riarthóirí, le d’ainm.

## Aimsigh cuntas

Sa spás riaracháin, roghnaigh **Cuntais**. Taispeánann an liosta gach cuntas, an ceann is nuaí ar dtús, 20 ar leathanach de réir réamhshocraithe. Tugann gach líne ainm agus seoladh an duine, an lá a chláraigh siad, agus “díghníomhachtaithe” nó “scriosta” nuair is cuí.

Clóscríobh cuid de sheoladh nó d’ainm i **Seoladh nó ainm**, ansin roghnaigh **Cuardaigh é**. Is féidir leat an liosta a chúngú tuilleadh:

- **Staid**: cuntais ar féidir leo síniú isteach, cuntais dhíghníomhachtaithe, cuntais a ndearnadh a nduine a scriosadh, nó cuntais nach bhfuil aon duine orthu.
- **Cláraithe**: na 7 lá, 30 lá nó 12 mhí seo caite.
- **Bratach**: cuntais a bhfuil bratach ar leith curtha air dóibh.
- **Rochtain**: conas a choinníonn an cuntas an táirge iomlán. Níl an scagaire seo ann ar ásc féin-óstáilte, nach mbilleálann aon duine.

Tugann **Glan** an liosta iomlán ar ais. Roghnaigh ainm chun an cuntas a oscailt.

## Léigh leathanach an chuntais

Taispeánann **An cuntas** cathain a cruthaíodh é, cé mhéad taisceadán agus teagmhálaí atá ann, agus cá bhfuil sé ag rith. Taispeánann **An duine** a ainm, a sheoladh agus an bhfuil sé deimhnithe, conas a shíníonn siad isteach, an bhfuil fíordheimhniú dhá fhachtóir air, agus cathain a shínigh siad isteach go deireanach.

Ar ásc a bhilleálann daoine, cuireann painéal **Billeáil** leis an méid a íocann an cuntas. Ní thaispeánann ásc féin-óstáilte é.

:::note
Ní mheastar ásc a bheith féin-óstáilte ach nuair a bhíonn `MONICA_SELF_HOSTED` air, agus tá an réamhshocrú as. Go dtí go gcuireann tú air é, tomhaiseann d’ásc stóras agus taispeánann sé na scáileáin billeála. Féach @doc(hosting.configuration).
:::

Nuair is é do chuntas féin é, deir fógra mar sin. Is féidir leat do theorainn stórais agus do rochtain shaolré féin a athrú, ach ní féidir leat tú féin a dhíghníomhachtú ná a scriosadh as seo.

## Athraigh an teorainn stórais

Faoi **Teorainneacha agus rochtain**, taispeánann líne **Stóráil** cé mhéad a choinníonn an cuntas, agus a theorainn mura bhfuil ceann aige.

::::steps
:::step title="Oscail an fhoirm"
Roghnaigh **Athraigh an teorainn**.
:::

:::step title="Clóscríobh an teorainn"
Clóscríobh an teorainn nua i **Teorainn i mbearta**. Fág folamh é gan aon teorainn ar chor ar bith.
:::

:::step title="Sábháil"
Roghnaigh **Sábháil an teorainn**.
:::
::::

Ní scriosann teorainn atá níos ísle ná an méid atá ag an gcuntas cheana aon rud. Diúltaíonn sí don chéad uaslódáil eile go dtí go mbíonn an cuntas faoin teorainn arís. Liostaíonn @doc(reference.limits) na teorainneacha a thosaíonn cuntas leo.

Ar ásc féin-óstáilte ní thomhaistear aon chuntas. Léann an líne “gan teorainn”, agus cé go bhfuil an cnaipe ann, ní chuirtear figiúr a shábhálann tú i bhfeidhm.

## Deonaigh nó tarraing siar rochtain shaolré

Tugann rochtain shaolré an táirge iomlán do chuntas, gan íocaíocht agus gan sonrasc, amhail is dá ndearnadh an ceannach aonuaire.

Sa líne **Rochtain shaolré**, roghnaigh **Deonaigh rochtain shaolré**, ansin **Deonaigh é**. Tagann sé i bhfeidhm láithreach.

Chun é a thabhairt ar ais, roghnaigh **Tarraing siar rochtain shaolré**, ansin **Tarraing siar é**. Filleann an cuntas ar an bplean saor in aisce. Má ceannaíodh an rochtain, fanann an t-ordú ar an taifead, marcáilte mar aisíoctha. Ní scriostar aon rud.

Ar ásc féin-óstáilte baineann teorainneacha an phlean saor in aisce le duine ar bith, mar sin tá na cnaipí ann ach ní athraíonn deonú aon rud don duine.

## Díghníomhachtaigh cuntas

Stopann díghníomhachtú duine ó Monica a úsáid gan aon rud a scriosadh. Úsáid é nuair a theastaíonn uait duine a ghlasáil amach agus b’fhéidir go mbeidh fonn ort ligean dóibh ar ais.

:::warning
Glasálann díghníomhachtú an duine amach láithreach, ar gach gléas agus trí gach eochair. Ní scriostar aon rud, agus is féidir leat é a chealú am ar bith.
:::

Faoi **Díghníomhachtaigh an cuntas seo**, roghnaigh **Díghníomhachtaigh an cuntas**, ansin **Díghníomhachtaigh é**. Ón nóiméad sin:

- Ní féidir leo síniú isteach, pé acu le pasfhocal, le nasc a seoltar trí ríomhphost, le paseochair nó le soláthraí mar Google.
- Stopann seisiún atá oscailte acu ar a gcéad chlic eile, agus seolann sé iad go dtí an leathanach síniú isteach.
- Diúltaítear do na @doc(security.api-keys, "heochracha API") acu. Áirítear leis seo gléasanna a shioncronaíonn teagmhálaithe thar CardDAV, ós rud é go n-úsáideann siad eochair API.
- Diúltaítear do na @doc(security.assistants, "cúntóirí nasctha") acu agus don @doc(security.mobile-app, "aip shoghluaiste") acu.

Fanann a dtaisceadáin, a dteagmhálaithe, a n-eochracha API agus a nasc go léir san áit a bhfuil siad. Ní tharraingítear siar aon cheann acu.

Chun é a chealú, oscail an cuntas, roghnaigh **Athghníomhachtaigh an cuntas**, ansin **Athghníomhachtaigh é**. Is féidir leo síniú isteach arís, agus oibríonn a n-eochracha agus a nasc mar a bhí.

## Athraigh bratach do chuntas amháin

Liostaíonn an chuid **Bratacha gnéithe** de leathanach an chuntais gach bratach le **Cuir air** nó **Múch**. Baineann bratach a athraítear anseo leis an gcuntas seo amháin, go dtí go n-athraíonn duine éigin í do gach cuntas. Míníonn @doc(admin.flags) cad chuige a bhfuil bratacha.

## Scrios cuntas

Cuireann scriosadh deireadh leis an gcuntas agus le gach rud ann: gach taisceadán, gach teagmhálaí, gach comhad a stóráil sé, gach eochair API agus gach seisiún. Ar ásc a bhilleálann daoine, stoptar síntiús atá ag rith ar dtús, agus ní aisíoctar na laethanta a híocadh cheana.

Is féidir leat aon chuntas a scriosadh ach amháin do chuntas féin. Chun do chuntas féin a scriosadh, féach @doc(account.delete).

:::warning
Ní féidir scriosadh cuntais a chealú. Ní féidir aon rud a aisghabháil ina dhiaidh, ag tusa ná ag an duine. Mura bhfuil uait ach duine a ghlasáil amach, díghníomhachtaigh an cuntas ina ionad.
:::

::::steps
:::step title="Oscail an deimhniú"
Ag bun leathanach an chuntais, faoi **Scrios an cuntas seo**, roghnaigh **Scrios an cuntas**.
:::

:::step title="Clóscríobh an seoladh"
I **Seoladh ríomhphoist**, clóscríobh seoladh an chuntais díreach mar a thaispeánann an dialóg é, mar shampla `rachel.green@fortunata.example`. Is cuma faoi litreacha móra. Nuair nach bhfuil aon duine ar an gcuntas, iarrann an dialóg an **Uimhir chuntais** ina ionad.
:::

:::step title="Deimhnigh"
Roghnaigh **Scrios an cuntas**. Tugtar ar ais thú go dtí an liosta, leis an teachtaireacht “Scriosadh an cuntas.”
:::
::::

Coinníonn loga na riarthóirí uimhir an chuntais agus ní choinníonn sé aon rud eile faoi cé leis é. Má théann rud éigin mícheart, mar shampla gan Stripe a shroicheadh chun an síntiús a stopadh, ní scriostar aon rud agus insíonn an dialóg duit triail eile a bhaint as.
