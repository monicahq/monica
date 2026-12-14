---
id: customise.possession-maintenance
title: Kirjaa omaisuuserälle tehty työ
description: Kirjaa omaisuuserälle tehty työ, yksi merkintä työtä kohden, ja katso, milloin seuraava on määrä tehdä.
slug: kirjaa-omaisuuserale-tehty-tyo
section: mallit-ja-mukauttaminen
last_updated: 2026-11-20
---

# Kirjaa omaisuuserälle tehty työ

Huoltomerkintä kertoo, mitä työtä jollekin @doc(customise.possessions, "omaisuuserälle") tehtiin, kuka sen teki ja milloin se pitäisi tehdä uudelleen. Jokainen merkintä on yksi työ yhdelle kappaleelle: tarkastus, puhdistus, korjaus, entisöinti. Merkintöjen luettelo on historia siitä, miten omaisuuserästä on pidetty huolta.

Rachel Green vie isoäitinsä kellon kelloseppälle huoltoon 12. maaliskuuta 2026 hintaan 40 dollaria. Se meni sisään kunnossa **Kulunut** ja palasi kunnossa **Kuin uusi**, ja kelloseppä pyytää nähdä sen uudelleen vuoden päästä. Rachel lisää yhden huoltomerkinnän tälle työlle. Kun kello menee takaisin ensi vuonna, hän lisää toisen.

Avaa omaisuuserä ja valitse osioidensa luettelosta **Huolto**, joka on osioiden **Alkuperä** ja **Lainat** välissä. Sen vieressä oleva luku kertoo, kuinka monta merkintää siinä on.

## Mitä merkintä sisältää

- **Tyyppi**: minkälainen työ oli. Valitse jokin vaihtoehdoista **Tarkastus**, **Puhdistus**, **Määräaikaishuolto**, **Korjaus**, **Entisöinti**, **Osan vaihto**, **Konservointi** tai **Muu**. Jokaisella tyypillä on oma värinsä luettelossa.
- **Otsikko**: mitä tehtiin, muutamalla sanalla, esimerkiksi `Vuosihuolto` tai `Uusi ranneke`.
- **Tekijä**: työn tehnyt henkilö tai verstas, kirjoitettuna tekstinä.
- **Tehty**: päivä, jona työ tehtiin. Se ei voi olla tulevaisuudessa.
- **Kustannus** ja **Valuutta**: mitä työ maksoi. Kustannus tarvitsee valuutan, eikä se voi olla alle nollan.
- **Kunto ennen** ja **Kunto jälkeen**: tila, jossa omaisuuserä oli ennen työtä ja sen jälkeen. Yhdessä ne näyttävät, mitä työ muutti.
- **Seuraava eräpäivä**: päivä, jona työ pitäisi tehdä uudelleen. Se ei voi olla ennen päivää, jona työ tehtiin.
- **Kuvaus**: mitä löydettiin ja mitä tehtiin, niin yksityiskohtaisesti kuin haluat.

Kunnot ovat tilisi kuntoja, luetteloituna siinä järjestyksessä, jonka annoit kohdassa @doc(customise.possession-conditions, "Omaisuuden kunnot"). Nimeä kunto siellä uudelleen, niin jokainen merkintä näyttää uuden nimen. Poista yksi, niin sen nimenneet merkinnät näyttävät sillä puolella **Ei kirjattu**.

Kustannus säilyy vain merkinnässä. Sitä ei lasketa omaisuuserän @doc(customise.possession-transactions, "transaktioihin") eikä sen ilmoitettuun arvoon, eikä sitä koskaan muunneta toiseen valuuttaan. Jos haluat rahan näkyvän transaktioiden joukossa, kirjaa myös transaktio.

## Lisää merkintä

::::steps
:::step title="Avaa lomake"
Valitse kohdassa **Huolto** **Huoltomerkintä**. Lomake **Uusi huoltomerkintä** avautuu luettelon yläpuolelle.

::screenshot{label="Kihlasormuksen Huolto-sivu, jossa Huoltomerkintä-painike ja luettelossa puhdistus ja koristekiinnikkeiden tarkastus" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Kerro, mitä tehtiin"
Valitse **Tyyppi**, kirjoita **Otsikko** ja syötä päivä, jona se **Tehty**.
:::

:::step title="Lisää tietämäsi tiedot"
Täytä **Tekijä**, **Kustannus** ja sen **Valuutta**, **Kunto ennen** ja **Kunto jälkeen**, päivä, jona työ on **Seuraava eräpäivä**, sekä **Kuvaus**, jos tiedät ne.

::screenshot{label="Huoltomerkinnän lomake täytettynä kihlasormuksen puhdistuksella ja koristekiinnikkeiden tarkastuksella, kustannuksineen, kuntoineen ja seuraavine eräpäivineen" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Tallenna se"
Valitse **Lisää merkintä**. Merkintä liittyy luetteloon, ja **Huolto**-osion vieressä oleva luku päivittyy.
:::
::::

Tyyppi, otsikko ja tekopäivä ovat pakollisia. Kaiken muun voi jättää tyhjäksi ja lisätä myöhemmin.

## Lue luettelo

Viimeisin työ tulee ensin. Kun kaksi työtä tehtiin samana päivänä, viimeksi lisäämäsi tulee ensin.

Jokainen merkintä kertoo tyyppinsä, otsikkonsa, kustannuksensa (tai **Ei kustannusta**), kuka sen teki, päivän, jona se tehtiin, kunnon ennen ja jälkeen (esimerkiksi **Kulunut → Kuin uusi**), päivän, jona se on seuraavaksi määrä tehdä (tai **Ei aikataulutettu**), ja kuvauksensa.

## Kun työ on myöhässä

Viimeisin merkintä saa **Myöhässä**-merkin, kun sen seuraava eräpäivä on ohitettu. Tämän päivän eräpäivä ei ole myöhässä ennen huomista.

Vain viimeisin merkintä voi olla myöhässä. Myöhempi työ korvaa aiemman aikataulun: jos kellon huolto oli määrä tehdä helmikuussa ja Rachel huollatti sen maaliskuussa, helmikuun päivällä ei ole enää merkitystä, ja vain maaliskuussa asetettu päivä lasketaan.

## Korjaa tai poista merkintä

Jokainen työ on oma merkintänsä. Kun työ tehdään uudelleen, lisää uusi merkintä vanhan muokkaamisen sijaan, jotta historia pysyy kokonaisena.

Jos haluat korjata virheen, valitse merkinnän kohdalla **Muokkaa**. Lomake **Muokkaa huoltomerkintää** avautuu täytettynä. Muuta tarvittava ja valitse **Tallenna muutokset**. Luettelon järjestys ja **Myöhässä**-merkki seuraavat muutosta.

:::warning
Merkinnän poistoa ei voi perua, ja huoltohistoria menettää sen työn.
:::

Valitse **Poista**, lue varoitus ja valitse sitten **Poista** uudelleen tai **Säilytä se** jättääksesi sen ennalleen. Omaisuuserän poistaminen poistaa sen huoltomerkinnät mukanaan.

## Mitä ei vielä ole

Asiakirjoja, kuten verstaan laskua tai todistusta, ei voi vielä liittää huoltomerkintään. Kirjoita niistä olennainen kuvaukseen toistaiseksi.

## API:n tai avustajan kautta

Huoltomerkintöjä voi myös luetteloida, lisätä, muuttaa ja poistaa [API-ohjeen](/docs/api) kautta ja avustajalla, joka on yhdistetty [MCP-oppaan](/docs/mcp) mukaisesti.
