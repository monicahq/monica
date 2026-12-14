---
id: customise.possession-transactions
title: Kirjaa, mikä vaihtoi omistajaa
description: Kirjaa jokainen kerta, kun raha tai omistus vaihtoi omistajaa omaisuuserän kohdalla, ja katso, miten sen hankinta luetaan niistä.
slug: kirjaa-mika-vaihtoi-omistajaa
section: mallit-ja-mukauttaminen
last_updated: 2026-11-20
---

# Kirjaa, mikä vaihtoi omistajaa

Transaktio on hetki, jolloin raha tai omistus vaihtoi omistajaa jonkin @doc(customise.possessions, "omaisuuserän") kohdalla: päivä, jona ostit sen, maksamasi toimituskulut, perintö, joka toi sen sinulle, myynti, joka vei sen pois.

Monica Geller osti yleiskoneen 299 dollarilla sekä 24 dollarin verolla, maksoi 15 dollaria sen toimittamisesta ja maksoi myöhemmin 40 dollarin korjausmaksun. Transaktioina kirjattuna omaisuuserän sivu kertoo hänelle, milloin hän sai sen, mitä se maksoi ja mitä se on maksanut sen jälkeen.

Avaa omaisuuserä ja valitse osioidensa luettelosta **Transaktiot**. Sen vieressä oleva luku kertoo, kuinka monta niitä on.

## Miksi sillä on merkitystä

Ensimmäinen osto, vaihto, saatu lahja tai perintö on omaisuuserän **hankinta**. Osion yläosa lukee sen takaisin:

- **Hankittu**: päivä sekä miten ja keneltä.
- **Hankintahinta**: sen transaktion yhteissumma sen valuutassa.
- **Kulut sen jälkeen**: maksut, verot, toimituskulut ja muu siitä päivästä alkaen käytetty raha, miinus mahdolliset hyvitykset.

Mitään ei kopioida omaisuuserälle itselleen, joten transaktion korjaaminen korjaa kaikki kolme. Omaisuuserän **Yleiskatsaus** lukee sen **Hankittu**- ja **Keneltä**-rivit samasta transaktiosta.

Summia ei koskaan muunneta. Hankinnasta poikkeavassa valuutassa olevat kulut jätetään pois kohdasta **Kulut sen jälkeen**, ja sen alla oleva rivi kertoo, kuinka monta jätettiin pois.

## Kirjaa transaktio

::::steps
:::step title="Avaa lomake"
Valitse kohdassa **Transaktiot** **Lisää tapahtuma**.

::screenshot{label="Kihlasormuksen Transaktiot-sivu, jossa Lisää tapahtuma -painike ja luettelossa Tiffanyn osto" src="1-possessions.transactions.index.webp"}
:::

:::step title="Kerro, mitä tapahtui"
Valitse **Tyyppi**. Osto, myynti, vaihto, saatu lahja, annettu lahja ja perintö vaihtavat omistajaa. Hyvitys, maksu, vero, toimituskulu ja muu siirtävät vain rahaa. Seuraava kenttä saa siihen sopivan nimen, esimerkiksi **Myyjä** ostolle.
:::

:::step title="Syötä luvut"
Täytä tietämäsi **Summa**, **Vero**, **Maksut** ja **Toimitus** ja valitse **Valuutta**, jossa ne ovat. Alla oleva rivi laskee ne yhteen kirjoittaessasi. Täytä **Yhteensä** vain, jos todellinen yhteissumma poikkeaa tästä summasta.
:::

:::step title="Tallenna se"
Lisää halutessasi päivämäärä, viitenumero, linkki, josta se voidaan tarkistaa, tai muistiinpano ja valitse sitten **Lisää tapahtuma**.
:::
::::

Vain tyyppi on pakollinen, sekä valuutta, kun syötät luvun. Perintö, jonka muistat ilman päivämäärää tai hintaa, kannattaa silti kirjata: se näkyy muodossa **Päivämäärä tuntematon** ja lasketaan vanhimmaksi.

## Lue luettelo

Luettelo näyttää uusimman transaktion ensin. **Omistajanvaihdokset** näyttää ostot, myynnit, lahjat, vaihdot ja perinnöt. **Kaikki tapahtumat** lisää maksut, verot, toimituskulut ja hyvitykset. Jokainen transaktio kertoo yhteissumman ja miten siihen päästiin, neljä lukuaan, muistiinpanonsa, viitteensä ja linkkinsä sekä sen, milloin se lisättiin ja viimeksi muutettiin. Hankinnalla on **Hankinta**-merkki.

## Säilytä lasku tai kuitti

Valitse tiedosto kohdasta **Lasku tai kuitti** lisätessäsi transaktiota tai kohdasta **Liitä lasku tai kuitti** jo kirjatulla transaktiolla ja valitse sitten **Liitä**. Jokaisesta asiakirjasta näkyvät sen nimi, laji ja koko, ja se aukeaa, kun valitset sen. Asiakirja kuluttaa tilisi tallennustilaa.

Jos haluat poistaa asiakirjan, valitse sen vieressä **Poista** ja vahvista. Transaktion poistaminen poistaa sen asiakirjat mukanaan.

## Korjaa tai poista transaktio

Valitse transaktion kohdalla **Muokkaa** avataksesi sen lomakkeessa, muuta tarvittava ja valitse **Tallenna muutokset**.

:::warning
Transaktion poistoa ei voi perua. Kun poistettu oli hankinta, sen paikan ottaa seuraavaksi aikaisin osto, vaihto, saatu lahja tai perintö, ja varoitus nimeää sen ennen kuin vahvistat.
:::

Valitse **Poista**, lue varoitus ja valitse sitten **Poista** uudelleen tai **Säilytä se** jättääksesi sen ennalleen. Omaisuuserän poistaminen poistaa sen transaktiot mukanaan. Poistettuun transaktioon linkitetty @doc(customise.possession-provenance, "alkuperätapahtuma") säilyy ilman linkkiä.

## Ennen transaktioita kirjatut omaisuuserät

Aiemmin ostetuksi, lahjaksi, perityksi tai itse tehdyksi kirjattu omaisuuserä sisältää yhden sen kertovan transaktion sen kantamalla päivämäärällä ja sen henkilön nimellä, jolta se tuli. Siinä ei ole lukuja, koska niitä ei kirjattu: muokkaa sitä lisätäksesi hinnan.

## API:n tai avustajan kautta

Transaktioita voi myös luetteloida, kirjata, muuttaa ja poistaa sekä niiden asiakirjoja liittää ja poistaa [API-ohjeen](/docs/api) kautta ja avustajalla, joka on yhdistetty [MCP-oppaan](/docs/mcp) mukaisesti.
