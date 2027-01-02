---
id: vaults.delete
title: Radera ett valv
description: Lär dig vad som försvinner när du raderar ett valv, vad du bör kontrollera först och stegen för att radera det permanent.
slug: radera-ett-valv
section: valv
last_updated: 2027-01-01
---

# Radera ett valv

Radera ett valv som du inte längre behöver, med allt i det.

:::warning
Att radera ett valv raderar varje kontakt och varje profil i det, med allt som skrivits om dem. Ingenting i Monica återställer ett valv, så det kan inte ångras.
:::

## Vad som följer med valvet

- **Varje kontakt i det**, med sina avsnitt, relationer, aktiviteter och påminnelser. Deras påminnelser upphör.
- **Varje profil i det**, till exempel dina husdjur.
- **Varje delningslänk till dess kontakter.** Den som har en av de länkarna kan inte längre öppna den.

Dina andra valv påverkas inte, och inte heller dina mallar, dina relationstyper och aktivitetstyper eller dina kontoinställningar.

## Innan du raderar det

Om du vill behålla någon kan du spara personen först. På personens sida öppnar du menyn bredvid **Redigera kontakt** och väljer **Exportera som vCard**. Det sparar en kontakt i taget som en fil som din telefon eller adressbok kan läsa.

## Radera valvet

::::steps
:::step title="Öppna valvets inställningar"
I valvets sidofält väljer du **Valvinställningar**.
:::

:::step title="Starta raderingen"
Under **Radera det här valvet** väljer du **Radera det här valvet**.

::screenshot{label="Panelen Radera det här valvet, som säger att allt som ligger i valvet raderas med det och att ingenting återställer ett valv" src="1-vaults.settings.index.webp"}
:::

:::step title="Läs bekräftelsen"
Monica frågar **Radera ”Jobb”?**, med namnet på ditt valv, och säger hur många kontakter som raderas med det.
:::

:::step title="Bekräfta"
Välj **Radera valvet**. För att avbryta väljer du **Behåll den**.
:::
::::

Monica säger **Valvet är raderat** och tar dig till ditt standardvalv, eller tillbaka till **Dina valv** om du har slagit på listan över valv.

## Om det var ditt standardvalv

När valvet du raderar är standard blir ett annat av dina valv standard, och nya poster hamnar där. Bekräftelsen säger det innan du väljer.

## Om knappen är nedtonad

Så länge listan över valv är avstängd, som den är för ett nytt konto, kan ditt standardvalv inte raderas, eftersom det är dit Monica tar dig när du loggar in. **Radera det här valvet** är nedtonad och säger det. Slå på **Visa listan över valv** under **Inställningar** och radera sedan valvet. @doc(account.preferences) förklarar inställningen.

## Om det var ditt enda valv

När listan över valv är på kan du radera ditt sista valv. Bekräftelsen varnar dig för att ditt konto då inte innehåller något. **Dina valv** säger **Inget valv än**, och **Skapa den första** startar ett nytt valv, som blir standard.

## Nästa steg

- @doc(vaults.create, "Skapa ett valv") för att börja om.
- Läs @doc(concepts.model) för hur valv hänger ihop med resten av Monica.
