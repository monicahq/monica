---
id: customise.possession-conditions
title: Si hvilken tilstand tingene dine er i
description: Angi tilstandene en eiendel kan være i, fra best til verst, hver med sin farge.
slug: si-hvilken-tilstand-tingene-dine-er-i
section: maler-og-tilpasning
last_updated: 2026-12-20
---

# Si hvilken tilstand tingene dine er i

En eiendelstilstand sier hvilken tilstand en ting er i: **Ny**, **Brukt**, **Ødelagt**. En @doc(customise.possession-types, "type") sier hva en ting er, en @doc(customise.locations, "plassering") sier hvor den er, et @doc(customise.possession-tags, "stikkord") sier hva du vil huske om den, og en tilstand sier hvordan den har holdt seg. Tilstandene tilhører kontoen din, så alle hvelv bruker den samme listen.

Åpne innstillingene dine, og velg **Eiendelstilstander** under **Eiendeler**.

Kontoen din starter med seks, fra best til verst: **Ny**, **Som ny**, **Brukt**, **Slitt**, **Skadet** og **Ødelagt**. De er skrevet på språket du brukte da du opprettet kontoen, og du kan endre, flytte eller slette hvilken som helst av dem.

En eiendel har ennå ingen tilstand av seg selv. Listen tilbys når du registrerer tilstanden før og etter en @doc(customise.possession-maintenance, "vedlikeholdsjobb"), og tilstanden et @doc(customise.possession-loans, "lån") forlot den i og kom tilbake i.

## Legg til en tilstand

::::steps
:::step title="Gi den et navn"
Under **Legg til en tilstand** skriver du `Perfekt` i **Navn**. En tilstand kan ha opptil 50 tegn.

::screenshot{label="Skjermen Eiendelstilstander, med skjemaet Legg til en tilstand over listen med tilstander fra Ny til Ødelagt" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Velg ikon og farge"
Velg **Ikon** for å velge et symbol, eller **Ingen ikoner** for å klare deg uten. Velg **Farge** for å velge én av de åtte fargene. Forhåndsvisningen under viser hvordan tilstanden kommer til å se ut.
:::

:::step title="Legg den til"
Velg **Legg til tilstand**, eller trykk Enter. Tilstanden havner sist i listen under **Tilstandene dine**.
:::
::::

To tilstander kan ikke ha samme navn, selv om de er skrevet med ulike store og små bokstaver: når **Brukt** står i listen, blir `brukt` avvist.

## Sett dem i rekkefølge

Listen leses fra best til verst, og rekkefølgen er din. Dra en tilstand i håndtaket til et annet sted, eller bruk knappene **Flytt opp** og **Flytt ned**, som også fungerer fra tastaturet. Etter en flytting blir fokuset stående på tilstanden du flyttet.

## Endre eller slett en tilstand

Velg **Endre** på en tilstand for å gi den nytt navn, eller for å endre ikonet eller fargen, og deretter **Lagre endringer**. **Avbryt**, eller Escape-tasten, lar den stå som den var. Tilstanden beholder plassen sin i listen.

Velg **Slett** på en tilstand, og bekreft. Slettingen kan ikke angres, og tilstandene etter den rykker opp og lukker gapet. Hvis du sletter alle seks, blir de ikke lagt til igjen.

## Fra API-et eller en assistent

Alt på denne skjermen kan også gjøres gjennom [API-referansen](/docs/api) og av en assistent som er koblet til slik [MCP-veiledningen](/docs/mcp) forklarer.
