---
id: hosting.monitoring
title: Valvo instanssiasi Sentryllä
description: Yhdistä oma Monicasi Sentryyn nähdäksesi sen virheet, laskeaksesi mitä se tekee ja selvittääksesi, mihin hidas sivu käyttää aikansa.
slug: valvonta
section: viite
last_updated: 2026-12-04
---

# Valvo instanssiasi Sentryllä

Tämä sivu on niille, jotka ylläpitävät omaa Monicaansa. Jos käytät Monicaa palvelussa monicahq.com, sinun ei tarvitse asettaa täällä mitään.

[Sentry](https://sentry.io) on valvontapalvelu. Kun Monicasi tietää Sentry-projektin osoitteen, se lähettää sinne kolmenlaisia tietoja:

- **Virheet**, kukin tietoineen siitä, mikä siihen johti, jotta kuulet ongelmasta ennen kuin instanssiasi käyttävät ihmiset kertovat siitä.
- **Mittaukset**, laskurit siitä, mitä instanssi tekee: kuinka moni kirjautui tällä viikolla, kuinka monta sähköpostia lähti, kuinka usein avustaja kutsui työkalua.
- **Profiilit**, jotka näyttävät, mihin hidas sivu tai hidas taustatehtävä käyttää aikansa, funktio funktiolta.

Et tarvitse mitään tästä Monican ylläpitämiseen. Käytä sitä, kun haluat tietää instanssisi olevan terve lukematta sen lokeja, tai kun jokin on hidas ja haluat tietää syyn.

## Yhdistä instanssisi

Luo Sentryssä projekti, Laravel-tyyppinen, ja kopioi osoite, jonka Sentry sille antaa (se alkaa `https://` ja päättyy numeroon). Aseta se sitten instanssisi asetuksiin:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Siitä lähtien virheet ja mittaukset saapuvat Sentryyn. Jätä osoite tyhjäksi, niin mikään ei lähde instanssistasi lainkaan.

## Asetukset

| Asetus | Mitä se tekee | Oletus |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Sentry-projektisi osoite. Mitään ei lähetetä, kun se on tyhjä. | Tyhjä |
| `SENTRY_ENABLE_METRICS` | Lähettää alla olevat mittaukset. Aseta arvoksi `false`, jos haluat pitää virheet ja lopettaa laskurit. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Osuus pyynnöistä ja tehtävistä, joita Sentry seuraa alusta loppuun, `0`:sta `1`:een. | Pois |
| `SENTRY_PROFILES_SAMPLE_RATE` | Osuus seurattavista pyynnöistä ja tehtävistä, jotka myös profiloidaan, `0`:sta `1`:een. | Pois |

`0.1` tarkoittaa yhtä kymmenestä. `1` tarkoittaa kaikkia, mikä sopii kokeilun aikana ja on kallista kiireisessä instanssissa.

## Mitä mitataan

Jokainen mittaus on laskuri. Sentry näyttää, kuinka monta kertaa se tapahtui valitsemanasi ajanjaksona, ja antaa jakaa laskurin sen määritteiden mukaan.

| Mittaus | Lasketaan, kun | Määritteet |
| --- | --- | --- |
| `account.created` | Joku luo tilin | `method`: `password`, `passkey` tai `provider` |
| `account.deleted` | Tili poistetaan | `requested_by`: `owner` tai `administrator` |
| `sign_in` | Henkilö kirjautuu tai hänet hylätään | `method`: `password`, `email_link`, `passkey` tai `provider`. `outcome`: `accepted` tai `refused` |
| `email.sent` | Sähköposti lähtee | `type`: sähköpostin laji, esimerkiksi `login_failed` tai `new_login`, tai `other` sähköpostille, jota Monica ei säilytä tilin päiväkirjassa |
| `mcp.tool_called` | MCP:n yli yhdistetty avustaja kutsuu työkalua | `tool`: työkalun nimi tai `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` tai `error` |
| `data.transferred` | Tilin vienti, tilin tuonti tai vCard-vienti päättyy | `kind`: `account_export`, `account_import` tai `vcard_export`. `outcome`: `succeeded`, `failed` tai `refused` |

Muutama yksityiskohta helpottaa laskurien lukemista:

- Kaksivaiheisella tunnistuksella tehty kirjautuminen lasketaan kerran, kun toinen vaihe päättyy.
- Sovellus tai avustaja, joka käyttää avaintaan tai yhteyttään, ei ole kirjautuminen, joten sitä ei lasketa.
- Ryhmän vieminen vCard-tiedostoina laskee yhden jokaisesta tiedoston kortista.
- Se, mikä kumottiin virheen vuoksi ennen valmistumista, ei lasketa tehdyksi.

Pyyntöjä, tietokantakyselyjä ja tehtäviä ei mitata täällä: niiden kestot saapuvat jo Sentryyn, kun asetat seurantaosuuden.

## Selvitä, mihin hidas sivu käyttää aikansa

Profilointi tarvitsee kaksi asiaa.

Ensin seurannan on oltava päällä, koska Monica profiloi vain pyynnön tai tehtävän, jota Sentry jo seuraa. Aseta molemmat osuudet:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Näillä arvoilla Sentry seuraa yhtä pyyntöä kymmenestä ja profiloi jokaisen seuraamansa. Profilointiosuus ilman seurantaosuutta ei profiloi mitään.

Toiseksi PHP tarvitsee Excimer-laajennuksen, joka kirjaa, mitä koodi tekee suorituksen aikana. Monican Docker-kuva sisältää sen jo. Jos asennat Monican omalle palvelimellesi, asenna se komennolla `pecl install excimer` ja ota se käyttöön, käynnistä sitten PHP uudelleen. Ilman sitä jokainen sivu toimii edelleen, ja Sentry vain ei saa profiilia.

Avaa Sentryssä hidas pyyntö kohdasta **Traces**. Sen profiili on liitetty siihen, ja se näyttää, mitkä funktiot veivät ajan.

:::note
Osoitteessa `/up` oleva terveystarkistus ei koskaan tule seuratuksi eikä profiloiduksi, joten valvontapalvelu, joka tarkistaa sen joka minuutti, ei täytä Sentry-projektiasi.
:::

## Mitä poistuu instanssistasi

Monica ei koskaan lähetä osoitekirjan sisältöä Sentryyn. Mittaus sisältää vain yllä luetellut arvot, jotka kaikki on valittu kiinteästä luettelosta: ei koskaan tiliä, henkilöä, holvia, sähköpostiosoitetta tai mitään, minkä joku kirjoitti. Monica pitää myös Sentryn henkilötietojen keruun, esimerkiksi pyyntöjä tekevien ihmisten osoitteiden, pois päältä.

Virheraportti sisältää paikan koodissa, jossa se tapahtui, ja profiili sisältää suoritettujen funktioiden nimet.

## Seuraavat vaiheet

- Tarkista luvut, joiden kanssa Monica toimii, sivulta @doc(reference.limits).
- Katso, mitä sähköposteja instanssisi lähettää, sivulta @doc(reference.emails).
