---
id: admin.first-administrator
title: Déan tú féin an riarthóir
description: Ainmnigh céad riarthóir d’áisc ón líne ordaithe, ansin deonaigh agus tarraing siar rochtain riarthóra ón spás riaracháin.
slug: dean-tu-fein-an-riarthoir
section: rith-do-asc-fein
last_updated: 2026-12-05
---

# Déan tú féin an riarthóir

Níl aon riarthóir ar ásc nua. Taispeánann an leathanach seo duit conas an chéad cheann a ainmniú ón líne ordaithe, agus conas an rochtain chéanna a thabhairt do dhuine eile, nó í a bhaint de, ina dhiaidh sin.

*D’oibreoirí ásc féin-óstáilte.*

## Cén fáth a dteastaíonn ordú

Ní bhíonn aon duine ina riarthóir trí chlárú, fiú an chéad duine a chruthaíonn cuntas. Go dtí go rithfidh tú an t-ordú thíos, freagraíonn an @doc(admin.overview, "spás riaracháin") “Níor aimsíodh an leathanach” do gach duine.

Ní oibríonn an t-ordú ach ar chuntas atá ann cheana, mar sin cruthaíonn tú do chuntas féin ar dtús, ar an mbealach céanna a dhéanann aon duine eile.

:::note
Is é an cuntas samplach an t-aon eisceacht. Cruthaíonn síolrú an bhunachair sonraí ar ásc nach bhfuil sa táirgeadh Monica Geller, agus déanann sé riarthóir di.
:::

## Ainmnigh an chéad riarthóir

::::steps
:::step title="Cruthaigh do chuntas"
Oscail d’ásc i mbrabhsálaí agus cláraigh. Siúlann @doc(start.create-account) tríd thú.
:::

:::step title="Rith an t-ordú"
Ar an bhfreastalaí, ón bhfillteán inar suiteáladh Monica, rith an t-ordú leis an seoladh lenar chláraigh tú:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

Is é `--email` an t-aon rogha. Is cuma faoi litreacha móra sa seoladh.
:::

:::step title="Oscail an spás riaracháin"
Athlódáil Monica i do bhrabhsálaí. Tá cnaipe **Spás riaracháin** sa bharra uachtair anois, in aice le **Socruithe an chuntais**. Roghnaigh é.
:::
::::

Nuair a d’oibrigh sé, freagraíonn an t-ordú le d’ainm:

```
Monica Geller now administers this instance.
```

Diúltaíonn sé i dhá chás, agus ní athraíonn sé aon rud i gceachtar acu:

| An freagra a thugann an t-ordú | Cad is brí leis |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Níl an seoladh sin ag aon chuntas. Seiceáil an litriú, nó cláraigh ar dtús. |
| `Monica Geller already administers this instance.` | Is riarthóir an duine sin cheana. |

## Tabhair rochtain riarthóra do dhuine eile

Nuair a bhíonn tú istigh, ní theastaíonn an líne ordaithe uait a thuilleadh. Caithfidh cuntas a bheith ag an duine ar d’ásc cheana, mar ní thugtar cuireadh d’aon duine isteach sa spás riaracháin ón taobh amuigh.

::::steps
:::step title="Oscail liosta na riarthóirí"
Sa spás riaracháin, roghnaigh **Riarthóirí**.
:::

:::step title="Tosaigh an deonú"
Faoi **Cuir riarthóir leis**, roghnaigh **Deonaigh rochtain riarthóra**.
:::

:::step title="Ainmnigh an duine"
Clóscríobh seoladh a gcuntais i **A sheoladh**, ansin roghnaigh **Deonaigh é**.
:::
::::

Feiceann siad an cnaipe **Spás riaracháin** ón gcéad leathanach eile. Taispeánann an liosta cé a dheonaigh an rochtain agus cathain. Don chéad riarthóir, léann sé “ainmnithe ón consól”.

Sula ndeonaíonn tú í, bí eolach ar an méid atá á thabhairt agat. Féadann riarthóir aon chuntas a chuardach, é a dhíghníomhachtú nó a scriosadh, agus an chaoi a n-iompraíonn an t-ásc ar fad a athrú. Ní féidir leo an méid atá istigh i dtaisceadán a fheiceáil. Déanann @doc(admin.overview) cur síos ar na teorainneacha.

Mura bhfuil an seoladh ag aon duine, freagraíonn an fhoirm “Ní úsáideann aon duine ar an ásc seo an seoladh sin.”

## Tarraing siar rochtain riarthóra

:::warning
Tagann tarraingt siar rochtana i bhfeidhm láithreach. Cailleann an duine gach scáileán den spás riaracháin, an ceann atá oscailte acu cheana san áireamh.
:::

Ar scáileán **Riarthóirí**, roghnaigh **Tarraing siar** in aice leis an duine, ansin **Tarraing siar é**. Fanann a gcuntas féin agus gach rud ann mar a bhí. Is féidir leat an rochtain a dheonú arís ar ball.

Coinníonn dhá riail ásc ó chailleadh a riarthóra deireanach:

- Ní féidir leat do rochtain féin a tharraingt siar. Léann do líne **Is tusa é seo** agus níl aon chnaipe uirthi. Caithfidh riarthóir eile é a dhéanamh.
- Fad nach bhfuil ach riarthóir amháin liostaithe, ní thaispeánann aon duine cnaipe **Tarraing siar**, agus deir an scáileán: “Tá riarthóir amháin ar an ásc seo, mar sin ní féidir rochtain a bhaint de dhuine ar bith. Deonaigh do dhuine eile é ar dtús.”

Má chailleann tú rochtain ar an gcuntas riarthóra amháin riamh, rith an t-ordú arís do chuntas eile.

## Nuair a dhíghníomhachtaítear riarthóir

Ní féidir le riarthóir a ndearnadh a chuntas a dhíghníomhachtú (féach @doc(admin.accounts)) síniú isteach, mar sin ní féidir leo an spás riaracháin a shroicheadh. Fanann siad ar liosta **Riarthóirí**, marcáilte **Ní féidir síniú isteach**. Coinnítear a rochtain, ní tharraingítear siar í: oibríonn sí arís a luaithe a athghníomhachtaítear a gcuntas.

Ní féidir leat do chuntas féin a dhíghníomhachtú ach oiread, ar an gcúis chéanna.

Ansin, léigh @doc(admin.overview) chun a fheiceáil cad a dhéanann gach limistéar, ansin athbhreithnigh @doc(admin.configuration, "socruithe an áisc").
