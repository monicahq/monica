---
id: admin.accounts
title: Hallitse tilejä
description: Etsi tili ylläpitoalueelta, muuta sen tallennustilarajaa tai elinikäistä käyttöoikeutta, estä sen omistajaa kirjautumasta, kytke sille ominaisuuslippu tai poista se pysyvästi.
slug: hallitse-tileja
section: yllapida-omaa-instanssia
last_updated: 2026-12-05
---

# Hallitse tilejä

Ylläpitoalueelta voit löytää minkä tahansa instanssisi tilin ja toimia sillä. Tämä sivu käy läpi kaiken, mitä voit tehdä, ja mitä se muuttaa henkilölle, jolle tili kuuluu.

*Instanssin ylläpitäjille.*

Näet, mikä tili on, mutta et koskaan sitä, mitä sen holvien sisällä on. @doc(admin.overview) selittää tuon rajan. Kaikki, mitä teet täällä, kirjataan ylläpitäjälokiin sinun nimelläsi.

## Etsi tili

Valitse ylläpitoalueella **Tilit**. Lista näyttää jokaisen tilin, uusin ensin, oletuksena 20 sivua kohden. Jokainen rivi kertoo henkilön nimen ja osoitteen, päivän, jona hän liittyi, sekä ”poistettu käytöstä” tai ”poistettu”, kun se pätee.

Kirjoita osa osoitteesta tai nimestä kohtaan **Osoite tai nimi** ja valitse sitten **Etsi**. Voit rajata listaa edelleen:

- **Tila**: tilit, jotka voivat kirjautua, käytöstä poistetut, tilit, joiden henkilö poistettiin, tai tilit, joilla ei ole ketään.
- **Liittynyt**: viimeiset 7 päivää, 30 päivää tai 12 kuukautta.
- **Ominaisuuslippu**: tilit, joille tietty lippu on kytketty päälle.
- **Käyttöoikeus**: miten tili saa täyden tuotteen käyttöönsä. Tämä suodatin puuttuu itse isännöidystä instanssista, joka ei laskuta ketään.

**Tyhjennä** tuo koko listan takaisin. Avaa tili valitsemalla nimi.

## Lue tilin sivu

**Tili** näyttää, milloin se luotiin, kuinka monta holvia ja yhteystietoa se sisältää ja missä se toimii. **Henkilö** näyttää hänen nimensä, osoitteensa ja onko se vahvistettu, miten hän kirjautuu, onko kaksivaiheinen tunnistus päällä ja milloin hän kirjautui viimeksi.

Instanssissa, joka laskuttaa ihmisiä, **Laskutus**-paneeli lisää sen, mistä tili maksaa. Itse isännöity instanssi ei näytä sitä.

:::note
Instanssi lasketaan itse isännöidyksi vain, kun `MONICA_SELF_HOSTED` on päällä, ja oletus on pois. Ennen kuin kytket sen päälle, instanssisi mittaa tallennustilaa ja näyttää laskutusnäkymät. Katso @doc(hosting.configuration).
:::

Kun tili on sinun omasi, ilmoitus kertoo sen. Voit muuttaa oman tallennustilarajasi ja elinikäisen käyttöoikeutesi, mutta et voi poistaa itseäsi käytöstä tai poistaa itseäsi täältä.

## Muuta tallennustilarajaa

Kohdassa **Rajat ja käyttöoikeudet** **Tallennustila**-rivi näyttää, kuinka paljon tili sisältää, ja sen rajan, jos sillä on sellainen.

::::steps
:::step title="Avaa lomake"
Valitse **Muuta rajaa**.
:::

:::step title="Kirjoita raja"
Kirjoita uusi raja kohtaan **Raja tavuina**. Jätä se tyhjäksi, jos rajaa ei ole lainkaan.
:::

:::step title="Tallenna"
Valitse **Tallenna raja**.
:::
::::

Raja, joka on pienempi kuin se, mitä tili jo sisältää, ei poista mitään. Se hylkää seuraavan latauksen, kunnes tili on taas rajan alapuolella. @doc(reference.limits) listaa rajat, joilla tili aloittaa.

Itse isännöidyssä instanssissa mitään tiliä ei mitata. Rivillä lukee ”ei rajaa”, ja vaikka painike on siinä, tallentamaasi lukua ei sovelleta.

## Myönnä tai peruuta elinikäinen käyttöoikeus

Elinikäinen käyttöoikeus antaa tilille koko tuotteen ilman maksua ja ilman laskua, ikään kuin kertaostos olisi tehty.

