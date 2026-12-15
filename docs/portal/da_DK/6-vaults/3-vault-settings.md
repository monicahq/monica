---
id: vaults.settings
title: Ændr en boks’ navn, farve, standardskabelon og afsnit
description: Omdøb en boks, ændr dens farve og beskrivelse, vælg den skabelon, nye kontakter i den tager udgangspunkt i, og vælg, hvilke afsnit den viser.
slug: boksindstillinger
section: bokse
last_updated: 2026-11-25
---

# Ændr en boks’ navn, farve, standardskabelon og afsnit

Hver boks har sine egne indstillinger: hvad den hedder, dens farve, den skabelon nye kontakter i den tager udgangspunkt i, og hvilke afsnit den viser.

Disse indstillinger findes under fanen **Generelt**. Fanen **Papirkurv** ved siden af rummer det, du har slettet fra boksen: @doc(vaults.trash) forklarer den.

For at åbne dem går du til boksen og vælger **Boksindstillinger** i dens sidepanel.

::screenshot{label="Skærmen Boksindstillinger for boksen Privat, med Hvad denne boks hedder, Hvad en ny kontakt tager udgangspunkt i, Hvad denne boks viser og Slet denne boks" src="1-vaults.settings.index.webp"}

## Omdøb den eller ændr dens farve

::::steps
:::step title="Ændr oplysningerne"
Ændr **Navn**, **Beskrivelse** eller **Farve** i **Hvad denne boks hedder**.
:::

:::step title="Gem"
Vælg **Gem ændringer** under det panel.
:::
::::

Monica siger **Boksen er gemt.** Det nye navn og den nye farve vises med det samme i boksskifteren og under **Dine bokse**. Intet inde i boksen ændrer sig.

## Vælg, hvad en ny kontakt tager udgangspunkt i

En skabelon afgør, hvilke faner, afsnit og felter en kontakts side rummer. Hver boks har én standardskabelon til nye kontakter, og **Tilføj nogen** bruger den, medmindre du vælger en anden i formularen. @doc(concepts.model) forklarer skabeloner.

::::steps
:::step title="Vælg skabelonen"
Åbn **Standardskabelon** i **Hvad en ny kontakt tager udgangspunkt i**. Listen grupperer de udgivne versioner af hver af dine kontaktskabeloner og markerer den nyeste **(seneste)**.
:::

:::step title="Gem"
Vælg **Gem ændringer** under det panel.
:::
::::

Monica siger **Skabelonen er gemt.** Kun kontakter, du tilføjer fra nu af, tager udgangspunkt i den: kontakter, der allerede er i boksen, beholder den skabelon, de blev skrevet på. For at flytte en af dem til en anden version, se @doc(contacts.edit).

Kun udgivne versioner vises på listen. En kladde, du stadig arbejder på, tilbydes ikke, før du udgiver den.

Hvis du sletter en skabelon, som en boks bruger som standard, står boksen uden en. Formularen til en ny kontakt siger så **Denne boks har ingen skabelon, nye kontakter kan tage udgangspunkt i.**, til du vælger en anden standard her.

## Vælg, hvilke afsnit boksen viser

En boks’ sidepanel har tre afsnit under **Oversigt**, **Påmindelser** og **Boksindstillinger**:

| Afsnit | Hvad det rummer |
| --- | --- |
| **Personer** | Boksens kontakter, de slags poster, du selv har oprettet, og dens grupper |
| **Ting** | Boksens ejendele. Det vises først, når din konto har en ejendelstype |
| **Viden** | Boksens noter og lister |

Hvis du aldrig bruger et af dem i denne boks, kan du skjule det.

::::steps
:::step title="Brug afbryderne"
Slå hvert afsnit, du ikke bruger, fra i **Hvad denne boks viser**. Ordet ved siden af hver afbryder siger **Vist** eller **Skjult**.
:::

:::step title="Gem"
Vælg **Gem ændringer** under det panel.
:::
::::

Monica siger **Boksen er gemt.** De skjulte afsnit forlader sidepanelet i denne boks, og et skjult afsnit **Personer** forlader også søgningen: personerne i denne boks findes ikke fra dens søgning, og heller ikke når du søger i alle bokse. Sidepanelerne i dine andre bokse påvirkes ikke.

At skjule et afsnit sletter intet, og det er aldrig en måde at holde noget privat på:

- En kontakt, en ejendel eller en note åbner stadig fra et link, en påmindelse eller et bogmærke.
- API’et og de assistenter, du forbinder, læser og ændrer stadig alt i afsnittet.
- Hvis du slår afbryderen til igen og gemmer, kommer afsnittet tilbage, som det var.

## Næste skridt

- @doc(vaults.delete, "Slet en boks"), du ikke længere har brug for.
- @doc(contacts.add, "Tilføj en person") med den nye standard.
