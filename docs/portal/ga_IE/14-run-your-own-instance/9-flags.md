---
id: admin.flags
title: Cuir bratacha air agus as
description: Foghlaim cad is bratach ann, agus cuir ceann air nó as do gach cuntas nó d’aon chuntas amháin, ón spás riaracháin nó ón líne ordaithe.
slug: bratacha
section: rith-do-asc-fein
last_updated: 2026-12-05
---

# Cuir bratacha air agus as

Coinníonn bratach cumas atá fós á thógáil as radharc go dtí go gcuireann tú air é. Míníonn an leathanach seo cad is bratacha ann, agus conas ceann a athrú do gach duine nó d’aon chuntas amháin.

*Do riarthóirí ásc.*

## Cad is bratach ann

Seoltar cuid de Monica sular críochnaítear í. Tá gach ceann acu taobh thiar de bhratach, agus tá bratach as go dtí go gcuireann riarthóir air í. Is féidir leat cumas a thriail ar do chuntas féin ar dtús, ansin é a thabhairt do gach duine nuair a bhíonn muinín agat as.

:::note
Ar ásc nua tá gach bratach seachas `mcp-server` as do gach cuntas. Tá na cumais taobh thiar de na cinn eile as láthair do gach duine ar d’ásc go dtí go gcuireann tú air iad.
:::

Ní bhaineann bratach ach le hullmhacht. Ní bhraitheann sí ar phlean riamh, agus oibríonn sí mar an gcéanna ar ásc féin-óstáilte agus áit ar bith eile.

Is sealadach iad bratacha. Nuair a bhíonn cumas críochnaithe, tugann leagan nua de Monica do gach duine é agus imíonn a bhratach. Mar sin athraíonn an liosta ó leagan go leagan, agus is féidir leis a bheith folamh. Tráth na scríbhneoireachta coinníonn sé ainmneacha mar `groups`, `carddav` agus `vcard-export`. Glac leo mar shamplaí amháin.

## Cad a fheiceann daoine nuair a bhíonn bratach as

Ní fheiceann duine a bhfuil a bhratach as aon rud den chumas: gan iontráil roghchláir, gan cnaipe, gan leathanach. Ní thaispeánann Monica é liath.

Ní scriosann bratach a chur as aon rud. Coinnítear an méid a rinne daoine leis an gcumas, agus filleann sé nuair a chuirtear an bhratach air arís.

## Oscail scáileán na mbratach gnéithe

Roghnaigh **Spás riaracháin** sa bharra uachtair, ansin **Bratacha gnéithe**, faoi **Ásc** sa bharra taoibh.

Liostaíonn an scáileán gach bratach de réir a hainm. Faoin ainm, deir líne mar “Cumasaithe do 3 as 12 cuntas” cé mhéad cuntas a bhfuil sí cumasaithe dóibh. Deir suaitheantas **Air do gach cuntas** nó **As do gach cuntas**. Má deir an scáileán **Níl aon bhratach fógartha**, tá gach cumas d’áisc ar fáil do gach duine cheana.

## Athraigh bratach do gach cuntas

::::steps
:::step title="Roghnaigh an bhratach"
In aice leis an mbratach, roghnaigh **Gníomhachtaigh do gach cuntas**.
:::

:::step title="Léigh cad a dhéanann sí"
Deir cárta cad atá ar tí tarlú. Roghnaigh **Gníomhachtaigh í**.
:::

:::step title="Deimhnigh gur tusa atá ann"
Tabhair do phasfhocal, úsáid paseochair má tá ceann agat, nó roghnaigh **Seol nasc deimhnithe chugam**. Ní iarrtar arís ort ar feadh tamaill bhig.
:::
::::

Feictear an cumas do gach cuntas ón gcéad leathanach eile a osclaíonn gach duine. Tá sé ag cuntais a chruthaítear níos déanaí freisin.

Chun é a thabhairt ar ais, roghnaigh **Díghníomhachtaigh do gach cuntas**, ansin **Díghníomhachtaigh í**.

