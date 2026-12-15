---
id: security.passkeys
title: Lisää ja poista avainkoodeja
description: Lisää tilillesi avainkoodi, anna sille tunnistettava nimi ja poista se, kun et enää käytä kyseistä laitetta.
slug: avainkoodit
section: tilisi-ja-turvallisuus
last_updated: 2026-11-01
---

# Lisää ja poista avainkoodeja

Avainkoodi säilytetään puhelimellasi, tietokoneellasi tai suojausavaimella, ja se avataan sormenjäljellä, kasvoilla tai laitteen PIN-koodilla. Mitään ei tarvitse kirjoittaa, joten mitään ei voi kalastella. Kun olet lisännyt sellaisen, voit @doc(signin.passkey, "kirjautua sillä").

Avainkoodit vaativat suojatun yhteyden, osoitteen joka alkaa `https`. Ilman sitä turvallisuusasetustesi **Avainkoodit**-rivi sanoo **Ei saatavilla**, ja avattuna se kertoo syyn eikä tarjoa muuta.

## Lisää avainkoodi

::::steps
:::step title="Avaa turvallisuusasetuksesi"
Avaa asetuksesi ja valitse **Turvallisuus ja pääsy**.
:::

:::step title="Lisää se"
Avaa **Avainkoodit** kohdasta **Kirjautuminen** ja valitse **Lisää avainkoodi**. Monica pyytää ensin vahvistamaan, että se olet sinä.
:::

:::step title="Vahvista laitteellasi"
Selaimesi tai laitteesi pyytää luomaan avainkoodin sormenjäljellä, kasvoilla tai lukituksella.
:::
::::

Avainkoodi näytetään luettelossa sen laitteen nimellä, jolla se on, sekä lisäysajankohdalla ja viimeisimmällä käyttökerralla. Monica lähettää sinulle sähköpostia aiheella **Monica-tilillesi lisättiin avainkoodi**.

Jos suljet laitteen kyselyn, Monica sanoo **Avainkoodia ei lisätty. Kysely suljettiin.** Jos tällä laitteella on jo avainkoodi, se sanoo **Tällä laitteella on jo avainkoodi täällä.**

## Nimeä avainkoodi uudelleen

Valitse avainkoodin kohdalta **Nimeä uudelleen**, kirjoita nimi, jonka tunnistat, esimerkiksi `Työkone`, ja valitse **Tallenna**.

## Poista avainkoodi

Valitse avainkoodin kohdalta **Poista** ja vahvista valitsemalla **Poista** uudelleen. Kyseinen laite ei enää kirjaa sinua sisään. Monica lähettää sinulle sähköpostia aiheella **Monica-tililtäsi poistettiin avainkoodi**.

:::warning
Jos se on viimeinen avainkoodisi eikä tililläsi ole salasanaa, sähköpostiosoitteeseesi lähetettävä linkki on ainoa tapa kirjautua. Monica varoittaa sinua ennen poistamista. Aseta ensin salasana, kuten @doc(security.password) näyttää, jos haluat toisen tavan päästä sisään.
:::

## Kirjaudu vain avainkoodeilla

Kun sinulla on avainkoodi laitteella, joka on hallussasi, voit poistaa salasanasi kokonaan, jolloin ei ole mitään kalastettavaa. Katso @doc(security.password).
