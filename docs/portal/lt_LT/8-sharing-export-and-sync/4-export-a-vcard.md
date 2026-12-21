---
id: export.vcard
title: Eksportuokite kontaktą kaip vCard
description: Atsisiųskite vieną kontaktą kaip .vcf failą, kurį gali importuoti bet kuri adresų knyga, kad jį perduotumėte vieną kartą.
slug: eksportuokite-kontakta-kaip-vcard
section: bendrinimas-eksportas-ir-sinchronizavimas
last_updated: 2026-12-20
---

# Eksportuokite kontaktą kaip vCard

vCard yra mažas failas su plėtiniu `.vcf`, kurį gali perskaityti bet kuri adresų knyga: telefono kontaktų programa, el. pašto programa ar kita Monica kopija. Eksportuokite jį, kai norite kontaktą perduoti vieną kartą arba pasilikti žmogaus kopiją prieš jį ištrindami.

## Eksportuokite kontaktą

::::steps
:::step title="Atidarykite kontaktą"
Atidarykite žmogaus, kurį norite eksportuoti, lapą, pavyzdžiui, Joey Tribbiani.
:::

:::step title="Eksportuokite"
Atidarykite meniu šalia **Redaguoti kontaktą** ir pasirinkite **Eksportuoti kaip vCard**. Naršyklė atsisiunčia failą, pavadintą pagal kontaktą, pavyzdžiui, `joey-tribbiani.vcf`.

::screenshot{label="Joey Tribbiani lapo viršus su mygtuku „Redaguoti kontaktą“ ir šalia esančiu meniu mygtuku" src="1-contacts.show.webp"}
:::

:::step title="Atidarykite jį kitur"
Atidarykite failą įrenginyje arba programoje, kuri turi gauti kontaktą. Dauguma adresų knygų jį importuoja iškart.
:::
::::

## Ką turi failas

Faile yra tai, ką supranta adresų knyga: vardas, slapyvardis, gimtadienis ir kitos metinės datos, el. pašto adresai, telefono numeriai, pašto adresai, svetainė, kategorijos ir nuotrauka. Visa kita, ką parašėte Monica, pavyzdžiui, pastabos, ryšiai ir veiklos, lieka Monica.

:::warning
Faile yra laukai, kuriuos pažymėjote kaip jautrius. Kiekvienas, kas jį gauna, gali juos perskaityti. Jei norite bendrinti tik kai kuriuos duomenis, vietoj to naudokite @doc(sharing.create-link, "bendrinimo nuorodą").
:::

## Daugiau nei vienas kontaktas

- **Grupė.** Grupės puslapyje atidarykite meniu šalia **Pridėti žmogų** ir pasirinkite **Eksportuoti kaip vCard**. Faile yra pačios grupės kortelė, tada kortelė kiekvienam joje esančiam žmogui.
- **Visas seifas ar visa paskyra.** **Eksportuoti** jūsų nustatymuose arba **Eksportuoti šį seifą** seifo nustatymuose paruošia Monica eksportą, `.json` failą, o ne vCard, kurį galite atsisiųsti septynias dienas.

Kad įkeltumėte kontaktų failą, vadovaukitės @doc(import.vcard). Kad perkeltumėte kontaktus iš telefono arba nuolat derintumėte telefoną ir seifą, nustatykite [CardDAV ir CalDAV](/docs/carddav). Tai veikia abiem kryptimis.

## Kiti žingsniai

- @doc(integrations.overview, "Sujunkite Monica su kitais įrankiais") nuolatiniam sinchronizavimui.
