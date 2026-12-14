---
id: signin.passkey
title: Kirjaudu avainkoodilla
description: Kirjaudu sormenjäljellä, kasvoilla tai laitteen lukituksella salasanan sijaan ja katso, mitä kokeilla, kun avainkoodin kysely epäonnistuu.
slug: kirjaudu-avainkoodilla
section: tilisi-ja-turvallisuus
last_updated: 2026-09-29
---

# Kirjaudu avainkoodilla

Avainkoodi kirjaa sinut sisään puhelimella, tietokoneella tai suojausavaimella, sormenjäljen, kasvojen tai laitteen oman lukituksen avulla. Salasanaa ei tarvitse kirjoittaa, eikä sitä voi varastaa. Sinun täytyy ensin lisätä yksi, kuten @doc(security.passkeys) näyttää.

::::steps
:::step title="Aloita"
Valitse kirjautumisnäkymässä **Kirjaudu avainkoodilla**.
:::

:::step title="Vahvista laitteellasi"
Selaimesi tai laitteesi pyytää vahvistamaan sormenjäljellä, kasvoilla tai lukituksella. Valitse Monican avainkoodi, jos kysytään, mikä niistä.
:::
::::

Olet kirjautunut sisään, ja Monica lähettää sinulle sähköpostia aiheella **Kirjauduit palveluun Monica avainkoodilla**.

Monica ei pyydä kaksivaiheisen tunnistuksen koodia avainkoodin jälkeen. Avainkoodi todistaa jo kaksi asiaa kerralla: että sinulla on laite ja että voit avata sen lukituksen.

## Kun se ei toimi

- **Avainkoodipainiketta ei ole, tai ”Avainkoodit vaativat suojatun yhteyden”.** Avainkoodit toimivat vain suojatun yhteyden yli, osoitteella joka alkaa `https`. Kysy Monicasi ylläpitäjältä.
- **Ketään ei kirjattu sisään. Kysely suljettiin.** Suljit laitteen kyselyn. Valitse **Kirjaudu avainkoodilla** uudelleen.
- **Tuota avainkoodia ei voi käyttää täällä.** Avainkoodi kuuluu toiselle sivustolle tai toiselle tilille.
- **Se ei toiminut.** Yritä uudelleen tai kirjaudu salasanalla tai linkillä.

Selain tai laite, joka ei tue avainkoodeja, ei näytä painiketta. Käytä jotakin toista tapaa.
