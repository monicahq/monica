---
id: security.assistants
title: Prijungtų programėlių tvarkymas
description: Pamatykite visas programėles, kurioms leidote pasiekti paskyrą, Monica telefone ar DI asistentą, ir atjunkite tas, kurių nebenaudojate.
slug: prijungtos-programeles
section: jusu-paskyra-ir-sauga
last_updated: 2026-12-10
---

# Prijungtų programėlių tvarkymas

Kai kurios programėlės pasiekia jūsų paskyrą paprašydamos jūsų prisijungti ir jas patvirtinti, o ne per API raktą: Monica programėlė telefone arba DI asistentas, pavyzdžiui, Claude ar ChatGPT. Kiekvienas patvirtinimas yra jungtis. Programėlė veikia jūsų vardu, kol atsijungia, 30 dienų nenaudojama arba jūs ją atjungiate.

Kiekviena programėlė prisijungia vienodai. Monica atidaro jos prisijungimo puslapį, jūs prisijungiate kaip visada, tada Monica klausia **Prisijungti** ir programėlės pavadinimo, nurodydama adresą, į kurį ją grąžins. Pasirinkite **Leisti** tik tada, jei ryšį pradėjote patys, nes programėlė pati save pavadina. Monica to klausia kaskart, kai programėlė jungiasi, net jei ją leidote anksčiau.

Norėdami prijungti programėlę telefone, žr. @doc(security.mobile-app). [MCP vadovas](/docs/mcp) paaiškina, kaip prijungti asistentą.

## Pamatykite prijungtas programėles

Atidarykite nustatymus ir pasirinkite **Saugumas ir prieiga**. Po **Kas veikia jūsų vardu** atidarykite **Prijungtos programėlės**. Čia išvardyta kiekviena jungtis, naujausios pirmos. Jūsų telefonas, pavyzdžiui, rodomas kaip **Pixel 9**, po jo **Monica for mobile**, ką jis gali daryti, kada prisijungė ir kada paskutinį kartą naudotas. Asistentas rodomas savo pavadinimu. Kai nieko neprijungta, parašyta **Nėra prijungtų programėlių**.

Kiekvienas prisijungimas yra atskira jungtis. Du telefonai yra dvi eilutės, o du kartus prijungtas asistentas taip pat yra dvi eilutės. Programėlė, naudojanti API raktą, išvardyta skiltyje **API raktai**. Žr. @doc(security.api-keys).

:::note
Asistentas, prijungtas dar prieš pradedant rodyti jungtis, rodomas viena eilute visai savo prieigai. Jis toliau veikia, o jį atjungus atkertama visa jo prieiga.
:::

## Atjunkite programėlę

Taip darykite, kai pametate telefoną, jį parduodate ar nebenaudojate asistento.

:::warning
Programėlė iškart praranda prieigą ir turi paprašyti iš naujo, kad galėtų grįžti.
:::

::::steps
:::step title="Pradėkite"
Prie programėlės pasirinkite **Atjungti**.
:::

:::step title="Patvirtinkite"
Monica parašo, kad programėlė iškart praranda prieigą, o kitos jungtys lieka kaip buvusios. Pasirinkite **Atjungti**. Monica pirmiausia paprašo patvirtinti, kad tai jūs.
:::
::::

Monica parašo, kad programėlė atjungta. Kiti jūsų telefonai, asistentai ir API raktai toliau veikia. Atsijungus pačioje programėlėje, atjungiama ta viena jungtis.

## Kai asistentas praneša apie problemą

Kai Monica įrankis sutrinka, jo trūksta ar jis klaidina asistentą, asistentas gali nusiųsti pranešimą jūsų Monica administratoriams, kad šie įrankį pataisytų. Jo prašoma savais žodžiais aprašyti jūsų užklausą ir praleisti vardus, datas bei kitą informaciją iš jūsų seifų. Pranešime nurodoma, iš kurios paskyros jis atėjo.

Kiekvienas pranešimas rodomas jūsų paskyros žurnale, o užklausa rodoma jūsų integracijų veikloje.

## Pamatykite, ką padarė programėlė ar raktas

Atidarykite nustatymus, pasirinkite **Saugumas ir prieiga**, atidarykite **Prijungtos programėlės**, tada pasirinkite **Peržiūrėti integracijų veiklą**. Čia išvardyta kiekviena užklausa, kurią jūsų paskyrai pateikė API raktas, prijungta programėlė ar asistentas, naujausios pirmos, įskaitant tai, ką tik perskaitė, ir ką Monica atmetė. Prie rakto ar programėlės pasirinkite **Veikla**, kad matytumėte tik jos užklausas.

Kiekviena užklausa nurodo, koks raktas ar programėlė ją pateikė, ko prašė, kuo baigėsi ir kiek užtruko. Išskleiskite ją, kad pamatytumėte interneto adresą, iš kurio ji atėjo, ir atliktus pakeitimus, kurie taip pat rodomi @doc(account.logs). Pašalinta programėlė ar raktas čia išsaugo savo pavadinimą, pažymėtą **Nebeprijungta**.

Monica saugo tik užklausoje paminėtų įrašų identifikatorius, niekada to, ką ji išsiuntė ar gavo. Užklausos pašalinamos po 90 dienų arba po jūsų egzemplioriaus nustatyto laikotarpio.
