---
id: admin.overview
title: Cad chuige a bhfuil an spás riaracháin
description: Tuig cad a fhéadann riarthóir a dhéanamh sa spás riaracháin, cad atá i ngach limistéar, cad atá thar a raon, agus conas a thaifeadtar gach gníomh.
slug: spas-riarachain
section: rith-do-asc-fein
last_updated: 2026-12-20
---

# Cad chuige a bhfuil an spás riaracháin

Is sa spás riaracháin a thugann tú aire don ásc ina iomláine: na cuntais air, an méid a chuireann daoine isteach, a shocruithe agus a thaifead cinntí. Míníonn an leathanach seo cad a dhéanann gach limistéar, agus cad nach féidir le riarthóir a dhéanamh go deo.

*Do riarthóirí ásc.*

## An t-ásc, ní na taisceadáin

Tá cuntas dá chuid féin ag gach duine ar Monica, agus is leo amháin an méid a choinníonn siad ann. Tá cumas breise amháin ag riarthóir ar bharr a gcuntais féin: an t-ásc a rialú. Is é an t-aon chumas ardaithe atá ag Monica.

Téann tú isteach leis an gcnaipe **Spás riaracháin** sa bharra uachtair, agus fillfidh tú ar do chuntas féin le **Fág an spás riaracháin**. Fad a bhíonn tú istigh, cuireann meirge i gcuimhne duit: “Tá tú ag féachaint ar an ásc, ní ar do chuntas féin. Baineann gach rud a athraíonn tú anseo le gach cuntas ar an ásc.”

Chun dul isteach den chéad uair, féach @doc(admin.first-administrator).

## Na limistéir

Osclaíonn an spás riaracháin ar **Forbhreathnú**. Áiríonn sé an méid atá san ásc ó suiteáladh é (cuntais, daoine, taisceadáin, teagmhálaithe, stóras agus ríomhphoist a seoladh), cé mhéad aighneacht ar an margadh atá ag fanacht le cinneadh, cé mhéad duine a shínigh isteach nó a chláraigh le déanaí, agus cad a tháinig de na ríomhphoist a sheol an t-ásc: seachadta, preabtha, marcáilte mar dhramhphost nó fós ar an mbealach. Athnuachaníonn **Comhair arís** na figiúirí.

Tá na limistéir eile grúpáilte de réir an méid a dhéanann tú iontu.

Coinníonn **Le láimhseáil** an méid atá ag fanacht le cinneadh:

- **Athbhreithniú ar an margadh**: na teimpléid a chuir daoine isteach chuig an @doc(marketplace.overview, "margadh"), a cheadaíonn nó a dhiúltaíonn tú. Féach @doc(admin.moderation).
- **Tuarascálacha gníomhairí**: fadhbanna a casadh ar ghníomhairí AI agus iad ag obair i gcuntas duine, gach ceann leis an méid a iarradh agus an réiteach a mholann an gníomhaire.
- **Liosta feithimh**: na seoltaí a d’fhág cuairteoirí chun fanacht le cuntas agus clárú dúnta. Nuair a ligtear duine isteach, seoltar nasc chuige le ríomhphost chun a chuntas a chruthú.

Coinníonn **Daoine** cé atá ar an ásc:

- **Cuntais**: cuardaigh cuntas, athraigh a theorainneacha, díghníomhachtaigh é nó scrios é. Féach @doc(admin.accounts).
- **Riarthóirí**: gach duine ar féidir leis an spás riaracháin a shroicheadh, agus an áit chun an rochtain sin a dheonú nó a tharraingt siar.

Coinníonn **Ásc** conas a ritheann an t-ásc:

- **Socruithe an tsuiteála**: an méid a rialaíonn an t-ásc, athraithe gan teagmháil leis an bhfreastalaí. Féach @doc(admin.configuration).
- **Inneall cuardaigh**: cén t-inneall cuardaigh a úsáideann an t-ásc, an bhfreagraíonn sé, agus cad a choinníonn gach innéacs.
- **Billeáil**: an féidir leis an ásc íocaíocht a ghlacadh trí Stripe, agus cad a thug an bhilleáil isteach. Ní ghlacann ásc féin-óstáilte aon íocaíocht, mar sin níl aon rud le taispeáint ar an scáileán ansin.
- **Bratacha gnéithe**: cumais atá fós á dtógáil, curtha air do gach cuntas nó d’aon cheann amháin. Féach @doc(admin.flags).
- **Loga riarthóirí**: taifead gach rud a rinneadh sa spás riaracháin.

Clúdaíonn @doc(admin.other-areas) na limistéir nach bhfuil leathanach dá gcuid féin acu.

## Limistéir nach bhfuil le feiceáil ach nuair a chuirtear air iad

Tá dhá limistéar as láthair go dtí go bhfuil an cumas taobh thiar díobh air. Tá an dá cheann as de réir réamhshocraithe.

