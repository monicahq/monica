---
id: signin.password
title: Kirjaudu salasanallasi
description: Kirjaudu sähköpostiosoitteellasi ja salasanallasi, valitse pysytkö kirjautuneena ja ymmärrä, mitä Monica sanoo kieltäytyessään.
slug: kirjaudu-salasanallasi
section: tilisi-ja-turvallisuus
last_updated: 2026-12-20
---

# Kirjaudu salasanallasi

Kirjaudu sähköpostiosoitteella ja salasanalla, jotka valitsit tiliä luodessasi.

::::steps
:::step title="Avaa kirjautumisnäkymä"
Siirry omaan Monicaasi, esimerkiksi osoitteeseen monicahq.com. Näkymä **Tervetuloa takaisin** aukeaa.

::screenshot{label="Kirjautumislomake, jossa Sähköpostiosoite, Salasana, Muista minut 30 päivän ajan, Unohditko salasanasi? ja Jatkaa" src="1-auth.login.new.webp"}
:::

:::step title="Anna tietosi"
Kirjoita **Sähköpostiosoite** ja **Salasana**.
:::

:::step title="Valitse, pysytkö kirjautuneena"
**Muista minut … päivän ajan** on valmiiksi rastitettu. Se kertoo, kuinka monta päivää Monicasi pitää sinut kirjautuneena: 400, ellei sen ylläpitäjä ole valinnut toista lukua. Pidä se rastitettuna tietokoneella, jota käytät yksin, ja poista rasti jaetulla tai julkisella tietokoneella.
:::

:::step title="Jatka"
Valitse **Jatkaa**. Jos otit kaksivaiheisen tunnistuksen käyttöön, Monica pyytää seuraavaksi koodin, kuten @doc(security.two-factor) kertoo.
:::
::::

## Kun Monica kieltäytyy

Monica sanoo **Nämä tunnukset eivät täsmää tietoihimme.** Se sanoo saman, olipa osoite tuntematon, salasana väärä tai tiliä ei voi käyttää. Tämä on tarkoituksellista: erilainen viesti kertoisi vieraalle, millä osoitteilla on tili.

Aina kun joku antaa väärän salasanan olemassa olevalle tilille, Monica lähettää omistajalle sähköpostia, jonka aihe on **Epäonnistunut kirjautumisyritys Monica-tilillesi**. Jos se olit sinä, voit jättää viestin huomiotta. Jos et, katso @doc(security.suspicious-activity).

Viiden epäonnistuneen yrityksen jälkeen samasta paikasta samalla osoitteella Monica lopettaa yritysten hyväksymisen hetkeksi ja sanoo **Liian monta kirjautumisyritystä. Yritä uudelleen … sekunnin kuluttua.** Odota ja yritä sitten uudelleen.

## Muita tapoja päästä sisään

- @doc(signin.magic-link), jos et halua kirjoittaa salasanaa.
- @doc(signin.passkey), jos lisäsit sellaisen.
- @doc(signin.forgot-password), jos et enää muista sitä.
