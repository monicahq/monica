---
id: contacts.change-template
title: Vaihda yhteystiedon malli
description: Siirrä joku toiseen malliin, näe etukäteen, mitä kaikelle kirjoittamallesi hänestä tapahtuu, ja palaa takaisin, jos muutat mielesi.
slug: vaihda-yhteystiedon-malli
section: ihmiset
last_updated: 2026-11-25
---

# Vaihda yhteystiedon malli

Jokaisen yhteystiedon sivun muodon määrää malli. Malli päättää, mitä välilehtiä, osioita ja kenttiä sivu näyttää. Voit siirtää jonkun toiseen malliin milloin tahansa. Hänestä kirjoittamaasi ei koskaan poisteta, ja tämä sivu selittää tarkasti, minne mikin osa siitä menee.

Jos et ole vielä tutustunut malleihin, @doc(templates.introduction) selittää, mitä ne ovat ja miksi kahdella ihmisellä voi olla eri sivut.

## Milloin mallia kannattaa vaihtaa

Vaihda yhteystiedon malli, kun sivu ei enää sovi henkilölle. Esimerkiksi:

- Lisäsit Rachel Greenin mallilla **Perusyhteystieto**. Hän työskentelee nyt kanssasi, ja olet rakentanut **Kollega**-mallin, jossa on **Työ**-välilehti hänen työpisteelleen, tiimilleen ja esihenkilölleen. Kun siirrät Rachelin malliin **Kollega**, hän saa sen välilehden.
- Loit jonkun vahingossa väärällä mallilla, ja sivu kysyy vääriä asioita.
- Haluat poistaa mallin, ja Monica kieltäytyy, niin kauan kuin joku yhä käyttää sitä. Siirrä heidät ensin toiseen malliin.

Siirtääksesi monta ihmistä kerralla, esimerkiksi kaikki, jotka ovat yhä vanhassa mallissa, käytä sen sijaan ihmisluettelon **Tilastot**-sivua, kuten @doc(templates.change-many) selittää.

Mallia ei tarvitse vaihtaa yksittäisen vastauksen korjaamiseen tai kentän lisäämiseen yhdelle henkilölle. Muokkaa sen sijaan osiota, kuten @doc(contacts.edit) selittää. Sitä ei myöskään tarvita, jotta joku saisi käyttämästään mallista uudemman version: yhteystiedon sivu tarjoaa sen itse, kuten @doc(templates.apply-new-version) selittää.

## Vaihda malli

Malli valitaan **Muokkaa yhteystietoa** -näytöllä, jossa on se, mitä malli ei päätä henkilöstä: hänen kuvansa, nimensä ja itse malli.

::::steps
:::step title="Avaa Muokkaa yhteystietoa"
Avaa Rachelin sivu ja valitse **Muokkaa yhteystietoa**.
:::

:::step title="Avaa mallien lista"
Avaa **Malli**-paneelissa lista otsikon **Kohteen Rachel käyttämä malli** alla. Se näyttää jokaisen yhteystiedoille käytettävissä olevan mallin. Mallin, jolla on useita julkaistuja versioita, jokainen versio listataan, uusin merkittynä **Uusin**. Se, jota Rachel käyttää nyt, on valittuna.
:::

:::step title="Valitse malli"
Valitse **Kollega**. Monica ei vielä muuta mitään. Sen sijaan näkyviin tulee ruutu, joka kysyy **Vaihdetaanko kohteen Rachel malliksi Kollega?** ja listaa tarkasti, mitä Rachelin sivulle tapahtuu.
:::

:::step title="Lue, mitä tapahtuu, ja vahvista"
Lue ruudun listat, jotka kuvataan alla. Kun olet niihin tyytyväinen, valitse **Vaihda malli**. Jättääksesi kaiken ennalleen valitse **Peruuta**.
:::
::::

Monica vie sinut takaisin Rachelin sivulle, joka näyttää nyt mallin **Kollega** välilehdet ja osiot, ja ilmoittaa **Kohteen Rachel malli on nyt Kollega.**

**Malli**-paneeli näkyy vain, kun valittavana on jotain muuta. Jos sinulla on vain yksi yhteystietojen malli ja siitä vain yksi julkaistu versio, ei ole mihin vaihtaa, eikä paneelia näytetä.

## Mitä Monica kertoo ennen vahvistusta

Ruutu, joka tulee näkyviin, kun valitset mallin, alkaa tekstillä **Tietoja ei katoa.** Sitten se listaa vain Rachelia ja kyseistä mallia koskevat asiat:

- **Käyttämättömiin vastauksiin siirtyvät tiedot.** Jokainen kenttä nimetään sen osion kera, johon se kuuluu, esimerkiksi **Allergiat** osiossa **Terveys**. Nämä ovat vastauksia, joille uudessa mallissa ei ole paikkaa.
- **Takaisin tulevat tiedot.** Vastaukset, jotka asetettiin aiemmin syrjään ja joille uudessa mallissa on taas paikka.
- **Muistutukset, jotka pysähtyvät**, ja **muistutukset, jotka käynnistyvät uudelleen**.

Lista näkyy vain, kun siinä on jotain. Kun ruudussa ei ole listaa, mikään ei siirry kohtaan Käyttämättömät vastaukset.

Ennen kuin valitset mallin, rivi **Mallin vaihtamisella on seurauksia.** kertoo samat säännöt yleisesti. Valitse **Lue lisää** avataksesi sen.

