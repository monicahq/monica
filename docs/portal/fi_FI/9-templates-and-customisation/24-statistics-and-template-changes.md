---
id: templates.change-many
title: Katso, miten tietueesi käyttävät malleja, ja muuta monta kerralla
description: Laske holvin ihmiset, eläimet tai muut tietueet mallin ja version mukaan, katso, mitkä kentät on täytetty, ja siirrä monta tietuetta toiseen malliin kerralla.
slug: tilastot-ja-mallien-vaihdot
section: mallit-ja-mukauttaminen
last_updated: 2026-11-25
---

# Katso, miten tietueesi käyttävät malleja, ja muuta monta kerralla

Jokainen holvin ihminen, eläin tai muu tietue noudattaa mallia ja sen tarkkaa versiota. Ajan mittaan holvin tietueet jakautuvat usealle mallille ja usealle versiolle. **Tilastot**-sivu näyttää tämän jakauman yhdellä silmäyksellä, kertoo, mitkä kentät ihmiset todella täyttävät, ja antaa siirtää monta tietuetta toiseen malliin yhdellä päätöksellä.

Jos et ole vielä tutustunut malleihin, @doc(templates.introduction) selittää, mitä ne ovat, ja @doc(templates.versions) selittää, miksi tietue pysyy versiossa, jolla se tehtiin.

## Avaa tilastot

Jokaisen tietueluettelon lisäyspainikkeen vieressä on **Tilastot**-painike: **Lisää joku** ihmisten luettelossa, **Lisää eläin** eläinten luettelossa ja niin edelleen jokaiselle luomallesi tietuelajille. Kapealla näytöllä painike siirtyy luettelon yläosan valikkoon.

Sivu laskee kaikki kyseisen lajin tietueet siinä holvissa, jossa olet. Luettelossa tekemäsi haku, suodatin tai valitsemasi sivu ei muuta lukuja. Otsikon alla oleva rivi, esimerkiksi **Perheholvi · Arkistoimattomat eläimet**, muistuttaa, mitä lasketaan.

## Mitä sivu näyttää

### Yleiskatsaus

Yläosan luvut:

- **Tietueiden määrä**, esimerkiksi **Eläimet 18**. Arkistoidut tietueet eivät ole mukana.
- **Käytössä olevat mallit**: kuinka monta mallia vähintään yksi näistä tietueista noudattaa.
- **Vanhemmilla versioilla**: kuinka moni tietue noudattaa mallinsa muuta versiota kuin sitä, jonka se nyt julkaisee. Tämä luku piilotetaan, kun se on nolla.
- **Arkistoitu**, esimerkiksi **Arkistoidut eläimet 2**. Arkistoidut tietueet lasketaan tässä eikä missään muualla.

Ihmisille näkyy myös luku **Puutteelliset yhteystiedot**. Puutteelliset yhteystiedot lasketaan kokonaismäärään, näytetään erikseen ja jätetään pois kenttien täyttöasteesta, koska niitä ei ole vielä täytetty.

### Mallit

Yksi rivi kyseisen lajin jokaista mallia kohden:

- mallin nimi, merkittynä **Oletus**, kun tämän lajin uudet tietueet aloittavat siitä tässä holvissa, ja **Ei käytössä**, kun se on poistettu käytöstä mutta jotkin tietueet vielä noudattavat sitä;
- kuinka moni tietue noudattaa sitä ja niiden osuus kokonaismäärästä, esimerkiksi **14 eläintä · 78 %**;
- versiot, joilla nämä tietueet ovat, esimerkiksi **v3 · 11 tietuetta** ja **v2 · 3 tietuetta**.

Valitse versio avataksesi luettelon suodatettuna kyseisellä mallilla ja versiolla. Valitse **Näytä 14 eläintä** avataksesi luettelon suodatettuna pelkällä mallilla. Luettelo näyttää suodattimet yläosassa, esimerkiksi **Malli: Lemmikki** ja **Versio: v2**. Poista yksi valitsemalla se tai valitse **Tyhjennä suodattimet**.

Malli, jota kukaan ei noudata, saa silti rivinsä arvolla **0**, joten näet, että se on tarjolla.

### Kenttien täyttöaste

Valitse malli ja halutessasi yksi sen versioista. Monica luettelee kyseisen mallin jokaisen kentän osioittain, sekä sen, kuinka moni tietue täyttää sen, esimerkiksi **Mikrosirun numero: 5 / 11 · 45 %**.

- Toinen luku laskee tietueet, joille kenttä tarjotaan. Versiossa 3 lisätty kenttä tarjotaan vain versiolla 3 oleville tietueille, ja Monica kertoo sen alla **Saatavilla versiosta v3**.
- Tietue lasketaan kerran kenttää kohden, vaikka siinä olisi useita arvoja.
- Aiemman mallinvaihdon sivuun laittamaa arvoa ei lasketa.
- Valitse **Pienin täyttöaste ensin** nähdäksesi laiminlyödyt kentät ylhäällä tai **Lomakkeen järjestys** lukeaksesi ne siinä järjestyksessä kuin lomake ne näyttää.

Kun kukaan ei noudata valitsemaasi mallia, Monica kertoo: **Mikään tietue ei vielä käytä tätä mallia.**

## Siirrä monta tietuetta toiseen malliin

Yhden ihmisen mallin vaihtaminen on selitetty kohdassa @doc(contacts.change-template). Kun monta tietuetta tarvitsee saman muutoksen, tee se tilastoista.

::::steps
:::step title="Valitse malli, josta lähdetään"
Avaa valikko sen mallin **Mallit**-rivillä, josta tietueesi lähtevät, esimerkiksi **Hevonen**, ja valitse **Vaihda malli…**. Valikko tarjoaa sen vain, kun rivillä on tietueita ja jokin toinen malli voi ottaa ne vastaan.
:::

