---
id: security.passkeys
title: Prieigos raktų pridėjimas ir šalinimas
description: Pridėkite prieigos raktą prie paskyros, suteikite jam atpažįstamą pavadinimą ir pašalinkite, kai to įrenginio nebenaudojate.
slug: prieigos-raktai
section: jusu-paskyra-ir-sauga
last_updated: 2026-11-01
---

# Prieigos raktų pridėjimas ir šalinimas

Prieigos raktas laikomas telefone, kompiuteryje ar saugos rakte, o atrakinamas pirštų atspaudu, veidu ar įrenginio PIN kodu. Nieko nereikia rašyti, todėl negalima apgaule išgauti. Kai jį pridėsite, galėsite @doc(signin.passkey, "prisijungti su juo").

Prieigos raktams reikia saugaus ryšio, adreso, prasidedančio `https`. Be jo saugumo nustatymų eilutė **Prieigos raktai** rodo **Nepasiekiama**, o ją atidarius parašoma kodėl ir nieko daugiau nesiūloma.

## Pridėkite prieigos raktą

::::steps
:::step title="Atidarykite saugumo nustatymus"
Atidarykite nustatymus ir pasirinkite **Saugumas ir prieiga**.
:::

:::step title="Pridėkite jį"
Skiltyje **Prisijungimas** atidarykite **Prieigos raktai** ir pasirinkite **Pridėti prieigos raktą**. Monica pirmiausia paprašo patvirtinti, kad tai jūs.
:::

:::step title="Patvirtinkite įrenginyje"
Naršyklė ar įrenginys paprašo sukurti prieigos raktą pirštų atspaudu, veidu ar savo užraktu.
:::
::::

Prieigos raktas įtraukiamas į sąrašą su įrenginio, kuriame jis yra, pavadinimu, pridėjimo ir paskutinio naudojimo laiku. Monica atsiunčia laišką su tema **Prie jūsų Monica paskyros pridėtas prieigos raktas**.

Jei uždarote įrenginio užklausą, Monica parašo **Prieigos raktas nepridėtas. Užklausa buvo atmesta.** Jei šis įrenginys jau turi vieną, parašo **Šis įrenginys čia jau turi prieigos raktą.**

## Pervardykite prieigos raktą

Prie prieigos rakto pasirinkite **Pervardyti**, įrašykite pavadinimą, kurį atpažinsite, pavyzdžiui, `Darbo kompiuteris`, ir pasirinkite **Išsaugoti**.

## Pašalinkite prieigos raktą

Prie prieigos rakto pasirinkite **Pašalinti**, tada dar kartą **Pašalinti**, kad patvirtintumėte. Tuo įrenginiu nebegalėsite prisijungti. Monica atsiunčia laišką su tema **Iš jūsų Monica paskyros pašalintas prieigos raktas**.

:::warning
Jei tai paskutinis prieigos raktas, o paskyra neturi slaptažodžio, vienintelis būdas prisijungti lieka į el. pašto adresą atsiųsta nuoroda. Monica įspėja prieš jį pašalinant. Jei norite turėti kitą būdą, pirmiausia nustatykite slaptažodį, kaip parodo @doc(security.password).
:::

## Prisijungimas tik prieigos raktais

Turėdami prieigos raktą įrenginyje, kurį laikote pas save, galite visai pašalinti slaptažodį, ir nebelieka nieko, ką būtų galima išvilioti apgaule. Žr. @doc(security.password).