:::warning
Baineann bratach a dhíghníomhachtú do gach cuntas an cumas de gach duine ag an am céanna, ón gcéad leathanach a osclaíonn siad. Coinnítear a gcuid sonraí, ach ní féidir leo iad a shroicheadh go dtí go mbíonn an bhratach air arís.
:::

## Athraigh bratach d’aon chuntas amháin

Abair gur iarr Rachel Green cumas a thriail os comhair gach duine eile.

Oscail **Cuntais** sa bharra taoibh agus roghnaigh a cuntas (féach @doc(admin.accounts)). Sa chuid **Bratacha gnéithe**, taispeánann gach bratach **Air** nó **As** don chuntas seo. Roghnaigh **Cuir air** nó **Múch**. Tá an t-athrú láithreach, agus ní iarrann an ceann seo aon phasfhocal.

Tugann an nasc **Bratacha do gach cuntas** sa chuid sin ar ais thú go dtí an príomhscáileán.

## Buaileann an t-athrú is déanaí

Baineann bratach a athraítear d’aon chuntas amháin leis an gcuntas sin amháin, go dtí go n-athraíonn duine éigin an bhratach do gach cuntas. Cuireann athrú do gach cuntas in ionad gach rogha a rinneadh d’aon chuntas amháin, sa dá threo.

Mar shampla, cuireann tú `groups` air do Rachel, ansin as do gach cuntas. Cailleann Rachel í freisin. Cuir air arís di é agus tá sí aici léi féin.

## Ón líne ordaithe

Déanann dhá ordú an rud céanna ó theirminéal ar an bhfreastalaí. Ní iarrann siad aon phasfhocal.

Taispeánann `monica:list-flags` gach bratach, an bhfuil sí air do gach cuntas, agus cé mhéad cuntas a bhfuil sí cumasaithe dóibh:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Liostaíonn ásc fíor níos mó bratach ná an sampla giorraithe seo. Gan aon bhratach ar chor ar bith, freagraíonn an t-ordú `No flag is declared.`

Glacann `monica:switch-flag` ainm na bratacha, ansin `on` nó `off`, ansin ceann amháin díreach de dhá rogha: `--email=` le seoladh an duine a bhfuil a gcuntas i gceist agat, nó `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Diúltaíonn an t-ordú do bhratach nach bhfuil ann, do sheoladh nach n-úsáideann aon duine ar an ásc, do staid seachas `on` nó `off`, agus do ghlao leis an dá rogha nó gan ceachtar acu. Meaitseáiltear an seoladh cibé litreacha móra atá air.

## Lasc an fhreastalaí MCP

Tá bratach amháin difriúil: `mcp-server`. Níl sí ag fanacht le bheith críochnaithe. Tá sí air ón tús agus fanann sí sa liosta go buan. Is é do bhealach é chun an freastalaí MCP, a ligeann do chúntóirí AI cuntas a shroicheadh (féach @doc(security.assistants)), a tharraingt siar ó chuntas amháin nó ó gach duine.

Nuair a bhíonn sí as do chuntas, ní féidir le cúntóirí an cuntas sin a shroicheadh a thuilleadh, ní féidir cúntóir nua a cheangal, agus imíonn na leathanaigh faoin bhfreastalaí MCP. Coinnítear na cúntóirí atá ceangailte cheana, agus léann an duine ar a socruithe slándála nach bhfuil an freastalaí MCP ar fáil faoi láthair.

## An méid a thaifeadtar

Scríobhtar gach athrú i **Loga riarthóirí**, le hainm na bratacha agus, d’aon chuntas amháin, ainm an duine. Scríobhtar athrú a dhéantar ón líne ordaithe ansin freisin.

## Na chéad chéimeanna eile

- @doc(admin.accounts) chun cuntas a oscailt agus a bhratacha a fheiceáil.
- @doc(admin.configuration) do na socruithe nach bratacha iad.
- @doc(admin.overview) don chuid eile den spás riaracháin.
