---
id: integrations.overview
title: Ceangail Monica le huirlisí eile
description: Roghnaigh idir sioncronú guthán, an API agus cúntóir AI chun ligean do bhogearraí eile do thaifid a shroicheadh.
slug: ceangail-monica-le-huirlisi-eile
section: comhroinnt-easportail-agus-sioncronu
last_updated: 2026-12-18
---

# Ceangail Monica le huirlisí eile

Tairgeann Monica trí bhealach chun ligean do bhogearraí eile an méid a thaifead tú a shroicheadh. Difríonn siad ó thaobh cé a úsáideann iad agus cad is féidir leo a dhéanamh. Tá na sonraí sna treoracha atá nasctha thíos; cabhraíonn an leathanach seo leat ceann a roghnú.

## Do ghuthán agus do ríomhaire: CardDAV agus CalDAV

Úsáid é seo chun do theagmhálaithe Monica a fheiceáil sna haipeanna teagmhálaithe agus féilire a úsáideann tú cheana.

- Sioncronaítear **Teagmhálaithe** sa dá threo. Feictear gach taisceadán mar leabhar seoltaí. Feictear duine a chuireann tú leis ar do ghuthán i Monica, agus sroicheann athrú i Monica do ghuthán.
- Is inléite amháin iad **Féilirí**. Tairgeann gach taisceadán féilire dá dhátaí athfhillteacha, mar lá breithe, agus liosta na meabhrúchán atá ag fanacht le freagra, d’aipeanna a thacaíonn le liostaí tascanna.

Socraigh é le [CardDAV agus CalDAV](/docs/carddav).

## Do chuid scripteanna féin: an API

Úsáid é seo nuair a scríobhann tú clár a léann nó a athraíonn do thaifid, mar shampla chun daoine a iompórtáil ó chóras eile. Freagraíonn an API i JSON, agus síníonn script isteach le heochair API a chruthaíonn tú i do shocruithe. Ní shroicheann eochair réimsí marcáilte íogair ach amháin má thiceálann tú **Lig don eochair seo luachanna na réimsí atá marcáilte íogair a léamh** nuair a chruthaíonn tú í, mar a thaispeánann @doc(security.api-keys).

Léigh an [tagairt API](/docs/api).

## Cúntóir AI: MCP

Úsáid é seo chun ligean do chúntóir mar Claude nó ChatGPT daoine a lorg, iad a chur leis, nó do theimpléid a mhúnlú i gcomhrá. Ceanglaíonn an cúntóir le heochair API, nó trí shíniú isteach i Monica ar do shon. Is féidir leat cúntóir a dhícheangal ó do shocruithe am ar bith.

Ar monicahq.com, tá breiseán oifigiúil Monica ag Claude agus ag ChatGPT araon: oscail [an breiseán do Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) nó [an breiseán do ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), ceangail é, agus sínigh isteach i do chuntas Monica. Níl eochair API ag teastáil. Ní shroicheann na breiseáin ach monicahq.com. Ar chás a ritheann duine ar a fhreastalaí féin, cuir Monica leis an gcúntóir mar cheangal saincheaptha, mar a thaispeánann an treoir MCP.

Lean [an treoir MCP](/docs/mcp).

## Cad atá i gcoitinne ag an trí cheann

- **Gníomhaíonn siad mar thusa.** Déantar gach a ndéanann guthán, script nó cúntóir i d’ainm, leis na rialacha céanna a bhíonn ar na scáileáin a úsáideann tú.
- **Ní shroicheann siad ach do chuntas.** Ní shroicheann eochair ná ceangal taifid aon duine eile riamh.
- **Tá teorainneacha iarratas orthu.** Glacann an API agus CardDAV le 60 iarratas sa nóiméad in aghaidh an duine le chéile. Ar monicahq.com, tá a teorainn féin ag cúntóir de 60 iarratas sa nóiméad. Ní chuireann cás a ritheann duine ar a fhreastalaí féin aon teorainn ar chúntóirí.

## Cé acu le roghnú

| Is mian leat | Úsáid |
| --- | --- |
| Teagmhálaithe Monica a fheiceáil ar do ghuthán | CardDAV |
| Lá breithe a fheiceáil i d’aip féilire | CalDAV |
| Daoine a iompórtáil ó chóras eile uair amháin | An API |
| Ceisteanna a chur faoi do theagmhálaithe i bhfocail shimplí | MCP |
| Teagmhálaí amháin a thabhairt do dhuine | Ceann ar bith acu: @doc(export.vcard, "easpórtáil vCard") nó @doc(sharing.create-link, "comhroinn nasc") |
