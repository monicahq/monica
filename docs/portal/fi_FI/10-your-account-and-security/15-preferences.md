---
id: account.preferences
title: Valitse kielesi, muotosi ja aikavyöhykkeesi
description: Aseta kieli, kellonajan ja päivämäärän muodot, lukujen erottimet, aikavyöhyke ja holvien luettelo, joita Monica käyttää sinulle kaikilla laitteilla.
slug: asetukset
section: tilisi-ja-turvallisuus
last_updated: 2026-12-20
---

# Valitse kielesi, muotosi ja aikavyöhykkeesi

Avaa asetuksesi ja valitse **Asetukset**. Jokainen valinta tallentuu heti, kun teet sen, ja seuraa sinua jokaiselle laitteelle, jolta kirjaudut.

::screenshot{label="Asetukset-näkymä, jossa Kieli, Ajan muoto, Päivämäärän muoto, Lukumuoto, Linkit ja aikavyöhykevalitsin" src="1-settings.preferences.index.webp"}

## Kieli ja muodot

- **Kieli** on kieli, jolla Monica näytetään. Monica puhuu 33 kieltä. Myös yhteystietojesi nimet järjestetään sillä tavalla kuin kyseinen kieli ne järjestää.
- **Ajan muoto** on **24 tuntia**, kuten 14:00, tai **12 tuntia**, kuten 2:00 PM.
- **Päivämäärän muoto** määrää päivän, kuukauden ja vuoden järjestyksen. Luettelo näyttää jokaisen vaihtoehdon esimerkkipäivämääränä, esimerkiksi 21/09/2026. Ensimmäinen noudattaa kielesi tavallista järjestystä.
- **Lukumuoto** määrää luvun erottimet. Luettelo näyttää jokaisen vaihtoehdon esimerkkinä, esimerkiksi 1,234.56. Ensimmäinen noudattaa kieltäsi.
- **Linkit** määrää, millä holvin tai henkilön osoite kirjoitetaan: **Luettavat nimet**, kuten `/vaults/personal/contacts/rachel-green`, tai **Tunnisteet**, kirjain- ja numerojono, joka ei koskaan muutu nimen mukana. Jo tallentamasi osoitteet toimivat kummassakin tapauksessa.

Osion alareunan rivi näyttää ajan ja päivämäärän sellaisina kuin Monica ne kirjoittaa.

## Gravatar

Gravatar, osoitteessa gravatar.com, on ilmainen palvelu, jossa ihmiset liittävät kuvan sähköpostiosoitteeseensa. Monet verkkosivustot käyttävät sitä näyttääkseen kasvot nimen vieressä. Jos Rachel Greenillä on Gravatar-kuva osoitteelle `rachel@friends.example`, mikä tahansa sivusto, joka tuntee osoitteen, voi näyttää hänen kuvansa.

Ota käyttöön **Käytä Gravatar-palvelua yhteystiedoille ilman kuvaa**, niin Monica tekee samoin. Henkilö, jolle et ole antanut kuvaa, näkyy silloin nimikirjaintensa sijaan kuvalla, jonka hän valitsi Gravatar-palvelussa, kaikkialla, missä Monica hänet näyttää: luetteloissa, hänen sivullaan, haussa ja yleiskatsauksessa. Monica kokeilee hänen sähköpostiosoitteitaan siinä järjestyksessä, jossa hänen sivunsa ne näyttää, ja käyttää ensimmäistä, jolla on kuva. Henkilö, jolla ei ole Gravatar-kuvaa, säilyttää nimikirjaimensa.

Asetus on pois päältä, kunnes otat sen käyttöön. Itse lataamasi kuva on aina etusijalla, joten asetuksen käyttöönotto ei koskaan korvaa valitsemaasi kuvaa.

### Mitä Gravatar saa tietää

Monica kysyy Gravatar-palvelulta puolestasi omalta palvelimeltaan, ei koskaan selaimestasi. Gravatar saa sähköpostiosoitteen salatun muodon, jota se ei voi muuttaa takaisin osoitteeksi. Se ei koskaan saa itse osoitetta, henkilön nimeä, sinun nimeäsi eikä IP-osoitettasi, eikä se koskaan saa tietää, että pyyntö tuli sinulta.

Monica säilyttää saamansa kuvan enintään viikon, joten Gravatar-palvelulta kysytään harvoin. Kuva vain näytetään: sitä ei tallenneta henkilön kuvaksi, eikä se kuulu vientiin tai siihen, mitä puhelimesi synkronoi.

:::note
Arkaluonteiseksi merkittyä sähköpostiosoitetta ei koskaan lähetetä Gravatar-palveluun.
:::

## Aikavyöhyke

Hae kaupunki, jossa olet, tai sen maa ja valitse se luettelosta. Voit myös napsauttaa karttaa tai valita **Käytä laitettani** ottaaksesi selaimesi ilmoittaman aikavyöhykkeen.

Aikavyöhykkeesi määrää, miten päivämäärät ja ajat kirjoitetaan sinulle. Se ei siirrä jo asettamiasi muistutuksia: jokainen säilyttää aikavyöhykkeen, jolla se luotiin, kuten @doc(reminders.how-they-work) selittää.

## Holvien luettelo

Kun kirjaudut sisään, Monica näyttää **Holvisi**, ja jokaisesta holvistasi on yksi kortti. Jos pidät kaiken yhdessä holvissa, luettelossa on yksi kortti, jonka avaat joka kerta.

Poista kohdassa **Holvit** **Näytä holvien luettelo** käytöstä ohittaaksesi sen. Kirjautuminen, logon napsauttaminen ja asetuksista poistuminen vievät sinut silloin suoraan oletusholviisi. Avataksesi toisen holvin käytä näkymän yläreunan holvinvaihtajaa, joka tarjoaa myös **Uusi holvi**.

Kun luettelo on pois päältä, oletusholviasi ei voi poistaa, koska Monica vie sinut sinne. Sen **Poista tämä holvi** -painike on harmaana ja kertoo syyn. Poistaaksesi sen ota ensin **Näytä holvien luettelo** takaisin käyttöön. Muut holvisi voi silti poistaa. @doc(vaults.delete) selittää, mitä holvin poistaminen poistaa.

Jos sinulla ei ole yhtään holvia, Monica näyttää **Holvisi** joka tapauksessa, jotta voit tehdä ensimmäisen.

## Kieli kirjautumisnäkymässä

Kirjautumisnäkymässä valitsemasi kieli koskee kyseistä näkymää ja loppua siitä käynnistä, jopa tähän tallennetun kielen yli. Vaihtaaksesi sen pysyvästi vaihda se täällä.
