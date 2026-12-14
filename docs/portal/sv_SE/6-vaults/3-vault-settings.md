---
id: vaults.settings
title: Ändra ett valvs namn, färg, standardmall och avsnitt
description: Byt namn på ett valv, ändra dess färg och beskrivning, välj mallen som nya kontakter i det utgår från och välj vilka avsnitt det visar.
slug: valvinstallningar
section: valv
last_updated: 2026-11-25
---

# Ändra ett valvs namn, färg, standardmall och avsnitt

Varje valv har sina egna inställningar: vad det heter, dess färg, mallen som nya kontakter i det utgår från och vilka avsnitt det visar.

Dessa inställningar finns under fliken **Allmänt**. Fliken **Papperskorg** bredvid innehåller det du raderade från valvet: @doc(vaults.trash) förklarar den.

För att öppna dem går du till valvet och väljer **Valvinställningar** i dess sidofält.

::screenshot{label="Skärmen Valvinställningar för valvet Privat, med Vad det här valvet heter, Vad en ny kontakt utgår från, Vad det här valvet visar och Radera det här valvet" src="1-vaults.settings.index.webp"}

## Byt namn eller ändra färg

::::steps
:::step title="Ändra uppgifterna"
Under **Vad det här valvet heter** ändrar du **Namn**, **Beskrivning** eller **Färg**.
:::

:::step title="Spara"
Välj **Spara ändringar** under den panelen.
:::
::::

Monica säger **Valvet är sparat**. Det nya namnet och den nya färgen syns direkt i valvväljaren och under **Dina valv**. Inget inuti valvet ändras.

## Välj vad en ny kontakt utgår från

En mall avgör vilka flikar, avsnitt och fält en kontakts sida innehåller. Varje valv har en standardmall för nya kontakter, och **Lägg till någon** använder den om du inte väljer en annan i formuläret. @doc(concepts.model) förklarar mallar.

::::steps
:::step title="Välj mallen"
Under **Vad en ny kontakt utgår från** öppnar du **Standardmall**. Listan grupperar de publicerade versionerna av var och en av dina kontaktmallar och markerar den nyaste **(senaste)**.
:::

:::step title="Spara"
Välj **Spara ändringar** under den panelen.
:::
::::

Monica säger **Mallen är sparad**. Bara kontakter som du lägger till från och med nu utgår från den: kontakter som redan finns i valvet behåller mallen de skrevs på. För att flytta en av dem till en annan version, se @doc(contacts.edit).

Bara publicerade versioner visas i listan. Ett utkast som du fortfarande arbetar på erbjuds inte förrän du publicerar det.

Om du raderar en mall som ett valv använder som standard blir valvet utan någon. Formuläret för en ny kontakt säger då **Det här valvet har ingen mall för nya kontakter att utgå från** tills du väljer en annan standard här.

## Välj vilka avsnitt valvet visar

Ett valvs sidofält har tre avsnitt under **Översikt**, **Påminnelser** och **Valvinställningar**:

| Avsnitt | Vad det innehåller |
| --- | --- |
| **Personer** | Valvets kontakter, de slags poster du själv uppfann och dess grupper |
| **Saker** | Valvets ägodelar. Det visas först när ditt konto har en ägodelstyp |
| **Kunskap** | Valvets anteckningar och listor |

Om du aldrig använder ett av dem i det här valvet kan du dölja det.

::::steps
:::step title="Slå om reglagen"
Under **Vad det här valvet visar** stänger du av varje avsnitt som du inte använder. Ordet bredvid varje reglage säger **Visad** eller **Dold**.
:::

:::step title="Spara"
Välj **Spara ändringar** under den panelen.
:::
::::

Monica säger **Valvet är sparat**. De dolda avsnitten lämnar sidofältet i det här valvet, och ett dolt avsnitt **Personer** lämnar också sökningen: personerna i det här valvet hittas inte från dess sökning, inte heller när du söker i alla valv. Sidofälten i dina andra valv påverkas inte.

Att dölja ett avsnitt raderar ingenting, och det är aldrig ett sätt att hålla något privat:

- En kontakt, en ägodel eller en anteckning öppnas fortfarande från en länk, en påminnelse eller ett bokmärke.
- API:et och assistenterna du ansluter läser och ändrar fortfarande allt i avsnittet.
- Att slå på reglaget igen och spara ger tillbaka avsnittet som det var.

## Nästa steg

- @doc(vaults.delete, "Radera ett valv") som du inte längre behöver.
- @doc(contacts.add, "Lägg till en person") med den nya standarden.
