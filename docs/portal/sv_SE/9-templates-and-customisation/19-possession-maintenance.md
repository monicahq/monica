---
id: customise.possession-maintenance
title: Registrera arbetet som gjorts på en ägodel
description: Registrera arbetet som gjorts på en ägodel, en post per jobb, och se när nästa är aktuellt.
slug: registrera-arbetet-som-gjorts-pa-en-agodel
section: mallar-och-anpassning
last_updated: 2026-11-20
---

# Registrera arbetet som gjorts på en ägodel

En underhållspost anger vilket arbete som gjorts på en av dina @doc(customise.possessions, "ägodelar"), av vem och när det bör göras igen. Varje post är ett jobb på ett exemplar: en inspektion, en rengöring, en reparation, en restaurering. Listan med poster är historiken över hur ägodelen har skötts.

Rachel Green låter en urmakare serva sin mormors klocka den 12 mars 2026 för 40 USD. Den lämnades in som **Sliten** och kom tillbaka som **Som ny**, och urmakaren vill se den igen om ett år. Rachel lägger till en underhållspost för det jobbet. När klockan lämnas in nästa år lägger hon till en till.

Öppna en ägodel och välj **Underhåll** i listan över dess avsnitt, mellan **Proveniens** och **Lån**. Siffran bredvid anger hur många poster den innehåller.

## Vad en post innehåller

- **Sort**: vilket slags jobb det var. Välj en av **Inspektion**, **Rengöring**, **Service**, **Reparation**, **Restaurering**, **Byte av del**, **Konservering** eller **Övrigt**. Varje sort har sin egen färg i listan.
- **Titel**: vad som gjordes, med några ord, till exempel `Årlig service` eller `Nytt armband`.
- **Utfört av**: personen eller verkstaden som gjorde jobbet, skrivet som text.
- **Utfört**: dagen jobbet gjordes. Den kan inte ligga i framtiden.
- **Kostnad** och **Valuta**: vad jobbet kostade. En kostnad behöver sin valuta, och den kan inte vara under noll.
- **Skick före** och **Skick efter**: det skick ägodelen var i före och efter jobbet. Tillsammans visar de vad jobbet förändrade.
- **Nästa förfallodag**: dagen då jobbet bör göras igen. Den kan inte ligga före dagen då jobbet gjordes.
- **Beskrivning**: vad som hittades och vad som gjordes, så utförligt du vill.

Skicken är de i ditt konto, listade i den ordning du gav dem i @doc(customise.possession-conditions, "Ägodelsskick"). Byt namn på ett skick där så visar varje post det nya namnet. Radera ett, så visar de poster som nämnde det **Inte registrerad** på den sidan.

Kostnaden sparas bara på posten. Den räknas inte med i ägodelens @doc(customise.possession-transactions, "transaktioner") eller i dess uppgivna värde, och räknas aldrig om till en annan valuta. Om du vill att pengarna ska visas bland transaktionerna registrerar du också en transaktion.

## Lägg till en post

::::steps
:::step title="Öppna formuläret"
Välj **Underhållspost** i **Underhåll**. Formuläret **Ny underhållspost** öppnas ovanför listan.

::screenshot{label="Sidan Underhåll för Förlovningsringen, med knappen Underhållspost och rengöringen och kontrollen av klorna i listan" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Ange vad som gjordes"
Välj en **Sort**, skriv en **Titel** och ange dagen det var **Utfört**.
:::

:::step title="Lägg till de uppgifter du har"
Fyll i **Utfört av**, **Kostnad** och dess **Valuta**, **Skick före** och **Skick efter**, dagen jobbet har **Nästa förfallodag**, och en **Beskrivning**, om du känner till dem.

::screenshot{label="Formuläret för underhållsposten, ifyllt med förlovningsringens rengöring och kontroll av klorna, med kostnad, skick och nästa förfallodag" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Spara den"
Välj **Lägg till post**. Posten läggs till i listan och siffran bredvid **Underhåll** följer med.
:::
::::

Sorten, titeln och dagen då det utfördes är obligatoriska. Allt annat kan lämnas tomt och läggas till senare.

## Läs listan

Det senaste jobbet kommer först. När två jobb gjordes samma dag kommer det du lade till sist först.

Varje post anger sin sort, sin titel, sin kostnad (eller **Ingen kostnad**), vem som utförde den, dagen den utfördes, skicket före och efter (till exempel **Sliten → Som ny**), dagen den är aktuell nästa gång (eller **Inte schemalagd**) och sin beskrivning.

## När ett jobb är försenat

Den senaste posten får märket **Försenad** när dess nästa förfallodag har passerat. En förfallodag som är i dag är inte försenad förrän i morgon.

Bara den senaste posten kan vara försenad. Ett senare jobb ersätter schemat för ett tidigare: om klockan skulle servas i februari och Rachel lät serva den i mars spelar februaridatumet ingen roll längre, och bara det datum som sattes i mars räknas.

## Rätta eller radera en

Varje jobb är en egen post. När arbetet görs igen lägger du till en ny post i stället för att redigera den gamla, så att historiken förblir hel.

För att rätta ett misstag väljer du **Redigera** på posten. Formuläret **Redigera underhållspost** öppnas ifyllt. Ändra det du behöver och välj **Spara ändringar**. Listans ordning och märket **Försenad** följer ändringen.

:::warning
Att radera en post går inte att ångra, och underhållshistoriken förlorar det jobbet.
:::

Välj **Radera**, läs varningen och välj sedan **Radera** igen, eller **Behåll den** för att lämna den som den var. Att radera en ägodel raderar dess underhållsposter.

## Vad som inte finns än

Dokument, till exempel en faktura eller ett intyg från verkstaden, kan inte fästas på en underhållspost än. Skriv in det som är viktigt i dem i beskrivningen så länge.

## Från API:et eller en assistent

Underhållsposter kan också listas, läggas till, ändras och raderas via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
