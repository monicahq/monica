---
id: signin.forgot-password
title: Valitse uusi salasana, kun unohdit vanhan
description: Pyydä sähköpostilinkki, jolla valitset uuden salasanan, ja opi, kuinka kauan linkki kestää ja mitä Monica tekee seuraavaksi.
slug: unohditko-salasanasi
section: tilisi-ja-turvallisuus
last_updated: 2026-12-20
---

# Valitse uusi salasana, kun unohdit vanhan

Pyydä Monicalta linkki sähköpostilla ja valitse sen avulla uusi salasana.

Jos haluat vain päästä sisään, linkki, joka kirjaa sinut sisään, on nopeampi: katso @doc(signin.magic-link).

::::steps
:::step title="Pyydä linkki"
Valitse kirjautumisnäkymässä **Unohditko salasanasi?** Kirjoita **Sähköpostiosoite** ja valitse sitten **Lähetä minulle linkki**.

::screenshot{label="Unohditko salasanasi -lomake, jossa sähköpostikenttä ja Lähetä minulle linkki -painike" src="1-auth.password.new.webp"}
:::

:::step title="Avaa sähköposti"
Monica kertoo, että linkki on tulossa, jos osoitteella on tili. Avaa viesti, jonka aihe on **Valitse uusi salasana palveluun Monica**, ja valitse **Valitse uusi salasana**. Linkki toimii tunnin.
:::

:::step title="Valitse uusi salasana"
Kirjoita se kenttään **Uusi salasana** ja uudelleen kenttään **Vahvista salasana**. Siinä on oltava vähintään 12 merkkiä, isoja ja pieniä kirjaimia, numero ja symboli, eikä se saa olla tietovuodosta tuttu salasana. Valitse **Vaihda salasanani**.
:::

:::step title="Kirjaudu"
Monica sanoo **Salasanasi on vaihdettu. Voit kirjautua sillä sisään nyt.** Kirjaudu uudella salasanalla.
:::
::::

Sen jälkeen Monica lähettää sinulle sähköpostia aiheella **Salasanasi palvelussa Monica vaihdettiin**, jotta huomaisit, jos joku muu teki sen.

## Mitä kannattaa tietää

- **Viesti on kaikille sama.** Monica vahvistaa linkin olevan tulossa riippumatta siitä, onko osoitteella tili, joten kukaan ei voi selvittää tämän näkymän avulla, kuka on rekisteröitynyt.
- **Yksi linkki minuutissa.** Uudelleen pyytäminen heti ei lähetä mitään uutta. Odota minuutti.
- **Vanha linkki lakkaa toimimasta.** Kun tunti on kulunut tai olet käyttänyt linkin, Monica hylkää sen. Pyydä uusi.
- **Sinut kirjataan ulos muualta.** Salasanan vaihtaminen kirjaa sinut ulos kaikista muista selaimista, joissa olit kirjautuneena. Yhdistetyt sovellukset ja API-avaimet toimivat edelleen.

Jos sähköpostia ei tule, katso roskapostikansiosta ja pyydä sitten uudelleen.
