---
id: security.two-factor
title: Kveiktu á tveggja þátta auðkenningu
description: Bættu sex stafa kóða úr auðkennisforriti við innskráninguna, svo stolið lykilorð eitt og sér geti ekki opnað aðganginn þinn.
slug: kveiktu-a-tveggja-thatta-audkenningu
section: adgangurinn-thinn-og-oryggi
last_updated: 2026-12-20
---

# Kveiktu á tveggja þátta auðkenningu

Lykilorð er hægt að giska á, endurnota eða stela. Þegar kveikt er á tveggja þátta auðkenningu biður Monica einnig um sex stafa kóða úr forriti í símanum þínum, kóða sem breytist á þrjátíu sekúndna fresti og er ekki hægt að taka úr fjarlægð. Sá sem kemst að lykilorðinu þínu getur samt ekki skráð sig inn án símans þíns.

Þú þarft auðkennisforrit í símanum og hvaða forrit sem er dugar. Öryggislykill gerir sama gagn án kóða, eins og útskýrt er hér að neðan.

## Kveikja á henni

::::steps
:::step title="Opnaðu öryggisstillingarnar"
Opnaðu stillingarnar þínar og veldu **Öryggi og aðgangur**. Undir **Innskráning**, opnaðu **Tveggja þátta auðkenning** og veldu **Kveikja á því** við hliðina á **Auðkennisforrit**. Monica biður þig fyrst um að staðfesta að þetta sért þú.

::screenshot{label="Hlutinn Tveggja þátta auðkenning í öryggisstillingunum, með línunni Auðkennisforrit og hnappnum Kveikja á því" src="1-settings.security.index.webp"}
:::

:::step title="Paraðu forritið"
Bættu aðgangi við í auðkennisforritinu og beindu myndavélinni að ferningnum sem Monica sýnir. Án myndavélar skaltu skrifa lykilinn sem birtist undir **Engin myndavél? Sláðu þetta inn í forritið í staðinn.**
:::

:::step title="Sannaðu að það virkaði"
Skrifaðu sex tölustafina sem forritið sýnir í **Sex stafa kóði** og veldu svo **Kveikja á því**.
:::

:::step title="Vistaðu endurheimtukóðana"
Monica sýnir átta endurheimtukóða. Vistaðu þá núna: þeir birtast aðeins einu sinni. @doc(security.recovery-codes) útskýrir þá.
:::
::::

Ekkert breytist á aðganginum þínum fyrr en kóðinn er samþykktur, svo þú getur ekki læst þig úti á meðan þú setur þetta upp. Ef Monica segir **Þessi kóði er ekki réttur.** skaltu athuga að forritið sýni núverandi kóða og reyna aftur.

## Að skrá sig inn þegar kveikt er á henni

Eftir lykilorðið, innskráningartengil eða utanaðkomandi þjónustu sýnir Monica **Eitt skref í viðbót**. Skrifaðu kóðann sem forritið sýnir í **Sex stafa kóði** og veldu **Staðfesta**.

Monica biður ekki um kóða eftir aðgangslykil, því aðgangslykill sannar nú þegar bæði að þú hafir tækið og að þú getir aflæst því.

Ef þú týndir símanum skaltu skrifa einn endurheimtukóðann í sama reit í staðinn. Hver þeirra virkar einu sinni.

## Nota öryggislykil í stað kóða

Öryggislykill er eitthvað sem þú snertir frekar en kóði sem þú skrifar: lítill USB- eða NFC-lykill, eða fingrafaralesari eða skjálæsing tölvunnar eða símans. Hann er annað skref á eftir lykilorðinu, nákvæmlega eins og forritið, og þú getur notað annað hvort, hitt eða bæði.

Á **Öryggi og aðgangur**, opnaðu **Tveggja þátta auðkenning** og veldu **Bæta við öryggislykli** við hliðina á **Öryggislyklar**, og fylgdu svo því sem vafrinn biður um. Fyrsti lykillinn sem þú bætir við kveikir á tveggja þátta auðkenningu og gefur þér endurheimtukóða, á sama hátt og forritið.

Þegar þú skráir þig inn býður **Eitt skref í viðbót** upp á **Nota öryggislykil eða aðgangslykil**. Snertu lykilinn, eða aflæstu tækinu, þegar vafrinn biður um það.

Ef þú fjarlægir síðasta lykilinn og ekkert forrit er parað slokknar á tveggja þátta auðkenningu og endurheimtukóðarnir hætta að virka.

Öryggislykill bætir aðeins skrefi við eftir lykilorðið. Aðgangslykill kemur í stað lykilorðsins og skráir þig inn einn og sér: @doc(security.passkeys) útskýrir það.

## Slökkva á henni

Á **Öryggi og aðgangur**, opnaðu **Tveggja þátta auðkenning**, veldu **Slökkva á því** og staðfestu svo.

:::warning
Þegar slökkt er á henni gleymast pörunin við forritið og endurheimtukóðarnir. Lykilorðið eitt og sér skráir þig inn aftur, nema þú hafir bætt við öryggislykli: þá er áfram beðið um þann lykil og endurheimtukóðarnir virka áfram. Til að kveikja á henni á ný paraðu forritið upp á nýtt frá byrjun.
:::

Monica sendir engan tölvupóst þegar kveikt eða slökkt er á tveggja þátta auðkenningu.