- Feictear **Iarratais ar thacaíocht** faoi **Le láimhseáil** nuair a bhfuil cead ag daoine scríobh chuig na riarthóirí ó istigh i Monica. Léann tú gach iarratas ansin agus freagraíonn tú é. Cuirtear air é le `MONICA_SUPPORT_ENABLED`.
- Feictear **Aiseolas ar an logchlár athruithe** nuair a thaispeánann an t-ásc Nuacht. Coinníonn sé na tráchtanna agus na vótaí a d’fhág daoine ansin. Cuirtear air é le `MONICA_CHANGELOG_ENABLED`, nó ó **Socruithe an tsuiteála**.

Fad a bhíonn ceann acu as, freagraíonn a scáileáin “Níor aimsíodh an leathanach”, fiú do riarthóir. Liostaíonn @doc(hosting.configuration) an dá shocrú.

## Cad nach féidir le riarthóir a dhéanamh go deo

Geallann Monica do dhaoine go bhfanann an méid a thaifeadann siad faoina saol leo féin. Tá an spás riaracháin tógtha thart ar an ngeall sin.

- An méid atá taobh istigh de thaisceadán a léamh. Feiceann tú cad is cuntas ann: cé atá air, conas a shíníonn siad isteach, cé mhéad taisceadán agus teagmhálaí atá ann, cé mhéad stórais a úsáideann sé. Ní fheiceann tú teagmhálaí, nóta, réimse ná comhad a choinnítear i dtaisceadán riamh, agus ní nascann aon scáileán le ceann acu. An méid a shroicheann thú ná an méid a roghnaigh duine a sheoladh: téacs agus comhaid iarratais ar thacaíocht, agus tuarascáil gníomhaire, a fhoclaíonn an gníomhaire gan ainmneacha ná sonraí ón taisceadán.
- Síniú isteach mar dhuine eile. Níl aon bhealach sa spás riaracháin gníomhú mar dhuine eile nó a gcuntas a oscailt.
- Rochtain a thabhairt duit féin, nó í a bhaint díot féin. Tagann rochtain ó riarthóir eile nó ón líne ordaithe, agus ní féidir ach le riarthóir eile í a tharraingt siar.
- Do chuntas féin a dhíghníomhachtú nó a scriosadh as seo. Coinníonn sé seo riarthóir ó iad féin a ghlasáil amach de thaisme.
- An taifead a athrú. Ní féidir aon rud i loga na riarthóirí a chur in eagar ná a bhaint.

Míníonn @doc(concepts.privacy) an teorainn chéanna ó thaobh na ndaoine a úsáideann d’ásc.

## Cé a fhéadann é a shroicheadh

Riarthóir atá in ann síniú isteach amháin. Do gach duine eile, freagraíonn gach seoladh den spás riaracháin “Níor aimsíodh an leathanach”, amhail is nach raibh sé ann: cuairteoir, duine le gnáthchuntas, agus riarthóir a ndearnadh a chuntas a dhíghníomhachtú.

Iarrann roinnt athruithe ort a dheimhniú gur tusa atá ann ar dtús, le do phasfhocal, le paseochair nó le nasc a seoltar trí ríomhphost, toisc go sroicheann siad gach cuntas: socrú áisc a athrú, bratach a athrú do gach cuntas, agus innéacs cuardaigh a atógáil.

## Loga na riarthóirí

Scríobhtar gach gníomh a dhéantar sa spás riaracháin i **Loga riarthóirí**, an ceann is nuaí ar dtús, le cé a rinne é agus cathain. Tá na hiontrálacha grúpáilte de réir lae. Is féidir leat an taifead a chúngú go riarthóir amháin, agus tá cnaipe ar leathanach cuntais, **Féach ar an taifead don chuntas seo**, a chúngaíonn é go dtí an cuntas sin.

Taifeadann an loga:

- aighneacht ar an margadh a cheadú nó a dhiúltú;
- cuntas a dhíghníomhachtú, a athghníomhachtú nó a scriosadh, agus a theorainn stórais nó a rochtain shaolré a athrú;
- rochtain riarthóra a dheonú nó a tharraingt siar, ón líne ordaithe san áireamh;
- socrú áisc a athrú nó a chur ar ais, agus an róbat Telegram a chlárú;
- bratach a athrú, d’aon chuntas amháin nó do gach cuntas;
- atógáil innéacs cuardaigh a thosú, agus catalóg Stripe a léamh arís;
- freagra a thabhairt ar iarratas ar thacaíocht, a stádas a athrú, nó nóta a fhágáil air;
- trácht ar Nuacht a athbhreithniú, a fholú nó a fhreagairt;
- stádas tuarascála gníomhaire a athrú, nó nóta a fhágáil uirthi.

Nuair a scriostar cuntas, coinníonn an loga a uimhir chuntais agus ní choinníonn sé aon rud eile faoi cé leis é.

:::note
Scríobhann an t-oibrí scuaine na hiontrálacha sa chúlra. Mura bhfuil gníomh nua le feiceáil sa loga, seiceáil go bhfuil an t-oibrí ag rith.
:::
