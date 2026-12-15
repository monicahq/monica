---
id: concepts.privacy
title: Mitä Monica säilyttää ja kuka sen näkee
description: Katso, mitä Monica tallentaa sinusta ja yhteystiedoistasi, mitä ylläpitäjät näkevät ja mitä eivät ja mitä poistuu tilistäsi.
slug: yksityisyys
section: tilisi-ja-turvallisuus
last_updated: 2026-11-27
---

# Mitä Monica säilyttää ja kuka sen näkee

Mitä sinusta ja kirjaamistasi ihmisistä tallennetaan ja kuka siihen pääsee.

## Tilisi on vain sinun

Tilillä on yksi ihminen. Kukaan muu ei kirjaudu siihen, eikä kukaan liity holveihisi. Ihmisille, joista kirjoitat, ei koskaan kerrota, eikä heillä ole pääsyä siihen, mitä kirjoitit. @doc(concepts.model) selittää ajatuksen.

## Mitä Monicasi ylläpitäjä näkee

Jokaisella Monican instanssilla, myös monicahq.comilla, on ylläpitäjiä, jotka huolehtivat siitä: sen tileistä, tallennustilasta ja asetuksista. Heidän näkymänsä näyttävät, mikä tili on, eivät koskaan sitä, mitä sen holveissa on:

- **He näkevät:** nimesi ja sähköpostiosoitteesi, milloin tili luotiin ja milloin siihen kirjauduttiin viimeksi, miten kirjaudut ja onko kaksivaiheinen tunnistus päällä, kuinka monta holvia ja yhteystietoa sinulla on ja kuinka paljon tallennustilaa käytät.
- **He eivät koskaan näe näkymiensä kautta:** yhteystietojasi, heistä kirjoittamaasi, muistutuksiasi tai tiedostojasi.

Tilillesi yhdistetty avustaja voi myös lähettää ylläpitäjille raportin työkalusta, joka ei toiminut. Sitä pyydetään jättämään holveistasi pois yksityiskohdat, mutta se, mitä se kirjoittaa, on avustajan päätettävissä. Katso @doc(security.assistants).

Se, mitä ylläpitäjä tekee tilille, esimerkiksi sen kytkeminen pois päältä, kirjataan hänen nimiinsä. Ylläpitäjä voi myös poistaa tilin ja kaiken sen sisällön, yleensä koska sen omistaja pyysi tukea tekemään niin. Siitä jäävä tietue säilyttää tilin numeron eikä mitään muuta sinusta.

## Mitä poistuu tilistäsi, ja vain kun itse valitset

- **Jakolinkki** näyttää yhden yhteystiedon ja valitsemasi tiedot kenelle tahansa, jolla se on. @doc(sharing.what-a-link-shows) luettelee täsmälleen, mitä.
- **vCard-tiedosto** sisältää yhden yhteystiedon, myös arkaluonteisiksi merkityt kentät. Katso @doc(export.vcard).
- **API-avain tai yhdistetty avustaja** toimii puolestasi sinun käyttöoikeuksillasi. Katso @doc(integrations.overview).

## Arkaluonteisiksi merkityt kentät

Mallissa arkaluonteiseksi merkitty kenttä on piilotettu näytöllä, kunnes paljastat sen. Se jätetään pois jakolinkeistä, ellet sisällytä sitä, pois puhelimesi osoitekirjasta, ellei avain salli sitä, ja pois ihmisten luettelon sarakkeista. Se ei ole lukko: kuka tahansa tilillesi kirjautunut voi paljastaa sen.

## Miten salaisuuksia säilytetään

- **Salasanasi** tallennetaan sekoitettuna, joten edes ylläpitäjä ei voi lukea sitä takaisin.
- **Kaksivaiheisen tunnistuksen yhdistämisesi ja palautuskoodisi** tallennetaan salattuina.
- **Kirjautumislinkit, jakolinkit ja API-avaimet** tallennetaan sekoitettuina. Siksi Monica näyttää jokaisen avaimen ja jokaisen jakolinkin vain kerran.

## Mitä Monica kirjaa sinusta

@doc(account.logs, "Lokisi") säilyttävät jokaisen tililläsi tehdyn toiminnon ajankohtineen ja internet-osoitteineen sekä kopion jokaisesta sinulle lähetetystä sähköpostista ilman sen linkkejä. Voit lukea ne milloin tahansa. Ne poistetaan tilisi mukana.

## Kuka vastaa

Palvelussa monicahq.com me ylläpidämme palvelua, ja sovellamme [ehtojamme](https://monicahq.com/terms) ja [tietosuojakäytäntöämme](https://monicahq.com/privacy). Instanssissa, jota joku ylläpitää omalla palvelimellaan, hän pitää tietojasi hallussaan ja päättää, miten niitä säilytetään ja varmuuskopioidaan.
