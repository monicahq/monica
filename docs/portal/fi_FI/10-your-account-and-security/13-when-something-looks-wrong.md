---
id: security.suspicious-activity
title: Sähköposti kertoo, että joku kirjautui
description: Etsi Monican turvallisuussähköpostin aihe, opi mitä se tarkoittaa ja katso, mitä tehdä, jos kirjautuja ei ollut sinä.
slug: kun-jokin-nayttaa-vaaralta
section: tilisi-ja-turvallisuus
last_updated: 2026-10-29
---

# Sähköposti kertoo, että joku kirjautui

Monica lähettää sinulle sähköpostia, kun tilisi sisäänpääsyyn tapahtuu jotakin. Useimmiten se olit sinä. Tämä sivu auttaa erottamaan sen ja kertoo, mitä tehdä, kun se ei ollut sinä. Etsi alta saamasi sähköpostin aihe.

## Epäonnistunut kirjautumisyritys Monica-tilillesi

Joku kirjoitti osoitteesi ja väärän salasanan. Jos se olit sinä, jätä se huomiotta. Jos et, joku tietää osoitteesi ja arvailee: @doc(security.password, "vaihda salasanasi") sellaiseen, jota et käytä missään muualla, ja @doc(security.two-factor, "ota kaksivaiheinen tunnistus käyttöön").

## Kirjauduit palveluun Monica ilman salasanaa

Joku käytti osoitteeseesi lähetettyä kirjautumislinkkiä. Jos se ei ollut sinä, tekijällä voi olla pääsy postilaatikkoosi. Suojaa ensin sähköpostitilisi ja vaihda sitten Monican salasanasi.

## Kirjauduit palveluun Monica avainkoodilla

Avainkoodi kirjasi sisään. Jos se ei ollut sinä, poista avainkoodit, joita et tunnista, kuten @doc(security.passkeys) näyttää, ja vaihda salasanasi.

## Kirjauduit palveluun Monica palvelun Google kautta

Palvelun nimi vaihtelee: GitHub, Google, Apple, Microsoft, Facebook tai jokin muu Monicasi tarjoama palvelu. Jos se ei ollut sinä, suojaa tilisi kyseisessä palvelussa ja irrota se sitten Monicasta, kuten @doc(signin.provider) näyttää.

## Kirjautuminen uudesta paikasta Monica-tilillesi

Tilillesi kirjauduttiin internet-osoitteesta, jota Monica ei ollut nähnyt edellisessä kirjautumisessasi. Monica vertaa vain tuota osoitetta edelliseen: se ei tiedä mitään laitteesta tai maasta. Matkustaminen, VPN, uusi puhelin tai jopa internet-palveluntarjoajasi osoitteen vaihtuminen voivat kaikki aiheuttaa sen, joten usein se ei tarkoita mitään. Jos et tunnista ajankohtaa, vaihda salasanasi.

## Monica-tilillesi lisättiin avainkoodi tai Monica-tililtäsi poistettiin avainkoodi

Jos et tehnyt sitä itse, joku muu on voinut päästä tilillesi. Vaihda salasanasi heti ja poista avainkoodit, joita et tunnista.

## Salasana asetettiin, vaihdettiin tai poistettiin

Aiheet ovat **Monica-tilillesi asetettiin salasana**, **Salasanasi palvelussa Monica vaihdettiin** ja **Salasanasi palvelussa Monica poistettiin**. Jos et tehnyt sitä itse, @doc(signin.forgot-password, "pyydä linkki uuden salasanan valitsemiseksi") heti ja tarkista avainkoodisi ja yhdistetyt palvelusi.

## Google irrotettiin Monica-tilistäsi

Jokin palvelu ei enää kirjaa sinua sisään. Mikään muu ei muuttunut. Jos et tehnyt sitä itse, yhdistä se uudelleen turvallisuusasetuksistasi.

## Suojaa tilisi

Jos luulet, että joku muu pääsi tilillesi:

1. @doc(security.password, "Vaihda salasanasi") sellaiseen, jota et käytä missään muualla.
2. Avaa kohdassa **Turvallisuus ja pääsy** **Laitteet** kohdasta **Missä olet kirjautuneena** ja poista kaikki laitteet, joita et tunnista. Ne joutuvat kirjautumaan uudelleen seuraavalla pyynnöllään. Päättääksesi kaikki istunnot paitsi sen, jota käytät, valitse **Kirjaudu ulos kaikkialta muualta** ja kirjoita salasanasi.
3. Poista kaikki avainkoodit, API-avaimet ja yhdistetyt avustajat, joita et tunnista, samassa paikassa.
4. @doc(security.two-factor, "Ota kaksivaiheinen tunnistus käyttöön").
5. Lue @doc(account.logs, "toimintalokisi") nähdäksesi, mitä tehtiin.
