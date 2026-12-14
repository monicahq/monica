---
id: concepts.privacy
title: Hvað Monica geymir og hver getur séð það
description: Sjáðu hvað Monica geymir um þig og tengiliðina þína, hvað stjórnendur geta og geta ekki séð og hvað fer út af aðganginum þínum.
slug: personuvernd
section: adgangurinn-thinn-og-oryggi
last_updated: 2026-11-27
---

# Hvað Monica geymir og hver getur séð það

Hvað er geymt um þig og fólkið sem þú skráir, og hver kemst að því.

## Aðgangurinn þinn er aðeins þinn

Aðgangur geymir eina manneskju. Enginn annar skráir sig inn á hann og enginn gengur í hvelfingarnar þínar. Fólkinu sem þú skrifar um er aldrei sagt frá því og hefur engan aðgang að því sem þú skrifaðir. @doc(concepts.model) útskýrir hugmyndina.

## Hvað stjórnandi þinnar Monicu sér

Sérhver uppsetning Monicu, monicahq.com meðtalin, hefur stjórnendur sem sjá um hana: aðganga hennar, geymslu og stillingar. Skjáir þeirra sýna hvað aðgangur er, aldrei það sem er inni í hvelfingum hans:

- **Þeir sjá:** nafnið þitt og netfang, hvenær aðgangurinn var stofnaður og síðast skráð inn á hann, hvernig þú skráir þig inn og hvort kveikt er á tveggja þátta auðkenningu, hve margar hvelfingar og tengiliði þú átt og hve mikla geymslu þú notar.
- **Þeir sjá aldrei gegnum skjáina sína:** tengiliðina þína, það sem þú skrifaðir um þá, áminningarnar þínar eða skrárnar þínar.

Aðstoðarmaður sem er tengdur aðganginum þínum getur líka sent stjórnendum skýrslu um verkfæri sem virkaði ekki. Hann er beðinn um að sleppa upplýsingum úr hvelfingunum þínum, en hvað hann skrifar er undir aðstoðarmanninum komið. Sjá @doc(security.assistants).

Það sem stjórnandi gerir við aðgang, til dæmis að slökkva á honum, er skráð á nafn hans. Stjórnandi getur líka eytt aðgangi og öllu í honum, venjulega af því að eigandinn bað aðstoðina um það. Skráin um það geymir númer aðgangsins og ekkert annað um þig.

## Hvað fer út af aðganginum þínum, og aðeins þegar þú velur það

- **Deilitengill** sýnir einn tengilið, með því sem þú valdir, þeim sem á hann. @doc(sharing.what-a-link-shows) telur upp nákvæmlega hvað.
- **vCard-skrá** geymir einn tengilið, líka reiti sem eru merktir viðkvæmir. Sjá @doc(export.vcard).
- **API-lykill eða tengdur aðstoðarmaður** kemur fram fyrir þína hönd, með þínum aðgangi. Sjá @doc(integrations.overview).

## Reitir merktir viðkvæmir

Reitur sem er merktur viðkvæmur í sniðmáti er falinn á skjánum þar til þú sýnir hann. Hann er hafður utan við deilitengla nema þú takir hann með, utan við tengiliðaskrá símans nema lykillinn leyfi það og utan við dálka listans yfir fólk. Þetta er ekki lás: hver sem er skráður inn á aðganginn þinn getur sýnt hann.

## Hvernig leyndarmál eru geymd

- **Lykilorðið þitt** er geymt afbakað, svo ekki er hægt að lesa það til baka, ekki einu sinni af stjórnanda.
- **Tveggja þátta pörunin þín og endurheimtukóðar** eru geymd dulkóðuð.
- **Innskráningartenglar, deilitenglar og API-lyklar** eru geymdir afbakaðir. Þess vegna sýnir Monica hvern lykil og hvern deilitengil aðeins einu sinni.

## Hvað Monica skráir um þig

@doc(account.logs, "Annálarnir") þínir geyma sérhverja aðgerð á aðganginum þínum, með tíma hennar og netvistfangi, og afrit af hverjum tölvupósti sem þér var sendur, án tengla hans. Þú getur lesið þá hvenær sem er. Þeim er eytt með aðganginum þínum.

## Hver ber ábyrgðina

Á monicahq.com rekum við þjónustuna og [skilmálar](https://monicahq.com/terms) okkar og [persónuverndarstefna](https://monicahq.com/privacy) gilda. Í uppsetningu sem einhver rekur á eigin netþjóni heldur sá á gögnunum þínum og ákveður hvernig þau eru geymd og afrituð.
