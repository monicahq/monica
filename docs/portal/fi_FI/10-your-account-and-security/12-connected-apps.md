---
id: security.assistants
title: Hallitse yhdistettyjä sovelluksia
description: Katso jokainen sovellus, jolle sallit pääsyn tilillesi, puhelimen Monica-sovellus tai tekoälyavustaja, ja irrota ne, joita et enää käytä.
slug: yhdistetyt-sovellukset
section: tilisi-ja-turvallisuus
last_updated: 2026-12-10
---

# Hallitse yhdistettyjä sovelluksia

Jotkin sovellukset pääsevät tilillesi pyytämällä sinua kirjautumaan ja hyväksymään ne API-avaimen sijaan: puhelimesi Monica-sovellus tai tekoälyavustaja, kuten Claude tai ChatGPT. Jokainen hyväksyntä on yhteys. Sovellus toimii puolestasi, kunnes se kirjautuu ulos, jää 30 päiväksi käyttämättä tai irrotat sen.

Jokainen sovellus kirjautuu samalla tavalla. Monica avaa sen kirjautumissivun, kirjaudut kuten aina, ja sitten Monica kysyy **Yhdistä**, jonka perässä on sovelluksen nimi ja osoite, johon se palauttaa sinut. Valitse **Salli** vain, jos aloitit yhteyden itse, koska sovellus nimeää itse itsensä. Monica kysyy tämän joka kerta, kun sovellus yhdistetään, myös sellaisen, jonka olet sallinut ennen.

Yhdistääksesi puhelimesi sovelluksen katso @doc(security.mobile-app). [MCP-opas](/docs/mcp) selittää, miten avustaja yhdistetään.

## Katso yhdistetyt sovelluksesi

Avaa asetuksesi ja valitse **Turvallisuus ja pääsy**. Avaa kohdassa **Mikä toimii puolestasi** **Yhdistetyt sovellukset**. Se luettelee jokaisen yhteyden, uusin ensin. Puhelimesi näkyy esimerkiksi nimellä **Pixel 9**, jonka perässä on **Monica for mobile**, mitä se saa tehdä, milloin se yhdistettiin ja milloin sitä käytettiin viimeksi. Avustaja näkyy omalla nimellään. Kun mitään ei ole yhdistetty, näkyy **Ei yhdistettyä sovellusta**.

Jokainen kirjautuminen on oma yhteytensä. Kaksi puhelinta on kaksi riviä, ja kahdesti yhdistämäsi avustaja on myös kaksi riviä. Sovellus, joka käyttää API-avainta, on luettelossa kohdassa **API-avaimet**. Katso @doc(security.api-keys).

:::note
Avustaja, jonka yhdistit ennen kuin yhteydet näytettiin luettelossa, näkyy yhtenä rivinä kaikelle pääsylleen. Se toimii edelleen, ja sen irrottaminen katkaisee kaiken pääsyn.
:::

## Irrota sovellus

Tee tämä, kun hukkaat puhelimen, myyt sen tai et enää käytä avustajaa.

:::warning
Sovellus menettää pääsyn heti, ja sen on pyydettävä sinulta uudelleen ennen kuin se pääsee takaisin.
:::

::::steps
:::step title="Aloita"
Valitse sovelluksen kohdalta **Irrota**.
:::

:::step title="Vahvista"
Monica kertoo, että sovellus menettää pääsyn heti ja muut yhteytesi pysyvät ennallaan. Valitse **Irrota**. Monica pyytää ensin vahvistamaan, että se olet sinä.
:::
::::

Monica kertoo, että sovellus on irrotettu. Muut puhelimesi, avustajasi ja API-avaimesi toimivat edelleen. Sovelluksesta uloskirjautuminen tekee saman kyseiselle yhteydelle.

## Kun avustaja ilmoittaa ongelmasta

Kun Monican työkalu epäonnistuu, puuttuu tai johtaa avustajaa harhaan, avustaja voi lähettää raportin Monicasi ylläpitäjille, jotta he voivat korjata työkalun. Sitä pyydetään kuvaamaan pyyntösi omin sanoin ja jättämään holveistasi pois nimet, päivämäärät ja muut yksityiskohdat. Raportti kertoo, miltä tililtä se tuli.

Jokainen raportti näkyy tilisi lokissa, ja kutsu näkyy integraatiotoiminnassasi.

## Katso, mitä sovellus tai avain teki

Avaa asetuksesi, valitse **Turvallisuus ja pääsy**, avaa **Yhdistetyt sovellukset** ja valitse sitten **Näytä integraatiotoiminta**. Se luettelee jokaisen pyynnön, jonka API-avain, yhdistetty sovellus tai avustaja teki tilillesi, uusin ensin, mukaan lukien sen, mitä se vain luki ja mitä Monica hylkäsi. Valitse **Toiminta** avaimen tai sovelluksen vierestä nähdäksesi vain sen pyynnöt.

Jokainen pyyntö kertoo, mikä avain tai sovellus sen teki, mitä se pyysi, miten se päättyi ja kuinka kauan se kesti. Avaa se nähdäksesi internet-osoitteen, josta se tuli, ja tekemänsä muutokset, jotka näkyvät myös kohdassa @doc(account.logs). Poistamasi sovellus tai avain säilyttää nimensä täällä, merkittynä **Ei enää yhdistetty**.

Monica säilyttää vain pyynnön nimeämien tietueiden tunnisteet, ei koskaan sitä, mitä se lähetti tai vastaanotti. Pyynnöt poistetaan 90 päivän kuluttua tai ajan, jonka instanssisi määrittää.
