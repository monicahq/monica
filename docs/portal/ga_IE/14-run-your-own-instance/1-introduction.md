---
id: hosting.introduction
title: Rith d’ásc féin
description: Foghlaim as ar tá ásc de Monica déanta, cad a athraíonn nuair a rithéann tú ceann féin, agus cén leathanach le léamh do gach post.
slug: rith-do-asc-fein
section: rith-do-asc-fein
last_updated: 2026-12-06
---

# Rith d’ásc féin

Is foinse oscailte é Monica, agus is féidir leat cóip de a rith ar fhreastalaí de do chuid féin. Tugtar ásc ar an gcóip sin. Tá na leathanaigh seo don duine a rithéann ceann.

*D’oibreoirí ásc féin-óstáilte.*

## An táirge céanna, gan na teorainneacha

Is é an Monica céanna é ásc a rithéann tú agus monicahq.com. Níl aon ghné á coinneáil siar don leagan óstáilte, agus baineann an treoir seo ar fad leis na daoine a úsáideann d’ásc.

Is iad na teorainneacha a athraíonn. Nuair a dhearbhaítear ásc mar fhéin-óstáilte, níl aon teorainn ar thaisceadáin, ar theagmhálaithe ná ar stóras ag cuntas air, ní thairgtear aon rud le díol, agus ní chuirtear moill ar chúntóirí AI. Liostaíonn @doc(reference.limits) gach uimhir agus deir sé cé acu is féidir leat a athrú.

:::note
Níl ásc féin-óstáilte go dtí go ndeir tú é, trí `MONICA_SELF_HOSTED` a shocrú go `true`. Gan é, baineann teorainneacha an phlean shaor ar monicahq.com le gach cuntas. Féach @doc(hosting.configuration).
:::

## Dhá ról

Labhraíonn na leathanaigh seo le beirt, atá go minic mar an duine céanna.

- **An t-oibreoir** a rithéann an freastalaí: suiteálann sé Monica, socraíonn sé a thimpeallacht, agus coinníonn sé ar siúl agus cúltaiscthe é.
- **An riarthóir** a bhfuil cuntas aige ar an ásc agus rochtain riarthóra aige. Oibríonn sé sa spás riaracháin, laistigh de Monica, agus ní bhíonn líne ordaithe de dhíth air riamh.

Deir gach leathanach faoina chéad mhír cé acu den bheirt a scríobhadh dó.

## As ar tá ásc déanta

- **An feidhmchlár gréasáin.** Monica féin, scríofa i PHP, ag freagairt sa bhrabhsálaí, don API agus do na fóin a shioncronaíonn leis.
- **Bunachar sonraí.** SQLite, MySQL, MariaDB nó PostgreSQL. Coinníonn sé gach rud a thaifeadann daoine.
- **Oibrí scuaine.** Próiseas a dhéanann obair sa chúlra, mar ríomhphost a sheoladh, ionas nach bhfanann aon duine leis ar scáileán.
- **Sceidealóir.** Próiseas a thosaíonn obair ag amanna socraithe. Seachadann sé na fógraí atá dlite gach cúig nóiméad, agus glanann sé suas gach oíche.
- **Ríomhphost amach.** Seolann Monica naisc shínithe isteach, fógraí slándála agus meabhrúcháin trí ríomhphost. Go dtí go socraíonn tú seirbhís poist, scríobhann sé gach ríomhphost ina log agus ní sheolann sé aon rud.
- **Stóras comhad.** Na comhaid agus na grianghraif a cheanglaíonn daoine, ar dhiosca an fhreastalaí de réir réamhshocraithe, nó i mbuicéad atá comhoiriúnach le S3.
- **Inneall cuardaigh.** Roghnach. Gan ceann, cuardaíonn Monica a bhunachar sonraí féin.

## An ceadúnas

Foilsítear Monica faoin GNU Affero General Public License, leagan 3 nó níos déanaí (`AGPL-3.0-or-later`). Féadfaidh tú é a rith, é a staidéar agus é a athrú. Má ligeann tú do dhaoine eile leagan a d’athraigh tú a úsáid, iarrann an ceadúnas ort foinse d’athruithe a thairiscint dóibh. Tá an téacs iomlán i gcomhad `LICENSE.md` an stórais.

## Socraigh d’ásc

1. @doc(hosting.configuration). Gach socrú a thugann tú do Monica trína thimpeallacht.
2. @doc(hosting.install). Suiteáil ásc le Docker Compose nó ó na foinsí.

## Riar d’ásc

3. @doc(admin.first-administrator). Níl aon duine ina riarthóir go dtí go n-ainmníonn tú ceann.
4. @doc(admin.overview). Cad is féidir le riarthóir a dhéanamh, agus cad nach féidir leis go deo.
5. @doc(admin.configuration). Athraigh socrú gan teagmháil leis an bhfreastalaí.
6. @doc(admin.accounts). Stóras, rochtain, díghníomhachtú agus scriosadh.
7. @doc(admin.moderation). Athbhreithnigh an méid a chuireann daoine isteach chuig an margadh.
8. @doc(admin.flags). Socraigh cé a fheiceann gné atá á tógáil fós.
9. @doc(admin.other-areas). Iarratais tacaíochta, tuarascálacha gníomhairí, aiseolas ar an loga athruithe agus billeáil.

:::note
Tá an chuid seo á scríobh fós. Ní chlúdaíonn sí go fóill ríomhphost, stóras comhad, roghanna síniú isteach, cuardach, cúltacaí, uasghráduithe ná monatóireacht.
:::
