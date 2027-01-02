---
id: customise.possession-conditions
title: Kerro, missä kunnossa asiasi ovat
description: Määritä tilat, joissa omaisuuserä voi olla, parhaasta huonoimpaan, kullekin oma värinsä.
slug: kerro-missa-kunnossa-asiasi-ovat
section: mallit-ja-mukauttaminen
last_updated: 2026-12-20
---

# Kerro, missä kunnossa asiasi ovat

Omaisuuden kunto kertoo, missä tilassa asia on: **Uusi**, **Käytetty**, **Rikki**. @doc(customise.possession-types, "Tyyppi") kertoo, mikä asia on, @doc(customise.locations, "sijainti") kertoo, missä se on, @doc(customise.possession-tags, "avainsana") kertoo, mitä haluat siitä muistaa, ja kunto kertoo, miten se on kestänyt. Kunnot kuuluvat tilillesi, joten jokainen holvi käyttää samaa luetteloa.

Avaa asetuksesi ja valitse kohdasta **Omaisuus** **Omaisuuden kunnot**.

Tililläsi on aluksi kuusi, parhaasta huonoimpaan: **Uusi**, **Kuin uusi**, **Käytetty**, **Kulunut**, **Vaurioitunut** ja **Rikki**. Ne on kirjoitettu kielellä, jota käytit tiliä luodessasi, ja voit muuttaa, siirtää tai poistaa mitä tahansa niistä.

Omaisuuserällä ei vielä ole omaa kuntoa. Luettelo tarjotaan, kun kirjaat kunnon ennen @doc(customise.possession-maintenance, "huoltotyötä") ja sen jälkeen, sekä kunnon, jossa @doc(customise.possession-loans, "laina") lähti ja palasi.

## Lisää kunto

::::steps
:::step title="Anna sille nimi"
Kirjoita kohdan **Lisää kunto** alla kenttään **Nimi** `Moitteeton`. Kunto voi olla enintään 50 merkkiä pitkä.

::screenshot{label="Omaisuuden kunnot -näkymä, jossa Lisää kunto -lomake on kuntojen luettelon yläpuolella, Uusi-kunnosta Rikki-kuntoon" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Valitse sen kuvake ja väri"
Valitse **Kuvake** valitaksesi symbolin tai **Ei kuvaketta**, jos et halua sellaista. Valitse **Väri** valitaksesi yhden kahdeksasta väristä. Alla oleva esikatselu näyttää, miltä kunto tulee näyttämään.
:::

:::step title="Lisää se"
Valitse **Lisää kunto** tai paina Enteriä. Kunto liittyy luettelon loppuun kohdassa **Omat kunnot**.
:::
::::

Kahdella kunnolla ei voi olla samaa nimeä, vaikka isot ja pienet kirjaimet olisivat erilaiset: kun luettelossa on **Käytetty**, `käytetty` hylätään.

## Laita ne järjestykseen

Luettelo kulkee parhaasta huonoimpaan, ja järjestys on sinun. Vedä kunto kahvasta toiseen kohtaan tai käytä sen painikkeita **Siirrä ylös** ja **Siirrä alas**, jotka toimivat myös näppäimistöllä. Siirron jälkeen kohdistus pysyy siirtämässäsi kunnossa.

## Muuta tai poista kunto

Valitse kunnon kohdalla **Muokkaa** nimetäksesi sen uudelleen tai vaihtaaksesi sen kuvaketta tai väriä ja sitten **Tallenna muutokset**. **Peruuta** tai Escape-näppäin jättää sen ennalleen. Kunto säilyttää paikkansa luettelossa.

Valitse kunnon kohdalla **Poista** ja vahvista. Poistoa ei voi perua, ja sen jälkeen tulevat kunnot siirtyvät ylöspäin täyttämään aukon. Jos poistat kaikki kuusi, niitä ei lisätä takaisin.

## API:n tai avustajan kautta

Kaiken tällä näkymällä voi tehdä myös [API-ohjeen](/docs/api) kautta ja avustajalla, joka on yhdistetty [MCP-oppaan](/docs/mcp) mukaisesti.
