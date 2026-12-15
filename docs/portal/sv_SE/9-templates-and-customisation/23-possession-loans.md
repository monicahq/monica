---
id: customise.possession-loans
title: Registrera vem som har en ägodel
description: Registrera en ägodel som lånats ut till någon eller lånats in från någon, se vem som har den nu och markera den som återlämnad.
slug: registrera-vem-som-har-en-agodel
section: mallar-och-anpassning
last_updated: 2026-11-20
---

# Registrera vem som har en ägodel

Saker lämnar dina händer utan att byta ägare. En kamera går till en vän på semester, en tavla går till ett museum för en utställning, en borrmaskin kommer över från grannen över en helg. Avsnittet **Lån** för en av dina @doc(customise.possessions, "ägodelar") svarar på två frågor: vem har den nu, och när ska den tillbaka?

Ross lånade ut sitt keyboard till Phoebe den 2 maj, till en spelning, och hon lovade ha det tillbaka den 10:e. Det är ett lån: utlånat till Phoebe, aktivt, ska tillbaka den 10 maj.

Öppna en ägodel och välj **Lån** i listan över dess avsnitt. Siffran bredvid anger hur många lån den har.

## Lån och ägande

Ett lån ändrar aldrig vem som äger ägodelen, så det lägger inget till dess @doc(customise.possession-transactions, "transaktioner"). Det registrerar en person, en riktning och några dagar.

- **Utlånad** betyder att ägodelen lämnade dina händer. **Lånat in** betyder att den kom till dem från någon annan.
- Ett lån är **Planerat**, **Aktiv** eller **Återlämnad**. En ägodel har högst ett aktivt lån, eftersom den inte kan vara på två ställen samtidigt.
- Personen är en av dina kontakter i samma valv, så lånet visas också på deras sida.

## Se vem som har den

När ett lån är aktivt anger en panel överst i avsnittet vem som har haft ägodelen sedan när, och när den ska tillbaka. När förfallodagen har passerat anger den hur många dagar sedan det var. Utan ett aktivt lån säger avsnittet att den inte är utlånad till någon just nu.

**Alla lån** följer, det nyaste först, med hur många lån det finns och hur många av dem som lånades ut. Varje lån anger personen, en status, sin period, sitt syfte, och skicket den lämnade i, skicket den kom tillbaka i eller dess förfallodag, och eventuell deposition. Statusen visas som **Hos dem nu** för ett aktivt lån, **Försenad** när dess förfallodag har passerat, **Planerat** eller **Återlämnad**.

## Låna ut den till någon

::::steps
:::step title="Öppna formuläret"
Välj **Lägg till ett lån** i **Lån**.

::screenshot{label="Sidan Lån för Förlovningsringen, med knappen Lägg till ett lån och lånet till Rachel Green i listan som återlämnat" src="1-possessions.loans.index.webp"}
:::

:::step title="Ange åt vilket håll den går"
Välj **Utlånad** eller **Lånat in** under **Riktning**, och **Status**. Ett nytt lån börjar som aktivt.
:::

:::step title="Välj personen"
Skriv ett namn under **Kontakt** och välj personen bland dina kontakter i det här valvet. När ingen matchar väljer du **Skapa** för att skriva ner en ny kontakt tillsammans med lånet. Bara ett förnamn behövs. Resten av deras sida kan fyllas i senare.
:::

:::step title="Lägg till uppgifterna"
**Började** börjar på i dag. Lägg till dagen den **Ska vara tillbaka**, skicket den lämnade i, en deposition och dess valuta, och ett **Syfte** om de är värda att komma ihåg. En rad under formuläret summerar vad lånet registrerar.

::screenshot{label="Formuläret för lånet, ifyllt med lånet av förlovningsringen till Rachel Green, med datum, skick och syfte" src="2-possessions.loans.edit.webp"}
:::

:::step title="Spara lånet"
Välj **Lägg till lån**.
:::
::::

Ett lån nekas när ett annat lån av samma ägodel redan är aktivt. Markera det som återlämnat först.

## Markera det som återlämnat

När ägodelen kommer tillbaka väljer du **Markera som återlämnad** på panelen eller på lånet. Formuläret öppnas med status satt till **Återlämnad** och **Återlämnad den** satt till i dag. Lägg till skicket den kom tillbaka i och välj sedan **Spara ändringar**.

## Ta med det i proveniensen

Vissa lån hör till en ägodels historia: en tavla som visats på en utställning, en klocka som fotograferats för en bok. Kryssa i **Lägg till i provenienen** så registrerar lånet ett byte av innehav i @doc(customise.possession-provenance, "proveniensen") när det börjar och ett till när det slutar. Att redigera lånet håller båda i takt, och att kryssa ur rutan tar bort dem. Personliga lån kan lämnas utanför.

## Redigera eller radera ett lån

Välj **Redigera** på ett lån för att ändra något av det. Välj **Radera** på ett lån som registrerades av misstag.

:::warning
Att radera ett lån går inte att ångra. Dess provenienshändelser raderas med det.
:::

Välj **Radera** igen för att bekräfta, eller **Behåll den** för att lämna den som den var. Personen finns kvar bland dina kontakter. Att radera en ägodel raderar dess lån.

## På personens sida

Den som har haft eller lånat ut en av dina ägodelar får en panel **Lån** på sin sida, där varje lån leder till ägodelen. Att radera den kontakten behåller lånet, som då nämner en raderad kontakt. Att slå ihop två kontakter för samman deras lån, och att ångra sammanslagningen ger tillbaka dem.

## Från API:et eller en assistent

Lån kan också listas, registreras, ändras och raderas via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
