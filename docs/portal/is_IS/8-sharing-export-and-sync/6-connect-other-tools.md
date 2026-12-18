---
id: integrations.overview
title: Tengdu Monica við önnur verkfæri
description: Veldu á milli símasamstillingar, API og gervigreindaraðstoðarmanns til að leyfa öðrum hugbúnaði að ná í skrárnar þínar.
slug: tengdu-monica-vid-onnur-verkfaeri
section: deiling-utflutningur-og-samstilling
last_updated: 2026-12-18
---

# Tengdu Monica við önnur verkfæri

Monica býður þrjár leiðir fyrir annan hugbúnað til að ná í það sem þú skráðir. Þær eru ólíkar eftir því hver notar þær og hvað þær geta gert. Leiðbeiningarnar sem vísað er í hér fyrir neðan geyma smáatriðin; þessi síða hjálpar þér að velja.

## Síminn þinn og tölvan: CardDAV og CalDAV

Notaðu þetta til að sjá tengiliðina þína úr Monicu í tengiliða- og dagatalsforritunum sem þú notar nú þegar.

- **Tengiliðir** samstillast í báðar áttir. Hver hvelfing birtist sem heimilisfangaskrá. Manneskja sem þú bætir við í símanum birtist í Monicu og breyting í Monicu berst í símann.
- **Dagatöl** eru aðeins til lestrar. Hver hvelfing býður dagatal yfir endurteknar dagsetningar, svo sem afmælisdaga, og lista yfir áminningar sem bíða svars, fyrir forrit sem styðja verkefnalista.

Settu það upp með [CardDAV og CalDAV](/docs/carddav).

## Þín eigin forskrift: API

Notaðu þetta þegar þú skrifar forrit sem les eða breytir skránum þínum, til dæmis til að flytja inn fólk úr öðru kerfi. API svarar á JSON og forskrift skráir sig inn með API-lykli sem þú býrð til í stillingunum. Lykill nær aðeins í reiti merkta viðkvæma ef þú hakar við **Leyfa þessum lykli að lesa gildi reita sem eru merktir viðkvæmir** þegar þú býrð hann til, eins og @doc(security.api-keys) sýnir.

Lestu [API-handbókina](/docs/api).

## Gervigreindaraðstoðarmaður: MCP

Notaðu þetta til að leyfa aðstoðarmanni eins og Claude eða ChatGPT að fletta upp fólki, bæta því við eða móta sniðmátin þín í samtali. Aðstoðarmaðurinn tengist með API-lykli, eða með því að skrá sig inn í Monicu fyrir þína hönd. Þú getur aftengt aðstoðarmann í stillingunum hvenær sem er.

Á monicahq.com eru Claude og ChatGPT hvort með opinbera Monica-viðbót: opnaðu [viðbótina fyrir Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) eða [viðbótina fyrir ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), tengdu hana og skráðu þig inn í Monica aðganginn þinn. Enginn API-lykill er nauðsynlegur. Viðbæturnar ná aðeins í monicahq.com. Á uppsetningu sem einhver rekur á eigin þjóni skaltu bæta Monicu við aðstoðarmanninn sem sérsniðinni tengingu, eins og MCP-leiðbeiningarnar sýna.

Fylgdu [MCP-leiðbeiningunum](/docs/mcp).

## Það sem allar þrjár eiga sameiginlegt

- **Þær koma fram sem þú.** Allt sem sími, forskrift eða aðstoðarmaður gerir er gert í þínu nafni, með sömu reglum og skjáirnir sem þú notar.
- **Þær ná aðeins í aðganginn þinn.** Lykill eða tenging nær aldrei í skrár neins annars.
- **Þær hafa takmörk á beiðnum.** API og CardDAV samanlagt taka við 60 beiðnum á mínútu á hverja manneskju. Á monicahq.com hefur aðstoðarmaður sitt eigið takmark, 60 beiðnir á mínútu. Uppsetning sem einhver rekur á eigin þjóni setur engin takmörk fyrir aðstoðarmenn.

## Hvað á að velja

| Þú vilt | Notaðu |
| --- | --- |
| Sjá tengiliði Monica í símanum þínum | CardDAV |
| Sjá afmælisdaga í dagatalsforritinu þínu | CalDAV |
| Flytja inn fólk úr öðru kerfi í eitt skipti | API |
| Spyrja um tengiliðina þína með venjulegum orðum | MCP |
| Afhenda einhverjum einn tengilið | Hvorugt: @doc(export.vcard, "fluttu út vCard") eða @doc(sharing.create-link, "deildu tengli") |
