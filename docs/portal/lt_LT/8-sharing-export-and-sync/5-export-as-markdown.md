---
id: export.markdown
title: Eksportuokite kontaktą kaip Markdown
description: Atsisiųskite arba nukopijuokite viską, ką užrašėte apie vieną kontaktą, kaip tekstinį dokumentą, kad jį pasiliktumėte arba perduotumėte DI asistentui.
slug: eksportuokite-kontakta-kaip-markdown
section: bendrinimas-eksportas-ir-sinchronizavimas
last_updated: 2026-11-20
---

# Eksportuokite kontaktą kaip Markdown

Markdown yra paprastas tekstas su keliais antraščių ir sąrašų ženklais, todėl jis skaitomas toks, koks yra, ir jį supranta bet kuris DI asistentas. Taip eksportuokite kontaktą, kai norite paklausti asistento apie žmogų, pavyzdžiui, ką padovanoti Jim gimtadienio proga, arba kai norite pasilikti skaitomą visko, ką apie jį parašėte, kopiją.

## Atsisiųskite arba nukopijuokite kontaktą

::::steps
:::step title="Atidarykite kontaktą"
Atidarykite žmogaus, kurį norite eksportuoti, lapą, pavyzdžiui, Pam Beesly.
:::

:::step title="Atsisiųskite failą"
Atidarykite meniu šalia **Redaguoti kontaktą** ir pasirinkite **Eksportuoti kaip Markdown**. Naršyklė atsisiunčia failą, pavadintą pagal kontaktą, pavyzdžiui, `pam-beesly.md`.

::screenshot{label="Phoebe Buffay lapo viršus su mygtuku „Redaguoti kontaktą“ ir šalia esančiu meniu mygtuku" src="1-contacts.show.webp"}
:::

:::step title="Arba nukopijuokite tekstą"
Vietoj to pasirinkite **Kopijuoti kaip Markdown**. Tas pats tekstas patenka į iškarpinę, paruoštas įklijuoti į pokalbį su asistentu. Kai jis ten patenka, lape parašoma **Nukopijuota**.
:::
::::

## Ką turi dokumentas

Dokumente yra viskas, ką rodo kontakto lapas, ta pačia tvarka:

- vardas, slapyvardis ir kiti vardo užrašymo būdai;
- kiekvienas laukas, turintis reikšmę, po lapu ir skyriumi, kuriam jis priklauso;
- ryšiai pagal kategoriją;
- veiklos, naujausios pirmiausia, su tuo, kas dar ten buvo;
- grupės, aktyvūs priminimai ir skolinimai.

Dalis, kurioje nieko nėra, praleidžiama. Antraštės rašomos jūsų kalba, o tai, ką parašėte, lieka tiksliai taip, kaip parašėte. Dokumentas sukuriamas, kai jo paprašote, ir niekada nesaugomas.

:::warning
Dokumente yra laukai, kuriuos pažymėjote kaip jautrius. Bet kas, kam jį perduodate, gali juos perskaityti, įskaitant bendrovę, stovinčią už asistento. Prieš įklijuodami pašalinkite tai, kuo nenorite dalytis.
:::

## Iš programos arba asistento

Tas pats dokumentas pasiekiamas per API ir MCP serverį, todėl prijungtas asistentas gali perskaityti visą kontaktą vienu žingsniu. Per API ir MCP jautrios reikšmės įtraukiamos tik tada, kai raktas turi jautrių laukų prieigos sritį. Žr. [API žinyną](/docs/api) ir [MCP serverį](/docs/mcp).

Kiekvienas eksportas, ar atsisiųstas, ar nukopijuotas, ar gautas programiškai, įrašomas į jūsų paskyros žurnalą.

## Kiti žingsniai

- @doc(export.vcard, "Eksportuokite kontaktą kaip vCard"), kad vietoj to jį įdėtumėte į adresų knygą.
- @doc(integrations.overview, "Sujunkite Monica su kitais įrankiais"), kad asistentas galėtų skaityti jūsų seifus tiesiogiai.
