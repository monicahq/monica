---
id: contacts.edit
title: Muuta sitä, mitä jostakusta tiedät
description: Muokkaa yhteystiedon sivua yksi osio kerrallaan, lisää toinen puhelinnumero tai korjaa nimi, ja opi, miten välilehdet on järjestetty.
slug: muuta-sita-mita-jostakusta-tiedat
section: ihmiset
last_updated: 2026-11-25
---

# Muuta sitä, mitä jostakusta tiedät

Täytä yhteystiedon sivun osio, lisää toinen puhelinnumero tai korjaa nimi.

Sanotaan, että Chandler Bingillä on uusi työpuhelin, ja haluat pitää sen matkapuhelimen vieressä. Avaat hänen sivunsa, muokkaat yhtä osiota ja tallennat sen.

## Miten yhteystiedon sivu on järjestetty

Yhteystiedon sivu on jaettu välilehtiin, jotka näkyvät nimen alla:

- **Yleiskatsaus** on aina ensimmäinen. Se näyttää hänen aikajanansa, lähiperheensä ja muistutuksensa.
- Keskellä olevat välilehdet tulevat yhteystiedon mallista. Mallissa **Perusyhteystieto**, jonka kanssa Monica aloittaa tilisi, ne ovat **Yleistä**, **Tapoja pitää yhteyttä** ja **Tiedot**.
- **Suhteet** on aina viimeinen. Se listaa, miten yhteystieto on yhteydessä muihin ihmisiin.

Jokaisessa mallin välilehdessä on osioita, kuten **Yhteystiedot** tai **Osoitteet**, ja jokaisessa osiossa on kenttiä. Välilehden vieressä oleva luku kertoo siihen kirjoitettujen merkintöjen määrän. @doc(concepts.model) selittää mallit ja sen, miksi kahdella yhteystiedolla voi olla eri välilehdet.

## Muokkaa osiota

Muokkaat yhtä osiota kerrallaan. Tallennus kirjoittaa vain sen osion, joten muu sivu pysyy täsmälleen ennallaan.

::::steps
:::step title="Avaa välilehti"
Valitse Chandlerin sivulla **Tapoja pitää yhteyttä**.
:::

:::step title="Muokkaa osiota"
Valitse osiossa **Yhteystiedot** **Muokkaa**. Osio siirtyy muokkaustilaan, ja sen nurkassa lukee **Muokataan**.
:::

:::step title="Lisää toinen puhelinnumero"
Valitse kohdassa **Puhelimet** **Lisää vielä yksi**. Valitse uuden rivin vieressä olevasta listasta **Työ** ja kirjoita sitten numero.

::screenshot{label="Chandler Bingin Yhteystiedot-osio muokkaustilassa, sähköpostiosoitteella, matkapuhelinnumerolla, Lisää vielä yksi -painikkeella kummankin alla ja Tallenna tämä osio -painikkeella" src="1-contacts.sections.edit.webp"}
:::

:::step title="Tallenna osio"
Valitse **Tallenna tämä osio**.
:::
::::

Monica ilmoittaa **Tallennettu.**, ja **Yhteystiedot** listaa nyt molemmat numerot. Poistuaksesi muokkaustilasta tallentamatta valitse **Peruuta**.

## Arvolistat

Joissakin kentissä on useita arvoja, kuten **Sähköpostit** ja **Puhelimet**. Jokaisella arvolla on oma rivinsä, ja useimmilla on nimike, joka kertoo, mihin se on tarkoitettu, esimerkiksi **Koti**, **Työ** tai **Matkapuhelin**.

- Valitse **Lisää vielä yksi** lisätäksesi tyhjän rivin.
- Valitse rivillä **Poista** ottaaksesi sen pois. Monica ilmoittaa **Tämä häviää kun tallennat osion.**, ja **Säilytä se** tuo rivin takaisin, jos muutat mielesi.

Kenttä voi asettaa omat rajansa, esimerkiksi rivien vähimmäis- tai enimmäismäärän. Kun ylität rajan, Monica kertoo siitä eikä tallenna mitään.

## Kun osiota ei voi tallentaa

Monica säilyttää kirjoittamasi ja nimeää kentän, joka vaatii huomiota:

- **… täytyy täyttää.** Malli merkitsee tämän kentän pakolliseksi. Täytä se tai valitse **Peruuta**.
- **Tässä holvissa on jo toinen tietue, jolla on tämä ….** Kentän arvon täytyy olla holvissa yksilöllinen, ja toisella yhteystiedolla on jo tämä arvo. Tarkista, muokkaatko oikeaa henkilöä, tai etsi kaksoiskappale.

## Muuta nimeä

