---
id: customise.possession-insurance
title: Registrera hur en ägodel är försäkrad
description: Registrera vem som försäkrar en ägodel, för hur mycket och till när, en post per försäkringsperiod.
slug: registrera-hur-en-agodel-ar-forsakrad
section: mallar-och-anpassning
last_updated: 2026-11-20
---

# Registrera hur en ägodel är försäkrad

En försäkringspost anger vem som försäkrar en av dina @doc(customise.possessions, "ägodelar"), för hur mycket och till när. Varje post gäller en försäkringsperiod, så listan med poster är historiken över hur ägodelen har varit försäkrad.

Monica Geller försäkrar sin mormors ring med sin hemförsäkring för 1 900 USD, individuellt angiven, till den 1 januari 2027. När försäkringen förnyas till ett nytt värde lägger hon till en ny post och markerar den gamla som utgången.

Öppna en ägodel och välj **Försäkring** i listan över dess avsnitt, direkt under **Transaktioner**. Siffran bredvid anger hur många poster den innehåller.

## Varför det spelar roll

Överst i avsnittet läses skyddet tillbaka:

- **Försäkrad just nu**: den aktiva postens försäkringsvärde, försäkringsbolaget, och om ägodelen är individuellt angiven eller ingår i hemmets lösöre i allmänhet.
- **Nuvarande uppskattat värde**: ägodelens senaste @doc(customise.possession-valuations, "värdering"), eller dess uppgivna värde så länge den saknar värdering, och hur det förhåller sig till försäkringsvärdet.
- **Nästa förnyelse**: dagen då den aktiva posten slutar eller förnyas, och hur långt bort den är.

När ägodelen är försäkrad för mindre än det värdet säger en varning hur mycket och föreslår att du ber försäkringsbolaget uppdatera försäkringsvärdet före förnyelsen. De två värdena jämförs bara när de är i samma valuta. Ingenting räknas någonsin om.

Ägodelens **Översikt** läser sin rad **Försäkrad** från samma post.

## Lägg till en post

::::steps
:::step title="Öppna formuläret"
Välj **Lägg till en försäkringspost** i **Försäkring**.

::screenshot{label="Sidan Försäkring för Förlovningsringen, med knappen Lägg till en försäkringspost och Chubb-försäkringen i listan" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Ange försäkringsbolag och status"
Skriv **Försäkringsbolag** och välj en **Status**: aktiv, väntande, utgången eller avbruten. Statusen är den du väljer. Den ändras inte av sig själv när slutdatumet har passerat.
:::

:::step title="Fyll i värdet och datumen"
Fyll i **Försäkringsvärde** och dess **Valuta**, och **Självrisk** om det finns någon. Lägg till dagen då perioden **Börjar** och dagen då den **Slutar eller förnyas**, eller lämna slutdatumet tomt för en försäkring utan slutdatum.

::screenshot{label="Formuläret för försäkringsposten, ifyllt med förlovningsringens Chubb-försäkring, dess försäkringsvärde, valuta, självrisk och startdatum" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Spara den"
Kryssa i **Individuellt angiven i försäkringen** när försäkringen nämner den här ägodelen. Lägg till ett försäkringsnummer, vad den täcker, vem du ska ringa hos försäkringsbolaget eller en anteckning om du vill, och välj sedan **Lägg till post**.
:::
::::

Försäkringsbolaget, statusen och försäkringsvärdet med dess valuta är obligatoriska.

## Läs listan

Aktiva poster kommer först, sedan väntande, utgångna och avbrutna, med den senaste starten först inom varje grupp. Varje post anger sitt försäkringsbolag och sin status, vad den täcker, sitt försäkringsvärde, sitt försäkringsnummer, sin period, sin självrisk, om den är individuellt angiven, vem du ska ringa, sin anteckning, och när den lades till och senast ändrades.

## Rätta eller radera en

När en försäkring förnyas med ett nytt försäkringsvärde, eller du byter försäkringsbolag, lägger du till en ny post i stället för att redigera den gamla. Välj **Redigera** för att rätta ett misstag i en post, ändra det du behöver och välj **Spara ändringar**. De andra posterna berörs inte.

:::warning
Att radera en post går inte att ångra, och historiken över skyddet förlorar den försäkringsperioden.
:::

Välj **Radera**, läs varningen och välj sedan **Radera** igen, eller **Behåll den** för att lämna den som den var. Att radera en ägodel raderar dess försäkringsposter.

## Från API:et eller en assistent

Försäkringsposter kan också listas, läggas till, ändras och raderas via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
