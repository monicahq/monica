---
id: customise.profile-types
title: Luo profiilityyppi
description: Luo profiilityyppi asioille, jotka eivät ole ihmisiä, kuten kasveille tai yrityksille, sisäänrakennettujen Eläinten rinnalle.
slug: profiilityypit
section: mallit-ja-mukauttaminen
last_updated: 2026-12-20
---

# Luo profiilityyppi

Profiili pitää kirjaa jostakin, joka ei ole ihminen. Monica antaa sinulle aluksi yhden tyypin, **Eläimet**, ja voit luoda muita, kuten **Kasvit** tai **Yritykset**. Sivu @doc(profiles.add) selittää profiilit ja sivu @doc(concepts.model), miten ne liittyvät yhteystietoihin.

Avaa asetuksesi ja valitse kohdasta **Yhteystiedot ja tyypit** **Yhteystiedot ja muut**. **Yhteystiedot** on listattu ensin, merkittynä **Sisäänrakennettu**: se on tyyppi, jonka jokainen holvi pitää, eikä sitä voi poistaa.

## Luo profiilityyppi

::::steps
:::step title="Avaa lomake"
Valitse **Luo profiilityyppi**.
:::

:::step title="Anna nimi"
Kirjoita kohtaan **Nimi, yksikkö** `Kasvi` ja kohtaan **Nimi, monikko** `Kasvit`. **Tunniste** muodostetaan nimestä, jos jätät sen tyhjäksi.

::screenshot{label="Lomake tietuetyypin luomiseen, ja siinä yksikkö- ja monikkonimet, tunniste, kuvakkeen ja värin valitsimet sekä saatavuuden valintaruutu" src="1-settings.entityTypes.new.webp"}
:::

:::step title="Valitse, miltä se näyttää"
Valitse **Kuvake** ja **Väri**. Ne merkitsevät tämän profiilityypin holvin sivupalkissa.
:::

:::step title="Luo se"
Jätä **Tämän tyypin uusia tietueita voi luoda** päälle ja valitse **Luo tyyppi**.
:::
::::

Monica sanoo **Tyyppi on luotu.**

:::note
Uusi profiilityyppi ilmestyy jokaisen holvin sivupalkkiin, kun jokin sen malleista on julkaistu. Siihen asti uudella profiililla ei ole mistä aloittaa, joten tyyppi pysyy piilossa.
:::

Tallennuksen jälkeen profiili ilmestyy listaansa ja aukeaa omalle sivulleen, jossa voit lukea ja korjata sitä. Sivu @doc(profiles.add) näyttää, miten.

## Järjestä, ota pois käytöstä tai poista

- **Järjestä uudelleen.** Vedä riviä muuttaaksesi järjestystä, jossa tyypit näkyvät holvin sivupalkissa.
- **Ota pois käytöstä.** Ota tyypin kohdalla pois päältä **Tämän tyypin uusia tietueita voi luoda**. Kukaan ei voi lisätä uusia, ja nykyiset profiilit säilyvät.
- **Poista.** Valitse **Poista tämä tyyppi** ja sitten **Poista tyyppi**. Tämä toimii vain, kun tämän tyypin profiileja ei ole. Muuten Monica sanoo **Tyyppi sisältää yhä tietueita ja säilyy.** ja ehdottaa sen sijaan sen pois käytöstä ottamista.

## Seuraavat vaiheet

- @doc(profiles.add, "Pidä kirjaa lemmikistä").
