---
id: hosting.monitoring
title: Déan monatóireacht ar d’ásc le Sentry
description: Nasc do Monica féin le Sentry chun a earráidí a fheiceáil, a bhfuil á dhéanamh aige a chomhaireamh agus an áit a gcaitheann leathanach mall a chuid ama a aimsiú.
slug: monatoireacht
section: tagairt
last_updated: 2026-12-04
---

# Déan monatóireacht ar d’ásc le Sentry

Is don duine a reáchtálann a Monica féin an leathanach seo. Má úsáideann tú Monica ar monicahq.com, níl aon rud agat le socrú anseo.

Is seirbhís monatóireachta é [Sentry](https://sentry.io). Nuair a bhíonn seoladh tionscadail Sentry ar eolas ag do Monica, seolann sí trí chineál eolais ansin:

- **Earráidí**, gach ceann leis an méid a threoraigh chuige é, ionas go gcloisfidh tú faoi fhadhb sula n-insíonn na daoine a úsáideann d’ásc duit.
- **Tomhais**, comhaireamh ar an méid a dhéanann an t-ásc: cé mhéad duine a shínigh isteach an tseachtain seo, cé mhéad ríomhphost a d’imigh, cé chomh minic a ghlaoigh cúntóir ar uirlis.
- **Próifílí**, a thaispeánann an áit a gcaitheann leathanach mall nó jab mall cúlra a chuid ama, feidhm ar fheidhm.

Níl aon cheann de seo ag teastáil uait chun Monica a reáchtáil. Úsáid é nuair is mian leat a fháil amach go bhfuil d’ásc sláintiúil gan a logaí a léamh, nó nuair a bhíonn rud éigin mall agus is mian leat a fháil amach cén fáth.

## Nasc d’ásc

Cruthaigh tionscadal i Sentry, den chineál Laravel, agus cóipeáil an seoladh a thugann Sentry dó (tosaíonn sé le `https://` agus críochnaíonn le huimhir). Ansin socraigh i gcumraíocht d’áisc é:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

As sin amach, sroicheann earráidí agus tomhais Sentry. Fág an seoladh folamh agus ní fhágann aon rud d’ásc ar chor ar bith.

## Na socruithe

| Socrú | Cad a dhéanann sé | Réamhshocrú |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Seoladh do thionscadail Sentry. Ní sheoltar aon rud agus é folamh. | Folamh |
| `SENTRY_ENABLE_METRICS` | Seolann sé na tomhais thíos. Socraigh é go `false` chun earráidí a choinneáil agus na comhaireamh a stopadh. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | An sciar iarratas agus jabanna a leanann Sentry ón tús go deireadh, ó `0` go `1`. | As |
| `SENTRY_PROFILES_SAMPLE_RATE` | An sciar de na hiarratais agus jabanna leanta sin a phróifílítear freisin, ó `0` go `1`. | As |

Ciallaíonn `0.1` ceann as gach deich. Ciallaíonn `1` iad go léir, atá ceart agus tú ag triail as agus costasach ar ásc gnóthach.

## Cad a thomhaistear

Is comhaireamh gach tomhas. Taispeánann Sentry cé mhéad uair a tharla sé thar an tréimhse a roghnaíonn tú, agus ligeann sé duit an comhaireamh a roinnt de réir a aitreabúidí.

| Tomhas | Comhairtear nuair | Aitreabúidí |
| --- | --- | --- |
| `account.created` | Cruthaíonn duine cuntas | `method`: `password`, `passkey` nó `provider` |
| `account.deleted` | Scriostar cuntas | `requested_by`: `owner` nó `administrator` |
| `sign_in` | Síníonn duine isteach, nó diúltaítear dó | `method`: `password`, `email_link`, `passkey` nó `provider`. `outcome`: `accepted` nó `refused` |
| `email.sent` | Fágann ríomhphost | `type`: cineál an ríomhphoist, mar `login_failed` nó `new_login`, nó `other` do ríomhphost nach gcoinníonn Monica i dialann an chuntais |
| `mcp.tool_called` | Glaonn cúntóir atá nasctha thar MCP ar uirlis | `tool`: ainm na huirlise, nó `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` nó `error` |
| `data.transferred` | Críochnaíonn onnmhairiú cuntais, iompórtáil cuntais nó onnmhairiú vCard | `kind`: `account_export`, `account_import` nó `vcard_export`. `outcome`: `succeeded`, `failed` nó `refused` |

Déanann cúpla mionsonra na comhaireamh níos éasca a léamh:

- Comhairtear síniú isteach le fíordheimhniú dhá fhachtóir uair amháin, nuair a chríochnaíonn an dara céim.
- Ní síniú isteach é aip nó cúntóir a úsáideann a eochair nó a nasc, mar sin ní chomhairtear é.
- Comhairtear onnmhairiú grúpa mar vCards amháin do gach cárta sa chomhad.
- Ní chomhairtear rud a cealaíodh sular chríochnaigh sé, de bharr earráide, mar rud déanta.

Ní thomhaistear iarratais, ceisteanna bunachair sonraí ná jabanna anseo: sroicheann a bhfaid Sentry cheana nuair a shocraíonn tú sciar rianaithe.

## Faigh an áit a gcaitheann leathanach mall a chuid ama

Teastaíonn dhá rud ó phróifíliú.

Ar dtús, caithfidh rianú a bheith ar siúl, mar ní phróifílíonn Monica iarratas ná jab nach leanann Sentry cheana. Socraigh an dá sciar:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Leis na luachanna seo, leanann Sentry iarratas amháin as deich, agus próifílíonn gach ceann a leanann sé. Ní phróifílíonn sciar próifíliúcháin gan sciar rianaithe aon rud.

Ar an dara dul síos, teastaíonn an eisínteacht Excimer ó PHP, a thaifeadann an méid atá á dhéanamh ag an gcód agus é ar siúl. Tá sé san íomhá Docker de Monica cheana. Má shuiteálann tú Monica ar d’fhreastalaí féin, suiteáil é le `pecl install excimer` agus cumasaigh é, ansin atosaigh PHP. Gan é, oibríonn gach leathanach fós, agus ní fhaigheann Sentry aon phróifíl.

I Sentry, oscail iarratas mall faoi **Traces**. Tá a phróifíl ceangailte leis, agus taispeánann sí cé na feidhmeanna a thóg an t-am.

:::note
Ní leantar ná ní phróifílítear an seiceáil sláinte ag `/up` riamh, mar sin ní líonann seirbhís mhonatóireachta a sheiceálann é gach nóiméad do thionscadal Sentry.
:::

## An méid a fhágann d’ásc

Ní sheolann Monica ábhar leabhar seoltaí chuig Sentry riamh. Ní iompraíonn tomhas ach na luachanna atá liostaithe thuas, iad go léir roghnaithe ó liosta seasta: riamh cuntas, duine, taisceadán, seoladh ríomhphoist, ná aon rud a scríobh duine. Coinníonn Monica bailiú eolais phearsanta Sentry as freisin, mar seoltaí na ndaoine a dhéanann iarratais.

Áiríonn tuarascáil earráide an áit sa chód inar tharla sé, agus áiríonn próifíl ainmneacha na bhfeidhmeanna a ritheadh.

## Na chéad chéimeanna eile

- Seiceáil na huimhreacha a oibríonn Monica léi i @doc(reference.limits).
- Féach cé na ríomhphoist a sheolann d’ásc i @doc(reference.emails).
