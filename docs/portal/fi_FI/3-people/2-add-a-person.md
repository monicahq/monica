---
id: contacts.add
title: Lisää henkilö
description: Kirjaa joku holviin täydeksi tai puutteelliseksi yhteystiedoksi, jotta sinulla on sivu, jolle tallentaa, mitä hänestä tiedät.
slug: lisaa-henkilo
section: ihmiset
last_updated: 2026-12-12
---

# Lisää henkilö

Kirjaa joku holviin, jotta sinulla on sivu, jolle tallentaa, mitä hänestä tiedät.

Sanotaan, että Phoebe on juuri mennyt naimisiin Mike Hanniganin kanssa, ja haluat hänet **Henkilökohtainen**-holviisi Phoeben viereen. Lisäät hänet kerran, ja hänen sivunsa on valmis hänen syntymäpäivälleen, puhelinnumerolleen ja sille, miten hän tuntee kaikki muut.

## Ennen kuin aloitat

Avaa holvi, johon henkilö kuuluu. Yhteystieto pysyy holvissa, johon lisäät hänet, eikä Monica voi siirtää häntä myöhemmin toiseen holviin. @doc(concepts.model) kertoo, mihin holvia käytetään.

## Lisää henkilö

::::steps
:::step title="Avaa lomake"
Valitse holvin sivupalkista **Ihmiset** ja sitten **Lisää joku**. Myös holvin yleiskatsauksen yläreunassa on **Lisää joku**.
:::

:::step title="Kirjoita nimi"
Kirjoita `Mike` kenttään **Etunimi** ja `Hannigan` kenttään **Sukunimi**. Vain etunimi on pakollinen.

::screenshot{label="Uuden yhteystiedon lomake, nimiosiolla, Suosikki- ja Puutteellinen yhteystieto -kytkimillä sekä Luo yhteystieto -painikkeella" src="1-contacts.new.webp"}
:::

:::step title="Lisää muu osa nimestä, jos tiedät sen"
Täytä **Etuliite**, **Toinen nimi**, **Jälkiliite**, **Lempinimi** tai **Nimi ennen avioliittoa**, kun ne sopivat. Jätä muut tyhjiksi.
:::

:::step title="Luo yhteystieto"
Valitse **Luo yhteystieto**.
:::
::::

Monica ilmoittaa **Mike Hannigan on kirjattu ylös.** ja avaa hänen sivunsa. Sivu on tyhjä, valmiina sille, mitä hänestä tiedät. @doc(contacts.edit) näyttää, miten sen täyttää.

## Valitse, miten nimi luetaan

**Nimen järjestys** päättää, kirjoittaako Monica etunimen vai sukunimen ensin, ja lajittelee henkilön luetteloissasi sen mukaan. Kun valintana on **Noudata omaa asetustasi**, etunimi tulee ensin. Valitse **Sukunimi ensin** henkilölle, jonka nimi kirjoitetaan niin, esimerkiksi japaniksi tai unkariksi. Kentän alla **Kirjoitetaan muodossa** näyttää nimen täsmälleen sellaisena kuin Monica sen kirjoittaa.

## Merkitse suosikki

Ota **Suosikki** käyttöön ihmisille, joita haet useimmin. Suosikit ovat ihmisluettelon alkupäässä oman otsikkonsa alla. Voit muuttaa tämän myöhemmin henkilön kuvassa olevasta tähdestä.

## Lisää puutteellinen yhteystieto

Ota **Puutteellinen yhteystieto** käyttöön henkilölle, jonka haluat nimetä pitämättä hänestä täyttä tietuetta, esimerkiksi Central Perkin baristalle, jonka sukunimeä et koskaan oppinut.

Puutteellinen yhteystieto:

- on sivu, ja voit täyttää sen kuten minkä tahansa muun;
- pysyy poissa **Kaikki**- ja **Suosikit**-listoilta ja näkyy vain kohdassa **Puutteelliset yhteystiedot**;
- ei lasketa mukaan monicahq.comin ilmaiseen pakettiin.

Useimmat puutteelliset yhteystiedot syntyvät puolestasi, kun yhdistät jonkun henkilöön, joka ei vielä ole Monicassa, ja jätät **Luo tälle henkilölle yhteystieto** pois. Puutteellisen yhteystiedon sivulla kerrotaan siitä sivun yläreunan nauhassa. Tehdäksesi hänestä myöhemmin täyden yhteystiedon valitse nauhasta **Tee täydeksi yhteystiedoksi** ja vahvista. Ilmaisessa paketissa tämä vaatii, että paketissa on vielä tilaa.

Voit myös tehdä täydestä yhteystiedosta uudelleen puutteellisen. @doc(contacts.edit) selittää, miten.

## Lisää useita ihmisiä peräkkäin

Merkitse **Luo tämän jälkeen vielä yksi** ennen kuin valitset **Luo yhteystieto**. Monica tallentaa henkilön ja avaa uudelleen tyhjän lomakkeen hänen sivunsa sijaan. Tämä on nopeampaa, kun kirjaat ylös koko perhettä.

## Valitse malli

Malli päättää, mitä välilehtiä ja osioita yhteystiedon sivulla on. Jokaisella holvilla on oletusmalli uusille yhteystiedoille, ja Monica käyttää sitä, ellet valitse toista. Kun tililläsi on useampi kuin yksi yhteystietomalli, lomakkeessa näkyy **Mistä tämä yhteystieto lähtee** ja **Malli**-lista, josta valita. @doc(concepts.model) kertoo malleista.

## Jos lomake kieltäytyy

- **Holvilla ei ole mallia.** Lomake sanoo **Tässä holvissa ei ole mallia, josta uudet yhteystiedot alkaisivat**. Heti rekisteröitymisen jälkeen Monica valmistelee vielä malleja: odota hetki ja avaa lomake uudelleen. Muussa tapauksessa anna holville oletusmalli sen asetuksissa.
- **Ilmaisen paketin raja täyttyi.** Monicahq.comissa ilmaiseen pakettiin mahtuu tietty määrä yhteystietoja kaikissa holveissasi yhteensä. Kun raja täyttyy, lomake kertoo siitä ja **Luo yhteystieto** pysyy poissa käytöstä. Täysi käyttöoikeus poistaa rajan. Puutteellisia yhteystietoja ei lasketa siihen.

## Tallennuksen jälkeen

Monica etsii taustalla mahdollisia kaksoiskappaleita, esimerkiksi toista Mike Hannigania, joka on jo holvissa. Se ei koskaan yhdistä ketään omin päin. Nähdäksesi, mitä se löysi, avaa **Ihmiset**, avaa sitten **Lisää joku** -painikkeen vieressä oleva valikko ja valitse **Hallitse kaksoiskappaleita**. @doc(duplicates.review) selittää listan.

## Seuraavat vaiheet

- @doc(contacts.edit, "Täytä, mitä tiedät") henkilöstä.
- @doc(contacts.photo, "Lisää kuva"), jotta tunnistat hänet luettelossa.
