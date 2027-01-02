---
id: signin.password
title: Skráðu þig inn með lykilorði
description: Skráðu þig inn með netfanginu og lykilorðinu, veldu hvort þú viljir vera áfram innskráð og skildu hvað Monica segir þegar hún hafnar innskráningunni.
slug: skradu-thig-inn-med-lykilordi
section: adgangurinn-thinn-og-oryggi
last_updated: 2026-12-20
---

# Skráðu þig inn með lykilorði

Skráðu þig inn með netfanginu og lykilorðinu sem þú valdir þegar þú bjóst til aðganginn.

::::steps
:::step title="Opnaðu innskráningarskjáinn"
Farðu á þína Monicu, til dæmis monicahq.com. Skjárinn **Velkomin aftur** opnast.

::screenshot{label="Innskráningareyðublaðið, með Netfang, Lykilorð, Muna mig í 30 daga, Gleymdirðu lykilorðinu? og Halda áfram" src="1-auth.login.new.webp"}
:::

:::step title="Sláðu inn upplýsingarnar"
Skrifaðu **Netfang** og **Lykilorð**.
:::

:::step title="Veldu hvort þú viljir vera áfram innskráð"
**Muna mig í … daga** er hakað við í upphafi. Þar sést hversu marga daga Monica heldur þér innskráðri, 400 nema sá sem rekur hana hafi valið aðra tölu. Hafðu það hakað á tölvu sem aðeins þú notar og taktu hakið úr á sameiginlegri eða opinberri tölvu.
:::

:::step title="Haltu áfram"
Veldu **Halda áfram**. Ef þú kveiktir á tveggja þátta auðkenningu biður Monica næst um kóða, eins og @doc(security.two-factor) útskýrir.
:::
::::

## Þegar Monica hafnar innskráningunni

Monica segir **Þessar upplýsingar passa ekki við skrár okkar.** Hún segir það sama hvort sem netfangið er óþekkt, lykilorðið rangt eða aðgangurinn ónothæfur. Þetta er með ráðum gert: önnur skilaboð myndu segja ókunnugum hvaða netföng eiga aðgang.

Í hvert skipti sem einhver slær inn rangt lykilorð á aðgangi sem er til sendir Monica eiganda hans tölvupóst með efninu **Misheppnuð innskráningartilraun á Monica-aðganginn þinn**. Ef það varst þú geturðu litið fram hjá honum. Ef ekki, sjá @doc(security.suspicious-activity).

Eftir fimm misheppnaðar tilraunir frá sama stað með sama netfangið hættir Monica að taka við tilraunum um stund og segir **Of margar innskráningartilraunir. Reyndu aftur eftir … sekúndur.** Bíddu og reyndu svo aftur.

## Aðrar leiðir inn

- @doc(signin.magic-link) ef þú vilt helst ekki skrifa lykilorð.
- @doc(signin.passkey) ef þú bættir við einum.
- @doc(signin.forgot-password) ef þú manst það ekki lengur.
