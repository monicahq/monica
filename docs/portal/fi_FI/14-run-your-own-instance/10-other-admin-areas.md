---
id: admin.other-areas
title: Ylläpitoalueen muut osat
description: Katso, mihin tuki-, agenttiraportti-, muutoslokipalaute- ja laskutusalueet ovat, mikä kytkee kunkin päälle ja mitä siellä voit tehdä.
slug: yllapitoalueen-muut-osat
section: yllapida-omaa-instanssia
last_updated: 2026-12-06
---

# Ylläpitoalueen muut osat

Neljällä ylläpitoalueen alueella on merkitystä vain joissakin instansseissa. Tämä sivu kertoo kustakin, mihin sitä käytetään, mikä sen kytkee päälle ja mitä siellä voit tehdä.

*Instanssin ylläpitäjille.*

@doc(admin.overview) esittelee ylläpitoalueen kokonaisuutena. Jokainen muutos, jonka teet alla olevilla alueilla, kirjataan näkymään **Ylläpitäjäloki**.

## Tukipyynnöt

**Mihin:** lukemaan ja vastaamaan siihen, mitä ihmiset lähettävät kohdasta **Ohje ja tuki**, valikosta kuvansa alta. Hyödyllinen missä tahansa instanssissa, jossa ylläpitäjä ei ole ainoa käyttäjä.

**Kytkee päälle:** `MONICA_SUPPORT_ENABLED=true` ympäristössä. Se on oletuksena pois päältä, eikä sitä voi muuttaa näkymässä **Instanssin asetukset**. Kun se on pois, tämä alue ja jokainen tukinäkymä puuttuvat, ja jo kirjoitetut pyynnöt säilyvät. Ihmiset näkevät kohdan vain, kun instanssilla on vähintään yksi aktiivinen ylläpitäjä, jotta pyyntö ei koskaan odota ketään.

**Mitä voit tehdä:**

- **Lue jono.** Näkymät ovat **Käsiteltävät**, **Odottaa käyttäjää**, **Ratkaistu** ja **Kaikki**. Uudet pyynnöt ja vastaukset ihmisiltä, joita odotit, päätyvät kohtaan **Käsiteltävät**. Voit hakea ja suodattaa kohdilla **Luokka**, **GitHub** ja **Ikä**.
- **Vastaa.** Avaa pyyntö ja kirjoita kohtaan **Vastaa**. Vastaus lähetetään henkilölle sähköpostilla ja näytetään hänen pyynnöissään, allekirjoitettuna nimelläsi. **Siirrä se sitten tilaan** valitsee tilan, jonka pyyntö saa, kun valitset **Lähetä vastaus**.
- **Jätä sisäinen muistiinpano.** Valitse **Sisäinen muistiinpano**, kirjoita ja valitse sitten **Lisää muistiinpano**. Vain ylläpitäjät näkevät sen, eikä henkilölle koskaan kerrota, että se on olemassa.
- **Muuta tilaa.** Valitse yksi kohdasta **Tila** ja valitse **Muutto**. **Tilahistoria** säilyttää, kuka sen siirsi ja milloin.
- **Linkitä GitHub-issue.** Kirjoita kohdassa **Linkitetyt GitHub-issuet** issue muodossa `owner/repository#number` tai liitä sen osoite ja valitse sitten **Linkki**. Se ei tarvitse GitHub-tiliä tai tunnistetta: Monica tallentaa viittauksen eikä koskaan ota yhteyttä GitHubiin. Henkilö näkee linkitetyt issuet pyynnössään. **Poista linkitys** ottaa yhden pois.
- **Lue liitteet.** Tiedostot, jotka henkilö lähetti, näkyvät hänen viestinsä alla, ja voit ladata ne. Vastaukseen ei voi liittää tiedostoa.

**Tietoa tästä pyynnöstä** näyttää tilin, sen käyttöoikeuden, sen kielen, Monican version, kuinka paljon tili sisältää ja milloin se rekisteröityi, sekä **Avaa tämä tili**.

## Agenttiraportit

**Mihin:** sellaisten ongelmien lukemiseen, joita tekoälyavustaja kohtasi työskennellessään jonkun tilillä. Kun Monican työkalu epäonnistuu, puuttuu tai on huonosti kuvattu, avustaja voi lähettää raportin `submit-feedback`-työkalulla.

**Kytkee päälle:** ei mikään. Alue on aina olemassa, ja se pysyy tyhjänä, kunnes avustaja lähettää raportin. Raportit pysyvät instanssissasi eikä niitä lähetetä minnekään muualle, joten alue on hyödyllinen kaikkialla, missä ihmiset yhdistävät avustajan.

