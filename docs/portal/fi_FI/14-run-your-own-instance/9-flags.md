---
id: admin.flags
title: Ota ominaisuuslippuja käyttöön ja pois käytöstä
description: Opi, mikä ominaisuuslippu on, ja kytke yksi päälle tai pois kaikille tileille tai yhdelle tilille ylläpitoalueelta tai komentoriviltä.
slug: ota-ominaisuuslippuja-kayttoon-ja-pois-kaytosta
section: yllapida-omaa-instanssia
last_updated: 2026-12-05
---

# Ota ominaisuuslippuja käyttöön ja pois käytöstä

Ominaisuuslippu pitää keskeneräisen ominaisuuden piilossa, kunnes kytket sen päälle. Tämä sivu selittää, mitä liput ovat ja miten kytket yhden kaikille tai yhdelle tilille.

*Instanssin ylläpitäjille.*

## Mikä ominaisuuslippu on

Jotkin Monican osat julkaistaan ennen kuin ne ovat valmiita. Jokainen niistä on ominaisuuslipun takana, ja lippu on pois päältä, kunnes ylläpitäjä kytkee sen päälle. Voit kokeilla ominaisuutta ensin omalla tililläsi ja antaa sen sitten kaikille, kun luotat siihen.

:::note
Uudessa instanssissa jokainen lippu paitsi `mcp-server` on pois päältä jokaiselle tilille. Muiden takana olevat ominaisuudet puuttuvat instanssisi kaikilta, kunnes kytket ne päälle.
:::

Lippu koskee valmiutta eikä mitään muuta. Se ei koskaan riipu paketista, ja se toimii itse isännöidyssä instanssissa samoin kuin missä tahansa muualla.

Liput ovat tilapäisiä. Kun ominaisuus on valmis, Monican uusi versio antaa sen kaikille ja sen lippu katoaa. Lista muuttuu siksi versiosta toiseen, ja se voi olla tyhjä. Tätä kirjoitettaessa siinä on nimiä kuten `groups`, `carddav` ja `vcard-export`. Pidä niitä vain esimerkkeinä.

## Mitä ihmiset näkevät, kun lippu on pois päältä

Se, jonka lippu on pois päältä, ei näe ominaisuudesta mitään: ei valikkokohtaa, ei painiketta, ei sivua. Monica ei näytä sitä himmennettynä.

Lipun kytkeminen pois ei poista mitään. Mitä ihmiset ovat ominaisuudella tehneet, säilyy, ja se palaa, kun lippu kytketään uudelleen päälle.

## Avaa Ominaisuusliput-näkymä

Valitse yläpalkista **Ylläpitoalue** ja sitten sivupalkin **Asennus**-ryhmästä **Ominaisuusliput**.

Näkymä listaa jokaisen lipun sen nimellä. Nimen alla rivi kuten ”Päällä 3 tilillä 12 tilistä” kertoo, kuinka monella tilillä se on. Merkki sanoo **Päällä kaikilla tileillä** tai **Pois päältä kaikilla tileillä**. Jos näkymä sanoo **Ominaisuuslippuja ei ole määritelty**, instanssisi jokainen ominaisuus on jo kaikkien käytettävissä.

## Kytke lippu kaikille tileille

::::steps
:::step title="Valitse lippu"
Valitse lipun vierestä **Ota käyttöön kaikille tileille**.
:::

:::step title="Lue, mitä se tekee"
Kortti kertoo, mitä on tapahtumassa. Valitse **Ota se käyttöön**.
:::

:::step title="Vahvista, että se olet sinä"
Anna salasanasi, käytä avainkoodia, jos sinulla on sellainen, tai valitse **Lähetä minulle vahvistuslinkki**. Sinulta ei kysytä uudelleen vähään aikaan.
:::
::::

Ominaisuus tulee näkyviin jokaiselle tilille seuraavalta sivulta, jonka kukin avaa. Myöhemmin luoduilla tileillä se on myös käytössä.

