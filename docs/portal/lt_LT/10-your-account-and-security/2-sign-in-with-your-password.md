---
id: signin.password
title: Prisijungimas slaptažodžiu
description: Prisijunkite el. pašto adresu ir slaptažodžiu, pasirinkite, ar likti prisijungę, ir sužinokite, ką Monica sako, kai atsisako jus įleisti.
slug: prisijungimas-slaptazodziu
section: jusu-paskyra-ir-sauga
last_updated: 2026-12-20
---

# Prisijungimas slaptažodžiu

Prisijunkite el. pašto adresu ir slaptažodžiu, kuriuos pasirinkote kurdami paskyrą.

::::steps
:::step title="Atidarykite prisijungimo ekraną"
Eikite į savo Monica, pavyzdžiui, monicahq.com. Atsidaro ekranas **Sveiki sugrįžę**.

::screenshot{label="Prisijungimo forma su laukais El. pašto adresas, Slaptažodis, Prisiminti mane 30 dienų, Užmiršote slaptažodį? ir mygtuku Tęsti" src="1-auth.login.new.webp"}
:::

:::step title="Įveskite savo duomenis"
Laukuose **El. pašto adresas** ir **Slaptažodis** įrašykite savo duomenis.
:::

:::step title="Pasirinkite, ar likti prisijungus"
**Prisiminti mane … dienų** iš pradžių yra pažymėta. Parodoma, kiek dienų Monica jus laiko prisijungusius: 400, nebent jos valdytojas pasirinko kitą skaičių. Kompiuteryje, kuriuo naudojatės vien jūs, palikite pažymėtą, o bendrame ar viešame kompiuteryje nuimkite žymėjimą.
:::

:::step title="Tęskite"
Pasirinkite **Tęsti**. Jei įjungėte dviejų veiksnių tapatybės nustatymą, Monica toliau paprašo kodo, kaip aiškina @doc(security.two-factor).
:::
::::

## Kai Monica atsisako

Monica parašo **Šie duomenys neatitinka mūsų įrašų.** Tai pasakoma vienodai, ar adresas nežinomas, ar slaptažodis neteisingas, ar paskyra negali būti naudojama. Taip daroma tyčia: kitoks pranešimas pasakytų pašaliniam, kurie adresai turi paskyrą.

Kiekvieną kartą, kai kas nors įveda neteisingą esamos paskyros slaptažodį, Monica išsiunčia savininkui laišką su tema **Nepavykęs bandymas prisijungti prie jūsų Monica paskyros**. Jei tai buvote jūs, galite jo nepaisyti. Jei ne, žr. @doc(security.suspicious-activity).

Po penkių nepavykusių bandymų iš tos pačios vietos tam pačiam adresui Monica kuriam laikui nustoja priimti bandymus ir parašo **Per daug prisijungimo bandymų. Pabandykite dar kartą po … sekundžių.** Palaukite ir bandykite dar kartą.

## Kiti būdai prisijungti

- @doc(signin.magic-link), jei nenorite rašyti slaptažodžio.
- @doc(signin.passkey), jei jį pridėjote.
- @doc(signin.forgot-password), jei jo nebepamenate.