Nimi ei kuulu mihinkään osioon, koska jokaisella yhteystiedolla on sellainen mallista riippumatta.

::::steps
:::step title="Avaa Muokkaa yhteystietoa"
Valitse yhteystiedon sivulla **Muokkaa yhteystietoa**.
:::

:::step title="Korjaa nimi"
Korjaa kohdassa **Muuta nimeä** mikä tahansa sen osa: **Etunimi**, **Sukunimi**, **Lempinimi** ja muut. **Luetaan muodossa** päättää, tuleeko etunimi vai sukunimi ensin.

::screenshot{label="Muokkaa yhteystietoa -näytön Muuta nimeä -paneeli Chandler Bingille, etunimi, sukunimi ja lempinimi täytettyinä" src="2-contacts.edit.webp"}
:::

:::step title="Tallenna nimi"
Valitse **Tallenna nimi**.
:::
::::

Monica ilmoittaa **Tallennettu.** ja sitten **Hänen nimensä on nyt Chandler Bing.** uuden nimen kera.

Yhteystiedon sivun osoite muodostetaan hänen nimestään, joten se muuttuu nimen mukana. Vanhaan osoitteeseen tehty kirjanmerkki lakkaa toimimasta. Avaa yhteystieto kohdasta **Ihmiset** ja tee kirjanmerkki uudesta osoitteesta.

## Vastauksia kysymyksiin, joita ei enää kysytä

Malli voi muuttua. Jos kenttä katoaa yhteystiedon käyttämästä mallin versiosta, siihen kirjoittamaasi ei poisteta. Monica piilottaa sen ja säilyttää sen.

Nähdäksesi nämä vastaukset avaa **Muokkaa yhteystietoa** -painikkeen vieressä oleva valikko, valitse **Versiohistoria** ja sitten **Käyttämättömät vastaukset**. Näyttö, **Vastauksia kysymyksiin joita ei enää kysytä**, listaa jokaisen piilotetun vastauksen ja sen, milloin sen käyttö päättyi. Kun palautat kentän malliin, vastaukset palaavat yhteystiedon sivulle itsestään. Myös henkilön siirtäminen toiseen malliin siirtää vastauksia syrjään samalla tavalla, kuten @doc(contacts.change-template) selittää.

## Kun mallista on valmiina uusi versio

Kun yhteystiedon käyttämällä mallilla on uudempi versio, hänen sivullaan lukee **Perusyhteystieto-mallin versio 2 on valmis**, mukana oman mallisi numerot ja nimi. Sivulla ei muutu mikään, ennen kuin valitset **Ota versio 2 käyttöön**. Käyttöönotto muuttaa sitä, mitä osioita ja kenttiä yhteystieto näyttää, ja kaikki jo kirjoitettu säilyy.

## Tee jostakusta puutteellinen yhteystieto

Puutteellinen yhteystieto on tarkoitettu jollekulle, jonka tarvitset tuntea vain toisen henkilön kautta, kuten työkaverin kumppanille tai ystävän lapselle. Tehdäksesi täydestä yhteystiedosta puutteellisen:

1. Avaa hänen sivunsa ja valitse **Muokkaa yhteystietoa**.
2. Valitse kohdan **Poista yhteystieto** yläpuolelta **Tee puutteelliseksi yhteystiedoksi**.
3. Lue, mitä muuttuu, ja valitse sitten **Tee puutteelliseksi yhteystiedoksi** uudelleen.

Tämän jälkeen henkilö:

- poistuu **Kaikki**- ja **Suosikit**-listoilta ja näkyy kohdassa **Puutteelliset yhteystiedot**;
- ei enää lasketa mukaan monicahq.comin ilmaiseen pakettiin;
- poistuu osoitekirjoista ja syntymäpäiväkalenterista, joita puhelimesi synkronoivat, kunnes hänestä tulee taas täysi yhteystieto;
- säilyttää kaiken hänestä kirjoitetun, myös suhteet, aktiviteetit ja muistutukset, ja löytyy yhä haulla.

Kun kukaan ei ole yhdistetty häneen, vahvistuksessa kerrotaan, että löydät hänet vain kohdasta **Puutteelliset yhteystiedot** tai haulla.

Sinua edustava yhteystieto on aina täysi yhteystieto, joten painike pysyy siinä poissa käytöstä. Tehdäksesi jostakusta taas täyden yhteystiedon käytä hänen sivunsa yläreunan nauhaa. @doc(contacts.add) selittää puutteelliset yhteystiedot.

## Seuraavat vaiheet

- @doc(contacts.photo, "Lisää kuva") yhteystiedolle.
- @doc(contacts.list, "Etsi ihmisiä holvista"), kun listasi kasvaa.
