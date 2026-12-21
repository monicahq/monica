---
id: duplicates.review
title: Tarkista mahdolliset kaksoiskappaleet
description: Katso, mitkä yhteystiedot Monica ehdottaa samaksi henkilöksi, miksi se ehdotti niitä, ja merkitse parit, jotka eivät ole sama henkilö.
slug: tarkista-mahdolliset-kaksoiskappaleet
section: tietojen-siistina-pitaminen
last_updated: 2026-12-20
---

# Tarkista mahdolliset kaksoiskappaleet

Monica etsii holvista ihmisiä, jotka voivat olla sama henkilö, ja listaa heidät sinun ratkaistavaksesi. Se vain ehdottaa: mitään ei yhdistetä, ennen kuin itse päätät niin.

## Miten Monica löytää ne

Monica ehdottaa paria, kun:

- **Heidän nimensä ovat samankaltaisia.** Kaksi yhteystietoa, joiden nimet näyttävät lähes samoilta, kuten ”Phoebe Buffay” ja ”Phoebe Bufay”.
- **He jakavat tiedon, joka tunnistaa jonkun.** Kaksi yhteystietoa, joilla on sama sähköpostiosoite tai sama puhelinnumero, nimistä riippumatta.

Jokaisen parin kohdalla kerrotaan, miksi sitä ehdotettiin, esimerkiksi **heidän nimensä ovat samankaltaisia** tai **he jakavat osoitteen phoebe.buffay@smellycat.example**.

Sinua itseäsi esittävää yhteystietoa ei koskaan ehdoteta.

Monica etsii taustalla kolmena ajankohtana: pian sen jälkeen, kun lisäät yhteystiedon tai vaihdat hänen nimensä, joka yö koko holvista ja aina, kun pyydät sitä. Yöllinen haku huomaa myös mallin, johon on juuri tullut tunnistava kenttä. Kun tuonti kirjoittaa holviin, Monica odottaa ja hakee kyseisestä holvista kerran tuonnin päätyttyä.

## Avaa lista

::::steps
:::step title="Avaa holvin ihmiset"
Valitse holvin sivupalkista **Ihmiset**.
:::

:::step title="Avaa kaksoiskappaleet"
Avaa **Lisää joku** -painikkeen vieressä oleva valikko ja valitse **Hallitse kaksoiskappaleita**. Näyttö **Ihmiset, jotka voivat olla sama henkilö** listaa kaikki parit kohdassa **Mahdolliset kaksoiskappaleet**.

::screenshot{label="Näyttö Ihmiset, jotka voivat olla sama henkilö, jossa Joey Tribbiani ja Joseph Tribbiani on listattu mahdolliseksi kaksoiskappaleeksi ja Vertaa niitä -painike" src="1-vaults.duplicates.index.webp"}
:::
::::

Kun tarkistettavia pareja ei ole, näytössä lukee **Mikään ei näytä kaksinkertaiselta**.

## Etsi uudelleen heti

Jos haluat hakea odottamatta yötä, valitse **Etsi kaksoiskappaleita**. Monica sanoo **Etsitään kaksoiskappaleita.** Haku toimii taustalla, joten palaa näyttöön hetken kuluttua nähdäksesi tuloksen. Jos holviin tuodaan parhaillaan tietoja, Monica sanoo sen sijaan **Haku odottaa tuontia.** ja hakee itse, kun tuonti on päättynyt.

## Ratkaise pari

Valitse kullekin parille jompikumpi kahdesta toiminnosta:

- **Vertaa niitä**, jos he voivat olla sama henkilö. Monica avaa molemmat tietueet vierekkäin valmiina yhdistettäviksi. @doc(duplicates.merge) kertoo lopun.
- **Kaksi eri ihmistä**, jos he eivät ole. Phoebella ja hänen kaksoissiskollaan Ursulalla on sama sukunimi ja samat kasvot, mutta he ovat kaksi ihmistä.

:::note
**Kaksi eri ihmistä** on lopullinen valinta. Monica sanoo **Tätä paria ei nosteta enää esiin.**, eikä se ehdota näitä kahta ihmistä enää koskaan toisilleen.
:::

## Seuraavat vaiheet

- @doc(duplicates.merge, "Yhdistä kaksi yhteystietoa"), jotka ovat sama henkilö.