Valitse **Elinikäinen käyttöoikeus** -rivillä **Myönnä elinikäinen käyttöoikeus** ja sitten **Myönnä se**. Se tulee voimaan heti.

Ota se pois valitsemalla **Peruuta elinikäinen käyttöoikeus** ja sitten **Peruuta se**. Tili palaa ilmaiseen pakettiin. Jos käyttöoikeus oli ostettu, tilaus jää kirjaan merkittynä hyvitetyksi. Mitään ei poisteta.

Itse isännöidyssä instanssissa ilmaisen paketin rajat eivät päde kenellekään, joten painikkeet ovat siellä, mutta myöntäminen ei muuta mitään henkilölle.

## Poista tili käytöstä

Käytöstä poistaminen estää henkilöä käyttämästä Monicaa poistamatta mitään. Käytä sitä, kun sinun on suljettava joku ulos ja saatat haluta päästää hänet takaisin.

:::warning
Käytöstä poistaminen sulkee henkilön ulos heti, jokaisella laitteella ja jokaisella avaimella. Mitään ei poisteta, ja voit kumota sen milloin tahansa.
:::

Valitse kohdassa **Poista tämä tili käytöstä** **Poista tili käytöstä** ja sitten **Poista käyttäjä käytöstä**. Siitä hetkestä alkaen:

- He eivät voi kirjautua sisään, ei salasanalla, sähköpostilla lähetetyllä linkillä, avainkoodilla eikä palvelun, kuten Googlen, kautta.
- Heidän avoin istuntonsa pysähtyy seuraavalla napsautuksella ja vie heidät kirjautumissivulle.
- Heidän @doc(security.api-keys, "API-avaimensa") hylätään. Tämä sisältää laitteet, jotka synkronoivat yhteystietoja CardDAV:n yli, koska ne käyttävät API-avainta.
- Heidän @doc(security.assistants, "yhdistetyt avustajansa") ja @doc(security.mobile-app, "mobiilisovelluksensa") hylätään.

Heidän holvinsa, yhteystietonsa, API-avaimensa ja yhteytensä pysyvät paikoillaan. Mitään niistä ei peruuteta.

Kumoa se avaamalla tili ja valitsemalla **Ota tili takaisin käyttöön** ja sitten **Ota käyttäjä takaisin käyttöön**. He voivat taas kirjautua, ja heidän avaimensa ja yhteytensä toimivat kuten ennen.

## Kytke ominaisuuslippu yhdelle tilille

Tilin sivun **Ominaisuusliput**-osio listaa jokaisen lipun, ja kunkin kohdalla on **Ota käyttöön** tai **Ota pois käytöstä**. Täällä kytketty lippu koskee vain tätä tiliä, kunnes joku kytkee sen kaikille tileille. @doc(admin.flags) selittää, mihin liput on tarkoitettu.

## Poista tili

Poistaminen poistaa tilin ja kaiken sen sisällön: jokaisen holvin, jokaisen yhteystiedon, jokaisen sen tallentaman tiedoston, jokaisen API-avaimen ja jokaisen istunnon. Instanssissa, joka laskuttaa ihmisiä, käynnissä oleva tilaus lopetetaan ensin, eikä jo maksettuja päiviä hyvitetä.

Voit poistaa minkä tahansa tilin paitsi omasi. Oman tilisi poistamisesta kerrotaan sivulla @doc(account.delete).

:::warning
Tilin poistamista ei voi kumota. Mitään ei voi palauttaa jälkeenpäin, ei sinä eikä henkilö. Jos sinun tarvitsee vain sulkea joku ulos, poista tili sen sijaan käytöstä.
:::

::::steps
:::step title="Avaa vahvistus"
Valitse tilin sivun alaosassa kohdassa **Poista tämä tili** **Poista tili**.
:::

:::step title="Kirjoita osoite"
Kirjoita kohtaan **Sähköpostiosoite** tilin osoite täsmälleen sellaisena kuin ikkuna sen näyttää, esimerkiksi `rachel.green@fortunata.example`. Isoilla kirjaimilla ei ole merkitystä. Kun tilillä ei ole ketään, ikkuna pyytää sen sijaan kenttää **Tilin numero**.
:::

:::step title="Vahvista"
Valitse **Poista tili**. Sinut viedään takaisin listaan viestillä ”Tili on poistettu.”
:::
::::

Ylläpitäjäloki säilyttää tilin numeron eikä mitään muuta siitä, kenen se oli. Jos jokin menee pieleen, esimerkiksi Stripeen ei saada yhteyttä tilauksen lopettamiseksi, mitään ei poisteta ja ikkuna kehottaa yrittämään uudelleen.
