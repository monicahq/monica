---
id: admin.configuration
title: Athraigh socruithe an áisc ón spás riaracháin
description: Athraigh socrú d’áisc ón spás riaracháin, cuir ar ais é go luach an imlonnaithe, léigh na rabhaidh, agus cláraigh an róbat Telegram.
slug: athraigh-socruithe-an-aisc
section: rith-do-asc-fein
last_updated: 2026-12-20
---

# Athraigh socruithe an áisc ón spás riaracháin

Ligeann scáileán **Socruithe an tsuiteála** duit an chaoi a n-iompraíonn d’ásc a athrú gan teirminéal agus gan atosú. Taispeánann an leathanach seo conas socrú a athrú, conas é a chur ar ais, agus cad a insíonn an scáileán duit ar an mbealach.

*Do riarthóirí ásc.*

Tá athróg timpeallachta ag gach socrú ar an scáileán seo freisin. Liostaíonn @doc(hosting.configuration) iad uile, lena réamhshocruithe. Úsáid an scáileán nuair a theastaíonn athrú uait anois, agus an timpeallacht nuair a theastaíonn uait é a bheith scríofa síos le gach rud eile d’imlonnaithe.

## Oscail an scáileán

Roghnaigh **Spás riaracháin** sa bharra uachtair, ansin **Socruithe an tsuiteála**, faoi **Ásc** sa bharra taoibh. Mura bhfeiceann tú **Spás riaracháin**, níl tú i do riarthóir go fóill: féach @doc(admin.first-administrator).

Tá na socruithe curtha in ord i ngrúpaí: **An t-ásc seo**, **Cuntais**, **Síniú isteach**, **Síniú isteach le soláthraí seachtrach**, **Meabhrúcháin agus fógraí**, **Comhaid**, **API**, **Nuacht** agus **Seirbhísí amach**. Faoi seo tagann painéal **Róbat Telegram** agus, nuair a bhíonn rud éigin ann, **Níl sé in úsáid a thuilleadh**.

## An méid a thaispeánann gach socrú

Is líne amháin gach socrú, le habairt a deir cad a chinneann sé agus réimse a choinníonn an luach a leanann d’ásc anois. In aice leo:

