---
id: export.vcard
title: Vie yhteystieto vCardina
description: Lataa yksi yhteystieto .vcf-tiedostona, jonka mikä tahansa osoitekirja voi tuoda, luovuttaaksesi sen kerran.
slug: vie-yhteystieto-vcardina
section: jakaminen-vienti-ja-synkronointi
last_updated: 2026-12-20
---

# Vie yhteystieto vCardina

vCard on pieni tiedosto, jonka pääte on `.vcf` ja jonka mikä tahansa osoitekirja osaa lukea: puhelimen yhteystietosovellus, sähköpostiohjelma tai toinen Monican kopio. Vie yhteystieto näin, kun haluat luovuttaa sen kerran tai säilyttää kopion jostakusta ennen kuin poistat hänet.

## Vie yhteystieto

::::steps
:::step title="Avaa yhteystieto"
Avaa sen henkilön sivu, jonka haluat viedä, esimerkiksi Joey Tribbiani.
:::

:::step title="Vie"
Avaa **Muokkaa yhteystietoa** -painikkeen vieressä oleva valikko ja valitse **Vie vCard-muodossa**. Selaimesi lataa tiedoston, joka on nimetty yhteystiedon mukaan, esimerkiksi `joey-tribbiani.vcf`.

::screenshot{label="Joey Tribbianin sivun yläosa, jossa Muokkaa yhteystietoa -painike ja sen vieressä valikkopainike" src="1-contacts.show.webp"}
:::

:::step title="Avaa se toisaalla"
Avaa tiedosto laitteella tai ohjelmassa, jonka pitäisi saada yhteystieto. Useimmat osoitekirjat tuovat sen heti.
:::
::::

## Mitä tiedosto sisältää

Tiedosto sisältää sen, minkä osoitekirja ymmärtää: nimen, lempinimen, syntymäpäivän ja muut vuosittaiset päivämäärät, sähköpostiosoitteet, puhelinnumerot, postiosoitteet, verkkosivun, luokat ja valokuvan. Kaikki muu, minkä kirjoitit Monicaan, kuten muistiinpanot, suhteet ja aktiviteetit, jää Monicaan.

:::warning
Tiedosto sisältää arkaluonteisiksi merkitsemäsi kentät. Jokainen, joka sen saa, voi lukea ne. Jos haluat jakaa vain osan tiedoista, käytä sen sijaan @doc(sharing.create-link, "jakolinkkiä").
:::

## Useampi kuin yksi yhteystieto

- **Ryhmä.** Avaa ryhmän sivulla **Lisää joku** -painikkeen vieressä oleva valikko ja valitse **Vie vCard-muodossa**. Tiedosto sisältää ryhmän oman kortin ja sen jälkeen kortin jokaisesta ryhmän jäsenestä.
- **Kokonainen holvi tai koko tilisi.** **Viedä** asetuksissasi tai **Vie tämä holvi** holvin asetuksissa valmistelee Monica-viennin, `.json`-tiedoston vCardin sijaan, jonka voit ladata seitsemän päivän ajan.

Jos haluat tuoda yhteystietotiedoston, seuraa ohjetta @doc(import.vcard). Jos haluat tuoda yhteystietoja puhelimesta tai pitää puhelimen ja holvin jatkuvasti ajan tasalla, ota käyttöön [CardDAV ja CalDAV](/docs/carddav). Se toimii molempiin suuntiin.

## Seuraavat vaiheet

- @doc(integrations.overview, "Yhdistä Monica muihin työkaluihin") jatkuvaa synkronointia varten.
