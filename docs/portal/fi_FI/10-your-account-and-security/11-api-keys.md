---
id: security.api-keys
title: Luo API-avain
description: Luo avain, jonka avulla komentosarja, tekoälyavustaja tai puhelimesi osoitekirja voi toimia puolestasi, ja opi, miksi Monica näyttää sen vain kerran.
slug: api-avaimet
section: tilisi-ja-turvallisuus
last_updated: 2026-11-20
---

# Luo API-avain

API-avaimen avulla komentosarja, tekoälyavustaja tai puhelimesi yhteystieto-sovellus voi toimia puolestasi täsmälleen sinun käyttöoikeuksillasi. @doc(integrations.overview) selittää, mitä niistä tarvitset.

## Luo avain

::::steps
:::step title="Avaa turvallisuusasetuksesi"
Avaa asetuksesi, valitse **Turvallisuus ja pääsy**, avaa **API-avaimet** kohdasta **Mikä toimii puolestasi** ja valitse **Luo avain**.

::screenshot{label="Turvallisuusasetusten API-avaimet-osio, jossa Luo avain -painike eikä vielä avaimia" src="1-settings.security.index.webp"}
:::

:::step title="Nimeä se"
Kirjoita kenttään **Nimi** jotain, minkä tunnistat vuoden päästä, esimerkiksi `Puhelimen osoitekirja` tai komentosarjan nimi.
:::

:::step title="Kerro, mikä sitä käyttää"
Valitse kohdassa **Mikä tätä avainta käyttää** **Oma komentosarja** tai **Tekoälyavustaja**. Tämä vain erottaa avaimesi toisistaan luettelossa ja lokeissasi. Se ei muuta mitään siinä, mihin avain yltää.
:::

:::step title="Päätä arkaluonteisista kentistä"
Jätä **Anna tämän avaimen lukea arkaluonteisiksi merkittyjen kenttien arvot** pois päältä, ellei jokin laite tarvitse niitä. Puhelimen osoitekirjan voivat lukea sen muut sovellukset.
:::

:::step title="Luo se"
Valitse **Luo avain**. Monica pyytää ensin vahvistamaan, että se olet sinä.
:::
::::

:::warning
Kopioi avain nyt valitsemalla **Kopioi leikepöydälle**. Tämä on ainoa kerta, kun Monica voi näyttää sen: se säilyttää vain sekoitetun version. Jos hukkaat sen, kumoa se ja luo uusi.
:::

Avain ei vanhene koskaan itsestään. Luettelo näyttää, milloin kukin avain luotiin ja milloin sitä käytettiin viimeksi.

## Käytä sitä puhelimessasi

Avaa **Yhteystieto- ja kalenterisovellukset**, **API-avaimet**-kohdan jälkeen, nähdäksesi osoitteen. Käytä puhelimesi tai tietokoneesi yhteystietosovelluksessa sitä osoitetta, sähköpostiosoitettasi ja API-avainta salasanana. Tilisi salasana ei toimi siellä. [CardDAV ja CalDAV](/docs/carddav) käy läpi jokaisen laitteen.

Komentosarjoja varten [API-viite](/docs/api) selittää, miten avain lähetetään.

## Kumoa avain

Valitse avaimen kohdalta **Kumoa** ja vahvista. Kaikki, mikä sitä vielä käyttää, lakkaa toimimasta heti, eikä avainta voi palauttaa.
