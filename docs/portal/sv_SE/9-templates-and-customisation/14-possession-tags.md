---
id: customise.possession-tags
title: Tagga det du äger
description: Skapa de ord du sätter på dina ägodelar för att sortera dem oavsett typ och plats.
slug: tagga-det-du-ager
section: mallar-och-anpassning
last_updated: 2026-11-20
---

# Tagga det du äger

En ägodelstagg är ett ord som du sätter på det du äger, för att sortera det oavsett typ och var det förvaras: **Försäkrad**, **Att sälja**, **Ömtålig**. En @doc(customise.possession-types, "typ") säger vad en sak är och en @doc(customise.locations, "plats") säger var den finns. En tagg säger vad du vill komma ihåg om den. Taggar tillhör ditt konto, så alla valv använder samma lista.

Öppna dina inställningar och välj **Ägodelstaggar** under **Ägodelar**.

Du sätter taggar på en ägodel när du @doc(customise.possessions, "lägger till den"), och en tagg som du skriver där och som inte finns i listan än läggs till i den.

## Lägg till en tagg

::::steps
:::step title="Namnge den"
Under **Lägg till en tagg**, skriv `Försäkrad` i **Namn**. En tagg får innehålla upp till 50 tecken.

::screenshot{label="Skärmen Ägodelstaggar, med formuläret Lägg till en tagg ovanför listan med sex befintliga taggar" src="1-settings.possessionTags.index.webp"}
:::

:::step title="Välj färg"
Välj en av de åtta färgerna under **Färg**. Förhandsgranskningen nedanför visar hur taggen kommer att se ut.
:::

:::step title="Lägg till den"
Välj **Lägg till tagg**, eller tryck på Enter. Taggen läggs till i listan under **Dina taggar**, sorterad efter namn.
:::
::::

Två taggar kan inte ha samma namn, inte ens med olika stora och små bokstäver: när **Försäkrad** finns i listan nekas `försäkrad`.

## Ändra eller radera en tagg

Välj **Redigera** på en tagg för att byta namn eller färg och sedan **Spara ändringar**. **Avbryta**, eller Escape-tangenten, lämnar den som den var. Det går bra att bara ändra stora och små bokstäver i dess eget namn.

Välj **Radera** på en tagg och bekräfta. Bekräftelsen säger hur många ägodelar som har taggen. De förlorar den och behåller allt annat. Raderingen går inte att ångra.

## Från API:et eller en assistent

Allt på den här skärmen kan också göras via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
