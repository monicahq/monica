---
id: security.passkeys
title: Bættu við og fjarlægðu aðgangslykla
description: Bættu aðgangslykli við aðganginn þinn, gefðu honum nafn sem þú þekkir og fjarlægðu hann þegar þú notar ekki lengur það tæki.
slug: baettu-vid-og-fjarlaegdu-adgangslykla
section: adgangurinn-thinn-og-oryggi
last_updated: 2026-11-01
---

# Bættu við og fjarlægðu aðgangslykla

Aðgangslykill er geymdur í símanum, tölvunni eða öryggislykli og aflæstur með fingrafari, andliti eða PIN-númeri tækisins. Það er ekkert til að skrifa, svo ekkert er hægt að veiða með gabbi. Þegar þú hefur bætt einum við geturðu @doc(signin.passkey, "skráð þig inn með honum").

Aðgangslyklar þurfa örugga tengingu, vistfang sem byrjar á `https`. Án hennar segir línan **Aðgangslyklar** í öryggisstillingunum þínum **Ekki tiltækt**, og þegar hún er opnuð segir hún hvers vegna og býður ekkert annað.

## Bæta við aðgangslykli

::::steps
:::step title="Opnaðu öryggisstillingarnar"
Opnaðu stillingarnar þínar og veldu **Öryggi og aðgangur**.
:::

:::step title="Bættu honum við"
Opnaðu **Aðgangslyklar**, undir **Innskráning**, og veldu **Bæta við aðgangslykli**. Monica biður þig fyrst um að staðfesta að þetta sért þú.
:::

:::step title="Staðfestu í tækinu"
Vafrinn eða tækið biður þig um að búa til aðgangslykilinn, með fingrafari, andliti eða læsingu þess.
:::
::::

Aðgangslykillinn birtist á listanum með heiti tækisins sem hann er á, og hvenær honum var bætt við og hvenær hann var síðast notaður. Monica sendir þér tölvupóst með efninu **Aðgangslykli var bætt við Monica-aðganginn þinn**.

Ef þú lokar glugga tækisins segir Monica **Engum aðgangslykli var bætt við. Glugganum var lokað.** Ef þetta tæki er þegar með einn segir hún **Þetta tæki er þegar með aðgangslykil hér.**

## Endurnefna aðgangslykil

Veldu **Endurnefna** við aðgangslykilinn, skrifaðu nafn sem þú þekkir, til dæmis `Vinnufartölva`, og veldu **Sparaðu**.

## Fjarlægja aðgangslykil

Veldu **Fjarlægja** við aðgangslykilinn og svo **Fjarlægja** aftur til að staðfesta. Það tæki skráir þig ekki lengur inn. Monica sendir þér tölvupóst með efninu **Aðgangslykill var fjarlægður af Monica-aðgangnum þínum**.

:::warning
Ef þetta er síðasti aðgangslykillinn þinn og aðgangurinn á ekkert lykilorð verður tengill sem sendur er á netfangið þitt eina leiðin til að skrá sig inn. Monica varar þig við áður en þú fjarlægir hann. Veldu fyrst lykilorð, eins og @doc(security.password) sýnir, ef þú vilt aðra leið inn.
:::

## Skrá inn eingöngu með aðgangslyklum

Með aðgangslykli á tæki sem þú átt geturðu fjarlægt lykilorðið alveg, svo ekkert sé eftir sem hægt er að veiða með gabbi. Sjá @doc(security.password).
