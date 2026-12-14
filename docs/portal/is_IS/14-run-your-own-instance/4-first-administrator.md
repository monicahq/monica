---
id: admin.first-administrator
title: Gerðu þig að stjórnanda
description: Útnefndu fyrsta stjórnanda uppsetningarinnar úr skipanalínunni og veittu síðan stjórnendaaðgang eða dragðu hann til baka af stjórnendasvæðinu.
slug: gerdu-thig-ad-stjornanda
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-05
---

# Gerðu þig að stjórnanda

Ný uppsetning hefur engan stjórnanda. Þessi síða sýnir hvernig þú útnefnir þann fyrsta úr skipanalínunni, og hvernig þú veitir öðrum sama aðgang, eða tekur hann til baka, eftir það.

*Fyrir rekstraraðila uppsetningar sem er rekin á eigin netþjóni.*

## Af hverju þú þarft skipun

Enginn verður stjórnandi með því að stofna aðgang, ekki einu sinni sá fyrsti sem stofnar aðgang. Þar til þú keyrir skipunina hér að neðan svarar @doc(admin.overview, "stjórnendasvæðið") öllum „fannst ekki“.

Skipunin virkar aðeins á aðgang sem er þegar til, svo þú býrð til þinn fyrst, á sama hátt og aðrir gera.

:::note
Eina undantekningin er fordæmisaðgangurinn. Þegar gagnagrunnur er fylltur sýnigögnum á uppsetningu sem er ekki í framleiðslu verður til Monica Geller, og hún er gerð að stjórnanda.
:::

## Útnefndu fyrsta stjórnandann

::::steps
:::step title="Búðu til aðganginn þinn"
Opnaðu uppsetninguna þína í vafra og stofnaðu aðgang. @doc(start.create-account) leiðir þig í gegnum það.
:::

:::step title="Keyrðu skipunina"
Á netþjóninum, úr möppunni sem Monica er uppsett í, keyrðu skipunina með netfanginu sem þú stofnaðir aðganginn með:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` er eini valkosturinn. Há- og lágstafir í netfanginu skipta ekki máli.
:::

:::step title="Opnaðu stjórnendasvæðið"
Hladdu Monicu aftur í vafranum. Hnappurinn **Stjórnendasvæði** stendur nú í efri stikunni, við hlið **Stillingar aðgangs**. Veldu hann.
:::
::::

Þegar það tókst svarar skipunin með nafni þínu:

```
Monica Geller now administers this instance.
```

Hún neitar í tveimur tilvikum og breytir engu í hvoru þeirra:

| Skipunin svarar | Hvað það þýðir |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Enginn aðgangur hefur það netfang. Athugaðu stafsetninguna, eða stofnaðu aðgang fyrst. |
| `Monica Geller already administers this instance.` | Sú manneskja er þegar stjórnandi. |

## Veittu öðrum stjórnendaaðgang

Þegar inn er komið þarftu ekki lengur skipanalínuna. Manneskjan þarf að hafa aðgang á uppsetningunni þinni nú þegar, því enginn er boðinn inn á stjórnendasvæðið utan frá.

::::steps
:::step title="Opnaðu lista stjórnenda"
Veldu **Stjórnendur** á stjórnendasvæðinu.
:::

:::step title="Byrjaðu á veitingunni"
Veldu **Veita stjórnendaaðgang** undir **Bæta við stjórnanda**.
:::

:::step title="Nefndu manneskjuna"
Sláðu inn netfang aðgangs hennar í **Heimilisfang viðkomandi** og veldu síðan **Veita hann**.
:::
::::

Hún sér hnappinn **Stjórnendasvæði** frá næstu síðu. Listinn sýnir hver veitti aðganginn og hvenær. Fyrir fyrsta stjórnandann stendur „tilnefnt úr stjórnborðinu“.

Áður en þú veitir hann skaltu vita hvað þú gefur. Stjórnandi getur flett upp hvaða aðgangi sem er, gert hann óvirkan eða eytt honum, og breytt því hvernig öll uppsetningin hegðar sér. Hann getur ekki séð það sem er geymt inni í hvelfingu. @doc(admin.overview) lýsir takmörkunum.

Ef netfangið tilheyrir engum svarar eyðublaðið „Enginn á þessu tilviki notar það netfang.“

## Taktu stjórnendaaðgang til baka

:::warning
Afturköllun aðgangs tekur gildi strax. Manneskjan missir hvern skjá stjórnendasvæðisins, líka þann sem hún hefur þegar opinn.
:::

Á skjánum **Stjórnendur** skaltu velja **Draga til baka** við hlið manneskjunnar og síðan **Draga það til baka**. Eigin aðgangur hennar og allt í honum helst eins og það var. Þú getur veitt aðganginn aftur síðar.

Tvær reglur koma í veg fyrir að uppsetning missi síðasta stjórnanda sinn:

- Þú getur ekki dregið þinn eigin aðgang til baka. Línan þín segir **Þetta ert þú** og hefur engan hnapp. Annar stjórnandi þarf að gera það.
- Á meðan aðeins einn stjórnandi er á listanum sýnir enginn hnappinn **Draga til baka**, og skjárinn segir: „Það er einn stjórnandi á þessu tilviki, svo ekki er hægt að afturkalla aðgang frá neinum. Veittu hann fyrst annarri manneskju.“

Ef þú tapar einhvern tíma aðgangi að eina stjórnandaaðganginum skaltu keyra skipunina aftur fyrir annan aðgang.

## Þegar stjórnandi er gerður óvirkur

Stjórnandi þar sem aðgangur var gerður óvirkur (sjá @doc(admin.accounts)) getur ekki skráð sig inn og því ekki náð til stjórnendasvæðisins. Hann helst á listanum **Stjórnendur**, merktur **Getur ekki skráð sig inn**. Aðgangur hans er geymdur, ekki dreginn til baka: hann virkar aftur um leið og aðgangurinn er virkjaður á ný.

Þú getur heldur ekki gert þinn eigin aðgang óvirkan, af sömu ástæðu.

Lestu næst @doc(admin.overview) til að sjá hvað hvert svæði gerir og farðu síðan yfir @doc(admin.configuration, "stillingar uppsetningarinnar").
