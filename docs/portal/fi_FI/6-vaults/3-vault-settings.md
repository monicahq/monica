---
id: vaults.settings
title: Muuta holvin nimeä, väriä, oletusmallia ja osioita
description: Nimeä holvi uudelleen, muuta sen väriä ja kuvausta, valitse malli, josta sen uudet yhteystiedot alkavat, ja valitse, mitkä osiot se näyttää.
slug: holvin-asetukset
section: holvit
last_updated: 2026-11-25
---

# Muuta holvin nimeä, väriä, oletusmallia ja osioita

Jokaisella holvilla on omat asetuksensa: mikä sen nimi on, sen väri, malli josta sen uudet yhteystiedot alkavat ja mitkä osiot se näyttää.

Nämä asetukset ovat **Yleistä**-välilehdellä. Sen vieressä oleva **Roskakori**-välilehti sisältää sen, minkä poistit holvista: @doc(vaults.trash) kertoo siitä.

Avataksesi ne mene holviin ja valitse sen sivupalkista **Holvin asetukset**.

::screenshot{label="Henkilökohtaisen holvin Holvin asetukset -näyttö, jossa Minkä niminen tämä holvi on, Mistä uusi yhteystieto alkaa, Mitä tämä holvi näyttää ja Poista tämä holvi" src="1-vaults.settings.index.webp"}

## Nimeä se uudelleen tai vaihda sen väri

::::steps
:::step title="Muuta tiedot"
Muuta kohdassa **Minkä niminen tämä holvi on** **Nimi**, **Kuvaus** tai **Väri**.
:::

:::step title="Tallenna"
Valitse **Tallenna muutokset** kyseisen paneelin alta.
:::
::::

Monica sanoo **Holvi on tallennettu.** Uusi nimi ja väri näkyvät holvinvaihtajassa ja kohdassa **Holvisi** heti. Mikään holvin sisällä ei muutu.

## Valitse, mistä uusi yhteystieto alkaa

Malli päättää, mitä välilehtiä, osioita ja kenttiä yhteystiedon sivulla on. Jokaisella holvilla on yksi oletusmalli uusille yhteystiedoille, ja **Lisää joku** käyttää sitä, ellet valitse toista lomakkeella. Sivu @doc(concepts.model) kertoo malleista.

::::steps
:::step title="Valitse malli"
Avaa kohdassa **Mistä uusi yhteystieto alkaa** **Oletusmalli**. Luettelo ryhmittelee jokaisen yhteystietomallisi julkaistut versiot ja merkitsee uusimman **(uusin)**.
:::

:::step title="Tallenna"
Valitse **Tallenna muutokset** kyseisen paneelin alta.
:::
::::

Monica sanoo **Malli on tallennettu.** Vain tästä lähtien lisäämäsi yhteystiedot alkavat siitä: holvissa jo olevat yhteystiedot säilyttävät mallin, jolle ne kirjoitettiin. Siirtääksesi yhden niistä toiseen versioon katso @doc(contacts.edit).

Luettelossa näkyvät vain julkaistut versiot. Luonnosta, jota vielä muokkaat, ei tarjota, ennen kuin julkaiset sen.

Jos poistat mallin, jota holvi käyttää oletuksenaan, holvi jää ilman. Uuden yhteystiedon lomakkeessa lukee silloin **Tässä holvissa ei ole mallia josta uudet yhteystiedot alkaisivat.**, kunnes valitset tässä toisen oletuksen.

## Valitse, mitkä osiot holvi näyttää

Holvin sivupalkissa on kolme osiota kohtien **Yleiskatsaus**, **Muistutukset** ja **Holvin asetukset** alla:

| Osio | Mitä se sisältää |
| --- | --- |
| **Ihmiset** | Holvin yhteystiedot, keksimäsi tietuelajit ja sen ryhmät |
| **Tavarat** | Holvin omaisuuserät. Se näkyy vasta, kun tililläsi on omaisuustyyppi |
| **Tietopankki** | Holvin muistiinpanot ja listat |

Jos et koskaan käytä jotakin niistä tässä holvissa, voit piilottaa sen.

::::steps
:::step title="Käännä kytkimiä"
Kytke kohdassa **Mitä tämä holvi näyttää** pois päältä jokainen osio, jota et käytä. Jokaisen kytkimen vieressä oleva sana on **Näytetty** tai **Piilotettu**.
:::

:::step title="Tallenna"
Valitse **Tallenna muutokset** kyseisen paneelin alta.
:::
::::

Monica sanoo **Holvi on tallennettu.** Piilotetut osiot poistuvat tämän holvin sivupalkista, ja piilotettu **Ihmiset**-osio poistuu myös hausta: tämän holvin ihmisiä ei löydy sen haulla eikä silloin, kun haet kaikista holveista. Muiden holviesi sivupalkit eivät muutu.

Osion piilottaminen ei poista mitään, eikä se ole koskaan tapa pitää jotain yksityisenä:

- Yhteystieto, omaisuuserä tai muistiinpano aukeaa yhä linkistä, muistutuksesta tai kirjanmerkistä.
- API ja yhdistämäsi avustajat lukevat ja muuttavat yhä kaikkea osiossa.
- Kytkimen kytkeminen takaisin päälle ja tallentaminen tuo osion takaisin sellaisena kuin se oli.

## Seuraavat vaiheet

- @doc(vaults.delete, "Poista holvi"), jota et enää tarvitse.
- @doc(contacts.add, "Lisää henkilö") uudella oletuksella.
