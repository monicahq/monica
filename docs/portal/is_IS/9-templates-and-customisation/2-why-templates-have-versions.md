---
id: templates.versions
title: Hvers vegna sniðmát hafa útgáfur
description: Lærðu hvers vegna það breytir ekki tengiliðunum þínum að birta nýja útgáfu sniðmáts, og hvernig þeir ná henni þegar þú ákveður það.
slug: hvers-vegna-snidmat-hafa-utgafur
section: snidmat-og-sersnid
last_updated: 2026-09-29
---

# Hvers vegna sniðmát hafa útgáfur

Hvers vegna breyting á sniðmáti breytir ekki tengiliðunum þínum, og hvernig þeir ná henni þegar þú vilt.

## Sniðmát er birt í útgáfum

Sniðmát er lögun síðu tengiliðs: flipar hennar, hlutarnir á hverjum flipa og reitirnir í hverjum hluta. @doc(concepts.model) útskýrir hugmyndina.

Þú breytir sniðmáti aldrei á staðnum. Þú vinnur í útgáfu sem kallast **drög** og enginn tengiliður notar, og þegar hún er tilbúin **birtir** þú hana. Birting frystir útgáfuna nákvæmlega eins og hún er. Næsta breyting hefst í nýjum drögum við hliðina, sem verða næsta útgáfa þegar þú birtir þau.

Sniðmát hefur í mesta lagi ein drög í einu. **Útgáfusaga** þess sýnir hverja útgáfu, hvenær hún var birt, hvað hún geymir og hvað breyttist frá þeirri næstu á undan.

## Tengiliðir haldast á sinni útgáfu

Hver tengiliður vísar á eina útgáfu eins sniðmáts. Þegar þú birtir útgáfu 2 haldast tengiliðirnir sem eru á útgáfu 1 á útgáfu 1. Síður þeirra líta út nákvæmlega eins og áður og ekkert sem þú skrifaðir færist til.

Nýr tengiliður byrjar á þeirri útgáfu sem hvelfingin hans tilgreinir sem sjálfgefna, og hún helst óbreytt eftir að þú birtir nýrri útgáfu. Til að nýir tengiliðir byrji á útgáfu 2 velur þú hana í stillingum hvelfingarinnar, eins og @doc(vaults.settings) sýnir. Tengiliðir sem þegar eru skráðir ná henni aðeins þegar þú færir þá, einn og einn, með **Beita útgáfu 2** á síðu þeirra. @doc(templates.apply-new-version) sýnir hvernig.

Segjum að þú birtir útgáfu 2 af sniðmátinu fyrir vini þína, með nýjum hluta, **Hvernig við kynntumst**. Rachel, sem var skráð í fyrra, sýnir áfram útgáfu 1 þar til þú beitir útgáfu 2 á hana. Þegar þú hefur valið útgáfu 2 í stillingum hvelfingarinnar byrja þau sem þú bætir við eftir það á henni.

## Hvers vegna þetta virkar svona

Við teljum að ekkert eigi að breytast undir fótunum á þér. Sniðmát er sameiginlegt mörgum tengiliðum, og breyting á því myndi annars endurraða öllum síðum þeirra í einu og kannski fela eitthvað sem þú reiddir þig á. Útgáfur gera hverja breytingu yfirvegaða og leyfa þér að sjá áhrif hennar á eina manneskju áður en þú færir hina.

## Ekkert sem þú skrifaðir tapast

Að færa tengilið á aðra útgáfu eyðir aldrei svari:

- **Áður en hann er færður** tekur Monica afrit af stöðu tengiliðsins, svo að **Útgáfusaga** tengiliðsins geti sýnt hvaða útgáfur hann notaði og tekið hann aftur í fyrri útgáfu.
- **Svar við reit sem nýja útgáfan hefur ekki lengur** er sett til hliðar, ekki eytt. Það bíður undir **Svör við spurningum sem eru ekki lengur spurðar** og kemur aftur af sjálfu sér ef reiturinn snýr aftur. @doc(contacts.edit) sýnir hvar þessi svör er að finna.

## Næstu skref

- @doc(templates.build-your-own, "Búðu til þitt eigið sniðmát fyrir tengiliði").
- @doc(templates.apply-new-version, "Færðu tengilið á nýja útgáfu sniðmáts").
