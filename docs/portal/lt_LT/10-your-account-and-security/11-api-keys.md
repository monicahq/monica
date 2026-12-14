---
id: security.api-keys
title: API rakto sukūrimas
description: Sukurkite raktą, leidžiantį scenarijui, DI asistentui ar telefono adresų knygai veikti jūsų vardu, ir sužinokite, kodėl Monica jį parodo tik vieną kartą.
slug: api-raktai
section: jusu-paskyra-ir-sauga
last_updated: 2026-11-20
---

# API rakto sukūrimas

API raktas leidžia scenarijui, DI asistentui ar kontaktų programai telefone veikti jūsų vardu, tiksliai su ta pačia prieiga, kurią turite jūs. @doc(integrations.overview) paaiškina, kurio iš jų jums reikia.

## Sukurkite raktą

::::steps
:::step title="Atidarykite saugumo nustatymus"
Atidarykite nustatymus, pasirinkite **Saugumas ir prieiga**, po **Kas veikia jūsų vardu** atidarykite **API raktai** ir pasirinkite **Sukurti raktą**.

::screenshot{label="Saugumo nustatymų skiltis API raktai su mygtuku Sukurti raktą ir be raktų" src="1-settings.security.index.webp"}
:::

:::step title="Pavadinkite jį"
Lauke **Pavadinimas** įrašykite tai, ką atpažinsite po metų, pavyzdžiui, `Telefono adresų knyga` arba scenarijaus pavadinimą.
:::

:::step title="Nurodykite, kas jį naudos"
Lauke **Kas naudos šį raktą** pasirinkite **Asmeninis scenarijus** arba **DI asistentas**. Tai tik padeda atskirti raktus sąraše ir žurnaluose. Tai nekeičia, ką raktas gali pasiekti.
:::

:::step title="Nuspręskite dėl jautrių laukų"
Palikite **Leisti šiam raktui skaityti laukų, pažymėtų jautriais, vertes** išjungtą, nebent to reikia įrenginiui. Telefono adresų knygą gali perskaityti kitos jame esančios programos.
:::

:::step title="Sukurkite jį"
Pasirinkite **Sukurti raktą**. Monica pirmiausia paprašo patvirtinti, kad tai jūs.
:::
::::

:::warning
Nukopijuokite raktą dabar, naudodami **Kopijuoti į iškarpinę**. Tai vienintelis kartas, kai Monica gali jį parodyti: ji saugo tik negrįžtamai užkoduotą jo versiją. Jei jį pamesite, atšaukite ir sukurkite kitą.
:::

Raktas pats niekada nepasibaigia. Sąraše rodoma, kada kiekvienas raktas sukurtas ir paskutinį kartą naudotas.

## Naudokite jį telefone

Atidarykite **Kontaktų ir kalendoriaus programos**, esančias po **API raktai**, kad pamatytumėte adresą. Telefono ar kompiuterio kontaktų programoje naudokite tą adresą, savo el. pašto adresą, o slaptažodžiu rašykite API raktą. Paskyros slaptažodis ten neveikia. [CardDAV ir CalDAV](/docs/carddav) apžvelgia kiekvieną įrenginį.

Scenarijams [API žinynas](/docs/api) paaiškina, kaip siųsti raktą.

## Atšaukite raktą

Prie rakto pasirinkite **Atšaukti**, tada patvirtinkite. Viskas, kas jį dar naudoja, iškart nustoja veikti, o raktas negali būti atkurtas.
