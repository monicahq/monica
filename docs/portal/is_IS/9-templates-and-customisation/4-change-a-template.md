---
id: templates.change
title: Breyttu sniðmáti
description: Bættu við, færðu, endurnefndu eða fjarlægðu síður, hluta og reiti í drögum og birtu síðan niðurstöðuna sem nýja útgáfu.
slug: breyttu-snidmati
section: snidmat-og-sersnid
last_updated: 2026-11-25
---

# Breyttu sniðmáti

Bættu við, færðu, endurnefndu eða fjarlægðu síður, hluta og reiti sniðmáts og birtu síðan niðurstöðuna sem nýja útgáfu. Tengiliðir sem þegar eru á sniðmátinu halda því sem þeir sýna þar til þú færir þá, eins og @doc(templates.versions) útskýrir.

Opnaðu stillingarnar þínar, veldu **Sniðmát** og síðan **Opið** við sniðmátið, eða **Halda áfram með drögin** ef drög eru þegar í vinnslu.

## Byrjaðu drög

Birtri útgáfu er ekki hægt að breyta. Smiðurinn segir **Þessi útgáfa er birt, svo henni er ekki hægt að breyta** og stjórntæki hans eru ekki tiltæk.

::screenshot{label="Smiðurinn fyrir Einfaldur tengiliður, birtur sem v1, með tilkynningunni um að ekki sé hægt að breyta honum og hnappinum Búa til nýja útgáfu" src="1-settings.templateBuilder.index.webp"}

Veldu **Búa til nýja útgáfu**. Monica segir **Drög eru hafin.** og afritar birtu útgáfuna í þau. Birta útgáfan er óbreytt og allir tengiliðir á henni virka eins og áður. Sniðmát hefur í mesta lagi ein drög: ef þau eru til opnar **Halda áfram með drögin** þau.

Til að hætta við drög skaltu velja **Eyða drögunum** og síðan **Eyða því**. Það sem var birt er óbreytt.

## Síður

Síða er flipi á síðu tengiliðs.

- **Bæta við síðu** og gefa henni nafn sem er eitt orð eða tvö, svo sem `Vinna`.
- Í **Þessi síða** skaltu velja **Endurnefna**, **Endurraða** til að færa flipa til vinstri og hægri, eða **Fjarlægja**.

Aðeins er hægt að fjarlægja síðu sem geymir engan hluta, og sniðmát heldur alltaf að minnsta kosti einni síðu.

## Hlutar

- **Bæta hluta við Almennt**, með nafni flipans sem þú ert á, bætir við hluta. Veldu merki hans, gefðu honum nafn og veldu **Bæta því við**.
- **Endurnefna** breytir fyrirsögn hans á þessu sniðmáti.
- **Færa í** setur hann á aðra síðu.
- Dragðu hann í haldfangið til að breyta stað hans á síðunni.
- **Fjarlægja** tekur hann af þessu sniðmáti. Hlutinn sjálfur er óbreyttur og öll önnur sniðmát sem bera hann haldast eins.

Hluti getur verið í fleiri en einu sniðmáti. Þegar þú breytir reit í sameiginlegum eða birtum hluta gefur Monica hlutanum nýja útgáfu, og hin sniðmátin haldast nákvæmlega eins og þau eru.

## Reitir

- **Bæta við reit** opnar síðu sem spyr **Hvað heitir það?** og **Og hvers konar hlutur er þetta?** Skrifaðu **Merking**, veldu gerð og veldu **Bæta reitnum við**. Gerð sem býður upp á valkosti spyr einnig úr hvaða gildalista valkostirnir koma, eins og @doc(customise.value-lists) útskýrir.
- Veldu reit til að opna stillingar hans: **Merking**, **Hjálpartexti** og **Ábendingatexti**, og hvort hann er **Skylda**, **Viðkvæmt** eða **Áberandi**. Veldu **Vista reitinn**.
- Dragðu reit í haldfangið til að færa hann innan hluta síns.
- Til að eyða reit skaltu opna hann og velja **Eyða reitnum** og síðan staðfesta. Hann er aðeins fjarlægður úr drögunum. Birta útgáfan heldur honum.

Gerð reits er föst þegar hann hefur verið bætt við. Til að breyta henni skaltu fjarlægja reitinn og bæta við þeim sem þú vilt.

### Reitir í endurteknum blokk

