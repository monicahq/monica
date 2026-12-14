---
id: customise.possession-valuations
title: Kirjaa, minkä arvoinen omaisuuserä on
description: Kirjaa arvioita omaisuuserän arvosta, kukin omalla päivämäärällään, ja katso, miten sen arvo on muuttunut vuosien varrella.
slug: kirjaa-minka-arvoinen-omaisuusera-on
section: mallit-ja-mukauttaminen
last_updated: 2026-11-20
---

# Kirjaa, minkä arvoinen omaisuuserä on

Arviointi kertoo, minkä arvoinen jokin @doc(customise.possessions, "omaisuuserä") oli tiettynä päivänä ja mistä luku tulee: oma arviosi, asiantuntija-arvio, vakuutusilmoitus, huutokauppatulos, vertailuilmoitus tai saamasi tarjous. Päivämäärältään viimeisin arviointi on se, minkä arvoinen omaisuuserä on nyt.

Monica Geller arvioi isoäitinsä sormuksen 1 500 dollarin arvoiseksi vuonna 2019 samanlaisten sormusten ilmoitusten perusteella. Maaliskuussa 2026 kultaseppä arvioi sen 2 100 dollarin arvoiseksi. Hän kirjaa molemmat, ja asiantuntija-arviosta tulee sormuksen nykyinen arvo.

Avaa omaisuuserä ja valitse osioidensa luettelosta **Arvioinnit**. Sen vieressä oleva luku kertoo, kuinka monta arviointia siinä on.

## Miksi arviointeja ei koskaan muokata

Jokainen arviointi säilytetään täsmälleen sellaisena kuin kirjasit sen, joten luettelo näyttää, miten arvo on muuttunut vuosien varrella. Jos haluat korjata luvun, kirjaa uusi arviointi vanhan muuttamisen sijaan. Nykyistä aiemmin päivätty arviointi menee historiaan, ja nykyinen arvo pysyy paikallaan.

Käytä arviointia aina, kun joku antaa omaisuuserälle luvun. **Ilmoitettu arvo**, jonka annat omaisuuserää lisätessäsi, on summa, jonka sen korvaaminen maksaisi. Kun omaisuuserällä on arviointi, arviointi korvaa sen kaikkialla, missä nykyinen arvo näytetään.

## Lue, mikä sen arvo on

Osion yläosa lukee arvon takaisin:

- **Nykyinen arvo**: viimeisimmän arvioinnin summa tyyppineen ja päivämäärineen.
- **Muutos edelliseen verrattuna**: kuinka paljon se nousi tai laski edellisestä arvioinnista.
- **Vakuutettu määrällä**: mitä sen voimassa oleva @doc(customise.possession-insurance, "vakuutusmerkintä") kattaa. Kun se on pienempi kuin nykyinen arvo, siinä kerrotaan, kuinka paljon pienempi.

Kaksi summaa verrataan vain, kun ne ovat samassa valuutassa. Mitään ei koskaan muunneta.

Omaisuuserän **Yleiskatsaus** näyttää saman nykyisen arvon, sen lähteen ja muutoksen sekä linkin uuden kirjaamiseen. **Vakuutus**-osio vertaa siihen myös vakuutusmäärää.

## Kirjaa arviointi

::::steps
:::step title="Avaa lomake"
Valitse kohdassa **Arvioinnit** **Kirjaa arviointi**. Voit myös valita **Kirjaa arviointi** **Muokkaa**-painikkeen vieressä olevasta valikosta omaisuuserän yläosassa.

::screenshot{label="Kihlasormuksen Arvioinnit-sivu, jossa Kirjaa arviointi -painike ja kolmen arvioinnin historia" src="1-possessions.valuations.index.webp"}
:::

:::step title="Kerro, mistä luku tulee"
Valitse **Tyyppi**, **Päivämäärä**, jota luku koskee, ja **Varmuus**, jos tiedät, kuinka varma se on: varma, todennäköinen tai epävarma.
:::

:::step title="Syötä summa"
Täytä **Summa** ja sen **Valuutta**. Niiden alla oleva rivi kertoo, mitä arviointi muuttaa: tuleeko siitä nykyinen arvo ja kuinka paljon se siirtää sitä.
:::

:::step title="Tallenna se"
Lisää halutessasi, kuka antoi luvun, miten, viitenumero, linkki, josta se voidaan tarkistaa, muistiinpano tai todistus tai ilmoitus ja valitse sitten **Lisää arviointi**.
:::
::::

Tyyppi, päivämäärä, summa ja sen valuutta ovat pakollisia.

## Lue historia

Arvioinnit luetteloidaan uusin ensin, ja nykyisen arvon antava on merkitty **Nykyinen arvo**. Jokainen kertoo tyyppinsä, päivämääränsä, antajansa, summansa ja miten se muuttui edellisestä, sitten varmuutensa, menetelmänsä, viitteensä, lähdelinkkinsä, muistiinpanonsa ja siihen liitetyt asiakirjat.

## Poista arviointi

Poista arviointi vain, kun se on kirjattu erehdyksessä, esimerkiksi kahdesti syötetty. Valitse **Poista**, ja varoitus kertoo, miksi nykyinen arvo muuttuu, kun se on poissa.

:::warning
Arvioinnin poistoa ei voi perua, ja siihen liitetyt asiakirjat poistuvat sen mukana.
:::

Valitse **Poista** uudelleen vahvistaaksesi tai **Säilytä se** jättääksesi sen ennalleen. Omaisuuserän poistaminen poistaa sen arvioinnit mukanaan.

## API:n tai avustajan kautta

Arviointeja voi myös luetteloida, kirjata ja poistaa [API-ohjeen](/docs/api) kautta ja avustajalla, joka on yhdistetty [MCP-oppaan](/docs/mcp) mukaisesti.
