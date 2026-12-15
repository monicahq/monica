---
id: import.monica-classic
title: Bog ó Monica Classic
description: Easpórtáil do shonraí ó Monica Classic mar chomhad JSON, léigh i Monica é, roghnaigh an taisceadán a rachaidh sé ann, agus seiceáil an méid a tháinig trasna.
slug: bog-o-monica-classic
section: tosaigh-anseo
last_updated: 2026-12-11
---

# Bog ó Monica Classic

Tabhair isteach sa leagan seo na daoine a thaifead tú i Monica Classic, an leagan níos luaithe de Monica.

Tugtar Monica 4 ar Monica Classic freisin, agus is é sin an t-ainm a úsáideann na scáileáin iompórtála. Tá dhá chéim sa bhogadh: easpórtálann tú do shonraí ó Monica Classic mar chomhad amháin, ansin iompórtálann tú an comhad sin anseo. Ní scríobhtar aon rud i Monica go dtí go bhfeiceann tú an méid atá sa chomhad agus go roghnaíonn tú cá rachaidh sé, mar sin is féidir leat an comhad a léamh ar dtús agus cinneadh a dhéanamh ina dhiaidh sin.

## Sula dtosaíonn tú

- **Cuntas Monica.** Mura bhfuil ceann agat go fóill, lean @doc(start.create-account) ar dtús.
- **Rochtain ar do chuntas Monica Classic.** Caithfidh tú síniú isteach ann uair amháin eile, chun an easpórtáil a iarraidh.
- **Taisceadán do na sonraí, nó spás do cheann nua.** Scríobhann an iompórtáil gach rud isteach in aon @doc(concepts.model, "taisceadán") amháin, ceann atá agat cheana nó ceann nua a chruthaíonn sí. Cuireann an plean saor in aisce teorainn le líon na dteagmhálaithe agus na dtaisceadán a choinníonn cuntas, mar a liostaíonn @doc(reference.limits). Má choinníonn an comhad níos mó teagmhálaithe ná mar a cheadaíonn an plean, nó má rachadh taisceadán nua thar an teorainn, diúltaíonn Monica tosú agus deir sí cén teorainn atá sa bhealach.

## Easpórtáil do shonraí ó Monica Classic

Tairgeann Monica Classic dhá easpórtáil. Roghnaigh **Easpórtáil go JSON**. Tá an easpórtáil SQL ceaptha do dhaoine a ritheann Monica Classic ar a bhfreastalaí féin, agus ní féidir le Monica í a léamh.

::::steps
:::step title="Oscail an scáileán easpórtála"
Sínigh isteach i Monica Classic, oscail **Socruithe**, ansin roghnaigh **Easpórtáil sonraí**.
:::

:::step title="Iarr an easpórtáil JSON"
Faoi **Easpórtáil go JSON**, roghnaigh **Easpórtáil go JSON**. Deir Monica Classic **Cuireadh d’easpórtáil isteach**, agus feictear an easpórtáil faoi **Easpórtálacha is déanaí** mar **Curtha isteach**.

::screenshot{label="Scáileán Easpórtáil sonraí de Monica Classic, leis na cnaipí Easpórtáil go SQL agus Easpórtáil go JSON, agus easpórtáil JSON liostaithe mar Curtha isteach faoi Easpórtálacha is déanaí" src="1-classic.settings.export.webp"}
:::

:::step title="Fan leis an ríomhphost"
Tógann ullmhú an chomhaid cúpla nóiméad. Seolann Monica Classic ríomhphost chugat nuair a bhíonn sé réidh.

::screenshot{label="An ríomhphost ó Monica Classic ag rá go bhfuil easpórtáil na sonraí réidh le híoslódáil, le cnaipe Íoslódáil an easpórtáil" src="2-classic.email--export-ready.webp"}
:::

