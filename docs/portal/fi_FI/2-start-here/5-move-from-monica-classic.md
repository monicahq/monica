---
id: import.monica-classic
title: Siirry Monica Classicista
description: Vie tietosi Monica Classicista JSON-tiedostona, lue se Monicassa, valitse holvi, johon se menee, ja tarkista, mitä siirtyi.
slug: siirry-monica-classicista
section: aloita-tasta
last_updated: 2026-12-11
---

# Siirry Monica Classicista

Tuo Monica Classicissa, Monican aiemmassa versiossa, kirjaamasi ihmiset tähän versioon.

Monica Classicia kutsutaan myös nimellä Monica 4, ja tätä nimeä tuontinäytöt käyttävät. Siirto tapahtuu kahdessa vaiheessa: viet tietosi Monica Classicista yhtenä tiedostona ja tuot tiedoston sitten tänne. Monicaan ei kirjoiteta mitään, ennen kuin olet nähnyt, mitä tiedosto sisältää, ja valinnut, minne se menee, joten voit lukea tiedoston ensin ja päättää vasta sitten.

## Ennen kuin aloitat

- **Monica-tili.** Jos sinulla ei vielä ole sellaista, seuraa ensin ohjetta @doc(start.create-account).
- **Pääsy Monica Classic -tiliisi.** Sinun täytyy kirjautua siihen vielä kerran pyytääksesi viennin.
- **Holvi tiedoille tai tilaa uudelle.** Tuonti kirjoittaa kaiken yhteen @doc(concepts.model, "holviin"), joko sellaiseen, joka sinulla jo on, tai uuteen, jonka se luo. Ilmainen paketti rajoittaa, kuinka monta yhteystietoa ja holvia tilillä voi olla, kuten @doc(reference.limits) luettelee. Jos tiedostossa on enemmän yhteystietoja kuin paketti sallii tai uusi holvi ylittäisi rajan, Monica kieltäytyy aloittamasta ja kertoo, mikä raja on tiellä.

## Vie tietosi Monica Classicista

Monica Classic tarjoaa kaksi vientiä. Valitse **Vie JSON-muodossa**. SQL-vienti on tarkoitettu ihmisille, jotka ylläpitävät Monica Classicia omalla palvelimellaan, eikä Monica osaa lukea sitä.

::::steps
:::step title="Avaa vientinäyttö"
Kirjaudu Monica Classiciin, avaa **Asetukset** ja valitse sitten **Vie tiedot**.
:::

:::step title="Pyydä JSON-vienti"
Valitse otsikon **Vie JSON-muodossa** alta **Vie JSON-muodossa**. Monica Classic ilmoittaa **Vientisi on lähetetty**, ja vienti näkyy kohdassa **Viimeisimmät viennit** tilassa **Lähetetty**.

::screenshot{label="Monica Classicin Vie tiedot -näyttö, painikkeina Vie SQL-muodossa ja Vie JSON-muodossa, ja JSON-vienti listattuna tilassa Lähetetty kohdassa Viimeisimmät viennit" src="1-classic.settings.export.webp"}
:::

:::step title="Odota sähköpostia"
Tiedoston valmistelu kestää muutaman minuutin. Monica Classic lähettää sinulle sähköpostin, kun se on valmis.

::screenshot{label="Monica Classicin sähköposti, jossa kerrotaan tietojen viennin olevan valmis ladattavaksi, ja Lataa vienti -painike" src="2-classic.email--export-ready.webp"}
:::

:::step title="Lataa tiedosto"
Valitse sähköpostista **Lataa vienti** tai **Lataa** viennin vierestä **Vie tiedot** -näytöllä. Saat tiedoston, jonka pääte on `.json`. Säilytä se paikassa, josta löydät sen.
:::
::::

:::warning
Tiedostoa ei ole salattu. Se sisältää kaiken Monica Classic -tilisi sisällön, joten kuka tahansa, joka saa sen haltuunsa, voi lukea kaiken. Poista se, kun tuonti on valmis.
:::

## Lue tiedosto Monicassa

Monica lukee ensin koko tiedoston ja kertoo, mitä se sisältää. Tämä vaihe ei kirjoita mitään.

::::steps
:::step title="Avaa Tuonti"
Avaa Monicassa asetuksesi ja valitse **Tuonti**.
:::

:::step title="Valitse tiedosto"
Valitse lataamasi `.json`-tiedosto kohdassa **Tuotava tiedosto** ja valitse sitten **Lue tämä tiedosto**. Monica pyytää ensin salasanaasi tai avainkoodiasi, koska tiedosto sisältää kokonaisen tilin. Tiedosto voi olla enintään 512 Mt.
:::

:::step title="Tarkista, mitä tiedosto sisältää"
**Tuonti Monica 4:stä** -näyttö avautuu. Kohdassa **Mitä tiedosto sisältää** Monica laskee tiedoston jokaisen asialajin: yhteystiedot, muistutukset, muistiinpanot, aktiviteetit, suhteet ja niin edelleen. Jos jokin ei siirry, määrän vieressä kerrotaan se.

::screenshot{label="Tuonti Monica 4:stä -näyttö, jossa kerrotaan tiedoston olevan luettu ja Mitä tiedosto sisältää listaa yhteystietojen, muistutusten, puhelujen, aktiviteettien, osoitteiden, muistiinpanojen ja muiden lajien määrän" src="3-settings.accountImports.show--file-read.webp"}
:::
::::

