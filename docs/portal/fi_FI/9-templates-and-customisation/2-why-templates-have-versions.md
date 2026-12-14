---
id: templates.versions
title: Miksi malleilla on versioita
description: Opi, miksi uuden mallin version julkaiseminen jättää yhteystietosi ennalleen ja miten ne päivittyvät, kun niin päätät.
slug: miksi-malleilla-on-versioita
section: mallit-ja-mukauttaminen
last_updated: 2026-09-29
---

# Miksi malleilla on versioita

Miksi mallin muuttaminen ei muuta yhteystietojasi ja miten ne päivittyvät, kun haluat.

## Malli julkaistaan versioina

Malli on yhteystiedon sivun muoto: sen välilehdet, kunkin välilehden osiot ja osioiden kentät. Ajatuksen selittää sivu @doc(concepts.model).

Mallia ei koskaan muuteta paikan päällä. Työskentelet **luonnoksen** parissa, jota mikään yhteystieto ei käytä, ja kun se on valmis, **julkaiset** sen. Julkaiseminen jäädyttää version täsmälleen sellaiseksi kuin se on. Seuraava muutos aloittaa uuden luonnoksen sen viereen, ja siitä tulee seuraava versio, kun julkaiset sen.

Mallilla on kerrallaan enintään yksi luonnos. Sen **Versiohistoria** luettelee jokaisen version, sen julkaisuajan, sisällön ja sen, mikä muuttui edelliseen verrattuna.

## Yhteystiedot pysyvät versiossaan

Jokainen yhteystieto viittaa yhteen yhden mallin versioon. Kun julkaiset version 2, versiossa 1 olevat yhteystiedot pysyvät versiossa 1. Niiden sivut näyttävät täsmälleen entisiltä, eikä mikään kirjoittamasi liiku.

Uusi yhteystieto alkaa siitä versiosta, jonka sen holvi nimeää oletukseksi, ja se pysyy samana, vaikka julkaiset uudemman. Jos haluat uusien yhteystietojen alkavan versiosta 2, valitse se holvin asetuksista, kuten sivu @doc(vaults.settings) näyttää. Jo kirjoitetut yhteystiedot päivittyvät vasta, kun siirrät ne yksi kerrallaan kohdalla **Ota versio 2 käyttöön** niiden sivulla. Sivu @doc(templates.apply-new-version) näyttää, miten.

Sanotaan, että julkaiset ystävämallistasi version 2, jossa on uusi osio **Miten tapasimme**. Rachel, jonka lisäsit viime vuonna, näyttää yhä version 1, kunnes otat version 2 käyttöön hänelle. Kun olet valinnut version 2 holvin asetuksista, sen jälkeen lisäämäsi ihmiset alkavat siitä.

## Miksi näin

Uskomme, että mikään ei saa muuttua yllättäen. Malli on monen yhteystiedon yhteinen, ja sen muutos järjestäisi muuten kaikkien niiden sivut kerralla uudelleen ja saattaisi piilottaa jotakin, mihin luotit. Versiot tekevät jokaisesta muutoksesta tarkoituksellisen ja antavat sinun nähdä sen vaikutuksen yhteen ihmiseen ennen kuin siirrät muut.

## Mikään kirjoittamasi ei katoa

Yhteystiedon siirtäminen toiseen versioon ei koskaan poista vastausta:

- **Ennen siirtoa** Monica ottaa yhteystiedosta tilannekuvan, jotta yhteystiedon **Versiohistoria** voi näyttää, mitä versioita se on käyttänyt, ja palauttaa sen aiempaan.
- **Vastaus kenttään, jota uudessa versiossa ei enää ole,** siirretään sivuun, ei poisteta. Se odottaa kohdassa **Vastauksia kysymyksiin joita ei enää kysytä** ja palaa itsestään, jos kenttä palaa. Sivu @doc(contacts.edit) näyttää, mistä nämä vastaukset löytyvät.

## Seuraavat vaiheet

- @doc(templates.build-your-own, "Tee oma yhteystietomalli").
- @doc(templates.apply-new-version, "Siirrä yhteystieto uuteen versioon").
