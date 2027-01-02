---
id: troubleshoot.no-email
title: Negaunu el. laiškų
description: Patikrinkite šlamšto aplanką, savo adresą ir žurnalą Išsiųsti el. laiškai, kad sužinotumėte, kodėl neatėjo prisijungimo, slaptažodžio ar priminimo laiškas.
slug: negaunu-el-laisku
section: triktiu-salinimas
last_updated: 2026-12-20
---

# Negaunu el. laiškų

Laiškas, kurio tikėjotės iš Monica, neatėjo: prisijungimo nuoroda, slaptažodžio nuoroda, patvirtinimas ar priminimas.

## Patikrinkite savo pusėje

1. **Palaukite minutę.** Laiškai gali užtrukti.
2. **Pažiūrėkite šlamšto aplanke** ir bet kuriame kitame aplanke, į kurį jūsų pašto programa rūšiuoja žinutes.
3. **Patikrinkite adresą.** Atidarykite nustatymus ir pasirinkite **Profilis**. Monica rašo adresu, rodomu ten, ir tik juo.
4. **Paprašykite dar kartą.** Nauja nuoroda pakeičia seną, todėl atidarykite naujausią laišką.

## Patikrinkite, ar Monica jį išsiuntė

Jei galite prisijungti, atidarykite nustatymus, pasirinkite **Žurnalai** ir pažiūrėkite **Išsiųsti el. laiškai**. Tai paaiškina @doc(account.logs).

- **Laiškas nurodytas kaip Pateikta.** Jūsų pašto paslaugų teikėjas jį priėmė. Dar kartą pažiūrėkite šlamšto aplanke arba paklauskite pašto paslaugų teikėjo.
- **Jis nurodytas kaip Grąžinta.** Jo nepavyko pristatyti. Patikrinkite adresą savo profilyje.
- **Jis nurodytas kaip Pakeliui.** Monica jį išsiuntė. Kai kurie egzemplioriai niekada nesužino, kas nutiko toliau, todėl taip gali likti net ir laiškui, kuris atėjo.
- **Jo sąraše nėra.** Jis niekada nebuvo išsiųstas. Kitas skyrius skirtas tam, kas prižiūri jūsų Monica.

## Tam, kas prižiūri egzempliorių

Kai neišeina jokie laiškai, patikrinkite tai, iš eilės:

1. **Veikia eilės darbuotojas ir aptarnauja eiles `high` ir `low`.** Kiekvienas Monica siunčiamas laiškas laukia eilėje `high`, išskyrus pranešimų kanalo bandomąją žinutę, kuri išsiunčiama iš karto, ir dienos suvestinę bei laišką „Ryšio palaikymas“, kurie išsiunčiami iš eilės `low`. Be darbuotojo, apdorojančio tas eiles, niekas nesiunčiama.
2. **Sukonfigūruota pašto paslauga.** Patikrinkite egzemplioriaus pašto nustatymus, aplinkoje arba administratoriaus konfigūravimo ekrane.
3. **Pašto siuntėjas nerašo į žurnalą.** Su siuntėju `log` laiškai rašomi į programos žurnalą, o ne siunčiami. Tai naudinga kūrimo kompiuteryje ir niekada nėra tai, ko norite naudojant.

Priminimo laiškui taip pat reikia, kad planuoklis veiktų kas minutę, kaip paaiškina @doc(troubleshoot.reminder-not-received).

Monicahq.com atveju susisiekite su mumis, jei laiškas, kurio laukiate, nuolat neateina.
