---
id: customise.possession-conditions
title: Ange vilket skick dina saker är i
description: Ställ in de skick en ägodel kan ha, från bäst till sämst, var och en med sin färg.
slug: ange-vilket-skick-dina-saker-ar-i
section: mallar-och-anpassning
last_updated: 2026-12-20
---

# Ange vilket skick dina saker är i

Ett ägodelsskick anger i vilket skick en sak är: **Ny**, **Begagnad**, **Trasig**. En @doc(customise.possession-types, "typ") säger vad en sak är, en @doc(customise.locations, "plats") säger var den finns, en @doc(customise.possession-tags, "tagg") säger vad du vill komma ihåg om den, och ett skick säger hur den har hållit. Skick tillhör ditt konto, så alla valv använder samma lista.

Öppna dina inställningar och välj **Ägodelsskick** under **Ägodelar**.

Ditt konto börjar med sex, från bäst till sämst: **Ny**, **Som ny**, **Begagnad**, **Sliten**, **Skadad** och **Trasig**. De är skrivna på det språk du använde när du skapade ditt konto, och du kan ändra, flytta eller radera vilket som helst av dem.

En ägodel har ännu inget skick av sig själv. Listan erbjuds när du registrerar skicket före och efter ett @doc(customise.possession-maintenance, "underhållsjobb"), och det skick ett @doc(customise.possession-loans, "lån") lämnade den i och kom tillbaka i.

## Lägg till ett skick

::::steps
:::step title="Namnge det"
Under **Lägg till ett skick**, skriv `Perfekt` i **Namn**. Ett skick får innehålla upp till 50 tecken.

::screenshot{label="Skärmen Ägodelsskick, med formuläret Lägg till ett skick ovanför listan med skick från Ny till Trasig" src="1-settings.possessionConditions.index.webp"}
:::

:::step title="Välj ikon och färg"
Välj **Ikon** för att välja en symbol, eller **Ingen ikon** för att klara dig utan. Välj **Färg** för att välja en av de åtta färgerna. Förhandsgranskningen nedanför visar hur skicket kommer att se ut.
:::

:::step title="Lägg till det"
Välj **Lägg till skick**, eller tryck på Enter. Skicket läggs till sist i listan under **Dina skick**.
:::
::::

Två skick kan inte ha samma namn, inte ens med olika stora och små bokstäver: när **Begagnad** finns i listan nekas `begagnad`.

## Lägg dem i ordning

Listan går från bäst till sämst, och ordningen bestämmer du. Dra ett skick i dess handtag till en annan plats, eller använd knapparna **Flytta uppåt** och **Flytta nedåt**, som också fungerar med tangentbordet. Efter en flytt ligger fokus kvar på det skick du flyttade.

## Ändra eller radera ett skick

Välj **Redigera** på ett skick för att byta namn, ikon eller färg och sedan **Spara ändringar**. **Avbryta**, eller Escape-tangenten, lämnar det som det var. Skicket behåller sin plats i listan.

Välj **Radera** på ett skick och bekräfta. Raderingen går inte att ångra, och skicken efter det flyttas upp och stänger luckan. Om du raderar alla sex läggs de inte tillbaka.

## Från API:et eller en assistent

Allt på den här skärmen kan också göras via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
