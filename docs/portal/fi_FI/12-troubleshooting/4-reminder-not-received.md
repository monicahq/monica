---
id: troubleshoot.reminder-not-received
title: Muistutus ei saapunut
description: Käy tarkistukset läpi järjestyksessä muistutuksen päivämäärästä ja aikavyöhykkeestä kanaviisi selvittääksesi, miksi se ei saapunut.
slug: muistutus-ei-saapunut
section: vianmaaritys
last_updated: 2026-09-29
---

# Muistutus ei saapunut

Käy nämä tarkistukset läpi järjestyksessä. Jokainen kertoo, mistä katsoa. @doc(reminders.how-they-work) selittää koko matkan muistutuksesta postilaatikkoosi.

## 1. Onko muistutus olemassa ja aktiivinen?

Avaa yhteystiedon sivu ja sitten **Muistutukset**-paneelin alareunasta **Kaikki muistutukset henkilöstä …**. Avaa muistutus.

- **Sen sivu kertoo, että se on pysäytetty**, esimerkiksi **Mitään ei lähetetä, kun tietue on poistettu** tai **Tällä muistutuksella ei ole seurattavaa päivämäärää**. Sen yhteystieto poistettiin, tai päivämäärä, jota se luki, tyhjennettiin tai poistettiin mallista. @doc(reminders.answer) listaa jokaisen tapauksen ja mitä tehdä.
- **Päivämäärää ei ole vielä listattu.** Monica suunnittelee tulevien kuukausien päivämäärät joka yö. Juuri lisäämäsi muistutus kaukaiselle päivälle ei välttämättä näytä päivämäärää vielä.

## 2. Vastattiinko päivämäärään jo?

Kun päivämäärä on merkitty **Muistin** tai **Unohdin**, siitä ei lähetetä enää mitään. Katso muistutuksen **Historia**.

## 3. Oliko se oikea päivä ja kellonaika?

Muistutus saapuu päivänään, paikallisen kellonaikansa mukaan, omalla aikavyöhykkeellään, eikä koskaan ennen. New Yorkissa kello 9.00:ksi asetettu muistutus saapuu Pariisissa kello 15.00. Avaa muistutus valinnalla **Muokkaa** nähdäksesi sen **Aikavyöhykkeen**, kuten @doc(reminders.create) selittää.

## 4. Onko kanava käytössä ja toimiva?

Avaa asetuksesi ja valitse **Ilmoitukset**.

- **Jokainen kanava on pois päältä.** Monica kirjaa muistutuksen mutta ei lähetä mitään. Ota yksi käyttöön.
- **Kanava kertoo, että se on kytketty pois.** Sen kautta ei päässyt läpi mitään monta kertaa peräkkäin, joten Monica lopetti sen käytön ja lähetti sinulle sähköpostin. Korjaa syy ja kytke se takaisin päälle. Katso @doc(notifications.channels).
- **Valitse kanavalta Lähetä testi.** Jos testi saapuu, kanava toimii.

## 5. Lähtikö se?

Valitse asetuksissasi **Lokit** ja sitten **Lähetetyt sähköpostit**. Muistutussähköposti on listattu muistutuksen sanamuodon alla. Jos se on siellä, ongelma on Monican ja postilaatikkosi välillä: katso @doc(troubleshoot.no-email).

Voit myös lähettää itsellesi kopion heti: valitse holvin **Muistutukset**-kohdassa muistutuksen kohdalta **Lisää** ja sitten **Lähetä minulle testi**.

## 6. Hiljaiset tunnit ja päivän yhteenveto

Jos asetit hiljaiset tunnit tai päivän yhteenvedon API:n kautta, muistutus voi odottaa hiljaisten tuntien loppua tai saapua yhteenvedon sisällä valitsemanasi tuntina.

## Instanssia ylläpitävälle

Muistutukset tarvitsevat kaksi asiaa, jotka ovat käynnissä koko ajan:

- **Ajastin**, joka toimii joka minuutti. Se suunnittelee päivämäärät joka yö ja lähettää erääntyneet viiden minuutin välein.
- **Jonotyöntekijä**, joka palvelee `high`- ja `low`-jonoja.

Jos ajastin ei ole käynnissä, mitään muistutusta ei koskaan lähetetä, ja testiviestit toimivat edelleen, minkä vuoksi sen on helppo jättää huomaamatta.
