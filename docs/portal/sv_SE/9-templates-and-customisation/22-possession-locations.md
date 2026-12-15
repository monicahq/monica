---
id: customise.possession-locations
title: Registrera var en ägodel förvaras
description: Registrera var en ägodel förvaras nu, flytta den någon annanstans och håll reda på överallt där den har varit.
slug: registrera-var-en-agodel-forvaras
section: mallar-och-anpassning
last_updated: 2026-11-20
---

# Registrera var en ägodel förvaras

Saker flyttar på sig. En klocka går till juveleraren en vecka, en tavla lämnar hallen för arbetsrummet, en låda med brev hamnar i ett förråd medan du är bortrest. Avsnittet **Platser** för en av dina @doc(customise.possessions, "ägodelar") svarar på två frågor: var är den nu, och var har den varit?

Chandler och Joeys bordsfotbollsspel stod i deras vardagsrum från 1996, flyttades till förrådet 2004 när de flyttade ut, och kom tillbaka till Joeys nya ställe 2005. Det är tre vistelser: en i vardagsrummet, en i förrådet och en hos Joey, där spelet finns nu.

Öppna en ägodel och välj **Platser** i listan över dess avsnitt. Siffran bredvid anger hur många vistelser den har.

## Vistelser och platser

En vistelse är en plats och de dagar ägodelen tillbringade där. Platsen är en av dina @doc(customise.locations, "platser"), som ställs in en gång i inställningarna och delas av alla ägodelar. **Hantera platser** överst i avsnittet öppnar dem.

Vistelsen utan någon dag då den lämnade platsen är den öppna vistelsen: där ägodelen finns nu. En ägodel har högst en. Det är också den plats som visas i **Alla ägodelar** och på ägodelens sida, så de två är aldrig oense.

## Läs var den är och var den har varit

När ägodelen har en öppen vistelse visar **Förvaras nu på** platsen med de platser runt omkring, till exempel `Central Perk › Bakrummet`, och adressen till den närmaste plats som har en. Under den anger **Sedan** dagen den kom dit, **Tid där** hur länge den har varit där och **Varför den finns där** skälet du angav.

När ingen vistelse är öppen säger avsnittet att ägodelen inte förvaras någonstans just nu.

**Alla vistelser** följer, den nyaste först, med hur många vistelser det finns och på hur många platser. Varje vistelse anger sin plats, sin period, hur länge den varade, sitt skäl och sin anteckning. Den öppna säger **Här nu**. När ingenting registrerades mellan två vistelser anger en rad mellan dem hur länge.

## Flytta den någon annanstans

Att flytta en ägodel avslutar vistelsen där den finns nu och öppnar nästa, samma dag.

::::steps
:::step title="Öppna formuläret"
Välj **Flytta någon annanstans** i **Platser**.

::screenshot{label="Sidan Platser för Förlovningsringen, med knappen Flytta någon annanstans och dess vistelse i Sovrummet i Hem" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Välj vart den ska"
Välj en plats under **Flytta till**. Varje plats visas med de platser den ligger inuti, så att två hyllor med samma namn kan skiljas åt.
:::

:::step title="Ange när och varför"
**Flyttades** börjar på i dag. Ändra det om flytten skedde tidigare. Lägg till ett **Skäl** och en **Anteckning** om de är värda att komma ihåg. En rad under formuläret säger vilken vistelse som avslutas och vilken som öppnas.
:::

:::step title="Spara flytten"
Välj **Flytta den**.
:::
::::

En flytt nekas när ägodelen redan är på den platsen, och när dess dag ligger före dagen då den öppna vistelsen började. I det andra fallet rättar du i stället den öppna vistelsen.

Att välja en plats när du @doc(customise.possessions, "lägger till en ägodel") öppnar dess första vistelse, den dag du lägger till den. Att ändra platsen i ägodelens redigeringsformulär är en flytt daterad den dagen, och att rensa den avslutar den öppna vistelsen den dagen.

## Rätta en vistelse

Minnet har inte alltid rätt. Välj **Ändra** på en vistelse för att ändra dess plats, dagen den **Anlände**, dagen den lämnade platsen, dess skäl eller dess anteckning. Lämna **Anlände** tomt när du inte känner till dagen.

Att rätta en vistelse ändrar bara den vistelsen. Vistelserna före och efter behåller sina datum, så rätta dem också om de har ändrats. En tidigare vistelse behåller alltid en dag då den lämnade platsen. Den öppna har ingen: flytta ägodelen för att avsluta den.

## Radera en vistelse

Välj **Radera** på en vistelse som registrerades av misstag. Dess period visas då som oregistrerad, och själva platsen finns kvar bland dina platser. Om du raderar den öppna vistelsen har ägodelen ingen nuvarande plats förrän du flyttar den.

:::warning
Att radera en vistelse går inte att ångra.
:::

Välj **Radera** igen för att bekräfta, eller **Behåll den** för att lämna den som den var. Att radera en ägodel raderar dess vistelser.

## En plats med en historik kan inte raderas

En plats som någon vistelse hänvisar till, den nuvarande eller en tidigare, kan inte raderas från dina platser, så att dina ägodelars historik aldrig går förlorad av misstag. Inställningarna anger hur många vistelser som finns där. Rätta eller radera de vistelserna först.

## Från API:et eller en assistent

Vistelser kan också listas, flyttas, rättas och raderas via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
