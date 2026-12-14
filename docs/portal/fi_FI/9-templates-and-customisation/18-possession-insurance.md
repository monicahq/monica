---
id: customise.possession-insurance
title: Kirjaa, miten omaisuuserä on vakuutettu
description: Kirjaa, kuka omaisuuserän vakuuttaa, kuinka suurella summalla ja mihin asti, yksi merkintä vakuutuskautta kohden.
slug: kirjaa-miten-omaisuusera-on-vakuutettu
section: mallit-ja-mukauttaminen
last_updated: 2026-11-20
---

# Kirjaa, miten omaisuuserä on vakuutettu

Vakuutusmerkintä kertoo, kuka vakuuttaa jonkin @doc(customise.possessions, "omaisuuserän"), kuinka suurella summalla ja mihin asti. Jokainen merkintä kattaa yhden vakuutuskauden, joten merkintöjen luettelo on historia siitä, miten omaisuuserä on ollut katettu.

Monica Geller vakuuttaa isoäitinsä sormuksen kotivakuutuksellaan 1 900 dollarilla, eriteltynä erikseen, 1. tammikuuta 2027 asti. Kun vakuutus uusiutuu uudella arvolla, hän lisää uuden merkinnän ja merkitsee vanhan päättyneeksi.

Avaa omaisuuserä ja valitse osioidensa luettelosta **Vakuutus**, heti **Transaktiot**-osion alta. Sen vieressä oleva luku kertoo, kuinka monta merkintää siinä on.

## Miksi sillä on merkitystä

Osion yläosa lukee suojan takaisin:

- **Tällä hetkellä vakuutettu**: voimassa olevan merkinnän vakuutusmäärä, vakuutusyhtiö ja se, onko omaisuuserä eritelty erikseen vai kodin yleisen irtaimiston alla.
- **Nykyinen arvioitu arvo**: omaisuuserän viimeisin @doc(customise.possession-valuations, "arviointi") tai sen ilmoitettu arvo, jos arviointia ei ole, ja miten se vertautuu vakuutusmäärään.
- **Seuraava uusiminen**: päivä, jona voimassa oleva merkintä päättyy tai uusiutuu, ja kuinka kaukana se on.

Kun omaisuuserä on vakuutettu pienemmällä summalla kuin tämä arvo, varoitus kertoo, kuinka paljon pienemmällä, ja ehdottaa pyytämään vakuutusyhtiötä päivittämään vakuutusmäärä ennen uusimista. Kaksi arvoa verrataan vain, kun ne ovat samassa valuutassa. Mitään ei koskaan muunneta.

Omaisuuserän **Yleiskatsaus** lukee sen **Vakuutettu**-rivin samasta merkinnästä.

## Lisää merkintä

::::steps
:::step title="Avaa lomake"
Valitse kohdassa **Vakuutus** **Lisää vakuutusmerkintä**.

::screenshot{label="Kihlasormuksen Vakuutus-sivu, jossa Lisää vakuutusmerkintä -painike ja luettelossa Chubbin vakuutus" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Nimeä vakuutusyhtiö ja tila"
Kirjoita **Vakuutusyhtiö** ja valitse **Tila**: voimassa, odottaa, päättynyt tai peruttu. Tila on se, jonka valitset. Se ei muutu itsestään, kun päättymispäivä ohitetaan.
:::

:::step title="Syötä arvo ja päivämäärät"
Täytä **Vakuutusmäärä** ja sen **Valuutta** sekä **Omavastuu**, jos sellainen on. Lisää päivä, jona kausi **Alkaa**, ja päivä, jona se **Päättyy tai uusiutuu**, tai jätä loppu tyhjäksi vakuutukselle, jolla ei ole päättymispäivää.

::screenshot{label="Vakuutusmerkinnän lomake täytettynä kihlasormuksen Chubb-vakuutuksella, sen vakuutusmäärällä, valuutalla, omavastuulla ja alkamispäivällä" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Tallenna se"
Rastita **Eritelty erikseen vakuutuskirjassa**, kun vakuutuskirja mainitsee tämän omaisuuserän. Lisää halutessasi vakuutusnumero, mitä se kattaa, kenelle soittaa vakuutusyhtiössä tai muistiinpano ja valitse sitten **Lisää merkintä**.
:::
::::

Vakuutusyhtiö, tila sekä vakuutusmäärä valuuttoineen ovat pakollisia.

## Lue luettelo

Voimassa olevat merkinnät tulevat ensin, sitten odottavat, päättyneet ja perutut, kunkin sisällä viimeisin alkamispäivä ensin. Jokainen merkintä kertoo vakuutusyhtiönsä ja tilansa, mitä se kattaa, vakuutusmääränsä, vakuutusnumeronsa, kautensa, omavastuunsa, onko se eritelty erikseen, kenelle soittaa, muistiinpanonsa sekä milloin se lisättiin ja viimeksi muutettiin.

## Korjaa tai poista merkintä

Kun vakuutus uusiutuu uudella vakuutusmäärällä tai vaihdat vakuutusyhtiötä, lisää uusi merkintä vanhan muokkaamisen sijaan. Valitse **Muokkaa** korjataksesi virheen merkinnässä, muuta tarvittava ja valitse **Tallenna muutokset**. Muihin merkintöihin ei kosketa.

:::warning
Merkinnän poistoa ei voi perua, ja suojan historia menettää sen vakuutuskauden.
:::

Valitse **Poista**, lue varoitus ja valitse sitten **Poista** uudelleen tai **Säilytä se** jättääksesi sen ennalleen. Omaisuuserän poistaminen poistaa sen vakuutusmerkinnät mukanaan.

## API:n tai avustajan kautta

Vakuutusmerkintöjä voi myös luetteloida, lisätä, muuttaa ja poistaa [API-ohjeen](/docs/api) kautta ja avustajalla, joka on yhdistetty [MCP-oppaan](/docs/mcp) mukaisesti.
