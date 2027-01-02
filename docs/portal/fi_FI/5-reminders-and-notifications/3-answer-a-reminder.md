---
id: reminders.answer
title: Vastaa muistutukseen
description: Kerro Monicalle, muistitko vai unohditko, kun muistutuksen päivä koittaa, ja löydä myöhässä oleva tai tuleva.
slug: vastaa-muistutukseen
section: muistutukset-ja-ilmoitukset
last_updated: 2027-01-01
---

# Vastaa muistutukseen

Kun muistutuksen päivä koittaa, kerro Monicalle, teitkö sen, mistä muistutus kertoi. Vastauksesi sulkee kyseisen päivän, pysäyttää kaiken siihen liittyvän lähetystä odottavan ja säilyy, jotta näet ajan mittaan, keneen pidät yhteyttä.

## Missä muistutukset odottavat

Jokainen päivämäärä, jolle muistutus osuu, odottaa vastaustasi kolmessa paikassa:

- **Yhteystiedon sivulla.** **Yleiskatsaus**-välilehden **Muistutukset**-paneeli listaa hänen päivämääränsä kohdissa **Kaikki**, **Myöhässä**, **Tänään** ja **Tulossa**.
- **Yhteystiedon muistutussivulla.** Valitse paneelin alareunasta **Kaikki muistutukset henkilöstä Chandler**. Se lisää **Historian** jo vastatuista päivistä ja näyttää, kuinka monta niistä muistit ja unohdit viimeisten 12 kuukauden aikana.
- **Holvissa.** Valitse holvin sivupalkista **Muistutukset**. **Tulossa** listaa jokaisen holvin vielä edessä olevan päivän, myöhässä olevat ensin. Valitse kohdassa **Ryhmitelty** **Milloin se lähetetään** tai **Yhteystieto**.

::screenshot{label="Holvin Muistutukset-näyttö Tulossa-välilehdellä, yksi myöhässä oleva muistutus Chandler Bingistä, jossa näkyvät Muistin ja Unohdin, sitten tulevat muistutukset" src="1-reminders.index.webp"}

Holvin **Muistutuksissa** on myös kaksi muuta välilehteä. **Lähetetty** listaa jo toimitetut muistutukset ja millä kanavalla. **Historia** listaa antamasi vastaukset.

## Kysy avustajalta, mitä on tulossa

Monicaan yhdistetty avustaja voi vastata samaan kysymykseen kuin holvin yleiskatsaus yhdellä kertaa: ”Mitä minun pitää muistaa tänään ja tällä viikolla Ystävät-holvissani?” Se listaa myöhässä olevat, tälle päivälle osuvat ja seuraavien seitsemän päivän aikana tulevat, holvin jokaiselle yhteystiedolle ja ryhmälle. Pyydä pidempää jaksoa, enintään vuotta, ja se katsoo kauemmas eteenpäin.

Kysyäksesi vain syntymäpäivistä sano se: ”Kenellä on syntymäpäivä tänään ja kenellä on tulossa?” Avustaja löytää silloin myös syntymäpäivät, joista kukaan ei pyytänyt muistutusta, ja kertoo, minkä ikäiseksi kukin täyttää, kun syntymävuosi tiedetään. Arkaluonteiseksi merkittyyn kenttään kirjoitettu syntymäpäivä pysyy piilossa avustajalta.

Lue @doc(integrations.overview) yhdistääksesi avustajan. Skripti voi kysyä samaa [API:n](/docs/api) kautta.

## Vastaa päivämäärään

Valitse päivänä jompikumpi kahdesta vastauksesta:

- **Muistin**, jos teit sen, mistä muistutus kertoi. Voit valita sen päivästä itsestään.
- **Unohdin**, jos päivä meni ohi. Voit valita sen seuraavasta päivästä alkaen.

Monica sanoo **Tallennettu muistetuksi.** tai **Tallennettu unohdetuksi.** ja siirtää päivämäärän historiaan.

Vastaus on lopullinen. Kun olet vastannut päivämäärään, et voi muuttaa vastausta, eikä mitään kyseiselle päivälle lähetystä odottavaa lähetetä. Itse muistutus jatkuu: vuosittainen syntymäpäivä palaa ensi vuonna uudella päivämäärällä, johon vastata.

Päivämäärä, johon et vastaa, pysyy kohdassa **Myöhässä**. Se ei estä seuraavia päiviä tulemasta.

Muistutus voi myös luoda tehtävän joka kerta, kun se koittaa, kuten @doc(tasks.overview) selittää. Päivämäärä ja tehtävä suljetaan erikseen: päivämäärään vastaaminen ei merkitse tehtävää valmiiksi, eikä tehtävän merkitseminen valmiiksi vastaa päivämäärään.

## Kun muistutus pysähtyy

Muistutus voi pysähtyä itsestään, ja sen sivu kertoo silloin syyn:

- **Mitään ei lähetetä, kun tietue on poistettu.** Yhteystieto, jota se koskee, poistettiin.
- **Tällä muistutuksella ei ole seurattavaa päivämäärää.** Se luki päivämäärän kentästä, ja päivämäärä tyhjennettiin. Kirjoita päivämäärä uudelleen yhteystiedolle niin, että **Muistuta minua tästä päivästä** on valittuna, rakentaaksesi uuden muistutuksen.
- **Tällä muistutuksella ei ole luettavaa kenttää.** Kenttä, jota se luki, poistettiin yhteystiedon mallista. Palauta kenttä, ja muistutus alkaa uudelleen itsestään.
- **Mitään ei lähetetä, kun tehtävä on suljettu.** Tehtävä, jota se koskee, on valmis tai peruttu. Avaa tehtävä uudelleen, niin vielä edessä olevat päivämäärät palaavat.

## Seuraavat vaiheet

- Lue @doc(reminders.how-they-work) tietääksesi tarkalleen, milloin muistutus tavoittaa sinut.
- @doc(reminders.create, "Lisää toinen muistutus").
