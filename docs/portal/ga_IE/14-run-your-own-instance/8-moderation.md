---
id: admin.moderation
title: Déan modhnóireacht ar aighneachtaí ar an margadh
description: Léigh an méid a sheol duine chuig an margadh, lig isteach sa chatalóg é nó diúltaigh dó le cúis, agus bí eolach ar an méid a insítear don údar.
slug: dean-modhnoireacht-ar-aighneachtai-ar-an-margadh
section: rith-do-asc-fein
last_updated: 2026-12-05
---

# Déan modhnóireacht ar aighneachtaí ar an margadh

Ní shroicheann aon rud margadh d’áisc sula léann riarthóir é. Taispeánann an leathanach seo cá bhfanann aighneachtaí, conas ceann a ghlacadh nó diúltú dó, agus cad a fhaigheann an t-údar.

*Do riarthóirí ásc.*

Is é an @doc(marketplace.overview, "margadh") an chatalóg phoiblí de theimpléid agus de rannáin a thóg daoine agus a thairgeann siad do gach duine eile ar an ásc.

## Tá an scuaine folamh faoi láthair

Ní féidir le daoine aon rud a chur isteach go fóill. Deir an scáileán inar chomhroinneann duine teimpléad **Níl liostáil a scríobh oscailte go fóill**, agus ní osclaíonn aon socrú den ásc níos luaithe é. Go dtí go dtógfar foilsiú, taispeánann **Athbhreithniú ar an margadh** **Níl aon rud ag fanacht**, agus déanann gach rud thíos cur síos ar an méid a dhéanfaidh tú nuair a thiocfaidh aighneachtaí.

Coinníonn an bhratach `marketplace` an chatalóg féin siar. Míníonn @doc(admin.flags) conas bratach a chur air.

## Cá bhfanann aighneachtaí

Sa spás riaracháin, roghnaigh **Athbhreithniú ar an margadh**, faoi **Le láimhseáil**. Deir an **Forbhreathnú** freisin cé mhéad aighneacht atá ag fanacht, le nasc darb ainm **Oscail an mhodhnóireacht**.

Coinníonn an liosta gach leagan atá ag fanacht le cinneadh, an ceann is sine ar dtús. Seolann gach údar leagan de liostáil, mar sin filleann liostáil atá sa chatalóg cheana anseo aon uair a sheolann a húdar leagan nua. Tugann líne ainm na liostála, a húdar, a catagóir, uimhir an leagain, an lá a seoladh agus cé chomh fada a d’fhan sí.

## Léigh aighneacht

::::steps
:::step title="Oscail an aighneacht"
Roghnaigh **Léigh é** ar a líne. Athdhéanann barr an scáileáin an t-údar, an chatagóir, an leagan agus an lá a cuireadh isteach é.
:::

:::step title="Léigh an méid a deir an t-údar"
Coinníonn **Cad a deir an t-údar** an **Achoimre** agus an **Cur síos** a léifidh daoine sa chatalóg. Nuair a mhínigh an t-údar nuashonrú, taispeánann **Cad a athraigh sa leagan seo** é.
:::

:::step title="Léigh an méid a shuiteálfaidh daoine"
Taispeánann **Cad a shuiteálfaidh daoine** an struchtúr a chóipeálann an leagan seo isteach i gcuntas, díreach mar a cuireadh isteach é. Taispeántar é mar théacs struchtúrtha (JSON), ní mar réamhamharc ar an teimpléad. Seiceáil go bhfuil sé ag teacht leis an gcur síos agus nach gcoinníonn aon réimse rud nár cheart a bheith poiblí.
:::

:::step title="Déan cinneadh"
Coinníonn **Do chinneadh** an dá rogha a dhéantar cur síos orthu thíos.
:::
::::

:::warning
Is cinneadh deiridh é cinneadh. Nuair a ghlactar le leagan nó nuair a dhiúltaítear dó, ní deir an scáileán ach cé a chinn, agus níl aon bhealach sa spás riaracháin chun é a aisiompú.
:::

## Lig isteach sa chatalóg é

Roghnaigh **Lig isteach sa chatalóg é**. Deimhníonn Monica le **Tá sé sa chatalóg.**

- Ón nóiméad sin, is é an leagan a shuiteálann daoine ón gcatalóg.
- Ní aistrítear aon duine a bhfuil leagan níos luaithe aige. Fanann cóip a shuiteáil duine cheana díreach mar atá sí.
- Faigheann an t-údar ríomhphost a bhfuil teideal air a deir go bhfuil an liostáil ar an margadh (“Tá :name ar an margadh”, le hainm na liostála in ionad :name). Ainmníonn sé an leagan a ceadaíodh agus iompraíonn sé cnaipe, **Féach air ar an margadh**.

## Diúltaigh dó

Scríobh an chúis i **Cén fáth a bhfuil diúltú dó**, ansin roghnaigh **Diúltaigh don leagan seo**. Tá an chúis riachtanach, agus léann an t-údar focal ar fhocal í, mar sin scríobh an méid a theastódh uathu a cheartú.

Mar shampla, cuireann Ross Geller leagan 2 de theimpléad darb ainm Comhghleacaithe an mhúsaeim isteach, agus iarrann réimse amháin seoladh baile nach luann an cur síos riamh. D’fhéadfá scríobh: “Ní luaitear an réimse Seoladh baile sa chur síos. Bain é nó mínigh cad chuige a bhfuil sé, ansin seol leagan nua.”

- Fanann an leagan lasmuigh den chatalóg.
- Nuair a bhíonn leagan níos luaithe den liostáil chéanna sa chatalóg cheana, fanann an leagan níos luaithe sin ann agus leanann daoine ar aghaidh á shuiteáil.
- Faigheann an t-údar ríomhphost a deir nár glacadh leis an leagan agus a thaispeánann do chúis. Insíonn sé dóibh freisin nár cuireadh lámh leis an méid a thóg siad agus nár baineadh aon rud óna gcuntas.

Freagraíonn an t-údar diúltú trí leagan nua a chur isteach, a thagann ar ais chuig an scuaine seo.

## An méid a choinnítear

Scríobhtar an dá chinneadh i **Loga riarthóirí**, le d’ainm, uimhir an leagain agus ainm na liostála. Coinníonn an liostáil freisin ainm an riarthóra a chinn, rud a fheiceann riarthóir eile nuair a osclaíonn siad leagan a bhfuil cinneadh déanta air cheana.

## Na chéad chéimeanna eile

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
