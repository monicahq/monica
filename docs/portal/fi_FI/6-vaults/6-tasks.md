---
id: tasks.overview
title: Pidä kirjaa tekemisistäsi
description: Pidä tehtävät niiden ihmisten ja asioiden vieressä, joita ne koskevat, avustajan tai API:n avulla, ja anna muistutuksen luoda ne puolestasi.
slug: tehtavat
section: holvit
last_updated: 2027-01-01
---

# Pidä kirjaa tekemisistäsi

Tehtävä on yksi asia, jonka aiot tehdä: varata pöydän Monican syntymäpäiville, palauttaa Rossille hänen kirjansa, soittaa eläinlääkärille Marcelin asiassa. Se sijaitsee holvissa niiden ihmisten ja asioiden vieressä, joita se koskee.

:::note
Tehtävillä ei ole vielä omaa näkymää. Luot ne ja merkitset ne valmiiksi Monicaan yhdistetyn avustajan tai [API:n](/docs/api) kautta. **Holvit**-sivu laskee kunkin holvin tekemättä olevat tehtävät, ja tehtävää koskevat muistutukset näkyvät muiden muistutustesi joukossa.
:::

## Mitä tehtävä sisältää

- **Otsikon** ja halutessasi pidemmän kuvauksen.
- **Päivän**, johon mennessä se pitäisi tehdä, tai ei mitään. Kellonaikaa sillä ei ole.
- **Mitä se koskee**: saman holvin ihmisiä, profiileja, ryhmiä, aktiviteetteja, omaisuutta, muistiinpanoja tai listoja. Yksi tehtävä voi koskea niistä useita.
- **Kuka sen tekee.** Sinä, ellet pyydä tehtävää, jota ei ole osoitettu kenellekään.
- **Muita tehtäviä.** Tehtävä voi tulla ennen toista tai vain liittyä siihen. Monica kertoo, kun tehtävä odottaa toista, ja antaa sinun silti merkitä sen valmiiksi.

## Pyydä avustajaa

Kun avustaja on yhdistetty, kuten @doc(integrations.overview) näyttää, kerro sille arkisin sanoin, mitä haluat:

- ”Lisää tehtävä: varaa pöytä Monican syntymäpäiville perjantaihin mennessä, ja liitä se Monicaan.”
- ”Mitä minun pitää tehdä tällä viikolla Friends-holvissani?”
- ”Varasin pöydän. Merkitse se tehdyksi.”

## Merkitse valmiiksi, peru tai poista

**Merkitse** tehtävä **valmiiksi**, kun se on tehty. **Peru** se, kun luovuit siitä ja haluat säilyttää siitä jäljen. Kummankin voi avata uudelleen.

:::warning
Poistettu tehtävä ei mene roskakoriin. Se häviää lopullisesti muistutuksineen. Se, mitä se koski, säilyy.
:::

## Saa muistutus tehtävästä

Tehtävällä voi olla niin monta muistutusta kuin haluat, kullakin oma päivänsä. Ne tavoittavat sinut tavallisia kanaviasi pitkin, kuten @doc(reminders.how-they-work) selittää. Tehtävän merkitseminen valmiiksi tai sen peruminen hiljentää ne. Uudelleen avaaminen tuo takaisin vielä edessä olevat päivämäärät.

## Anna muistutuksen luoda tehtävä

Jotkin muistutukset pyytävät sinua tekemään jotakin joka kerta, kun ne koittavat. Sanotaan, että Chandlerin vuokra erääntyy joka kuun ensimmäisenä päivänä: pyydä avustajaa panemaan muistutus luomaan tehtävä, ja joka kuukausi löydät uuden, joka on nimetty muistutuksen mukaan, erääntyy sinä päivänä ja koskee Chandleria.

Vain tulevat päivämäärät luovat tehtävän, eivätkä koskaan kahta samalle päivälle. Muistutuksen muuttaminen tai poistaminen jättää jo luodut tehtävät ennalleen.

Muistutuksen päivämäärä ja sen tehtävä suljetaan erikseen. Tehtävän merkitseminen valmiiksi ei vastaa päivämäärään, eikä @doc(reminders.answer, "päivämäärään vastaaminen") merkitse tehtävää valmiiksi.

Arkaluonteiseksi merkittyä kenttää lukeva muistutus luo tehtäviä, jotka kertovat saman verran kuin kenttä. Avustaja ei koskaan näe niitä, ja skripti näkee ne vain API-avaimella, jolla on lupa lukea arkaluonteisia kenttiä.

## Tehtävät viennissä

Kun viet tilisi, sen tehtävät kulkevat mukana: niiden tila, historia, mitä ne koskevat, niiden järjestys ja niiden muistutukset. Tiedoston tuonti tuo ne takaisin muutamin poikkeuksin, jotka tuonti luettelee sinulle:

- Linkit omaisuuteen, muistiinpanoihin ja listoihin jätetään pois, koska vienti ei vielä sisällä niitä.
- Toinen henkilö, jolle tehtävä oli osoitettu, jätetään pois. Sinulle osoitettu pysyy sinulla.
- Yhdelle jo menneelle päivälle asetettu muistutus jätetään pois.

## Seuraavat vaiheet

- @doc(integrations.overview, "Yhdistä avustaja tai skripti").
- @doc(reminders.create) henkilöstä.
