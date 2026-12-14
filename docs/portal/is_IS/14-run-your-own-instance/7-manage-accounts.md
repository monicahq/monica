---
id: admin.accounts
title: Stjórnaðu aðgöngum
description: Finndu aðgang á stjórnendasvæðinu, breyttu geymslumörkum hans eða ævilöngum aðgangi, stöðvaðu innskráningu eiganda hans, kveiktu á rofa fyrir hann eða eyddu honum fyrir fullt og allt.
slug: stjornadu-adgongum
section: rekstur-eigin-uppsetningar
last_updated: 2026-12-05
---

# Stjórnaðu aðgöngum

Af stjórnendasvæðinu geturðu fundið hvaða aðgang sem er á uppsetningunni þinni og gripið til aðgerða. Þessi síða fer yfir hvað þú getur gert og hverju það breytir fyrir manneskjuna sem aðgangurinn tilheyrir.

*Fyrir stjórnendur uppsetningar.*

Þú sérð hvað aðgangur er, aldrei hvað er inni í hvelfingum hans. @doc(admin.overview) útskýrir þau mörk. Allt sem þú gerir hér er skráð í stjórnendaannálinn, í þínu nafni.

## Finndu aðgang

Veldu **Aðgangar** á stjórnendasvæðinu. Listinn sýnir hvern aðgang, nýjasta fyrst, 20 á síðu sjálfgefið. Hver lína gefur nafn og netfang manneskjunnar, daginn sem hún skráði sig og „óvirkur“ eða „eytt“ þegar það á við.

Sláðu inn hluta af netfangi eða nafni í **Heimilisfang eða nafn** og veldu síðan **Fletta upp**. Þú getur þrengt listann frekar:

- **Staða**: aðgangar sem geta skráð sig inn, óvirkir aðgangar, aðgangar þar sem manneskjunni var eytt, eða aðgangar sem enginn er á.
- **Skráning**: síðustu 7 daga, 30 daga eða 12 mánuði.
- **Rofi**: aðgangar sem tiltekinn rofi er kveiktur fyrir.
- **Aðgangur**: hvernig aðgangurinn hefur alla vöruna. Þessi sía er fjarverandi á uppsetningu sem er rekin á eigin netþjóni, sem innheimtir hjá engum.

**Hreinsa** færir allan listann aftur. Veldu nafn til að opna aðganginn.

## Lestu síðu aðgangsins

**Aðgangurinn** sýnir hvenær hann var búinn til, hversu margar hvelfingar og tengiliði hann geymir og hvar hann keyrir. **Manneskjan** sýnir nafn hennar, netfang og hvort það er staðfest, hvernig hún skráir sig inn, hvort kveikt er á tveggja þátta auðkenningu og hvenær hún skráði sig síðast inn.

Á uppsetningu sem innheimtir hjá fólki bætir spjaldið **Greiðslur** við því sem aðgangurinn greiðir fyrir. Uppsetning sem er rekin á eigin netþjóni sýnir það ekki.

:::note
Uppsetning telst rekin á eigin netþjóni aðeins þegar kveikt er á `MONICA_SELF_HOSTED`, og sjálfgefið er slökkt. Þar til þú kveikir á henni mælir uppsetningin þín geymslu og sýnir greiðsluskjáina. Sjá @doc(hosting.configuration).
:::

Þegar aðgangurinn er þinn eigin segir tilkynning það. Þú getur breytt þínum eigin geymslumörkum og ævilöngum aðgangi, en þú getur ekki gert þig óvirkan eða eytt þér héðan.

## Breyttu geymslumörkum

Undir **Mörk og aðgangur** sýnir línan **Geymsla** hversu mikið aðgangurinn geymir og mörk hans ef hann hefur einhver.

::::steps
:::step title="Opnaðu eyðublaðið"
Veldu **Breyta mörkum**.
:::

:::step title="Sláðu inn mörkin"
Sláðu inn nýju mörkin í **Mörk í bætum**. Hafðu reitinn tóman fyrir engin mörk.
:::

:::step title="Vistaðu"
Veldu **Vista mörkin**.
:::
::::

Mörk undir því sem aðgangurinn geymir nú þegar eyða engu. Þau hafna næstu innsendingu þar til aðgangurinn er aftur undir mörkunum. @doc(reference.limits) telur upp mörkin sem aðgangur byrjar með.

Á uppsetningu sem er rekin á eigin netþjóni er enginn aðgangur mældur. Línan segir „engin mörk“ og þótt hnappurinn sé til staðar er tala sem þú vistar ekki notuð.

## Veittu eða dragðu til baka ævilangan aðgang

