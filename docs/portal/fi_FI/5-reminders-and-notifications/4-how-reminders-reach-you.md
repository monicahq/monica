---
id: reminders.how-they-work
title: Miten muistutukset tavoittavat sinut
description: Opi, milloin muistutus lähetetään, miksi sillä on oma aikavyöhykkeensä ja mikä voi pidätellä sitä.
slug: miten-muistutukset-tavoittavat-sinut
section: muistutukset-ja-ilmoitukset
last_updated: 2026-09-29
---

# Miten muistutukset tavoittavat sinut

Milloin tarkalleen sinulle kerrotaan, millä kanavalla ja mikä voi pidätellä muistutusta.

## Muistutus ja sen päivämäärät

Muistutus on sääntö: ”Chandlerin syntymäpäivä, joka vuosi 8. huhtikuuta, klo 9.00 New Yorkin aikaa”. Jokainen päivä, jolle sääntö osuu, on oma päivämääränsä, johon vastaat erikseen. Toistuvalla muistutuksella on monta päivämäärää, ja kerran tapahtuvalla yksi.

Monica ei säilytä jokaista tulevaa päivämäärää kerralla. Joka yö se suunnittelee edessä olevien kuukausien päivämäärät, oletuksena 90 päivää, ja lisää niitä ajan kuluessa. Siksi holvin **Muistutukset** näyttää seuraavat kuukaudet eikä seuraavia kymmentä vuotta.

Kun muutat muistutuksen aikataulua, Monica peruu suunnittelemansa päivämäärät ja suunnittelee uudet uuden säännön mukaan. Päivämäärät, joihin jo vastasit, pysyvät ennallaan.

## Päivänä

Päivämäärä erääntyy paikalliseen aikaansa, muistutuksen omassa aikavyöhykkeessä. Monica lähettää muutaman minuutin välein sen, mikä on erääntynyt, kerran jokaisella päälle kytketyllä kanavalla. Klo 9.00 oleva muistutus saapuu siis klo 9.00 tai muutaman minuutin sen jälkeen.

Mitään ei lähetetä etukäteen. Monica ei koskaan varoita viikkoa ennen syntymäpäivää: jos haluat aikaa ostaa lahjan, lisää toinen muistutus viikkoa aiemmaksi.

## Miksi muistutuksella on oma aikavyöhykkeensä

Jokainen muistutus asetetaan aikavyöhykkeeseen, jonka valitsit sitä lisätessäsi, ja se säilyttää sen. Jos muutat New Yorkista Lontooseen, Chandlerin syntymäpäivämuistutus saapuu yhä klo 9.00 New Yorkin aikaa, mikä on 14.00 Lontoossa. Monica tekee näin, jotta paikkaan sidottu päivämäärä ei ajelehdi siksi, että matkustit tai muutit asetusta. Muokkaa muistutusta antaaksesi sille toisen vyöhykkeen.

## Kun kanava epäonnistuu

Jos kanava ei ota ilmoitusta vastaan, Monica yrittää uudelleen, oletuksena enintään kolme yritystä kaikkiaan. Jos mikään ei mene perille kyseisellä kanavalla useita kertoja peräkkäin, oletuksena viisi, Monica kytkee kanavan pois päältä ja lähettää sinulle sähköpostin, jonka aiheena on **Telegram on kytketty pois päältä**, tai minkä tahansa epäonnistuneen kanavan nimi, ja kertoo, mitä vastaukseksi tuli. Mitään ei menetetä: korjaa asetukset, kytke kanava takaisin päälle, ja se kuljettaa ilmoituksia taas. Sivu @doc(notifications.channels) näyttää, missä.

Tällä sivulla olevat luvut ovat oletuksia. Se, joka ylläpitää käyttämääsi Monicaa, voi muuttaa niitä.

## Hiljaiset tunnit ja päivittäinen yhteenveto

Monica voi pidätellä ilmoituksia hiljaisten tuntien, kuten yön, ajan ja lähettää ne, kun tunnit päättyvät. Se voi myös koota päivän ilmoitukset yhdeksi yhteenvedoksi, joka lähetetään valitsemanasi tuntina, sen sijaan, että kustakin tulisi oma viestinsä.

Molemmat asetetaan tällä hetkellä [API:n](/docs/api) kautta. Sovelluksessa ei vielä ole näyttöä, joka muuttaisi niitä.

## Mikä pysäyttää muistutuksen

- **Vastaat päivämäärään.** Kaikki kyseiselle päivälle lähetystä odottava jää lähettämättä. Sivu @doc(reminders.answer) kertoo vastauksista.
- **Poistat muistutuksen.** Mitään ei lähetetä enää.
- **Yhteystieto poistetaan.** Hänen muistutuksensa pysähtyvät hänen mukanaan.
- **Päivämäärä, jota se luki, katoaa.** Syntymäpäivämuistutus pysähtyy, kun syntymäpäivä tyhjennetään, ja uuden voi rakentaa, kun kirjoitat päivämäärän uudelleen. Se pysähtyy myös, kun kenttä poistuu yhteystiedon mallista, ja alkaa uudelleen itsestään, kun kenttä palaa.
- **Mikään kanava ei ole päällä.** Monica kirjaa muistutuksesi edelleen, ja näet ne vain, kun avaat sovelluksen.

## Seuraavat vaiheet

- @doc(notifications.channels, "Valitse, miten sinulle ilmoitetaan").
- @doc(reminders.create, "Lisää muistutus").
