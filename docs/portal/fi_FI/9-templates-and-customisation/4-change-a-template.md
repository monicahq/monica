---
id: templates.change
title: Muuta mallia
description: Lisää, siirrä, nimeä uudelleen tai poista sivuja, osioita ja kenttiä luonnoksessa ja julkaise tulos uutena versiona.
slug: muuta-mallia
section: mallit-ja-mukauttaminen
last_updated: 2026-11-25
---

# Muuta mallia

Lisää, siirrä, nimeä uudelleen tai poista mallin sivuja, osioita ja kenttiä ja julkaise tulos uutena versiona. Mallia jo käyttävät yhteystiedot näyttävät entisensä, kunnes siirrät ne, kuten sivu @doc(templates.versions) selittää.

Avaa asetuksesi, valitse **Mallit** ja sitten mallin kohdalta **Avata** tai **Jatka luonnosta**, jos luonnos on jo työn alla.

## Aloita luonnos

Julkaistua versiota ei voi muuttaa. Rakennin kertoo **Tämä versio on julkaistu, joten sitä ei voi muuttaa**, ja sen toiminnot ovat pois käytöstä.

::screenshot{label="Perusyhteystiedon rakennin, julkaistuna v1:nä, huomautuksella, ettei sitä voi muuttaa, ja painikkeella Luo uusi versio" src="1-settings.templateBuilder.index.webp"}

Valitse **Luo uusi versio**. Monica sanoo **Luonnos on aloitettu.** ja kopioi julkaistun version siihen. Julkaistu versio pysyy ennallaan ja kaikki sitä käyttävät yhteystiedot toimivat kuten ennenkin. Mallilla on enintään yksi luonnos: jos sellainen on, **Jatka luonnosta** avaa sen.

Hylkää luonnos valitsemalla **Poista luonnos** ja sitten **Poista se**. Julkaistu pysyy ennallaan.

## Sivut

Sivu on yhteystiedon sivun välilehti.

- **Lisää sivu** ja anna sille nimi, jossa on sana tai kaksi, kuten `Työ`.
- Valitse kohdassa **Tämä sivu** **Nimeä uudelleen**, **Järjestä uudelleen** siirtääksesi välilehtiä vasemmalle ja oikealle tai **Poista**.

Sivun voi poistaa vain, kun siinä ei ole yhtään osiota, ja mallilla on aina oltava vähintään yksi sivu.

## Osiot

- **Lisää osio sivulle Yleistä**, jossa on sen välilehden nimi, jolla olet, lisää osion. Valitse sille merkki, anna nimi ja valitse **Lisää se**.
- **Nimeä uudelleen** muuttaa sen otsikkoa tässä mallissa.
- **Siirrä kohteeseen** siirtää sen toiselle sivulle.
- Vedä sitä kahvasta muuttaaksesi sen paikkaa sivulla.
- **Poista** ottaa sen pois tästä mallista. Osio itse säilyy koskemattomana, eikä mikään muu sitä sisältävä malli muutu.

Osiota voi kantaa useampi kuin yksi malli. Kun muutat kenttää jaetussa tai julkaistussa osiossa, Monica antaa osiolle uuden version, ja muut mallit pysyvät täsmälleen ennallaan.

## Kentät

- **Lisää kenttä** avaa sivun, joka kysyy **Mikä sen nimi on?** ja **Ja millainen asia se on?** Kirjoita **Nimike**, valitse tyyppi ja valitse **Lisää kenttä**. Tyyppi, joka tarjoaa vaihtoehtoja, kysyy myös, mistä arvolistasta vaihtoehdot tulevat, kuten sivu @doc(customise.value-lists) selittää.
- Valitse kenttä avataksesi sen asetukset: sen **Nimike**, **Ohjeteksti** ja **Täyteteksti** sekä se, onko se **Pakollinen**, **Arkaluonteinen** vai **Korostettu**. Valitse **Tallenna kenttä**.
- Vedä kenttää kahvasta siirtääksesi sitä osionsa sisällä.
- Jos haluat poistaa kentän, avaa se, valitse **Poista kenttä** ja vahvista sitten. Se poistetaan vain luonnoksesta. Julkaistu versio säilyttää sen.

Kentän tyyppi on lukittu, kun se on lisätty. Jos haluat vaihtaa sen, poista kenttä ja lisää haluamasi.

### Kentät toistuvan lohkon sisällä