**Mitä raportti sisältää:** lajin (**Virhe**, **Puuttuva työkalu**, **Epäselvä kuvaus** tai **Parannus**), vakavuuden (**Estää tehtävän**, **Vaatii kiertotien** tai **Vähäinen**), kohdat **Mitä henkilö pyysi** (avustajan parafraasi, ilman holvin nimiä tai tietoja), **Mitä agentti yritti**, **Mikä meni pieleen** ja **Ehdotettu korjaus**, jota kukaan ei ole tarkistanut. Henkilö, jolle avustaja työskenteli, näkee siitä yhden rivin omassa lokissaan.

**Mitä voit tehdä:** suodata tilan, kentän **Laji** ja kentän **Vakavuus** mukaan. **Uusi**-raportin voi siirtää kohdilla **Hyväksyä** tai **Kuittaa**, hyväksytyn kohdilla **Merkitse korjatuksi** tai **Kuittaa**, ja korjatun tai kuitatun kohdalla **Avaa uudelleen**. **Lisää muistiinpano** jättää muistiinpanon muille ylläpitäjille. **Kopioi Markdown-muodossa** kopioi koko raportin, esimerkiksi liitettäväksi issueen.

## Muutoslokin palaute

**Mihin:** sellaisten kommenttien ja äänten lukemiseen, joita ihmiset jättävät Uutta-sivulle, Monican muutosten listalle.

**Kytkee päälle:** `MONICA_CHANGELOG_ENABLED=true`, oletuksena pois, tai sama asetus kohdassa **Uutta** näkymässä **Instanssin asetukset** (katso @doc(admin.configuration)). Kun se on pois, Uutta-sivu, sen linkki ja tämä alue puuttuvat. Kommentit ja äänet säilyvät. Ne pysyvät instanssissasi, joten sen kytkeminen päälle on järkevää vain, jos haluat kuulla sen käyttäjiä.

**Mitä voit tehdä:**

- **Tarkista.** Uudet kommentit odottavat kohdassa **Tarkistettavat**, kunnes valitset **Merkitse tarkistetuksi**. Muut näkymät ovat **Yksityinen**, **Piilotettu** ja **Kaikki kommentit**.
- **Vastaa.** Vastaus julkiseen kommenttiin näytetään sen alla kaikille, allekirjoitettuna nimelläsi ja **Ylläpitäjä**-merkillä. Vastaus yksityiseen kommenttiin lähetetään sähköpostilla sen tekijälle, eikä kukaan muu näe sitä. Vastaaminen merkitsee kommentin myös tarkistetuksi.
- **Piilota.** **Piilota Uutta-sivulta** poistaa julkisen kommentin sivulta kaikilta paitsi sen tekijältä. **Näytä uudelleen** palauttaa sen. Kommentin piilottaminen merkitsee sen myös tarkistetuksi. Yksityistä kommenttia ei voi piilottaa, koska kukaan muu ei näe sitä.
- **Lue äänet.** **Äänet** listaa viimeisten 30 päivän aikana julkaistut muutokset ja sen, kuinka moni pitää kustakin tai ei pidä siitä.

## Laskutus

**Mihin:** tarkistamaan, että instanssi, joka myy käyttöoikeutta, voi ottaa maksun Stripen kautta. Tämä on järkevää monicahq.comissa eikä millään tavallisella itse isännöidyllä instanssilla.

**Kytkee päälle:** alue näytetään aina. Kun `MONICA_SELF_HOSTED` on tosi, minkä esimerkkiympäristötiedosto asettaa, näkymä sanoo vain **Tämä instanssi ei ota vastaan maksuja, joten Stripestä ei ole mitään näytettävää.** Tuo arvo asetetaan ympäristössä ja se on vain luettavissa näkymässä **Instanssin asetukset**. Ilman muuttujaa Monica toimii instanssina, joka myy käyttöoikeutta.

**Mitä se muuten näyttää:**

- **Mikä on myynnissä.** Jokainen tarjous ja sen summa kussakin valuutassa, luettuna Stripestä. Instanssi lukee tämän luettelon uudelleen kerran tunnissa. **Lue luettelo uudelleen** lukee sen heti, jotta Stripessä muutettu hinta tavoittaa jokaisen hintanäkymän odottamatta.
- **Vahvistukset Stripeltä.** Onko Stripellä käytössä oleva päätepiste tälle instanssille, mitä vahvistuksia se ei lähetä ja kuinka moni saapui viimeisten 7 ja 30 päivän aikana.
- **Mitä laskutus tuo.** Kuinka monella tilillä on täysi käyttöoikeus ja minkä kautta, tilausten, hyvitysten ja kiistojen tila viimeisen 30 päivän ajalta sekä maksut kuukausittain.

**Tarkista uudelleen** ajaa koko tarkistuksen vielä kerran.

## Seuraavat vaiheet

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
