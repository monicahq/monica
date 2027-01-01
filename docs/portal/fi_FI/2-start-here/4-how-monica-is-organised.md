---
id: concepts.model
title: Miten Monica on jäsennelty
description: Ymmärrä, miten tilit, holvit, yhteystiedot, profiilit ja mallit liittyvät toisiinsa ja mikä kuuluu mihinkin Monicassa.
slug: miten-monica-on-jasennelty
section: aloita-tasta
last_updated: 2027-01-01
---

# Miten Monica on jäsennelty

Missä kaikki kirjaamasi on ja mikä kuuluu mihinkin.

Et tarvitse tätä sivua Monican käyttämiseen. Lue se, kun haluat tietää, miksi asiat on järjestetty niin kuin on, tai ennen toisen holvin perustamista.

## Kokonaiskuva

Kaikki kirjaamasi on yhden tilin sisällä, näin:

- **Tilisi**, joka kuuluu vain sinulle.
  - **Holvit**, yksi tai useampi. Monica aloittaa sinulle holvilla **Henkilökohtainen**.
    - **Yhteystiedot**: kirjaamasi ihmiset, kuten Rachel Green ja Ross Geller.
    - **Profiilit**: tietueet asioista, jotka eivät ole ihmisiä, esimerkiksi lemmikistä.
    - **Omaisuus**: omistamasi tavarat, kuten polkupyörä, korjaushistorioineen.
    - **Tietopankki**: muistiinpanojen ja listojen kansiot. Katso @doc(knowledge.introduction).
  - **Sijainnit**: paikat, joita voit käyttää eri holveissa, kuten autotallisi.
  - **Mallit**, jotka antavat jokaiselle yhteystiedolle ja profiilille sen välilehdet, osiot ja kentät.

Esimerkiksi kahdella eri holveissa olevalla polkupyörällä voi olla sama autotalli. Kummankin polkupyörän historia pysyy sen omassa holvissa.

## Tilisi on vain sinun

Tilillä on täsmälleen yksi henkilö. Jäseniä, kutsuja tai rooleja ei ole: kukaan muu ei kirjaudu tilillesi, eikä kukaan muu näe holvejasi. Jos joku muu haluaa käyttää Monicaa, hän luo oman tilin.

Monica on tietue *sinun* näkökulmastasi ympärilläsi oleviin ihmisiin. Rachel Green on tililläsi, koska kirjasit hänet. Hänelle ei kerrota siitä, eikä hänellä ole pääsyä siihen, mitä kirjoitit.

Sama pätee siihen, joka ylläpitää käyttämääsi Monicaa. Instanssilla on ylläpitäjä, joka huolehtii itse instanssista: sen tileistä, tallennustilasta ja asetuksista. Ylläpitäjän näytöt eivät koskaan näytä, mitä holveissasi on.

## Holvit ovat lokeroita

Holvi kokoaa yhteen elämäsi yhden osan ihmiset. Voit pitää ystäväsi ja perheesi holvissa **Henkilökohtainen** ja työn kautta tapaamasi ihmiset toisessa holvissa.

Holvi on tapa jäsentää, ei lukko. Se ei pidä ketään ulkopuolella, koska tililläsi ei ole ketään muuta. Käytä toista holvia, kun haluat pitää kaksi elämäsi osaa erillään näytöllä: jokaisella holvilla on oma ihmisluettelonsa, omat muistutuksensa ja omat asetuksensa.

Jokainen yhteystieto on täsmälleen yhdessä holvissa. Monica ei vielä osaa siirtää yhteystietoa holvista toiseen, joten valitse holvi ennen kuin lisäät jonkun.

## Yhteystiedot ja profiilit

**Yhteystieto** on henkilö. Jokaisella yhteystiedolla on oma sivunsa, ja sivulle kerätään kaikki, mitä hänestä tiedät: syntymäpäivä, sähköpostiosoite, miten hän liittyy muihin ja mitä hänelle on tapahtunut.

**Profiili** on tietue jostakin, mikä ei ole henkilö, esimerkiksi lemmikistä. Monica valmistelee sinulle yhden profiilityypin, **Eläimet**, ja voit luoda muita tyyppejä, vaikkapa yrityksille tai paikoille, jotka haluat muistaa.

Ero on tärkeä suhteiden kannalta. Ross voi olla Rachelin **ystävä**, koska molemmat ovat ihmisiä. Suhteet yhdistävät vain yhteystietoja, joten profiili ei koskaan näy yhteystiedon **Suhteet**-välilehdellä.

## Mallit muotoilevat yhteystietojen ja profiilien sivut

Malli päättää, mitä sivulla on: mitä välilehtiä sillä on, mitä osioita kukin välilehti näyttää ja mitä kenttiä kukin osio tarjoaa. Jokainen uusi holvi käyttää mallia **Perusyhteystieto** ihmisille ja mallia **Peruseläin** lemmikeille. Monica antaa sinulle myös mallit **Perusasiat**, **Ystävät ja perhe**, **Ammatillinen verkosto** ja **Täysi muotokuva** ihmisille ja **Eläin** lemmikeille, joista voit valita niiden sijaan.

Kun avasit Rachelin sivun ohjeessa @doc(start.first-contact), sen **Yleistä**- ja **Tapoja pitää yhteyttä** -välilehdet tulivat mallista **Perusyhteystieto**. **Yleiskatsaus**- ja **Suhteet**-välilehdet ovat aina mukana, mallista riippumatta.

Voit muuttaa mallia tai rakentaa oman, jotta se sisältää sen, mikä sinulle on tärkeää. Muutos ei koskaan muuta malliin jo perustuvia sivuja, ennen kuin päätät ottaa sen käyttöön. Monica säilyttää jokaisen mallin julkaistun version sellaisena kuin se oli, ja jokainen yhteystieto pysyy omassa versiossaan, kunnes siirrät sen uudempaan. Tämän ansiosta voit muotoilla mallejasi uudelleen niin, ettet menetä etkä huomaamattasi järjestä uudelleen sitä, minkä olet jo kirjoittanut.

## Mikä pysyy kiinteänä ja mitä voit muuttaa

Jotkin Monican ajatukset ovat kiinteitä, koska muu tuote nojaa niihin: tili, holvi, yhteystieto, suhde, aktiviteetti ja muistutus. Yhteystiedolla on esimerkiksi aina nimi, joka koostuu tavallisista osistaan.

Yhteystiedossa tai profiilissa valitset kentät mallien avulla. Esimerkiksi **Perusyhteystieto** tarjoaa syntymäpäivän ja sukupuolen kentät. Voit poistaa ne tai lisätä omia kenttiä. Omaisuudessa kentät määräytyvät sen tyypin mukaan. Tietopankin listassa valitset sarakkeet itse.

## Yhteystieto, joka edustaa sinua

Jokainen holvi sisältää yhteystiedon, joka edustaa sinua ja jota kutsutaan Minä-yhteystiedoksi. Monica luo sen holvin mukana nimelläsi, ja sen sivu on merkitty tekstillä **Sinä**. Se ei lasketa mukaan palvelun monicahq.com ilmaiseen pakettiin.

## Seuraavat vaiheet

- Jos et ole vielä, @doc(start.first-contact, "kirjaa ensimmäinen henkilösi").
- Palaa kohtaan @doc(portal.introduction, "oppaan alku") valitaksesi, minne menet seuraavaksi.
