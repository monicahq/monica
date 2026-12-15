---
id: hosting.introduction
title: Ylläpidä omaa instanssia
description: Opi, mistä Monican instanssi koostuu, mikä muuttuu, kun ylläpidät omaa, ja mikä sivu kannattaa lukea mihinkin työhön.
slug: yllapida-omaa-instanssia
section: yllapida-omaa-instanssia
last_updated: 2026-12-06
---

# Ylläpidä omaa instanssia

Monica on avointa lähdekoodia, ja voit ajaa sen kopiota omalla palvelimellasi. Sitä kopiota kutsutaan instanssiksi. Nämä sivut on tarkoitettu sille, joka pitää sellaista.

*Itse isännöidyn instanssin pitäjille.*

## Sama tuote, ilman rajoja

Itse isännöimäsi instanssi on sama Monica kuin monicahq.com. Mikään ominaisuus ei ole varattu isännöidylle versiolle, ja koko tämä opas koskee instanssisi käyttäjiä.

Muuttuvat vain rajat. Kun instanssi on ilmoitettu itse isännöidyksi, sen tilillä ei ole rajaa holveille, yhteystiedoille tai tallennustilalle, mitään ei tarjota myyntiin, eikä tekoälyavustajia hidasteta. @doc(reference.limits) luettelee jokaisen luvun ja kertoo, mitä niistä voit muuttaa.

:::note
Instanssi ei ole itse isännöity, ennen kuin sanot sen asettamalla `MONICA_SELF_HOSTED`-arvon tilaan `true`. Ilman sitä monicahq.comin ilmaisen paketin rajat koskevat jokaista tiliä. Katso @doc(hosting.configuration).
:::

## Kaksi roolia

Nämä sivut puhuttelevat kahta ihmistä, jotka ovat usein sama henkilö.

- **Pitäjä** pyörittää palvelinta: asentaa Monican, määrittää sen ympäristön, pitää sen käynnissä ja varmuuskopioituna.
- **Ylläpitäjä** omistaa tilin instanssissa ja hänellä on ylläpitäjän käyttöoikeus. Hän työskentelee hallintatilassa Monican sisällä eikä koskaan tarvitse komentoriviä.

Jokainen sivu kertoo ensimmäisen kappaleensa alla, kummalle se on kirjoitettu.

## Mistä instanssi koostuu

- **Verkkosovellus.** Monica itse, kirjoitettu PHP:llä, vastaa selaimelle, API:lle ja puhelimille, jotka synkronoivat sen kanssa.
- **Tietokanta.** SQLite, MySQL, MariaDB tai PostgreSQL. Se sisältää kaiken, mitä ihmiset tallentavat.
- **Jonotyöntekijä.** Prosessi, joka tekee työtä taustalla, kuten lähettää sähköpostin, jotta kukaan ei odota sitä näytöllä.
- **Ajastin.** Prosessi, joka käynnistää työn tiettyinä aikoina. Se toimittaa erääntyneet ilmoitukset viiden minuutin välein ja siivoaa joka yö.
- **Lähtevä sähköposti.** Monica lähettää sähköpostilla kirjautumislinkit, tietoturvailmoitukset ja muistutukset. Kunnes määrität sähköpostipalvelun, se kirjoittaa jokaisen sähköpostin lokiinsa eikä lähetä mitään.
- **Tiedostojen tallennus.** Ihmisten liittämät tiedostot ja valokuvat, oletuksena palvelimen levyllä tai S3-yhteensopivassa säilössä.
- **Hakukone.** Valinnainen. Ilman sitä Monica hakee omasta tietokannastaan.

## Lisenssi

Monica julkaistaan GNU Affero General Public License -lisenssillä, versio 3 tai uudempi (`AGPL-3.0-or-later`). Saat ajaa sitä, tutkia sitä ja muuttaa sitä. Jos annat muiden käyttää muuttamaasi versiota, lisenssi vaatii tarjoamaan heille muutostesi lähdekoodin. Koko teksti on tietovaraston `LICENSE.md`-tiedostossa.

## Ota instanssisi käyttöön

1. @doc(hosting.configuration). Kaikki asetukset, jotka annat Monicalle ympäristön kautta.
2. @doc(hosting.install). Asenna instanssi Docker Composella tai lähdekoodista.

## Hallinnoi instanssiasi

3. @doc(admin.first-administrator). Kukaan ei ole järjestelmänvalvoja, ennen kuin nimeät yhden.
4. @doc(admin.overview). Mitä järjestelmänvalvoja voi tehdä ja mitä hän ei voi koskaan.
5. @doc(admin.configuration). Muuta asetusta koskematta palvelimeen.
6. @doc(admin.accounts). Tallennustila, käyttöoikeus, käytöstä poisto ja poistaminen.
7. @doc(admin.moderation). Tarkista, mitä ihmiset lähettävät markkinapaikalle.
8. @doc(admin.flags). Päätä, kuka näkee ominaisuuden, joka on vielä rakenteilla.
9. @doc(admin.other-areas). Tukipyynnöt, agenttiraportit, muutoslokin palaute ja laskutus.

:::note
Tämä osio on vielä kesken. Se ei vielä kata sähköpostia, tiedostojen tallennusta, kirjautumisvaihtoehtoja, hakua, varmuuskopioita, päivityksiä ja seurantaa.
:::
