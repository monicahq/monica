---
id: troubleshoot.cannot-sign-in
title: En pääse kirjautumaan sisään
description: Yhdistä Monican näyttämä viesti kirjautumisen epäonnistuessa sen syyhyn ja seuraa ohjeita päästäksesi takaisin tilillesi.
slug: en-paase-kirjautumaan-sisaan
section: vianmaaritys
last_updated: 2026-09-29
---

# En pääse kirjautumaan sisään

Etsi alta Monican näyttämä viesti tai se, mitä näet.

## Nämä tunnukset eivät täsmää tietoihimme.

Monica näyttää tämän väärälle salasanalle, osoitteelle, jota se ei tunne, ja tilille, jota ei voi käyttää. Se sanoo saman joka tapauksessa, jotta kukaan ei voi selvittää, millä osoitteilla on tili.

1. Tarkista, ettei osoitteessa ole kirjoitusvirhettä ja että se on se, jolla rekisteröidyit.
2. Kirjoita salasana uudelleen ja varo caps lockia.
3. Jos et edelleenkään pääse sisään, @doc(signin.magic-link, "pyydä kirjautumislinkki") tai @doc(signin.forgot-password, "valitse uusi salasana").
4. Jos kumpikaan sähköposti ei saavu, Monicaasi ylläpitävä on voinut poistaa tilisi käytöstä. Kysy häneltä. monicahq.comissa ota meihin yhteyttä.

## Liian monta kirjautumisyritystä. Yritä uudelleen … sekunnin kuluttua.

Viiden väärän yrityksen jälkeen samalle osoitteelle samasta paikasta Monica pitää tauon. Odota näytetty aika ja yritä sitten uudelleen tai pyydä sen sijaan kirjautumislinkki.

## Tuo linkki ei enää toimi. Pyydä uusi.

Kirjautumislinkki toimii kerran, muutaman minuutin ajan, ja salasanalinkki tunnin. Pyydä uusi ja avaa uusin sähköposti. Vanhemman avaaminen uuden pyytämisen jälkeen ei toimi.

## Tuo koodi ei täsmää.

**Vielä yksi vaihe** -näytössä:

- Tarkista, että luet Monican koodia todennussovelluksestasi ja ettei se ole juuri vaihtunut.
- Tarkista, että puhelimesi kello asettuu automaattisesti. Minuutin verran väärässä oleva kello antaa vääriä koodeja.
- Jos kadotit puhelimen, kirjoita sen sijaan yksi palautuskoodeistasi. Katso @doc(security.recovery-codes).

Jos sinulla ei ole puhelinta eikä palautuskoodia, pyydä apua Monicaasi ylläpitävältä. monicahq.comissa ota meihin yhteyttä.

## Se kesti liian kauan. Kirjaudu uudelleen.

Koodivaihe odotti liian kauan. Aloita alusta kirjautumisnäytöstä.

## Avainkoodipainiketta ei ole, tai se sanoo, että avainkoodit tarvitsevat suojatun yhteyden

Avainkoodit toimivat vain suojatun yhteyden yli, osoitteessa, joka alkaa `https`, ja selaimessa, joka tukee niitä. Kirjaudu sisään jollain muulla tavalla ja kysy suojatusta yhteydestä Monicaasi ylläpitävältä.

## Painike Jatka palvelulla Google puuttuu

Vain palvelut, joita Monicasi tarjoaa, näkyvät. Jos rekisteröidyit jollakin ja se on poissa, Monicaasi ylläpitävä lopetti sen tarjoamisen. @doc(signin.forgot-password, "Valitse salasana") tilisi sähköpostiosoitteella tai pyydä kirjautumislinkki.

## Jokin tili käyttää jo tuota sähköpostiosoitetta.

Yritit kirjautua palvelulla, jonka osoitteella on jo tili. Kirjaudu sisään tavalliseen tapaan ja yhdistä sitten palvelu turvallisuusasetuksistasi, kuten @doc(signin.provider) näyttää.

## Minut kirjataan heti ulos

Jos kirjaudut sisään ja päädyt takaisin kirjautumisnäyttöön, tilisi on voitu poistaa käytöstä. Kysy Monicaasi ylläpitävältä. monicahq.comissa ota meihin yhteyttä.