:::step title="Íoslódáil an comhad"
Roghnaigh **Íoslódáil an easpórtáil** sa ríomhphost, nó **Íoslódáil** le hais na heaspórtála ar an scáileán **Easpórtáil sonraí**. Gheobhaidh tú comhad a chríochnaíonn le `.json`. Coinnigh é in áit a bhfaighidh tú é.
:::
::::

:::warning
Níl an comhad criptithe. Tá gach rud i do chuntas Monica Classic ann, mar sin is féidir le duine ar bith a fhaigheann greim air gach rud a léamh. Scrios é nuair a bhíonn an iompórtáil críochnaithe.
:::

## Léigh an comhad i Monica

Léann Monica an comhad ar fad ar dtús agus insíonn sí duit cad atá ann. Ní scríobhann an chéim seo aon rud.

::::steps
:::step title="Oscail Iompórtáil"
I Monica, oscail do shocruithe agus roghnaigh **Iompórtáil**.
:::

:::step title="Roghnaigh an comhad"
Roghnaigh an comhad `.json` a d’íoslódáil tú in **An comhad le hiompórtáil**, ansin roghnaigh **Léigh an comhad seo**. Iarrann Monica do phasfhocal nó do phaseochair ar dtús, toisc go bhfuil cuntas iomlán sa chomhad. Is féidir leis an gcomhad a bheith suas le 512 MB.
:::

:::step title="Seiceáil cad atá sa chomhad"
Osclaíonn an scáileán **Iompórtáil ó Monica 4**. Faoi **A bhfuil sa chomhad**, comhairíonn Monica gach cineál ruda atá sa chomhad: teagmhálaithe, meabhrúcháin, nótaí, gníomhaíochtaí, gaolta agus mar sin de. Nuair nach dtiocfaidh rud éigin trasna, deir an comhaireamh amhlaidh lena thaobh.