Ævilangur aðgangur gefur aðgangi alla vöruna, án greiðslu og án reiknings, rétt eins og einskiptiskaupin hefðu verið gerð.

Veldu **Veita ævilangan aðgang** í línunni **Ævilangur aðgangur** og síðan **Veita hann**. Hann tekur gildi strax.

Til að taka hann til baka skaltu velja **Draga ævilangan aðgang til baka** og síðan **Draga það til baka**. Aðgangurinn fer aftur á fríu leiðina. Ef aðgangurinn hafði verið keyptur helst pöntunin á skránni, merkt sem endurgreidd. Engu er eytt.

Á uppsetningu sem er rekin á eigin netþjóni gilda takmörk fríu leiðarinnar um engan, svo hnapparnir eru til staðar en veiting breytir engu fyrir manneskjuna.

## Gerðu aðgang óvirkan

Óvirkjun stöðvar manneskju í að nota Monicu án þess að eyða neinu. Notaðu hana þegar þú þarft að loka einhvern úti og vilt kannski hleypa viðkomandi inn aftur.

:::warning
Óvirkjun lokar manneskjuna úti strax, á hverju tæki og í gegnum hvern lykil. Engu er eytt og þú getur afturkallað hana hvenær sem er.
:::

Veldu **Gera aðgang óvirkan** undir **Gera þennan aðgang óvirkan** og síðan **Gera aðganginn óvirkan**. Frá þeirri stundu:

- Hún getur ekki skráð sig inn, hvort sem er með lykilorði, tengli sem er sendur í tölvupósti, aðgangslykli eða þjónustu eins og Google.
- Seta sem hún hefur opna stöðvast við næsta smell og sendir hana á innskráningarsíðuna.
- @doc(security.api-keys, "Búðu til API-lykil") hennar er hafnað. Það á líka við um tæki sem samstilla tengiliði yfir CardDAV, því þau nota API-lykil.
- @doc(security.assistants, "Stjórnaðu tengdum forritum") hennar og @doc(security.mobile-app, "símaforritinu") er hafnað.

Hvelfingar hennar, tengiliðir, API-lyklar og tengingar haldast allt þar sem þau eru. Ekkert þeirra er afturkallað.

Til að afturkalla það skaltu opna aðganginn, velja **Virkja aðgang aftur** og síðan **Virkja aðganginn aftur**. Hún getur skráð sig inn aftur og lyklar hennar og tengingar virka eins og áður.

## Kveiktu á rofa fyrir einn aðgang

Hlutinn **Eiginleikarofar** á síðu aðgangsins telur upp hvern rofa með **Kveikja** eða **Slökkva**. Rofi sem er breytt hér gildir um þennan aðgang einan, þar til einhver breytir honum fyrir alla aðganga. @doc(admin.flags) útskýrir til hvers rofar eru.

## Eyddu aðgangi

Eyðing fjarlægir aðganginn og allt í honum: hverja hvelfingu, hvern tengilið, hverja skrá sem hann geymdi, hvern API-lykil og hverja setu. Á uppsetningu sem innheimtir hjá fólki er áskrift í gangi stöðvuð fyrst og dagarnir sem þegar voru greiddir eru ekki endurgreiddir.

Þú getur eytt hvaða aðgangi sem er nema þínum eigin. Til að eyða þínum, sjá @doc(account.delete).

:::warning
Ekki er hægt að afturkalla eyðingu aðgangs. Ekkert er hægt að endurheimta eftir á, hvorki af þér né manneskjunni. Ef þú þarft aðeins að loka einhvern úti skaltu gera aðganginn óvirkan í staðinn.
:::

::::steps
:::step title="Opnaðu staðfestinguna"
Neðst á síðu aðgangsins, undir **Eyða þessum aðgangi**, skaltu velja **Eyða aðgangi**.
:::

:::step title="Sláðu inn netfangið"
Í **Netfang** skaltu slá inn netfang aðgangsins nákvæmlega eins og glugginn sýnir það, til dæmis `rachel.green@fortunata.example`. Há- og lágstafir skipta ekki máli. Þegar enginn er á aðganginum biður glugginn um **Aðgangsnúmer** í staðinn.
:::

:::step title="Staðfestu"
Veldu **Eyða aðganginum**. Listinn opnast aftur, með skilaboðunum „Aðganginum hefur verið eytt.“
:::
::::

Stjórnendaannállinn geymir númer aðgangsins og ekkert annað um hver átti hann. Ef eitthvað fer úrskeiðis, til dæmis næst ekki í Stripe til að stöðva áskriftina, er engu eytt og glugginn segir þér að reyna aftur.
