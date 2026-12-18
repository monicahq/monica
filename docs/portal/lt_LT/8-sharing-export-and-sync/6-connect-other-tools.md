---
id: integrations.overview
title: Sujunkite Monica su kitais įrankiais
description: Pasirinkite tarp telefono sinchronizavimo, API ir DI asistento, kad kita programinė įranga galėtų pasiekti jūsų įrašus.
slug: sujunkite-monica-su-kitais-irankiais
section: bendrinimas-eksportas-ir-sinchronizavimas
last_updated: 2026-12-18
---

# Sujunkite Monica su kitais įrankiais

Monica siūlo tris būdus, kuriais kita programinė įranga gali pasiekti tai, ką įrašėte. Jie skiriasi tuo, kas jais naudojasi ir ką gali padaryti. Toliau nurodyti vadovai turi išsamią informaciją, o šis lapas padeda pasirinkti.

## Jūsų telefonas ir kompiuteris: CardDAV ir CalDAV

Naudokite tai, kad Monica kontaktus matytumėte kontaktų ir kalendoriaus programose, kuriomis jau naudojatės.

- **Kontaktai** sinchronizuojami abiem kryptimis. Kiekvienas seifas rodomas kaip adresų knyga. Žmogus, kurį pridedate telefone, atsiranda Monica, o pakeitimas Monica pasiekia jūsų telefoną.
- **Kalendoriai** skirti tik skaitymui. Kiekvienas seifas siūlo pasikartojančių datų kalendorių, pavyzdžiui, gimtadienių, ir sąrašą priminimų, laukiančių atsakymo, programoms, kurios palaiko užduočių sąrašus.

Nustatykite jį per [CardDAV ir CalDAV](/docs/carddav).

## Jūsų pačių scenarijai: API

Naudokite tai, kai rašote programą, kuri skaito arba keičia jūsų įrašus, pavyzdžiui, kad importuotumėte žmones iš kitos sistemos. API atsako JSON formatu, o scenarijus prisijungia su API raktu, kurį sukuriate nustatymuose. Raktas pasiekia laukus, pažymėtus kaip jautrius, tik jei kurdami jį pažymite **Leisti šiam raktui skaityti laukų, pažymėtų jautriais, vertes**, kaip parodo @doc(security.api-keys).

Skaitykite [API žinyną](/docs/api).

## DI asistentas: MCP

Naudokite tai, kad asistentas, pavyzdžiui, Claude ar ChatGPT, pokalbyje ieškotų žmonių, juos pridėtų arba formuotų jūsų šablonus. Asistentas prisijungia su API raktu arba prisijungdamas prie Monica jūsų vardu. Asistentą galite atjungti nustatymuose bet kada.

Svetainėje monicahq.com Claude ir ChatGPT turi po oficialų Monica papildinį: atidarykite [Claude papildinį](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) arba [ChatGPT papildinį](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), prijunkite jį ir prisijunkite prie savo Monica paskyros. API rakto nereikia. Papildiniai pasiekia tik monicahq.com. Egzemplioriuje, kurį kas nors paleidžia savo serveryje, pridėkite Monica prie asistento kaip pasirinktinę jungtį, kaip parodyta MCP vadove.

Vadovaukitės [MCP vadovu](/docs/mcp).

## Kas bendra visiems trims

- **Jie veikia jūsų vardu.** Viskas, ką padaro telefonas, scenarijus ar asistentas, daroma jūsų vardu, pagal tas pačias taisykles kaip ir ekranuose, kuriais naudojatės.
- **Jie pasiekia tik jūsų paskyrą.** Raktas ar jungtis niekada nepasiekia kieno nors kito įrašų.
- **Jie turi užklausų ribas.** API ir CardDAV kartu priima 60 užklausų per minutę vienam žmogui. Svetainėje monicahq.com asistentas turi savo ribą: 60 užklausų per minutę. Egzemplioriuje, kurį kas nors paleidžia savo serveryje, asistentams riba nenustatoma.

## Kurį pasirinkti

| Norite | Naudokite |
| --- | --- |
| Matyti Monica kontaktus telefone | CardDAV |
| Matyti gimtadienius kalendoriaus programoje | CalDAV |
| Vieną kartą importuoti žmones iš kitos sistemos | API |
| Užduoti klausimų apie savo kontaktus paprastais žodžiais | MCP |
| Perduoti vieną kontaktą kam nors | Nė vieno: @doc(export.vcard, "eksportuokite vCard") arba @doc(sharing.create-link, "bendrinkite nuoroda") |
