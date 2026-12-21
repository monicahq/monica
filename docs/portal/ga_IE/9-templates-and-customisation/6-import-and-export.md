---
id: templates.import-export
title: Comhroinn teimpléad mar chomhad
description: Easpórtáil teimpléad nó rannán amháin mar chomhad agus iompórtáil é isteach i gcuntas nó ásc eile.
slug: comhroinn-teimplead-mar-chomhad
section: teimpleid-agus-saincheapadh
last_updated: 2026-12-20
---

# Comhroinn teimpléad mar chomhad

Easpórtáil teimpléad nó rannán amháin mar chomhad, agus iompórtáil é isteach i gcuntas eile, ar monicahq.com nó ar aon ásc eile. Úsáid é chun teimpléad a thóg tú a bhogadh chuig cuntas nua, chun é a thabhairt do dhuine amháin, nó chun cóip a choinneáil de struchtúr a thóg tamall le fáil ceart.

## Cad atá i gcomhad

Ní choinníonn comhad ach an struchtúr: gach leathanach, rannán agus réimse, san ord inar shocraigh tú iad, agus na liostaí luachanna a roghnaíonn na réimsí astu. Ní choinníonn sé teagmhálaithe, nótaí, meabhrúcháin, comhaid ná grianghraif choíche. Easpórtáiltear réimse darb ainm **Leasainm**; ní easpórtáiltear na leasainmneacha a scríobh tú ann.

:::note
Téann lipéid leis. Má thug tú ainm duine éigin do réimse, athainmnigh é sula bhfágann an comhad.
:::

## Easpórtáil teimpléad

Ní féidir ach teimpléad a bhfuil leagan foilsithe aige a easpórtáil.

::::steps
:::step title="Oscail an scáileán comhroinnte"
Oscail an teimpléad i do shocruithe, oscail roghchlár **Cruthaigh leagan nua**, agus roghnaigh **Comhroinn ar an margadh**, a léann **Easpórtáil an teimpléad** nuair nach bhfuil an margadh oscailte ar do chuntas. Tairgeann an scáileán **Comhroinn Cairde**, le hainm do theimpléid, dhá bhealach chun comhroinnt.
:::

:::step title="Oscail an comhad"
In **Easpórtáil comhad**, roghnaigh **Féach ar a bhfuil istigh** chun an comhad a léamh ar dtús, nó **Easpórtáil an teimpléad** chun dul díreach chuige.

::screenshot{label="Scáileán Comhroinn Teagmhálaí bunúsach, le Easpórtáil comhad, Foilsigh chuig an margadh agus Cad nach bhfágann choíche, ar an dá bhealach" src="1-settings.templateShare.index.webp"}
:::

:::step title="Coinnigh é"
Roghnaigh **Íoslódáil an comhad** chun é a shábháil, nó **Cóipeáil chuig an ngearrthaisce**.
:::
::::

Is comhad JSON é an comhad ainmnithe i ndiaidh an teimpléid agus a leagain, mar `cairde-v1.json`.

## Easpórtáil rannán amháin

Is féidir le rannán foilsithe taisteal leis féin, le cur le teimpléad atá ag duine cheana. Ar an rannán sa tógálaí, roghnaigh **Comhroinn an rannán seo**, ansin easpórtáil é ar an mbealach céanna.

## Iompórtáil teimpléad

::::steps
:::step title="Oscail an scáileán iompórtála"
In **Teimpléid**, roghnaigh **Iompórtáil comhad**.
:::

:::step title="Greamaigh an comhad"
Oscail an comhad `.json` in eagarthóir téacs, cóipeáil é ar fad, agus greamaigh in **An comhad** é, lúibíní cuachta seachtracha san áireamh.

::screenshot{label="An scáileán Iompórtáil teimpléad, leis an mbosca chun an comhad a ghreamú agus an cnaipe Seiceáil an comhad seo" src="2-settings.templateImport.new.webp"}
:::

:::step title="Seiceáil é"
Roghnaigh **Seiceáil an comhad seo**. Léann Monica é gan aon rud a iompórtáil, agus deir sí **Is féidir an comhad seo a iompórtáil**, leis an ainm a ghlacfaidh sé, a struchtúr agus na liostaí luachanna a thugann sé leis, nó **Ní féidir an comhad seo a iompórtáil**, leis an gcúis.
:::

:::step title="Iompórtáil é"
Roghnaigh **Iompórtáil mar dhréacht é**.
:::
::::

Deir Monica **Iompórtáiltear an teimpléad.** Tagann sé mar dhréacht, agus ní thugtar aon rud do theagmhálaí go dtí go bhfoilsíonn tú é, mar a léiríonn @doc(templates.change). Ní bhaineann iompórtáil le teagmhálaí atá agat cheana choíche.

## Nuair a bhuaileann an comhad leis an méid atá agat cheana

- **Coinnítear an t-ainm** mar atá sé, fiú má tá teimpléad leis an ainm sin agat cheana. Cuirtear uimhir le haitheantóir má tá sé glactha, mar `cairde-2`.
- **Athúsáidtear liosta luachanna** atá agat cheana, faoin eochair chéanna, in ionad é a chruthú faoi dhó.
- **Athúsáidtear cineál próifíle** atá agat cheana. Cruthaítear ceann atá ar iarraidh.
- Cruthaítear **Rannáin** nua i gcónaí.

## Iompórtáil rannán amháin

Iompórtáiltear rannán isteach i leathanach de dhréacht. Oscail an dréacht sa tógálaí, téigh chuig an leathanach a mbaineann sé leis, agus roghnaigh **Iompórtáil rannán**. Oibríonn an chuid eile cosúil le teimpléad: greamaigh, seiceáil, ansin **Cuir ar an leathanach seo é**. Tagann sé i ndeireadh an leathanaigh.

## Na chéad chéimeanna eile

- Léigh @doc(marketplace.overview) faoi chomhroinnt le gach duine.