Ota se takaisin valitsemalla **Poista käytöstä kaikilta tileiltä** ja sitten **Poista se käytöstä**.

:::warning
Lipun poistaminen käytöstä kaikilta tileiltä poistaa ominaisuuden kaikilta kerralla, seuraavalta avaamaltaan sivulta alkaen. Heidän tietonsa säilyvät, mutta he eivät pääse niihin, ennen kuin lippu on taas päällä.
:::

## Kytke lippu yhdelle tilille

Sanotaan, että Rachel Green pyysi saada kokeilla ominaisuutta ennen muita.

Avaa sivupalkista **Tilit** ja valitse hänen tilinsä (katso @doc(admin.accounts)). **Ominaisuusliput**-osiossa jokainen lippu näyttää tälle tilille **Päällä** tai **Pois**. Valitse **Ota käyttöön** tai **Ota pois käytöstä**. Muutos on välitön, eikä tämä pyydä salasanaa.

Linkki **Ominaisuusliput kaikille tileille** tuossa osiossa vie sinut takaisin päänäkymään.

## Viimeisin kytkentä voittaa

Yhdelle tilille kytketty lippu koskee vain sitä tiliä, kunnes joku kytkee lipun kaikille tileille. Kaikille tileille kytkeminen korvaa jokaisen yksittäiselle tilille tehdyn valinnan, kumpaan suuntaan tahansa.

Esimerkiksi kytket `groups`-lipun päälle Rachelille ja sitten pois kaikilta tileiltä. Rachel menettää sen myös. Kytke se hänelle uudelleen päälle, ja vain hänellä se on.

## Komentoriviltä

Kaksi komentoa tekee saman päätteeltä palvelimella. Ne eivät pyydä salasanaa.

`monica:list-flags` näyttää jokaisen lipun, onko se päällä kaikilla tileillä ja kuinka monella tilillä se on:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

Oikea instanssi listaa enemmän lippuja kuin tämä lyhennetty esimerkki. Jos lippuja ei ole lainkaan, komento vastaa `No flag is declared.`

`monica:switch-flag` ottaa lipun nimen, sitten `on` tai `off`, sitten täsmälleen yhden kahdesta valitsimesta: `--email=` sen henkilön osoitteella, jonka tilin tarkoitat, tai `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Komento hylkää lipun, jota ei ole, osoitteen, jota kukaan ei käytä instanssissa, muun tilan kuin `on` tai `off` sekä kutsun, jossa on molemmat valitsimet tai ei kumpaakaan. Osoite täsmää riippumatta sen isoista kirjaimista.

## MCP-palvelimen kytkin

Yksi lippu on erilainen: `mcp-server`. Se ei odota valmistumistaan. Se on päällä alusta asti ja pysyy listassa pysyvästi. Sen avulla voit poistaa käytöstä MCP-palvelimen, joka antaa tekoälyavustajille pääsyn tiliin (katso @doc(security.assistants)), yhdeltä tililtä tai kaikilta.

Kun se on pois päältä tilille, avustajat eivät enää tavoita tuota tiliä, uutta avustajaa ei voi yhdistää ja MCP-palvelinta koskevat sivut ovat poissa. Jo yhdistetyt avustajat säilyvät, ja henkilö lukee turvallisuusasetuksistaan, että MCP-palvelin ei ole toistaiseksi käytettävissä.

## Mitä kirjataan

Jokainen kytkentä kirjataan näkymään **Ylläpitäjäloki** lipun nimellä ja, yhden tilin kohdalla, henkilön nimellä. Komentoriviltä tehty kytkentä kirjataan sinne myös.

## Seuraavat vaiheet

- @doc(admin.accounts) tilin avaamiseksi ja sen lippujen näkemiseksi.
- @doc(admin.configuration) asetuksille, jotka eivät ole lippuja.
- @doc(admin.overview) ylläpitoalueen muuhun sisältöön.
