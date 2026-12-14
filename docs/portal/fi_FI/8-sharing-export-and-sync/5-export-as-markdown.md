---
id: export.markdown
title: Vie yhteystieto Markdown-muodossa
description: Lataa tai kopioi kaikki, mitä olet tallentanut yhdestä yhteystiedosta, tekstidokumenttina säilytettäväksi tai annettavaksi tekoälyavustajalle.
slug: vie-yhteystieto-markdown-muodossa
section: jakaminen-vienti-ja-synkronointi
last_updated: 2026-11-20
---

# Vie yhteystieto Markdown-muodossa

Markdown on pelkkää tekstiä, jossa on muutama merkintä otsikoille ja listoille, joten se luetaan sellaisenaan hyvin ja jokainen tekoälyavustaja ymmärtää sen. Vie yhteystieto näin, kun haluat kysyä avustajalta jostakusta, esimerkiksi mitä Jimille kannattaa antaa syntymäpäivälahjaksi, tai säilyttää luettavan kopion kaikesta, minkä olet hänestä kirjoittanut.

## Lataa tai kopioi yhteystieto

::::steps
:::step title="Avaa yhteystieto"
Avaa sen henkilön sivu, jonka haluat viedä, esimerkiksi Pam Beesly.
:::

:::step title="Lataa tiedosto"
Avaa **Muokkaa yhteystietoa** -painikkeen vieressä oleva valikko ja valitse **Vie Markdown-muodossa**. Selaimesi lataa tiedoston, joka on nimetty yhteystiedon mukaan, esimerkiksi `pam-beesly.md`.

::screenshot{label="Phoebe Buffayn sivun yläosa, jossa Muokkaa yhteystietoa -painike ja sen vieressä valikkopainike" src="1-contacts.show.webp"}
:::

:::step title="Tai kopioi teksti"
Valitse sen sijaan **Kopioi Markdown-muodossa**. Sama teksti tulee leikepöydälle valmiina liitettäväksi keskusteluun avustajan kanssa. Sivu sanoo **Kopioitu**, kun teksti on siellä.
:::
::::

## Mitä dokumentti sisältää

Dokumentti sisältää kaiken, mitä yhteystiedon sivu näyttää, samassa järjestyksessä:

- nimen, lempinimen ja muut nimen kirjoitustavat;
- jokaisen kentän, jossa on arvo, sen sivun ja osion alla, johon se kuuluu;
- suhteet luokittain;
- aktiviteetit uusin ensin, ja ketkä muut olivat paikalla;
- ryhmät, aktiiviset muistutukset ja lainat.

Osa, jossa ei ole mitään, jätetään pois. Otsikot kirjoitetaan sinun kielelläsi, ja se, minkä itse kirjoitit, pysyy täsmälleen sellaisena kuin kirjoitit sen. Dokumentti tehdään, kun pyydät sitä, eikä sitä koskaan tallenneta.

:::warning
Dokumentti sisältää arkaluonteisiksi merkitsemäsi kentät. Kaikki, joille sen annat, voivat lukea ne, myös avustajan takana oleva yritys. Poista se, mitä et halua jakaa, ennen kuin liität sen.
:::

## Ohjelmasta tai avustajasta

Sama dokumentti on saatavilla API:n ja MCP-palvelimen kautta, joten yhdistämäsi avustaja voi lukea kokonaisen yhteystiedon yhdellä askeleella. API:n ja MCP:n kautta arkaluonteiset arvot sisältyvät vain, jos avaimella on arkaluonteisten kenttien oikeus. Katso [API-viite](/docs/api) ja [MCP-palvelin](/docs/mcp).

Jokainen vienti, ladattiinpa se, kopioitiin tai haettiin, kirjataan tilisi lokiin.

## Seuraavat vaiheet

- @doc(export.vcard, "Vie yhteystieto vCardina") viedäksesi sen sen sijaan osoitekirjaan.
- @doc(integrations.overview, "Yhdistä Monica muihin työkaluihin") antaaksesi avustajan lukea holvisi suoraan.