**Endurtekning** geymir reiti sem er spurt um aftur fyrir hverja færslu, eins og manneskjuna og hlutverk hvers umsjónarmanns gæludýrs. Opnaðu endurtekninguna og veldu **Bæta við reit inni í**. Endurtekning getur ekki verið inni í annarri endurtekningu.

### Viðkvæmir og áberandi reitir

- **Viðkvæmt** felur gildið á skjánum þar til þú birtir það, og sleppir því úr deilitengli nema þú takir viðkvæma reiti með. Þetta er ekki lás: hver sem er skráður inn á aðganginn þinn getur birt það.
- **Áberandi** sýnir gildið í haus síðu tengiliðsins, auk þess í hluta sínum.

Monica notar líka suma reiti til að finna tvítök, svo sem reiti fyrir netfang og símanúmer í **Einfaldur tengiliður**. Ekki er hægt að breyta þessari stillingu í smiðnum eins og er.

## Birtu drögin

Veldu **Birta þessa útgáfu**. Monica segir að útgáfan sé birt og henni er ekki hægt að breyta eftir það.

:::note
Þegar sniðmát hefur nokkrar síður þarf hver síða að geyma að minnsta kosti einn hluta áður en þú birtir. Fjarlægðu tóma síðu, eða bættu hluta við hana, fyrst.
:::

Birting breytir engum tengilið. Til að færa tengiliði á nýju útgáfuna, sjá @doc(templates.apply-new-version). Til að nýir tengiliðir byrji á henni skaltu velja hana sem sjálfgefið sniðmát í @doc(vaults.settings, "stillingum hvelfingarinnar").

## Hverju sniðmát lýsir

Þegar þú býrð til sniðmát segir **Hverju það lýsir** hvort það er fyrir tengiliði eða eina tegund færslna sem þú bjóst til, svo sem **Dýr**. Það ræður hvar sniðmátið er í boði: sniðmát fyrir tengiliði birtist aðeins þegar einhver bætir við tengilið, og sniðmát fyrir dýr aðeins þegar einhver bætir við dýri.

Þessu vali er ekki hægt að breyta síðar, því að þá myndi hver færsla sem gerð var með sniðmátinu sýna reiti sem ætlaðir eru fyrir eitthvað annað. Ef þú valdir rangt skaltu búa til annað sniðmát og eyða þessu á meðan ekkert notar það.

## Endurnefndu sniðmát eða eyddu því

Veldu **Breyta** á sniðmátinu til að breyta **Nafn** og **Lýsing** þess. Auðkennisstrengur þess, stutta nafnið í slóðinni, breytist aldrei, svo gamlir tenglar halda áfram að virka.

Til að eyða sniðmáti skaltu velja **Eyða sniðmátinu** á sama skjá og staðfesta síðan. Monica neitar á meðan einhver tengiliður notar enn eina af útgáfum þess og segir **Sniðmátið birtir enn færslur og verður áfram.** Færðu þá tengiliði fyrst á annað sniðmát, einn og einn, eins og @doc(contacts.change-template) útskýrir, eða alla í einu úr tölfræði listans, eins og @doc(templates.change-many) útskýrir. Auðkennisstrengur eytts sniðmáts er áfram frátekinn, svo gamall tengill getur aldrei náð til einhvers annars.

Síðasta sniðmáti þínu fyrir tengiliði er ekki hægt að eyða, því að ný hvelfing byrjar þinn eigin tengilið á því. Skjárinn segir það í stað hnappsins. Þegar þú eyðir sniðmáti sem hvelfing byrjar nýjar færslur sínar á, flyst sú hvelfing á **Einfaldur tengiliður**, eða á næsta sniðmát sem Monica lét fylgja þegar Einfaldur tengiliður er horfinn, og síðan á eitt af þínum eigin.

Skjáirnir nefna að slökkva á sniðmáti í stað þess að eyða því. Enn er ekkert stjórntæki fyrir það á vefnum.

## Meðfylgjandi sniðmát

Sniðmátin sem Monica lætur fylgja, svo sem **Einfaldur tengiliður**, **Einfalt dýr** og **Dýr**, eru á listanum undir **Fylgir Monica**. Þau virka eins og þau eru, og listinn leggur til að þú afritir eitt þeirra áður en þú breytir því. Fylgdu @doc(templates.build-your-own) til að búa til þitt eigið afrit.

## Næstu skref

- @doc(templates.apply-new-version, "Færðu tengilið á nýja útgáfu sniðmáts").
- @doc(templates.import-export, "Deildu sniðmáti sem skrá").