Jos Monica ei pysty lukemaan tiedostoa, se kertoo syyn, eikä mitään kirjoiteta. Yleisin syy on tiedosto, joka ei ole Monica Classicin JSON-vienti, kuten SQL-vienti. Vie tiedot uudelleen JSON-muodossa ja lähetä uusi tiedosto.

## Miksi jotkin asiat eivät siirry

Kohdassa **Miksi jotkin asiat eivät siirry** Monica antaa syyn ja kunkin syyn kattamien asioiden määrän. Kaksi yleisintä ovat nämä:

- **Sama suhde toiselta puolelta nähtynä siirtyi kerran.** Monica Classic kirjasi jokaisen suhteen kahdesti, kerran kummaltakin henkilöltä. Ross on Emman vanhempi, ja Emma on Rossin lapsi: Monica kirjaa sen kerran, ja se näkyy molemmilla sivuilla.
- **Tällaista ei säilytetä holvissa.** Jotkin asiat kuuluivat Monica Classic -tilille eikä sen ihmisille, kuten sen muut käyttäjät, muutoshistoria ja muistutussäännöt. Monicalla ei ole niille paikkaa holvissa.

Lue tämä lista ennen aloittamista. Jos jokin sinulle tärkeä on listassa, voit silti säilyttää tiedoston ja päättää myöhemmin.

## Valitse, minne se menee

::::steps
:::step title="Valitse holvi"
Valitse kohdassa **Minne tiedosto menee** kentässä **Holvi** **Uusi holvi**, jos haluat laittaa kaiken omaan holviinsa, ja anna sille nimi kentässä **Uuden holvin nimi**. Tai valitse holvi, joka sinulla jo on, lisätäksesi ihmiset siihen.

::screenshot{label="Minne tiedosto menee -paneeli, jossa Uusi holvi on valittuna, uuden holvin nimenä Monica 4, kohdassa Mikä näistä yhteystiedoista olet sinä on valittuna Mikään niistä ei ole minä, jäljellä oleva tallennustila ja Aloita tuonti -painike" src="4-settings.accountImports.show--where-it-goes.webp"}
:::

:::step title="Kerro, mikä yhteystieto olet sinä"
Valitse kohdassa **Mikä näistä yhteystiedoista olet sinä** yhteystieto, joka edustaa sinua Monica Classicissa, jos sellainen on. Se liittyy holviin sinun kanssasi, eikä mikään jo itsestäsi kirjaamasi ylikirjoitu. Muussa tapauksessa valitse **Mikään niistä ei ole minä**.
:::

:::step title="Aloita tuonti"
Valitse **Aloita tuonti**. Monica näyttää edistymisen ja kirjoittaa tiedoston holviin. Voit poistua näytöltä: Monica lähettää sinulle sähköpostin, kun se on valmis.
:::
::::

Kun pakettisi sallii toisen holvin, uusi holvi on ensimmäisellä kerralla turvallisempi valinta. Kaikki Monica Classicista pysyy yhdessä, ja jos tulos ei ole sellainen kuin halusit, voit poistaa sen holvin koskematta mihinkään muuhun, kuten @doc(vaults.delete) kertoo.

Jos et halua jatkaa, valitse näytön alalaidasta **Hylkää tämä tuonti**. Ladattu tiedosto poistetaan, eikä mitään kirjoitettu mihinkään holviin. Tiedosto, jota et aloita etkä hylkää, hylätään seitsemän päivän kuluttua.

:::note
Jos tuot saman tiedoston kahdesti, Monica varoittaa, että se on tuotu aiemmin. Sen tuominen uudelleen lisää toisen kopion kaikesta, mitä se sisältää.
:::

## Tarkista, mitä siirtyi

Kun tuonti on valmis, näytöllä lukee **Tuonti on valmis.** ja se näyttää **Mitä siirtyi** lajeittain: mitä siirtyi ja mitä jätettiin pois.

::screenshot{label="Valmis Tuonti Monica 4:stä -näyttö, jossa Mitä siirtyi -taulukko listaa jokaisesta lajista, kuinka monta siirtyi ja kuinka monta jätettiin pois" src="5-settings.accountImports.show--finished.webp"}

Kohdassa **Jätetty pois, ja miksi** Monica listaa asiat, jotka eivät siirtyneet, kunkin syyn kera. Esimerkiksi yksittäiselle päivälle asetettu muistutus, joka on jo mennyt, jätetään pois, samoin valokuvat ja asiakirjat, kun tämä Monica ei säilytä tiedostoja.

Valitse **Avaa holvi** nähdäksesi ihmisesi. Löydät tuonnin uudelleen milloin tahansa kohdasta **Aiemmat tuonnit** **Tuonti**-näytöllä.

Jos pysäytät tuonnin kesken sen ajon valitsemalla **Pysäytä tuonti**, Monica poistaa kaiken, minkä se oli siihen mennessä kirjoittanut, ja tilisi on sellainen kuin ennen sen alkua.

## Mitä tehdä seuraavaksi

- Selaa ihmisiäsi holvissa, kuten @doc(contacts.list) näyttää.
- Jos sama henkilö oli jo Monicassa, @doc(duplicates.review) löytää hänet puolestasi.
- Lue @doc(concepts.model), niin näet, miten tuomasi ihmiset on jäsennelty.
