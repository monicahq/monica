---
id: import.vcard
title: Tuo vCard-tiedosto
description: Tuo .vcf-tiedoston yhteystiedot holviin, katso ensin, mitä tiedosto sisältää, ja valitse, mitä tapahtuu ihmisille, jotka holvissa jo on.
slug: tuo-vcard-tiedosto
section: jakaminen-vienti-ja-synkronointi
last_updated: 2026-12-20
---

# Tuo vCard-tiedosto

vCard-tiedosto, jonka pääte on `.vcf`, on se, mitä puhelin, sähköpostipalvelu tai toinen yhteystietosovellus vie. Se sisältää yhden yhteystiedon tai monta. Monica lukee sen, näyttää, mitä siinä on, ja lisää yhteystiedot holviin, kun vahvistat.

Tuonnin voi aloittaa kahdessa paikassa:

- **Holvin Ihmiset-sivulta.** Yhteystiedot menevät kyseiseen holviin, eikä sinulta kysytä, mihin.
- **Asetustesi Tuonti-näytöstä.** Valitset holvin tai nimeät uuden, kun tiedosto on luettu.

## Ennen kuin aloitat

- **Tapa vahvistaa, että se olet sinä.** Kun valitset **Lue tämä tiedosto**, Monica pyytää sinua vahvistamaan, että se olet sinä, salasanallasi, avainkoodilla tai sähköpostiosoitteeseesi lähetetyllä linkillä.
- **Holvi yhteystiedoille tai tilaa uudelle.** Ilmainen paketti rajoittaa, kuinka monta yhteystietoa ja holvia tilillä voi olla, kuten @doc(reference.limits) listaa. Jos tiedosto ylittäisi rajan, Monica kieltäytyy aloittamasta ja kertoo, minkä.

## Tuo tiedosto holviin

::::steps
:::step title="Avaa tuonti holvista"
Avaa holvi ja sitten **Ihmiset**. Valitse **Lisää joku** -painikkeen vieressä olevasta valikosta **Tuo vCard-tiedosto**. Näyttö nimeää holvin, johon yhteystiedot menevät.
:::

:::step title="Valitse tiedosto"
Valitse `.vcf`-tiedostosi ja paina **Lue tämä tiedosto**. Mitään ei vielä kirjoiteta. Monica listaa, kuinka monta yhteystietoa tiedostossa on ja kuinka monta sähköpostiosoitetta, puhelinnumeroa, osoitetta ja valokuvaa niillä on.
:::

:::step title="Aloita tuonti"
Holvi näytetään, eikä sitä voi vaihtaa. Paina **Aloita tuonti**. Kun tuonti päättyy, saat sähköpostin, ja näytössä lukee, kuinka monta yhteystietoa tuli mukaan ja mitkä kortit jätettiin pois.
:::
::::

Tällä tavalla voi tuoda vain vCard-tiedoston. Holvista lähetetty Monican vientitiedosto evätään luettuaan, ja syy ohjaa sinut asetustesi Tuonti-näyttöön.

## Tuo tiedosto asetuksista

::::steps
:::step title="Avaa tuontinäyttö"
Avaa **asetukset** ja sitten **Tuonti**. Näyttö listaa jokaisen hyväksymänsä tiedostotyypin: Monica 4:n vienti ja Monican vienti, molemmat päätteellä `.json`, sekä vCard-tiedosto, jonka pääte on `.vcf`.
:::

:::step title="Valitse tiedosto"
Valitse `.vcf`-tiedostosi ja paina **Lue tämä tiedosto**. Mitään ei vielä kirjoiteta, ja Monica listaa, mitä tiedostossa on.
:::

:::step title="Valitse holvi"
Valitse olemassa oleva holvi tai nimeä uusi. vCard-tiedosto ei koskaan kysy, kuka yhteystiedoista olet sinä, koska se ei nimeä ketään.
:::

:::step title="Aloita tuonti"
Paina **Aloita tuonti**. Kun tuonti päättyy, saat sähköpostin, ja näytössä lukee, kuinka monta yhteystietoa tuli mukaan ja mitkä kortit jätettiin pois.
:::
::::

## Kun ihmiset ovat jo holvissa

Jokainen tuotu yhteystieto muistaa sen kortin tunnisteen, josta se tuli. Kun holvissa on jo yhteystietoja, jotka on tehty tämän tiedoston korteista, Monica kertoo, kuinka monta, ja kysyy kerran kaikista:

- **Jätä heidät pois.** Tämä valinta on jo valittuna.
- **Lisää heidät uudelleen uusina yhteystietoina.** Jokainen pari näkyy silloin Kaksoiskappaleet-näytössä, jossa voit yhdistää ne.

Tuonti vain lisää yhteystietoja. Se ei koskaan muuta holvissa jo olevaa yhteystietoa, yhdistä siihen mitään eikä korvaa sitä.

## Mitä tulee mukaan

Jokainen nimi, sähköpostiosoite, puhelinnumero, postiosoite, syntymäpäivä ja upotettu valokuva tulee mukaan. Se, mille yhteystietomallissa ei ole kenttää, jää yhteystiedon korttiin, ja raportti laskee sen. Verkko-osoitteena annettua valokuvaa ei ladata, ja raportti laskee sen mukaan tulemattomaksi.

Jotkin kortit jätetään pois, ja raportti listaa jokaisen sen sijainnin kanssa tiedostossa ja nimen, jonka se kantoi:

- kortti, joka on vaurioitunut tai katkennut;
- kortti, jolla ei ole nimeä, organisaatiota, lempinimeä, sähköpostiosoitetta eikä puhelinnumeroa;
- ryhmäkortti, joka listaa muita kortteja jäseninään.

Jokainen tiedoston kortti joko tuodaan tai listataan, joten mikään ei katoa huomaamatta.

## Peru tuonti

Kun tuonti kirjoittaa, paina **Pysäytä tuonti** ja sitten **Pysäytä ja kumoa se** poistaaksesi kaiken, minkä se kirjoitti. Tilisi jää sellaiseksi kuin se oli ennen sen alkua.

## Seuraavat vaiheet

- @doc(export.vcard) viedäksesi yhteystiedon tiedostona.
- @doc(import.monica-classic) siirtyäksesi Monica Classicista.
