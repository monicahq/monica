---
id: relationships.add
title: Forbind to personer
description: Registrér, hvordan to personer hænger sammen, så hver side viser den anden, også selvom du endnu ikke kender den andens navn.
slug: forbind-to-personer
section: relationer-og-aktiviteter
last_updated: 2026-12-20
---

# Forbind to personer

Registrér, hvordan to personer hænger sammen, så hver af deres sider viser den anden.

Lad os sige, at du vil notere, at Ross er Emmas forælder. Du tilføjer relationen én gang, fra den ene eller den anden side, og Monica viser den på begge: Ross vises som Emmas **forælder**, og Emma som Ross’ **barn**.

## Før du begynder

Du skal have mindst én af de to personer i Monica. Den anden kan allerede være der, eller du kan skrive vedkommende ned direkte fra relationsformularen. @doc(contacts.add) forklarer, hvordan du tilføjer nogen.

## Tilføj en relation

::::steps
:::step title="Åbn formularen"
På Ross’ side vælger du fanen **Relationer** og derefter **Tilføj en relation**. Under fanen **Overblik** åbner **Tilføj** i **Nærmeste familie** den samme formular.
:::

:::step title="Vælg typen"
Vælg **Forælder ↔ Barn** i **Relationstype**. Typerne er grupperet efter slags, for eksempel familie, kærlighed og venskab.
:::

:::step title="Tjek, hvem der har hvilken rolle"
Formularen sætter Ross i den første rolle, **Forælder**, og spørger, hvem der har den anden, **Barn**. Hvis det er omvendt, vælger du **Byt om på de to roller**. Typer, der læses ens fra begge sider, som **Søskende** eller **Ven**, har ikke noget at bytte om på.

::screenshot{label="Formularen Tilføj en relation for Ross Geller, med Forælder ↔ Barn valgt, Ross som forælder, Byt om på de to roller og tre måder at angive, hvem barnet er" src="1-contacts.relationships.new.webp"}
:::

:::step title="Angiv, hvem den anden person er"
Vælg en af de tre muligheder nedenfor, og udfyld så det, den beder om.
:::

:::step title="Tilføj relationen"
Læs den sætning, Monica viser under formularen, for eksempel **Ross Geller er forælder for Emma Geller Green**, og vælg derefter **Tilføj relationen**.
:::
::::

Monica siger **Relationen er gemt.** og viser den under fanen **Relationer**. Du behøver ikke at tilføje den igen fra Emmas side: én relation læses fra begge sider på én gang.

## Tre måder at angive den anden person på

- **Vælg en, der allerede er skrevet ned.** Søg i boksen efter navn, og vælg personen. Brug den, hver gang den anden person allerede er i Monica.
- **Jeg kender navnet.** Skriv et fornavn og, hvis du kender det, et efternavn. Monica skriver personen ned for dig.
- **Jeg kender ikke navnet.** Monica registrerer kun rollen, for eksempel »en forælder uden navn«. Brug den, når du ved, at nogen findes, men ikke hvem, for eksempel Chandlers bedstemor.

Med de to sidste muligheder tilbyder formularen også **Opret en kontakt for denne person**:

- Hvis den har flueben, bliver den nye person en del af din liste over personer som alle andre.
- Hvis den er slået fra, bliver den nye person en ufuldstændig kontakt. Vedkommende har en side for sig, men står uden for din liste over personer og uden for tællingen i den gratis plan på monicahq.com. @doc(contacts.add) forklarer ufuldstændige kontakter.

## Familierelationer og slægtstræet

Forældre, børn og partnere vises også uden for fanen **Relationer**. Fanen **Overblik** viser **Nærmeste familie**, med forældre, børn og den nuværende partner, og fanen **Relationer** tegner et **Slægtstræ** med forældre, partnere og børn. Venner, kolleger og andre relationer vises kun på listen.

## Hvis formularen siger nej

- **Der er ingen relationstype at vælge.** Din konto har ingen relationstyper. Tilføj en i dine kontoindstillinger først.
- **Begge personer skal være i den samme boks.** En relation forbinder to personer i én boks. Monica kan ikke forbinde personer på tværs af bokse.
- **Ingen kan have en relation til sig selv.** Du valgte den person, hvis side du er på.
- **De to personer er allerede forbundet på denne måde.** De to personer har allerede en igangværende relation af denne type, måske tilføjet fra den anden persons side. Åbn den under fanen **Relationer** for at ændre den. En relation, der er afsluttet, tæller ikke med, så du kan forbinde to personer igen efter en pause.

## Fra API’et eller en assistent

Alt på denne skærm kan også gøres via [API-referencen](/docs/api) og af en assistent, der er forbundet, som [MCP-guiden](/docs/mcp) forklarer. Bed den tilføje Kevins kone eller et barn, hvis navn du ikke kender, og den registrerer dem som ufuldstændige kontakter, medmindre du beder om en kontakt for dem.

## Næste skridt

- @doc(relationships.edit, "Registrér, hvornår en relation sluttede"), eller skift dens type.
- @doc(life-events.record, "Registrér noget, der skete") for begge personer.
