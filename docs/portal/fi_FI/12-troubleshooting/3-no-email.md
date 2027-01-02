---
id: troubleshoot.no-email
title: En saa sähköposteja
description: Tarkista roskapostikansio, osoitteesi ja Lähetetyt sähköpostit -loki selvittääksesi, miksi kirjautumis-, salasana- tai muistutussähköposti ei saapunut.
slug: en-saa-sahkopostia
section: vianmaaritys
last_updated: 2026-12-20
---

# En saa sähköposteja

Odottamasi sähköposti Monicalta ei saapunut: kirjautumislinkki, salasanalinkki, vahvistus tai muistutus.

## Tarkista omalta puoleltasi

1. **Odota minuutti.** Sähköpostien saapuminen voi viedä hetken.
2. **Katso roskapostikansiosta** ja kaikista muista kansioista, joihin sähköpostiohjelmasi lajittelee viestejä.
3. **Tarkista osoite.** Avaa asetuksesi ja valitse **Profiili**. Monica kirjoittaa siihen osoitteeseen, joka siellä näkyy, ja vain siihen.
4. **Pyydä uudelleen.** Uusi linkki korvaa vanhan, joten avaa uusin sähköposti.

## Tarkista, lähettikö Monica sen

Jos pääset kirjautumaan sisään, avaa asetuksesi, valitse **Lokit** ja katso kohtaa **Lähetetyt sähköpostit**. @doc(account.logs) selittää sen.

- **Sähköposti on listattu tilassa Toimitettu.** Sähköpostipalvelusi hyväksyi sen. Katso roskapostista uudelleen tai kysy sähköpostipalvelultasi.
- **Se on listattu tilassa Palautui.** Sitä ei voitu toimittaa. Tarkista profiilisi osoite.
- **Se on listattu tilassa Matkalla.** Monica lähetti sen. Jotkin instanssit eivät koskaan saa tietää, mitä sen jälkeen tapahtui, joten tila voi pysyä tällaisena myös perille tulleelle sähköpostille.
- **Sitä ei ole listattu lainkaan.** Sitä ei koskaan lähetetty. Seuraava osio on Monicaasi ylläpitävälle.

## Instanssia ylläpitävälle

Kun mitään sähköpostia ei lähde, tarkista nämä järjestyksessä:

1. **Jonotyöntekijä on käynnissä ja palvelee jonoja `high` ja `low`.** Jokainen Monican lähettämä sähköposti odottaa `high`-jonossa, lukuun ottamatta ilmoituskanavan testiviestiä, joka lähtee heti, sekä päivittäistä yhteenvetoa ja **Pidä yhteyttä** -sähköpostia, jotka lähtevät `low`-jonosta. Ilman työntekijää, joka käsittelee niitä jonoja, mitään ei lähetetä.
2. **Sähköpostipalvelu on määritetty.** Tarkista instanssin sähköpostiasetukset ympäristöstä tai ylläpitäjän asetusnäytöstä.
3. **Lähettäjä ei kirjoita lokiin.** `log`-lähettäjällä sähköpostit kirjoitetaan sovelluksen lokiin lähettämisen sijaan. Se on hyödyllistä kehityskoneella, eikä koskaan sitä, mitä käytössä haluat.

Muistutussähköposti tarvitsee myös ajastimen, joka toimii joka minuutti, kuten @doc(troubleshoot.reminder-not-received) selittää.

monicahq.comissa ota meihin yhteyttä, jos odottamasi sähköposti jää toistuvasti saapumatta.