:::step title="Tarkista, mitkä tietueet siirtyvät"
Monica näyttää erän, esimerkiksi **Hevonen · 4 eläintä · Perheholvi**. Se ottaa jokaisen tämän mallin tietueen tästä holvista, jota ei ole arkistoitu. Jos haluat ottaa vain yhden version tietueet, valitse se määrän yläpuolelta. Valitse **Näytä nämä 4 eläintä** nähdäksesi ne luettelossa.
:::

:::step title="Valitse, minne ne menevät"
Valitse kohdasta **Siirrä kohteeseen** malli, jota tietueiden pitäisi noudattaa. Jokainen muu käytössä oleva malli, jolla on julkaistu versio, on tarjolla. Tietueet siirtyvät versioon, jonka se julkaisee nyt. Valitse sitten **Esikatsele muutokset**.
:::

:::step title="Lue esikatselu"
Monica laskee, mitä siirto tekisi, muuttamatta vielä mitään, kuten jäljempänä kuvataan. Valitse **Takaisin** muuttaaksesi valintaasi.
:::

:::step title="Vahvista"
Valitse **Siirrä 4 eläintä**. Luku on esikatselun mukaan siirrettävissä olevien tietueiden määrä.
:::
::::

Monica näyttää sitten tuloksen. Suuri erä kestää hetken: sivu näyttää, kuinka pitkällä se on, ja päivittyy itsestään. Voit poistua ja palata.

### Päivitä tietueet mallinsa uusimpaan versioon

Kun jotkin mallin tietueet ovat vanhemmalla versiolla, sen rivi tarjoaa **Päivitä versioon v3…** ja nimeää version, jonka malli nyt julkaisee. Se noudattaa samoja kolmea vaihetta, kohde jo asetettuna ja vain vanhemmilla versioilla olevat tietueet mukaan otettuina. Sitä voi käyttää jopa holvissa, jossa on vain yksi malli.

### Mitä esikatselu kertoo

Esikatselu nimeää siirron, esimerkiksi **Hevonen → Lemmikki v3**, kertoo, kuinka monta tietuetta voi siirtyä, ja laskee:

- **Siirtovalmiit tietueet**;
- **Tietueet, joiden kenttäarvoja ei laitettu sivuun eikä palautettu**: niiden sivu vain muuttaa muotoaan;
- **Tietueet, joiden kenttäarvot laitettiin sivuun**: jotkin niiden arvot eivät vastaa mitään uuden mallin kenttää;
- **Tietueet, joiden kenttäarvot palautettiin**: aiemman vaihdon sivuun laittamat arvot palaavat, koska uudessa mallissa on taas niille kenttä;
- **Muistutukset keskeytetty** ja **Muistutukset jatkettu**.

Valitse **Tiedot kentittäin** nähdäksesi jokaisen kosketetun kentän ja kuinka montaa tietuetta se koskee, esimerkiksi **Tallin nimi · 2 eläintä**.

**Laitettu sivuun** tarkoittaa, että Monica säilyttää arvon mutta ei enää näytä sitä, koska sivu ei enää kysy sitä. Mitään ei poisteta. Sivuun laitettu arvo palaa itsestään heti, kun tietue noudattaa taas mallia, jossa on vastaava kenttä. Ihmisen kohdalla nämä arvot voi lukea kohdasta **Käyttämättömät vastaukset**, kuten @doc(contacts.change-template) selittää.

Jos jokin toinen mallinvaihto on jo siirtämässä joitakin tietueita, esikatselu luettelee ne ja kertoo, kuinka moni jää tähän erään. Nämä tietueet jätetään pois.

### Mitä siirron aikana tapahtuu

Jokainen tietue siirretään täsmälleen kuten yksittäinen yhteystieto: Monica tallentaa ensin sen nykyisen tilan versiohistoriaansa, siirtää sitten jokaisen arvon vastaavaan kenttään, laittaa sivuun sen, jolla ei ole paikkaa, ja keskeyttää sivuun laitetun muistutukset. Voit palauttaa minkä tahansa tietueen sen versiohistoriasta.

Tietue, joka muuttui esikatselun jälkeen, esimerkiksi koska joku siirsi sen käsin, ohitetaan sen sijaan, että se siirrettäisiin johonkin, mitä kukaan ei esikatsellut. Samoin ohitetaan tietue, joka arkistoitiin tai poistettiin sillä välin. Muut siirtyvät silti.

### Tulos

Tulos kertoo, kuinka moni tietue siirtyi, ohitettiin tai epäonnistui, esimerkiksi **3 eläintä siirretty · 1 ohitettu**, ja antaa syyn jokaiselle tietueelle, joka ei siirtynyt, esimerkiksi **Tämän eläimen malli muuttui esikatselun jälkeen.** Tilastot laskevat vain ne tietueet, jotka todella siirtyivät.

Valitse **Näytä vaikutuksen kohteet (eläimet)** avataksesi luettelon, joka näyttää vain tämän muutoksen siirtämät tietueet, tai **Takaisin tilastoihin**. Suodatin näkyy luettelon yläpuolella, ja voit poistaa sen kuten minkä tahansa muun.

## Mitä et voi tehdä

- Siirtää tietueita holvista toiseen tai muuttaa ihmistä eläimeksi. Mallin vaihto pitää tietueen paikallaan ja sen lajissa.
- Valita tietueita yksitellen. Erä on malli tai yksi sen versio yhdessä holvissa. Yksi tietuelaji voi sisältää tuhansia tietueita, ja niiden joukosta valitsemiseen on suodatettu luettelo.
- Siirtää tietueita toisen mallin vanhemmalle versiolle. Erä menee aina versioon, jonka malli julkaisee nyt.
