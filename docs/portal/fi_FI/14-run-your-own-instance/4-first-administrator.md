---
id: admin.first-administrator
title: Tee itsestäsi ylläpitäjä
description: Nimeä instanssisi ensimmäinen ylläpitäjä komentoriviltä ja myönnä ja peruuta sitten ylläpito-oikeus ylläpitoalueelta.
slug: tee-itsestasi-yllapitaja
section: yllapida-omaa-instanssia
last_updated: 2026-12-05
---

# Tee itsestäsi ylläpitäjä

Uudessa instanssissa ei ole ylläpitäjää. Tämä sivu näyttää, miten nimeät ensimmäisen komentoriviltä ja miten annat saman pääsyn jollekulle toiselle tai otat sen pois myöhemmin.

*Itse isännöidyn instanssin pitäjille.*

## Miksi tarvitset komennon

Kukaan ei tule ylläpitäjäksi rekisteröitymällä, ei edes ensimmäinen tilin luonut. Ennen kuin ajat alla olevan komennon, @doc(admin.overview, "ylläpitoalue") vastaa kaikille ”Ei Löytynyt”.

Komento toimii vain tilillä, joka on jo olemassa, joten luot omasi ensin samalla tavalla kuin kuka tahansa muu.

:::note
Yksi poikkeus on esimerkkitili. Tietokannan alustus instanssissa, joka ei ole tuotannossa, luo Monica Gellerin ja tekee hänestä ylläpitäjän.
:::

## Nimeä ensimmäinen ylläpitäjä

::::steps
:::step title="Luo tilisi"
Avaa instanssisi selaimessa ja rekisteröidy. @doc(start.create-account) opastaa sinut sen läpi.
:::

:::step title="Aja komento"
Aja palvelimella kansiossa, johon Monica on asennettu, komento osoitteella, jolla rekisteröidyit:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` on ainoa valitsin. Osoitteen isoilla kirjaimilla ei ole merkitystä.
:::

:::step title="Avaa ylläpitoalue"
Lataa Monica selaimessasi uudelleen. **Ylläpitoalue**-painike on nyt yläpalkissa **Tilin asetukset** -painikkeen vieressä. Valitse se.
:::
::::

Kun se onnistui, komento vastaa nimelläsi:

```
Monica Geller now administers this instance.
```

Se kieltäytyy kahdessa tapauksessa eikä muuta kummassakaan mitään:

| Komento vastaa | Mitä se tarkoittaa |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Millään tilillä ei ole tuota osoitetta. Tarkista kirjoitusasu tai rekisteröidy ensin. |
| `Monica Geller already administers this instance.` | Tuo henkilö on jo ylläpitäjä. |

## Myönnä ylläpito-oikeus jollekulle toiselle

Kun olet sisällä, et enää tarvitse komentoriviä. Henkilöllä on oltava tili instanssissasi jo valmiiksi, koska ketään ei kutsuta ylläpitoalueelle ulkopuolelta.

::::steps
:::step title="Avaa ylläpitäjien lista"
Valitse ylläpitoalueella **Ylläpitäjät**.
:::

:::step title="Aloita myöntäminen"
Kohdassa **Lisää ylläpitäjä** valitse **Myönnä ylläpito-oikeus**.
:::

:::step title="Nimeä henkilö"
Kirjoita hänen tilinsä osoite kohtaan **Hänen osoitteensa** ja valitse sitten **Myönnä se**.
:::
::::

He näkevät **Ylläpitoalue**-painikkeen seuraavalta sivulta alkaen. Lista näyttää, kuka oikeuden myönsi ja milloin. Ensimmäisen ylläpitäjän kohdalla siinä lukee ”nimetty konsolista”.

Ennen kuin myönnät sen, tiedä, mitä annat. Ylläpitäjä voi etsiä minkä tahansa tilin, poistaa sen käytöstä tai poistaa sen ja muuttaa koko instanssin toimintaa. He eivät näe, mitä holvin sisällä on. @doc(admin.overview) kuvaa rajat.

Jos osoite ei kuulu kenellekään, lomake vastaa: ”Kukaan tässä instanssissa ei käytä tuota osoitetta.”

## Ota ylläpito-oikeus pois

:::warning
Oikeuden peruuttaminen tulee voimaan heti. Henkilö menettää jokaisen ylläpitoalueen näkymän, myös sellaisen, jonka hän jo pitää auki.
:::

Valitse **Ylläpitäjät**-näkymässä **Peruuta** henkilön vierestä ja sitten **Peruuta se**. Hänen oma tilinsä ja kaikki sen sisältö pysyvät ennallaan. Voit myöntää oikeuden uudelleen myöhemmin.

Kaksi sääntöä estää instanssia menettämästä viimeistä ylläpitäjäänsä:

- Et voi peruuttaa omaa oikeuttasi. Rivillesi lukee **Tämä olet sinä**, eikä siinä ole painiketta. Toisen ylläpitäjän on tehtävä se.
- Kun listassa on vain yksi ylläpitäjä, kenelläkään ei näy **Peruuta**-painiketta, ja näkymä sanoo: ”Tässä instanssissa on yksi ylläpitäjä, joten oikeutta ei voi poistaa keneltäkään. Myönnä se ensin toiselle henkilölle.”

Jos menetät joskus pääsyn ainoaan ylläpitäjätiliin, aja komento uudelleen toiselle tilille.

## Kun ylläpitäjä poistetaan käytöstä

Ylläpitäjä, jonka tili poistettiin käytöstä (katso @doc(admin.accounts)), ei voi kirjautua sisään, joten hän ei voi tavoittaa ylläpitoaluetta. Hän pysyy **Ylläpitäjät**-listassa merkittynä tekstillä **Ei voi kirjautua**. Hänen oikeutensa säilytetään, ei peruuteta: se toimii taas heti, kun hänen tilinsä otetaan takaisin käyttöön.

Et voi poistaa omaa tiliäsi käytöstä, samasta syystä.

Lue seuraavaksi @doc(admin.overview) nähdäksesi, mitä kukin alue tekee, ja käy sitten läpi @doc(admin.configuration, "instanssin asetukset").