- **Athróg timpeallachta**: ainm na hathróige a sholáthraíonn an luach nuair nár athraigh aon duine anseo é, mar `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Cuir ar ais**: níl an cnaipe seo ann ach nuair a athraíodh an luach ar an scáileán seo. Ritheann socrú gan é fós ar luach an imlonnaithe.
- Abairt mar “Imlonnaíodh an t-ásc seo le 5. Ní hé an luach sin a leantar a thuilleadh.”, nuair a bhíonn an luach a sábháladh anseo difriúil ón gceann sa timpeallacht.

## Athraigh socrú

Abair go dtéann naisc síniú isteach as feidhm róthapa do na daoine ar d’ásc. De réir réamhshocraithe oibríonn nasc ar feadh 5 nóiméad, agus theastaíonn 15 uait.

::::steps
:::step title="Aimsigh an socrú"
Faoi **Síniú isteach**, aimsigh “Cé chomh fada a fhanann nasc sínithe isteach inúsáidte.”
:::

:::step title="Clóscríobh an luach nua"
Cuir `15` in ionad an luacha, ansin roghnaigh **Sábháil**. Tairgeann socrú atá air nó as **Tá** agus **Níl** in ionad réimse.
:::

:::step title="Deimhnigh gur tusa atá ann"
Iarrann cárta darb ainm **Deimhnigh gur tusa atá ann** do phasfhocal. Is féidir paseochair a úsáid freisin má tá ceann agat, nó **Seol nasc deimhnithe chugam** a roghnú chun nasc a fháil trí ríomhphost. Nuair a dheimhnigh tú, sábhálann Monica an socrú. Ní iarrtar arís ort ar feadh tamaill bhig.
:::
::::

Baineann an t-athrú le gach cuntas. Rialaíonn sé ón gcéad leathanach eile a osclaíonn aon duine, agus tógann obair sa chúlra é laistigh de thimpeall nóiméad. Críochnaíonn obair a bhí ag rith cheana faoin seanluach.

Diúltaíonn Monica do luach nach bhfuil ciall leis, agus deir sí cén fáth faoin réimse. Caithfidh uimhir a bheith ina huimhir iomlán de 1 ar a laghad. Ní féidir le méid réamhshocraithe leathanaigh an API a bheith os cionn a leathanaigh is mó, agus ní féidir leis an teorainn stórais saor in aisce a bheith os cionn an teorann íoctha.

## Cuir socrú ar ais

Buaileann luach a shábháiltear anseo an athróg timpeallachta fad a stóráiltear é. Níl aon tionchar ag athrú na timpeallachta ar an socrú sin go dtí go mbainfidh tú an luach stóráilte.

Chun é a bhaint, roghnaigh **Cuir ar ais**, ansin **Cuir ar ais é**, agus deimhnigh gur tusa atá ann. Filleann an t-ásc ar an luach a sholáthraíonn a imlonnú, agus imíonn an cnaipe **Cuir ar ais**.

## Rúin

Ní thaispeántar rún, mar phasfhocal d’fhreastalaí poist, arís riamh. Fanann an réimse folamh, agus ní deir an scáileán ach “Tá rún socraithe. Ní thaispeántar arís é riamh.” nó “Níl aon rún socraithe.”

Chun rún a athsholáthar, clóscríobh an ceann nua, mar `your-new-secret`, agus sábháil. Coinníonn sábháil réimse folamh an rún mar atá sé. Chun rún a stóráiltear anseo a scriosadh, roghnaigh **Glan**, ansin **Glan é**. Má sholáthraíonn an timpeallacht rún, úsáideann an t-ásc an ceann sin arís.

## Socruithe nach féidir leat a athrú anseo

Fanann socrú nach féidir leat a athrú ar an scáileán, agus an chúis faoi:

- “Socraithe ag imlonnú an ásc seo.” Déanann an socrú cur síos ar an imlonnú féin. Is é an t-ásc a bheith féin-óstáilte an t-aon socrú den chineál seo, agus ní chinneann ach an timpeallacht é.
- “Níl sé ar fáil ar an bhfreastalaí seo, toisc nach bhfuil a phacáiste suiteáilte.” Baineann an socrú le rud a dteastaíonn pacáiste roghnach uaidh: Telegram, teachtaireachtaí téacs, nó ceann de na soláthraithe síniú isteach seachtracha. Suiteáil an pacáiste ar dtús.

## Rabhaidh roimh athrú contúirteach

Baineann cúpla athrú rud éigin ar shiúl. Do na cinn sin, taispeánann an chéad chlic ar **Sábháil** rabhadh, agus roghnaíonn tú **Sábháil** arís chun leanúint ar aghaidh.

| Athrú | Cad a tharlaíonn |
| --- | --- |
| Naisc síniú isteach a mhúchadh | Stopann naisc a seoladh cheana trí ríomhphost ag obair, agus teastaíonn bealach isteach eile ó cibé duine a bhfuil ceann acu. |
| An clárú a oscailt | Féadann aon duine a shroicheann an t-ásc cuntas a chruthú go dtí go ndúnann tú arís é. |
| Teistiméireachtaí a mhúchadh | Ní féidir le haon duine teistiméireacht a chomhroinnt ná a chur in eagar a thuilleadh. |
| Fógraí a choinneáil ar feadh níos lú míonna | Bainfear fógraí níos sine ag an gcéad ghlanadh eile, go buan. |
| Comhaid neamhcheangailte a choinneáil ar feadh níos lú laethanta | Féadfar comhaid a dícheanglaíodh níos faide ó shin a bhaint, agus ní thugann taifead a athchóiriú ar ais iad a thuilleadh. |
| Comhartha nó rún an róbait Telegram a athsholáthar | Stopann Telegram ag an ásc a shroicheadh go dtí go gclárófar an róbat arís. |

Ní thaispeántar rabhadh Telegram ach fad atá an róbat cláraithe agus cothrom le dáta.

## Painéal an róbait Telegram

Ceanglaíonn daoine Telegram trí labhairt le róbat, agus ní thugann Telegram ar aghaidh an méid a deir siad ach nuair a bhíonn seoladh d’áisc ar eolas aige. Insíonn painéal **Róbat Telegram** an seoladh sin do Telegram.

Taispeánann an painéal an bhfuil an róbat cláraithe agus ó cathain, agus **An seoladh a tugadh do Telegram**. Má d’athraigh rud éigin ón gclárú (seoladh an áisc, comhartha an róbait nó an rún), deir sé go bhfuil an clárú as dáta agus iarrann sé ort clárú arís.

:::note
Teastaíonn an pacáiste `laravel-notification-channels/telegram` ó Telegram, nach bhfuil san íomhá Docker. Gan é, tá na trí shocrú Telegram inléite amháin agus ní dhéanann cnaipí an phainéil aon rud.
:::

1. Faoi **Seirbhísí amach**, sábháil comhartha do róbait.
2. Roghnaigh **Gin rún**. Stórálann Monica rún randamach nua, a úsáideann Telegram chun a ghlaonna a chruthú. Ní fheiceann tú riamh é. Má bhraitheann clárú ar an rún reatha, iarrann rabhadh ort **Gin rún** a roghnú an dara huair.
3. Roghnaigh **Cláraigh le Telegram** agus deimhnigh gur tusa atá ann.

Nuair nach bhfuil **Cláraigh le Telegram** ar fáil, deir an painéal cad atá ar iarraidh: “Socraigh comhartha an róbait ar dtús.”, “Socraigh an rún ar dtús.”, nó nach nglaonn Telegram ach ar sheoladh HTTPS ar féidir leis a shroicheadh ón idirlíon. Má tá seoladh an róbait folamh, líonann clárú isteach é leis an méid a thuairiscíonn Telegram.

Ní athraíonn **Seiceáil le Telegram** aon rud agus ní theastaíonn uaidh ach an comhartha. Insíonn sé duit cá seolann Telegram teachtaireachtaí anois (chuig an ásc seo, áit éigin eile, nó áit ar bith) agus ar theip ar an seachadadh deireanach. Ní féidir leis an rún a dheimhniú, toisc nach ndeir Telegram cé acu ceann atá aige.

## Luachanna nach n-úsáidtear a thuilleadh

Nuair a scaoileann leagan níos nuaí de Monica socrú, fanann luach a shábháil tú dó stóráilte, agus ní léann aon rud é a thuilleadh. Coinníonn Monica é agus liostaíonn faoi **Níl sé in úsáid a thuilleadh** é de réir a ainm, ionas nach mbaineann uasghrádú ceann de do chinntí go ciúin riamh.

Chun an scáileán a ghlanadh, roghnaigh **Bain**, ansin **Bain é**, agus deimhnigh gur tusa atá ann. Ní athraíonn sé seo aon rud i gcaoi a n-iompraíonn an t-ásc.

## An méid a thaifeadtar

Scríobhtar gach athrú, gach luach a cuireadh ar ais, gach luach a baineadh agus gach clárú den róbat i **Loga riarthóirí**. I gcás rúin, deir an loga gur athraigh sé agus ní deir sé riamh cad atá ann.

## Na chéad chéimeanna eile

- @doc(hosting.configuration) do gach socrú agus a réamhshocrú.
- @doc(admin.flags) chun cumas atá fós á thógáil a scaoileadh.
- @doc(admin.overview) don chuid eile den spás riaracháin.