## Mitä kullekin tiedolle tapahtuu

Mallin vaihtaminen muuttaa sivua, ei sitä, mitä kirjoitit. Tässä kerrotaan, minne kaikki menee.

### Vastaukset, joille on paikka uudessa mallissa

Vastaus siirtyy uuden mallin vastaavaan kenttään. Kenttä vastaa, kun se kysyy saman kysymyksen samalla tavalla: sama kenttä, samaa tyyppiä, esimerkiksi päivämäärä päivämäärälle. Monica etsii ensin samasta osiosta ja sitten mistä tahansa muualta mallista.

Rachelin syntymäpäivä, kirjattu mallissa **Perusyhteystieto**, näkyy mallin **Kollega** syntymäpäiväkentässä, jos sellainen on. Sen muistutus jatkaa toimintaansa koskemattomana.

### Vastaukset, joille ei ole paikkaa uudessa mallissa

Vastaus, jolle ei ole vastaavaa kenttää, siirtyy kohtaan **Käyttämättömät vastaukset**. Sitä ei poisteta. Se ei enää näy sivulla, koska sivu ei enää kysy sitä kysymystä, mutta Monica säilyttää sen.

Nähdäksesi nämä vastaukset avaa **Muokkaa yhteystietoa** -painikkeen vieressä oleva valikko, valitse **Versiohistoria** ja sitten **Käyttämättömät vastaukset**. Näyttö, **Vastauksia kysymyksiin joita ei enää kysytä**, listaa jokaisen ja sen, milloin sen käyttö päättyi.

Käyttämätön vastaus palaa itsestään heti, kun yhteystieto käyttää taas mallia, jossa on vastaava kenttä, olipa kyse siitä, että siirrät henkilön takaisin tai lisäät kentän malliin.

Tällaiseen kenttään tallennettu tiedosto, kuten skannattu käyntikortti, säilyy vastauksensa mukana ja palaa sen mukana.

### Muistutukset

Muistutus päivämäärälle, joka siirtyy kohtaan **Käyttämättömät vastaukset**, pysähtyy ja kertoo syyn. Se ei lähetä mitään, kun se on pysäytettynä. Se käynnistyy uudelleen, kun päivämäärä palaa.

Muistutus päivämäärälle, jolla on paikka uudessa mallissa, jatkaa toimintaansa.

### Mikä ei koskaan muutu

Jotkin asiat kuuluvat henkilölle, eivät mallille, eikä mallin vaihto koskaan kosketa niihin:

- nimi ja se, miten se luetaan;
- kuva;
- suhteet, aktiviteetit ja ryhmät;
- holvi, jossa henkilö on.

### Versiohistoria

Ennen kuin mitään muutetaan, Monica säilyttää kopion Rachelin sivusta sellaisena kuin se oli, hänen **Versiohistoriassaan**. Historia näyttää, mitä mallia ja mitä versiota hän käytti ja mistä mihin asti.

## Palaa takaisin

Jos uusi malli oli virhe, sinulla on kaksi tapaa palata.

- **Valitse vanha malli uudelleen.** Valitse kohdassa **Muokkaa yhteystietoa** malli, jota Rachel käytti aiemmin. Vastauksilla, jotka siirtyivät kohtaan **Käyttämättömät vastaukset**, on taas kenttänsä, joten ne palaavat, ja niiden muistutukset käynnistyvät uudelleen.
- **Palauta versiohistoriasta.** Avaa **Versiohistoria** kohdan **Muokkaa yhteystietoa** vieressä olevasta valikosta, etsi hänen aiemmin käyttämänsä mallin merkintä ja valitse **Palauta**. Tämä palauttaa hänet täsmälleen siihen versioon.

Kummassakin tapauksessa mitään ei menetetä edestakaisella matkalla.

Voit palauttaa vain version, joka on yhä julkaistu, mallista, joka on yhä käytössä. Kun näin ei ole, historia kertoo syyn merkinnän vieressä.

## API:n tai avustajan kautta

Skriptit ja tekoälyavustajat voivat tehdä saman, samoilla säännöillä, ja ne kieltäytyvät samoista asioista.

- [API-viite](/docs/api) kuvaa, miten mallin muutosta esikatsellaan ja miten se tehdään, yksi yhteystieto kerrallaan.
- Yhdistetty avustaja esikatselee muutoksen, kertoo sinulle, mitä tapahtuu, ja kysyy ennen kuin muuttaa mitään. [MCP-opas](/docs/mcp) selittää, miten sellaisen yhdistetään, ja @doc(security.assistants), miten sitä hallitaan.

## Mitä et vielä voi tehdä

- **Vaihtaa sellaisen asian mallia, joka ei ole henkilö**, kuten eläimen. Vain yhteystietojen mallia voi toistaiseksi vaihtaa.
- **Vaihtaa monen ihmisen mallia kerralla.** Näytöllä vaihdat yhden henkilön kerrallaan.
- **Valita mallia, joka on poistettu käytöstä.** Käytöstä poistettua mallia ei tarjota. Henkilö, joka jo käyttää sitä, pitää sen, kunnes siirrät hänet.

## Seuraavat vaiheet

- @doc(templates.build-your-own, "Rakenna oma malli"), jotta ihmisillä on heille sopiva sivu.
- @doc(templates.versions), jotta ymmärrät, mikä mallin versio on.
- @doc(reminders.how-they-work), jotta näet, miten muistutukset seuraavat vastauksiasi.
