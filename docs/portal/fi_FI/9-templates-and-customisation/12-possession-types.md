---
id: customise.possession-types
title: Kuvaile omistamasi asiat
description: Määritä omistamiesi asioiden lajit ja kunkin lajin tiedot, jotka ovat tilisi jokaisen holvin yhteisiä.
slug: kuvaile-omistamasi-asiat
section: mallit-ja-mukauttaminen
last_updated: 2026-12-20
---

# Kuvaile omistamasi asiat

Omaisuustyyppi on omistamasi asian laji, kuten **Kirjat**, **Autot** tai **Soittimet**. Se kertoo, mitä tietoja tämän lajin asialla on: kirjoittaja, rekisterinumero, viritys. Tyypit kuuluvat tilillesi, joten jokainen holvi näkee samat.

Avaa asetuksesi ja valitse kohdasta **Omaisuus** **Omaisuustyypit**.

## Tyypit, joilla aloitat

Tililläsi on valmiina 25 valmiiksi kirjoitettua tyyppiä, kullakin sille sopivat kentät ja lajin kuvake: **Kirjat**, **Sarjakuvat**, **Vinyylilevyt**, **Kolikot**, **Viini**, **Autot**, **Polkupyörät**, **Kotitalouskoneet**, **Elektroniikka ja tietokoneet**, **Huonekalut**, **Korut**, **Soittimet**, **Asunnot** ja muita. **Muu**-tyypillä ei ole yhtään kenttää, ja se on tarkoitettu kaikelle, mikä ei sovi mihinkään muuhun.

Ne on kirjoitettu kielellä, jonka valitsit rekisteröityessäsi. Ne ovat sinun kuten mikä tahansa luomasi tyyppi: nimeä ne uudelleen, muuta niiden kenttiä tai poista ne, joita et tarvitse. Poistettu tyyppi ei palaa.

Tyyppi kuvaa asian lajia. Missä asiat säilytetään, on erillinen @doc(customise.locations, "sijaintien") lista, ja itse asiat ovat @doc(customise.possessions, "omaisuuttasi").

## Lisää tyyppi

::::steps
:::step title="Luo se"
Valitse **Uusi tyyppi**. Tyyppi nimeltä **Nimetön tyyppi** aukeaa.
:::

:::step title="Anna nimi"
Kirjoita kohtaan **Nimi** `Toimistovarusteet` ja poistu kentästä. Valitse väri kohdasta **Väri** ja kuvake kohdasta **Kuvake**. Tyyppi, jolla ei ole kuvaketta, näyttää tyhjän sivun.
:::

:::step title="Lisää sen kentät"
Valitse **Lisää kenttä**. Tekstikenttä ilmestyy: anna sille nimi `Sarjanumero`. Valitse **Lisää kenttä** uudelleen kentälle `Kunto`, aseta sen **Laji** arvoksi **Valinta listasta** ja lisää vaihtoehdot `Uusi`, `Käytetty` ja `Rikki`.

::screenshot{label="Omaisuustyyppi Elektroniikka ja tietokoneet, ja siinä sen nimi, väri ja kuvake sekä kenttäryhmät kenttineen ja lajeineen" src="1-settings.possessionTypes.edit.webp"}
:::
::::

Jokainen muutos tallennetaan heti, kun poistut kentästä. Painiketta ei tarvitse painaa.

## Ryhmittele kentät

Kun tyypillä on paljon kenttiä, kokoa ne nimen alle. Valitse **Lisää ryhmä**, anna sille nimi `Osto` ja lisää sitten ryhmän plus-painikkeella sen sisään `Hinta` ja `Kauppa`.

Siirrä ryhmää tai kenttää sen ylös- ja alas-painikkeilla. Kenttä siirtyy oman ryhmänsä kenttien joukossa tai erillisten kenttien joukossa.

Ryhmän poistaminen säilyttää sen kentät. Niistä tulee erillisiä kenttiä jo olemassa olevien perään.

## Kenttien lajit

| Laji | Sisältää |
| --- | --- |
| Teksti | Muutaman sanan, kuten sarjanumeron |
| Luku | Määrän, kuten tehon |
| Vuosi | Vuoden, kuten valmistusvuoden |
| Päivämäärä | Päivän, kuten takuun päättymisen |
| Kyllä tai ei | Yhden kahdesta vastauksesta |
| Valinta listasta | Yhden kirjoittamistasi vaihtoehdoista |
| Arvosana yhdestä viiteen | Pistemäärän |

## Jaa tai varmuuskopioi tyyppi

Valitse tyypin kohdalla **Vie JSON-muodossa** nähdäksesi sen tiedoston. Kopioi se tai lataa se. Tiedostossa on nimi, väri, kuvake, ryhmät ja kentät, eikä mitään, mitä kirjoitit omistamastasi asiasta.

Jos haluat tuoda tiedoston, valitse tyyppien listalla **Tuo JSON**, liitä tiedosto ja valitse **Tarkista tämä tiedosto**. Monica listaa jokaisen löytämänsä ongelman ennen kuin mitään luodaan. Tiedosto, jonka voi tuoda, saapuu uutena tyyppinä, ja jo olemassa olevat tyypit pysyvät ennallaan.

## Poista tyyppi

Valitse tyypin alareunassa **Poista tämä tyyppi**. Sen ryhmät ja kentät menevät mukana, samoin jokainen tämän tyypin omaisuus ja sen sisältämät tiedot. Tätä ei voi perua.
