---
id: reference.field-types
title: Kenttälajit
description: Katso jokainen kenttälaji, jonka malli voi sisältää, lyhyestä tekstistä sähköposteihin ja puhelinnumeroihin, ja mitä kukin tallentaa.
slug: kenttalajit
section: viite
last_updated: 2026-12-05
---

# Kenttälajit

Jokainen kenttälaji, jonka voit lisätä malliin, sillä nimellä, jonka rakentaja näyttää. @doc(templates.change) selittää, miten sellaisen lisätään.

## Kentät, jotka sisältävät vastauksen

| Laji | Mitä se sisältää | Huomautuksia |
| --- | --- | --- |
| **Lyhyt teksti** | Yksi tekstirivi, enintään asettamasi pituuden | |
| **Pitkä teksti** | Useita rivejä kaikelle, mikä tarvitsee kappaleen | |
| **Luku** | Luku, jolla on oma vähimmäis- ja enimmäisarvonsa sekä desimaalinsa | |
| **Kesto** | Ajanjakso, kirjoitetaan minuutteina ja näytetään viikkoina, päivinä, tunteina ja minuutteina | Yhdestä minuutista yhteen vuoteen. Se, mikä palaa, esimerkiksi käynti kolmen kuukauden välein, on muistutus |
| **Kyllä tai ei** | Yksi valintaruutu | |
| **Verkko-osoite** | Verkko-osoite | Tarkistetaan ennen tallennusta |
| **Sähköposti** | Sähköpostiosoite ja mihin se on tarkoitettu, esimerkiksi **Koti** tai **Työ** | Tarkistetaan ennen tallennusta. Voi tunnistaa jonkun, kaksoiskappaleiden huomaamiseksi |
| **Puhelin** | Puhelinnumero, tallennettuna sellaisena kuin se kirjoitettiin, ja mihin se on tarkoitettu | Voi tunnistaa jonkun, kaksoiskappaleiden huomaamiseksi |
| **Osoite** | Katu, kaupunki, postinumero ja maa yhdessä lohkossa, ja mihin se on tarkoitettu | |
| **Pudotusvalikko** | Yksi vaihtoehto arvolistasta, suljetussa valikossa | Tarvitsee arvolistan |
| **Valintanapit** | Yksi vaihtoehto arvolistasta, kaikki näkyvillä kerralla | Tarvitsee arvolistan. Parhaimmillaan alle viidellä vaihtoehdolla |
| **Monivalinta** | Useita vaihtoehtoja samasta arvolistasta | Tarvitsee arvolistan |
| **Päivämäärä** | Tarkka päivä | Voi ohjata muistutusta |
| **Toistuva päivämäärä** | Päivä, joka palaa joka vuosi, esimerkiksi syntymäpäivä | Vuosi voi olla tuntematon. Voi ohjata muistutusta |
| **Tietuesuhde** | Osoitin toiseen tietueeseen, esimerkiksi lemmikin hoitajaan | Valitset, minkälaiseen tietueeseen se voi osoittaa |
| **Tiedosto** | Mikä tahansa lataus, rajattuna hyväksymiisi tiedostotyyppeihin | Kuluttaa tallennustilaa |
| **Kuva** | Lataus, joka näytetään kuvana tietueessa. Se säilytetään sellaisena kuin se ladattiin, ellei Monicasi ylläpitäjä ole asettanut kokoa: sitä suurempi JPEG-, PNG- tai WebP-kuva pienennetään silloin siihen ja tallennetaan WebP-muotoon ilman EXIF-tietoja | Kuluttaa tallennustilaa |
| **Profiilikuva** | Yksittäinen kuva, joka näytetään tietueen yläreunassa | Kuluttaa tallennustilaa |

## Kentät, jotka ryhmittelevät tai jäsentävät

| Laji | Mitä se tekee |
| --- | --- |
| **Toistoryhmä** | Kenttien ryhmä, joka täytetään yhä uudelleen, esimerkiksi useita sähköposteja tai useita hoitajia. Toistoryhmä ei voi olla toisen toistoryhmän sisällä |
| **Otsikko** | Otsikko osion sisällä |
| **Erotin** | Viiva kahden kenttäryhmän välissä |
| **Ohjeteksti** | Huomautus osion täyttäjälle |

## Asetukset, jotka jokaisella kentällä on

- **Pakollinen**: osiota ei voi tallentaa ilman sitä.
- **Arkaluonteinen**: piilotettu näytöllä, kunnes paljastetaan, ja jätetty pois jakolinkeistä, ellei sisällytetä. Katso @doc(concepts.privacy).
- **Korostettu**: näytetään tietueen yläosassa sekä sen osiossa.
- **Ohjeteksti** ja **Täyteteksti**: ohjeet, jotka näytetään sen täyttäjälle.

Kentän laji on kiinteä, kun se on lisätty. Vaihtaaksesi sen poista kenttä ja lisää toinen.

## Ei vielä saatavilla

Rakentaja luettelee myös lajeja, jotka on merkitty **Myöhemmin** ja joita ei voi vielä valita: **Vapaat tunnisteet**, **Tarkennettu suhde**, **Raha**, **Koko nimi**, **Arvio**, **Muotoiltu teksti**, **Väri**, **Maantieteellinen sijainti** ja **Laskettu arvo**.