::screenshot{label="An scáileán Iompórtáil ó Monica 4, ag rá go bhfuil an comhad léite, le A bhfuil sa chomhad ag liostú líon na dteagmhálaithe, na meabhrúchán, na nglaonna, na ngníomhaíochtaí, na seoltaí, na nótaí agus cineálacha eile" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Mura féidir le Monica an comhad a léamh, deir sí cén fáth, agus ní scríobhtar aon rud. Is é an chúis is coitianta comhad nach easpórtáil JSON de Monica Classic é, mar an easpórtáil SQL. Easpórtáil arís mar JSON é agus uaslódáil an comhad nua.

## Cén fáth nach dtiocfaidh roinnt rudaí trasna

Faoi **Cén fáth nach dtiocfaidh roinnt rudaí trasna**, tugann Monica an chúis agus líon na rudaí a chlúdaíonn gach cúis. An dá cheann is minice a fheicfidh tú:

- **Tháinig an gaol céanna, ón taobh eile, trasna uair amháin.** Thaifead Monica Classic gach gaol faoi dhó, uair amháin ó gach duine. Is tuismitheoir Emma é Ross, agus is leanbh Ross í Emma: taifeadann Monica sin uair amháin, agus feictear é ar an dá leathanach.
- **Ní choinnítear aon rud den chineál seo i dtaisceadán.** Bhain roinnt rudaí le cuntas Monica Classic seachas leis na daoine ann, mar a úsáideoirí eile, a stair athruithe agus a rialacha meabhrúchán. Níl aon áit ag Monica dóibh i dtaisceadán.

Léigh an liosta seo sula dtosaíonn tú. Má tá rud a bhfuil tábhacht leis duit liostaithe, is féidir leat an comhad a choinneáil fós agus cinneadh a dhéanamh níos déanaí.

## Roghnaigh cá rachaidh sé

::::steps
:::step title="Roghnaigh taisceadán"
Faoi **Cá rachaidh an comhad**, i **Taisceadán**, fág **Taisceadán nua** roghnaithe chun gach rud a chur i dtaisceadán dá chuid féin, agus tabhair ainm dó in **Ainm an taisceadáin nua**. Nó roghnaigh taisceadán atá agat cheana chun na daoine a chur leis.

::screenshot{label="An painéal Cá rachaidh an comhad, le Taisceadán nua roghnaithe, an t-ainm Monica 4 don taisceadán nua, Níl aon duine acu mise roghnaithe faoi Cé acu de na teagmhálaithe seo is tú féin, an stóras atá fágtha, agus an cnaipe Tosaigh an iompórtáil" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Abair cé acu teagmhálaí is tú féin"
I **Cé acu de na teagmhálaithe seo is tú féin**, roghnaigh an teagmhálaí a sheasann duit i Monica Classic, má tá ceann ann. Tagann an teagmhálaí sin leat isteach sa taisceadán, agus ní athscríobhtar aon rud a thaifead tú fút féin cheana. Roghnaigh **Níl aon duine acu mise** murab ea.
:::

:::step title="Tosaigh an iompórtáil"
Roghnaigh **Tosaigh an iompórtáil**. Taispeánann Monica an dul chun cinn agus scríobhann sí an comhad isteach sa taisceadán. Is féidir leat an scáileán a fhágáil: seolann Monica ríomhphost chugat nuair a bhíonn sé críochnaithe.
:::
::::

Nuair a cheadaíonn do phlean taisceadán eile, is rogha níos sábháilte taisceadán nua an chéad uair. Fanann gach rud ó Monica Classic le chéile, agus mura é an toradh an rud a bhí uait, is féidir leat an taisceadán sin a scriosadh gan teagmháil a dhéanamh le haon rud eile, mar a mhíníonn @doc(vaults.delete).

Mura mian leat dul ar aghaidh, roghnaigh **Caith uait an iompórtáil seo** ag bun an scáileáin. Scriostar an comhad uaslódáilte, agus níor scríobhadh aon rud in aon taisceadán. Caitear uait comhad nach dtosaíonn tú ná nach gcaitheann tú uait tar éis seacht lá.

:::note
Má iompórtálann tú an comhad céanna faoi dhó, tugann Monica rabhadh duit gur iompórtáladh é cheana. Má iompórtálann tú arís é, cuirtear dara cóip de gach rud atá ann leis.
:::

## Seiceáil an méid a tháinig trasna

Nuair a bhíonn an iompórtáil críochnaithe, deir an scáileán **Tá an iompórtáil críochnaithe.** agus taispeánann sé **An méid a tháinig trasna**, cineál ar chineál, leis an méid a tháinig trasna agus an méid a fágadh amach.

::screenshot{label="An scáileán críochnaithe Iompórtáil ó Monica 4, leis an tábla An méid a tháinig trasna ag liostú, do gach cineál, cé mhéad a tháinig trasna agus cé mhéad a fágadh amach" src="5-settings.accountImports.show--finished.webp"}

Faoi **Fágtha amach, agus cén fáth**, liostaíonn Monica na rudaí nár tháinig trasna, agus a gcúis ag gach ceann. Mar shampla, fágtar amach meabhrúchán ar dháta amháin atá imithe thart cheana, agus mar an gcéanna grianghraif agus doiciméid nuair nach gcoinníonn an Monica seo comhaid.

Roghnaigh **Oscail an taisceadán** chun do dhaoine a fheiceáil. Is féidir leat an iompórtáil a aimsiú arís am ar bith faoi **Iompórtálacha roimhe seo**, ar an scáileán **Iompórtáil**.

Má stopann tú iompórtáil agus í ar siúl, le **Stop an iompórtáil**, baineann Monica gach rud a bhí scríofa aici go dtí sin, agus tá do chuntas mar a bhí sular thosaigh sí.

## Cad atá le déanamh ina dhiaidh sin

- Féach tríd do dhaoine sa taisceadán, mar a thaispeánann @doc(contacts.list).
- Má bhí an duine céanna i Monica cheana, aimsíonn @doc(duplicates.review) iad duit.
- Léigh @doc(concepts.model) chun a fheiceáil conas a eagraítear na daoine a thug tú isteach.
