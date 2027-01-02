---
id: security.password
title: Vaihda, aseta tai poista salasanasi
description: Vaihda salasanasi, kun tiedät sen, aseta sellainen, jos tililläsi ei ole, tai poista se ja luota muihin kirjautumistapoihin.
slug: salasanasi
section: tilisi-ja-turvallisuus
last_updated: 2026-12-20
---

# Vaihda, aseta tai poista salasanasi

Avaa asetuksesi ja valitse **Turvallisuus ja pääsy**. Avaa kohdassa **Kirjautuminen** **Salasana**. Se näyttää, mikä koskee tiliäsi: lomakkeen vaihtamista varten, lomakkeen asettamista varten tai tavan poistaa se. Jokainen muutos pyytää vahvistamaan ensin, että se olet sinä, salasanallasi, avainkoodilla tai Monican sähköpostilla lähettämällä linkillä, ja sen jälkeen Monica jättää sinut rauhaan oletuksena kolmeksi tunniksi.

Valitse salasana, jota et käytä missään muualla. Pitkä salasana on parempi kuin monimutkainen.

## Vaihda salasanasi

::::steps
:::step title="Anna nykyinen"
Kirjoita se kenttään **Nykyinen salasana**.

::screenshot{label="Turvallisuusasetusten Salasana-osio, jossa kentät nykyiselle, uudelle ja vahvistetulle salasanalle sekä Tallenna-painike" src="1-settings.security.index.webp"}
:::

:::step title="Anna uusi"
Kirjoita se kenttään **Uusi salasana** ja uudelleen kenttään **Vahvista uusi salasana**. Siinä on oltava vähintään 12 merkkiä, isoja ja pieniä kirjaimia, numero ja symboli, eikä se saa olla tietovuodosta tuttu salasana.
:::

:::step title="Tallenna"
Valitse **Tallenna**.
:::
::::

Monica sanoo **Salasanasi on vaihdettu.** Pysyt kirjautuneena, ja uusi salasana on se, jonka kirjoitat ensi kerralla. Monica lähettää sinulle sähköpostia aiheella **Salasanasi palvelussa Monica vaihdettiin**. Lomakkeen alla oleva **Viimeksi muutettu** kertoo, milloin viimeksi vaihdoit sen.

Salasanan vaihtaminen kirjaa sinut ulos kaikista muista selaimista, joissa olit kirjautuneena. Yhdistetyt sovellukset ja API-avaimet toimivat edelleen.

Jos unohdit nykyisen salasanan, seuraa sen sijaan ohjetta @doc(signin.forgot-password).

## Aseta salasana

Ulkoisella palvelulla tai avainkoodilla luodulla tilillä ei ole salasanaa. **Salasana**-rivi sanoo silloin **Ei asetettu**, ja avattuna **Tällä tilillä ei ole salasanaa.** Lisätäksesi sellaisen kirjoita se kenttiin **Uusi salasana** ja **Vahvista uusi salasana**, samojen sääntöjen mukaan, ja valitse **Aseta salasana**.

Monica sanoo **Salasanasi on asetettu.** ja lähettää sinulle sähköpostia aiheella **Monica-tilillesi asetettiin salasana**.

## Poista salasanasi

Salasana on ainoa asia, jonka joku voi kalastella sinulta. Jos kirjaudut avainkoodilla tai ulkoisella palvelulla, voit pärjätä ilman sitä.

::::steps
:::step title="Aloita"
Valitse **Poista salasana**.
:::

:::step title="Vahvista"
Lue varoitus ja valitse sitten **Poista salasana** uudelleen. Pysäyttääksesi valitse **Säilytä salasanani**.
:::
::::

Monica sanoo **Salasanasi on poistettu.** ja lähettää sinulle sähköpostia aiheella **Salasanasi palvelussa Monica poistettiin**. Avainkoodisi, yhdistetty palvelu ja sähköpostiosoitteeseesi lähetettävä linkki kirjaavat sinut edelleen sisään. Voit asettaa salasanan uudelleen milloin tahansa.

Vaihtoehto näkyy vain, kun tililläsi on toinen tapa päästä sisään. Muuten Monica kieltäytyy, esimerkiksi: **Lisää ensin avainkoodi. Salasanan poistaminen ilman sitä jättäisi jäljelle vain sähköpostilla lähetettävän linkin.**
