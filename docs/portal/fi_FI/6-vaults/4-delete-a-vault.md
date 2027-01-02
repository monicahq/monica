---
id: vaults.delete
title: Poista holvi
description: Opi, mitä holvin poistaminen poistaa mukanaan, mitä tarkistaa ensin ja miten poistat sen pysyvästi.
slug: poista-holvi
section: holvit
last_updated: 2027-01-01
---

# Poista holvi

Poista holvi, jota et enää tarvitse, kaiken sen sisällön kanssa.

:::warning
Holvin poistaminen poistaa jokaisen sen yhteystiedon ja profiilin kaiken niistä kirjoitetun kanssa. Mikään Monicassa ei palauta holvia, joten tätä ei voi kumota.
:::

## Mitä holvin mukana lähtee

- **Jokainen sen yhteystieto**, osioineen, suhteineen, aktiviteetteineen ja muistutuksineen. Niiden muistutukset pysähtyvät.
- **Jokainen sen profiili**, kuten lemmikkisi.
- **Jokainen jakolinkki sen yhteystietoihin.** Kuka tahansa, jolla on yksi näistä linkeistä, ei voi enää avata sitä.

Muut holvisi eivät muutu, eivätkä mallisi, suhde- ja aktiviteettityyppisi tai tilisi asetukset.

## Ennen kuin poistat sen

Jos haluat säilyttää jonkun, voit tallentaa hänet ensin. Avaa hänen sivullaan **Muokkaa yhteystietoa** -painikkeen vieressä oleva valikko ja valitse **Vie vCard-muodossa**. Tämä tallentaa yhden yhteystiedon kerrallaan tiedostona, jonka puhelimesi tai osoitekirjasi osaa lukea.

## Poista holvi

::::steps
:::step title="Avaa holvin asetukset"
Valitse holvin sivupalkista **Holvin asetukset**.
:::

:::step title="Aloita poistaminen"
Valitse kohdassa **Poista tämä holvi** **Poista tämä holvi**.

::screenshot{label="Paneeli Poista tämä holvi, jossa kerrotaan, että kaikki holviin tallennettu poistetaan sen mukana eikä mikään palauta holvia" src="1-vaults.settings.index.webp"}
:::

:::step title="Lue vahvistus"
Monica kysyy **Poistetaanko ”Työ”?**, holvisi nimellä, ja kertoo, montako yhteystietoa poistetaan sen mukana.
:::

:::step title="Vahvista"
Valitse **Poista holvi**. Jos et halua jatkaa, valitse **Säilytä se**.
:::
::::

Monica sanoo **Holvi on poistettu.** ja vie sinut oletusholviisi, tai takaisin kohtaan **Holvisi**, jos olet ottanut holvien luettelon käyttöön.

## Jos se oli oletusholvisi

Kun poistettava holvi on oletus, jostakin muusta holvistasi tulee oletus, ja uudet tietueet menevät sinne. Vahvistus kertoo tämän ennen kuin valitset.

## Jos painike on harmaana

Kun holvien luettelo on pois päältä, kuten uudella tilillä, oletusholvia ei voi poistaa, koska sinne Monica vie sinut kirjautuessasi. **Poista tämä holvi** on harmaana ja kertoo sen. Kytke **Näytä holvien luettelo** päälle kohdassa **Asetukset** ja poista sitten holvi. Sivu @doc(account.preferences) kertoo asetuksesta.

## Jos se oli ainoa holvisi

Kun holvien luettelo on päällä, voit poistaa myös viimeisen holvisi. Vahvistus varoittaa, ettei tililläsi ole sen jälkeen mitään. **Holvisi** sanoo **Ei vielä holvia**, ja **Tee ensimmäinen** aloittaa uuden holvin, josta tulee oletus.

## Seuraavat vaiheet

- @doc(vaults.create, "Luo holvi") aloittaaksesi alusta.
- Lue @doc(concepts.model) nähdäksesi, miten holvit sopivat yhteen muun Monican kanssa.
