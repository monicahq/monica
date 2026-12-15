---
id: admin.moderation
title: Tarkista markkinapaikan ehdotukset
description: Lue, mitä joku lähetti markkinapaikalle, päästä se luetteloon tai hylkää se perusteluin ja tiedä, mitä tekijälle kerrotaan.
slug: tarkista-markkinapaikan-ehdotukset
section: yllapida-omaa-instanssia
last_updated: 2026-12-05
---

# Tarkista markkinapaikan ehdotukset

Mikään ei pääse instanssisi markkinapaikalle, ennen kuin ylläpitäjä on lukenut sen. Tämä sivu näyttää, missä ehdotukset odottavat, miten yksi hyväksytään tai hylätään ja mitä tekijä saa.

*Instanssin ylläpitäjille.*

@doc(marketplace.overview, "Markkinapaikka") on malleista ja osioista koostuva julkinen luettelo, jonka ihmiset ovat rakentaneet ja tarjoavat kaikille muille instanssissa.

## Jono on toistaiseksi tyhjä

Ihmiset eivät voi vielä lähettää mitään. Näkymä, jossa joku jakaa mallin, sanoo **Ilmoituksen kirjoittaminen ei ole vielä avoinna**, eikä mikään instanssin asetus avaa sitä aiemmin. Ennen kuin julkaiseminen on rakennettu, **Markkinapaikan tarkistus** näyttää **Mikään ei odota**, ja kaikki alla kuvaa sitä, mitä teet, kun ehdotuksia alkaa tulla.

Itse luettelo on pidetty pois näkyvistä `marketplace`-ominaisuuslipulla. @doc(admin.flags) selittää, miten lippu kytketään päälle.

## Missä ehdotukset odottavat

Valitse ylläpitoalueella kohdasta **Käsiteltävät** **Markkinapaikan tarkistus**. **Yleiskatsaus** kertoo myös, kuinka moni ehdotus odottaa, ja siinä on linkki nimeltä **Avaa tarkistus**.

Lista sisältää jokaisen version, joka odottaa päätöstä, vanhin ensin. Jokainen tekijä lähettää ilmoituksen version, joten ilmoitus, joka on jo luettelossa, palaa tänne aina, kun sen tekijä lähettää uuden version. Rivillä on ilmoituksen nimi, sen tekijä, sen luokka, versionumero, päivä, jona se lähetettiin, ja kuinka kauan se on odottanut.

## Lue ehdotus

::::steps
:::step title="Avaa ehdotus"
Valitse rivillä **Lue se**. Näkymän yläosa toistaa tekijän, luokan, version ja päivän, jona se ehdotettiin.
:::

:::step title="Lue, mitä tekijä sanoo"
**Mitä tekijä sanoo** sisältää kentät **Yhteenveto** ja **Kuvaus**, jotka ihmiset lukevat luettelossa. Kun tekijä selitti päivityksen, **Mikä muuttui tässä versiossa** näyttää sen.
:::

:::step title="Lue, mitä ihmiset asentavat"
**Mitä ihmiset asentavat** näyttää rakenteen, jonka tämä versio kopioi tiliin, täsmälleen sellaisena kuin se lähetettiin. Se näytetään jäsenneltynä tekstinä (JSON), ei mallin esikatseluna. Tarkista, että se vastaa kuvausta ja ettei mikään kenttä sisällä jotain, minkä ei pitäisi olla julkista.
:::

:::step title="Päätä"
**Päätöksesi** sisältää kaksi alla kuvattua valintaa.
:::
::::

:::warning
Päätös on lopullinen. Kun versio on hyväksytty tai hylätty, näkymä kertoo vain, kuka päätti, eikä ylläpitoalueella ole tapaa kumota sitä.
:::

## Päästä se luetteloon

Valitse **Päästä se luetteloon**. Monica vahvistaa viestillä **Se on luettelossa.**

- Versiosta tulee se, jonka ihmiset asentavat luettelosta, tuosta hetkestä alkaen.
- Ketään, jolla on aiempi versio, ei siirretä. Kopio, jonka joku on jo asentanut, pysyy täsmälleen sellaisena kuin se on.
- Tekijä saa sähköpostin, jonka otsikkona on ilmoituksen nimi ja sen perässä **on markkinapaikalla**. Se nimeää version, joka hyväksyttiin, ja sisältää painikkeen **Katso se markkinapaikalla**.

## Hylkää se

Kirjoita syy kohtaan **Miksi se hylätään** ja valitse sitten **Hylkää tämä versio**. Syy on pakollinen, ja tekijä lukee sen sanasta sanaan, joten kirjoita, mitä hänen pitäisi korjata.

Esimerkiksi Ross Geller lähettää version 2 mallista nimeltä Museotyökaverit, ja yksi kenttä pyytää kotiosoitetta, jota kuvaus ei koskaan mainitse. Voisit kirjoittaa: ”Kuvaus ei mainitse Kotiosoite-kenttää. Poista se tai kerro, mihin sitä tarvitaan, ja lähetä sitten uusi versio.”

- Versio pysyy poissa luettelosta.
- Kun saman ilmoituksen aiempi versio on jo luettelossa, tuo aiempi versio pysyy siellä ja ihmiset asentavat sitä edelleen.
- Tekijä saa sähköpostin, joka kertoo, ettei versiota hyväksytty, ja näyttää syysi. Se kertoo myös, ettei mitään hänen rakentamaansa ole kosketettu eikä hänen tililtään ole poistettu mitään.

Tekijä vastaa hylkäykseen lähettämällä uuden version, joka palaa tähän jonoon.

## Mitä säilytetään

Molemmat päätökset kirjataan näkymään **Ylläpitäjäloki** nimelläsi, versionumerolla ja ilmoituksen nimellä. Ilmoitus säilyttää myös päättäneen ylläpitäjän nimen, minkä toinen ylläpitäjä näkee avatessaan version, josta on jo päätetty.

## Seuraavat vaiheet

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