**Toistoryhmä** sisältää kenttiä, joita kysytään uudelleen jokaiselle merkinnälle, kuten lemmikin jokaisen hoitajan henkilöä ja roolia. Avaa toistoryhmä ja valitse **Lisää kenttä sisään**. Toistoryhmä ei voi olla toisen toistoryhmän sisällä.

### Arkaluonteiset ja korostetut kentät

- **Arkaluonteinen** piilottaa arvon näytöltä, kunnes paljastat sen, ja jättää sen pois jakolinkistä, ellet sisällytä arkaluonteisia kenttiä. Se ei ole lukko: kuka tahansa tilillesi kirjautunut voi paljastaa sen.
- **Korostettu** näyttää arvon yhteystiedon sivun yläosassa sen osion lisäksi.

Monica käyttää joitakin kenttiä myös kaksoiskappaleiden havaitsemiseen, kuten mallin **Perusyhteystieto** sähköposti- ja puhelinkenttiä. Tätä asetusta ei voi tällä hetkellä muuttaa rakentimesta.

## Julkaise luonnos

Valitse **Julkaise tämä versio**. Monica kertoo, että versio on julkaistu, eikä sitä voi sen jälkeen muuttaa.

:::note
Kun mallissa on useita sivuja, jokaisella sivulla on oltava vähintään yksi osio ennen julkaisemista. Poista tyhjä sivu tai lisää siihen ensin osio.
:::

Julkaiseminen ei muuta yhtään yhteystietoa. Jos haluat siirtää yhteystiedot uuteen versioon, katso @doc(templates.apply-new-version). Jotta uudet yhteystiedot alkaisivat siitä, valitse se oletusmalliksi kohdassa @doc(vaults.settings, "holvin asetukset").

## Mitä malli kuvaa

Kun luot mallin, **Mitä se kuvaa** kertoo, onko se tarkoitettu yhteystiedoille vai yhdelle luomallesi tietuetyypille, kuten **Eläimet**. Se määrää, missä mallia tarjotaan: yhteystietojen malli näkyy vain, kun joku lisää yhteystiedon, ja eläinten malli vain, kun joku lisää eläimen.

Tätä valintaa ei voi muuttaa myöhemmin, koska jokainen mallilla tehty tietue näyttäisi silloin kenttiä, jotka on tarkoitettu jollekin muulle. Jos valitsit väärin, luo toinen malli ja poista tämä, kun mikään ei sitä käytä.

## Nimeä malli uudelleen tai poista se

Valitse mallin kohdalla **Muokkaa** muuttaaksesi sen nimeä ja kuvausta, eli kenttiä **Nimi** ja **Kuvaus**. Sen tunniste, osoitteen lyhyt nimi, ei koskaan muutu, joten vanhat linkit toimivat edelleen.

Jos haluat poistaa mallin, valitse samalla näytöllä **Poista malli** ja vahvista. Monica kieltäytyy, kun jokin yhteystieto käyttää yhä jotakin sen versiota, ja sanoo **Malli näyttää yhä tietueita ja säilyy.** Siirrä ensin nuo yhteystiedot toiseen malliin, yksi kerrallaan, kuten sivu @doc(contacts.change-template) selittää, tai kaikki kerralla listan tilastoista, kuten sivu @doc(templates.change-many) selittää. Poistetun mallin tunniste pysyy varattuna, jotta vanha linkki ei voi koskaan johtaa johonkin muuhun.

Viimeistä yhteystietojen mallia ei voi poistaa, koska uusi holvi aloittaa oman yhteystietosi siitä. Näyttö kertoo tämän painikkeen sijasta. Kun poistat mallin, josta holvi aloittaa uudet tietueensa, holvi siirtyy malliin **Perusyhteystieto** tai, jos Perusyhteystieto on poistettu, seuraavaan Monican toimittamaan malliin ja sitten johonkin omistasi.

Näytöt mainitsevat mallin poistamisen sijaan sen pois käytöstä ottamisen. Verkossa ei vielä ole siihen toimintoa.

## Monican toimittamat mallit

Monican toimittamat mallit, kuten **Perusyhteystieto**, **Peruseläin** ja **Eläin**, on listattu kohdassa **Tulee Monican mukana**. Ne toimivat sellaisinaan, ja lista ehdottaa kopioimaan yhden ennen sen muuttamista. Seuraa sivua @doc(templates.build-your-own) tehdäksesi oman kopion.

## Seuraavat vaiheet

- @doc(templates.apply-new-version, "Siirrä yhteystiedot uuteen versioon").
- @doc(templates.import-export, "Jaa malli tiedostona").
