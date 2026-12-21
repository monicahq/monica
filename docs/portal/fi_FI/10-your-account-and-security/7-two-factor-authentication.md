---
id: security.two-factor
title: Ota kaksivaiheinen tunnistus käyttöön
description: Lisää kirjautumiseen todennussovelluksen kuusinumeroinen koodi, jotta pelkkä varastettu salasana ei avaa tiliäsi.
slug: kaksivaiheinen-tunnistus
section: tilisi-ja-turvallisuus
last_updated: 2026-12-20
---

# Ota kaksivaiheinen tunnistus käyttöön

Salasanan voi arvata, käyttää uudelleen tai varastaa. Kun kaksivaiheinen tunnistus on päällä, Monica pyytää lisäksi kuusinumeroisen koodin puhelimesi sovelluksesta. Koodi vaihtuu kolmenkymmenen sekunnin välein, eikä sitä voi ottaa etäältä. Kuka tahansa, joka saa tietää salasanasi, ei silti pääse sisään ilman puhelintasi.

Tarvitset puhelimeesi todennussovelluksen, ja mikä tahansa sovellus käy. Suojausavain hoitaa saman tehtävän ilman koodia, kuten jäljempänä kerrotaan.

## Ota se käyttöön

::::steps
:::step title="Avaa turvallisuusasetuksesi"
Avaa asetuksesi ja valitse **Turvallisuus ja pääsy**. Avaa kohdassa **Kirjautuminen** **Kaksivaiheinen tunnistus** ja valitse **Todennussovellus**-rivin vierestä **Ota käyttöön**. Monica pyytää ensin vahvistamaan, että se olet sinä.

::screenshot{label="Turvallisuusasetusten Kaksivaiheinen tunnistus -osio, jossa Todennussovellus-rivi ja sen Ota käyttöön -painike" src="1-settings.security.index.webp"}
:::

:::step title="Yhdistä sovelluksesi"
Lisää todennussovelluksessasi tili ja osoita kameralla Monican näyttämää neliötä. Jos kameraa ei ole, kirjoita avain, joka näkyy kohdassa **Eikö kameraa ole? Kirjoita tämä sovellukseen sen sijaan.**
:::

:::step title="Osoita, että se toimi"
Kirjoita sovelluksesi näyttämät kuusi numeroa kenttään **Kuusinumeroinen koodi** ja valitse sitten **Ota käyttöön**.
:::

:::step title="Tallenna palautuskoodisi"
Monica näyttää kahdeksan palautuskoodia. Tallenna ne nyt: ne näytetään vain kerran. @doc(security.recovery-codes) selittää ne.
:::
::::

Tililläsi ei muutu mitään ennen kuin koodi hyväksytään, joten et voi lukita itseäsi ulos käyttöönoton aikana. Jos Monica sanoo **Tuo koodi ei täsmää.**, tarkista, että sovellus näyttää nykyisen koodin, ja yritä uudelleen.

## Kirjautuminen, kun se on päällä

Salasanan, kirjautumislinkin tai ulkoisen palvelun jälkeen Monica näyttää **Vielä yksi vaihe**. Kirjoita sovelluksesi näyttämä koodi kenttään **Kuusinumeroinen koodi** ja valitse **Vahvista**.

Monica ei pyydä koodia avainkoodin jälkeen, koska avainkoodi todistaa jo kaksi asiaa: että sinulla on laite ja että voit avata sen lukituksen.

Jos hukkasit puhelimesi, kirjoita samaan kenttään yksi palautuskoodeistasi. Jokainen toimii kerran.

## Käytä suojausavainta koodin sijaan

Suojausavain on jotakin, mitä kosketat, eikä koodi, jonka kirjoitat: pieni USB- tai NFC-avain, tai tietokoneesi tai puhelimesi sormenjälkilukija tai näytön lukitus. Se on toinen vaihe salasanan jälkeen, aivan kuten sovellus, ja voit käyttää jompaakumpaa tai molempia.

Avaa kohdassa **Turvallisuus ja pääsy** **Kaksivaiheinen tunnistus** ja valitse **Suojausavaimet**-rivin vierestä **Lisää suojausavain**. Seuraa sitten selaimesi ohjeita. Ensimmäinen lisäämäsi avain ottaa kaksivaiheisen tunnistuksen käyttöön ja antaa sinulle palautuskoodit, aivan kuten sovellus.

Kirjautuessasi **Vielä yksi vaihe** tarjoaa vaihtoehdon **Käytä suojausavainta tai avainkoodia**. Kosketa avaintasi tai avaa laitteesi lukitus, kun selaimesi pyytää.

Jos poistat viimeisen avaimesi eikä sovellusta ole yhdistetty, kaksivaiheinen tunnistus poistuu käytöstä ja palautuskoodisi lakkaavat toimimasta.

Suojausavain lisää vain vaiheen salasanan jälkeen. Avainkoodi korvaa salasanan ja kirjaa sinut sisään yksinään: @doc(security.passkeys) selittää sen.

## Ota se pois käytöstä

Valitse kohdassa **Turvallisuus ja pääsy** **Kaksivaiheinen tunnistus**, valitse **Ota pois käytöstä** ja vahvista.

:::warning
Käytöstä poistaminen unohtaa sovelluksesi yhdistämisen ja palautuskoodisi. Pelkkä salasanasi kirjaa sinut taas sisään, ellet ole lisännyt suojausavainta: silloin Monica kysyy yhä sitä avainta, ja palautuskoodisi toimivat edelleen. Ottaaksesi sen uudelleen käyttöön yhdistät sovelluksesi alusta alkaen uudelleen.
:::

Monica ei lähetä sähköpostia, kun otat kaksivaiheisen tunnistuksen käyttöön tai pois käytöstä.
