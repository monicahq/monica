---
id: customise.possession-provenance
title: Kirjaa, mistä omaisuuserä on peräisin
description: Kirjaa, missä omaisuuserä on tehty, kuka sitä on omistanut tai pitänyt hallussaan ja mikä sen todistaa, tapahtumajärjestyksessä.
slug: kirjaa-mista-omaisuusera-on-perasin
section: mallit-ja-mukauttaminen
last_updated: 2026-11-20
---

# Kirjaa, mistä omaisuuserä on peräisin

Jonkin @doc(customise.possessions, "omaisuuserän") alkuperä on sen tarina: missä se on tehty, kuka sitä on omistanut, kuka on pitänyt sitä hallussaan hetken ja mikä sen todistaa. Jokainen tarinan hetki on tapahtuma, ja tapahtumat luetaan niiden tapahtumisjärjestyksessä.

Monica Gellerillä on isoäitinsä sormus. Se tehtiin New Yorkissa noin vuonna 1940, hänen isoäitinsä jätti sen hänen äidilleen vuonna 1985, ja hänen äitinsä antoi sen hänelle häälahjaksi vuonna 2001. Kultaseppä todisti sen aidoksi vuonna 2026. Se on neljä tapahtumaa: alkuperä, perintö, lahja ja aitouden todistus.

Avaa omaisuuserä ja valitse osioidensa luettelosta **Alkuperä**. Sen vieressä oleva luku kertoo, kuinka monta tapahtumaa siinä on.

## Mikä kuuluu tähän ja mikä ei

Alkuperä kirjaa, kuka omaisuuserää piti hallussaan ja mistä se tiedetään. Siinä ei ole rahaa. Kun hetkestä aiheutui kustannus, kuten ostosta, kirjaa hinta @doc(customise.possession-transactions, "transaktiona") ja linkitä tapahtuma siihen. Tapahtuma näyttää silloin transaktion yhteissumman, eikä hintaa kirjoiteta koskaan kahdesti.

Käytä tapahtumaa kaikelle, mikä kertoo tarinaa: alkuperä, osto, lahja, perintö, myynti, jakso jonkun toisen luona, katoaminen ja löytyminen, todistus, näyttely, maininta luettelossa.

## Lue tarina

Osion yläosa tiivistää tapahtumat:

- **Alkuperä**: missä omaisuuserä on tehty, luettuna sen alkuperätapahtumasta, päivämäärineen ja tietona siitä, onko se vahvistettu.
- **Omistusketju**: kuinka monta omistajaa tunnetaan, nimettyinä järjestyksessä. Ne tulevat omistustapahtumien kohdasta **Kenelle**.
- **Vahvistettu**: kuinka monta tapahtumaa on tuettu merkinnällä ja kuinka moni nojaa pelkkään muistiin.

Tapahtumat seuraavat vanhin ensin. Tapahtuma, jonka päivämäärä on tuntematon, tulee viimeiseksi. Jokainen kertoo päivämääränsä, tyyppinsä, onko se vahvistettu, otsikkonsa, keneltä ja kenelle se siirtyi ja missä sekä kuvauksensa, viitteensä ja lähdelinkkinsä, kun niitä on. Linkitetty tapahtuma näyttää myös transaktionsa ja sen hinnan. Valitse se avataksesi **Transaktiot**.

Valitse luettelon yläpuolelta **Kaikki tapahtumat**, **Omistus**, **Hallussapito** tai **Aitous** nähdäksesi yhden lajin kerrallaan.

## Lisää tapahtuma

::::steps
:::step title="Avaa lomake"
Valitse kohdassa **Alkuperä** **Lisää tapahtuma**.

::screenshot{label="Kihlasormuksen Alkuperä-sivu, jossa Lisää tapahtuma -painike ja kolme tapahtumaa luettelossa" src="1-possessions.provenance.index.webp"}
:::

:::step title="Kerro, mitä tapahtui"
Valitse **Tyyppi** ja anna sille halutessasi **Otsikko**. Tyhjänä tapahtuma saa tyyppinsä nimen.
:::

:::step title="Kerro milloin, niin tarkasti kuin tiedät"
Valitse **Päivämäärän tarkkuus**: tarkka päivämäärä, kuukausi ja vuosi, vuosi, noin vuosi tai tuntematon. Päivämääräkenttä muuttuu sen mukaan, ja noin vuoden mittainen tapahtuma näkyy muodossa ”Noin 1940”.

::screenshot{label="Alkuperätapahtuman lomake täytettynä kihlasormuksen alkuperällä, käsin asetettuna New Yorkiin noin vuoteen 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Kerro kuka ja missä"
Täytä **Keneltä**, **Kenelle** ja **Sijainti**, kuvaus siitä, mitä tapahtui ja miten se tiedetään, viitenumero ja lähdelinkki.
:::

:::step title="Linkitä ja tallenna se"
Valitse **Linkitetty transaktio**, kun hetki maksoi jotain, rastita **Tämä tapahtuma on vahvistettu**, kun asiakirja, merkintä tai asiantuntija vahvistaa sen, ja valitse sitten **Lisää tapahtuma**.
:::
::::

Vain tyyppi ja päivämäärän tarkkuus ovat pakollisia. Pelkkä perhemuisto jää vahvistamattomaksi: rastita ruutu, kun merkintä tukee sitä.

## Muuta tai poista tapahtuma

Valitse tapahtuman kohdalla **Muokkaa** korjataksesi sen. Se siirtyy uuteen paikkaansa luettelossa, kun sen päivämäärä muuttuu.

Valitse **Poista** poistaaksesi erehdyksessä kirjatun tapahtuman. Transaktio, johon se on linkitetty, säilyy kohdassa **Transaktiot**.

:::warning
Tapahtuman poistoa ei voi perua.
:::

Valitse **Poista** uudelleen vahvistaaksesi tai **Säilytä se** jättääksesi sen ennalleen. Transaktion poistaminen säilyttää siihen linkitetyt tapahtumat ilman linkkiä. Omaisuuserän poistaminen poistaa sen tapahtumat mukanaan.

## API:n tai avustajan kautta

Tapahtumia voi myös luetteloida, kirjata, muuttaa ja poistaa [API-ohjeen](/docs/api) kautta ja avustajalla, joka on yhdistetty [MCP-oppaan](/docs/mcp) mukaisesti.
