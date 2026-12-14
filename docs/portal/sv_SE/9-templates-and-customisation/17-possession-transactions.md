---
id: customise.possession-transactions
title: Registrera vad som bytt ägare
description: Registrera varje gång pengar eller ägande bytte händer för en ägodel, och se hur dess förvärv läses från dem.
slug: registrera-vad-som-bytt-agare
section: mallar-och-anpassning
last_updated: 2026-11-20
---

# Registrera vad som bytt ägare

En transaktion är ett ögonblick då pengar eller ägande bytte händer för en av dina @doc(customise.possessions, "ägodelar"): dagen du köpte den, frakten du betalade, arvet som förde den till dig, försäljningen som tog bort den.

Monica Geller köpte en köksmaskin för 299 USD plus 24 USD i skatt, betalade 15 USD för att få den fraktad och betalade senare 40 USD för en reparation. Registrerat som transaktioner berättar ägodelens sida när hon fick den, vad den kostade henne och vad den har kostat sedan dess.

Öppna en ägodel och välj **Transaktioner** i listan över dess avsnitt. Siffran bredvid anger hur många den innehåller.

## Varför det spelar roll

Det första köpet, bytet, den mottagna gåvan eller arvet är ägodelens **förvärv**. Överst i avsnittet läses det tillbaka:

- **Förvärvad**: dagen, och hur och från vem.
- **Förvärvspris**: summan av den transaktionen, i dess valuta.
- **Kostnader sedan förvärvet**: de avgifter, skatter, frakt och andra pengar som spenderats från den dagen, minus eventuell återbetalning.

Ingenting kopieras till själva ägodelen, så att rätta transaktionen rättar alla tre. Ägodelens **Översikt** läser sina rader **Förvärvad** och **Från** från samma transaktion.

Belopp räknas aldrig om. Kostnader i en annan valuta än förvärvet lämnas utanför **Kostnader sedan förvärvet**, och raden under anger hur många som lämnades utanför.

## Registrera en transaktion

::::steps
:::step title="Öppna formuläret"
Välj **Lägg till en transaktion** i **Transaktioner**.

::screenshot{label="Sidan Transaktioner för Förlovningsringen, med knappen Lägg till en transaktion och köpet hos Tiffany i listan" src="1-possessions.transactions.index.webp"}
:::

:::step title="Ange vad som hände"
Välj en **Sort**. Köp, försäljning, byte, mottagen gåva, given gåva och arv ändrar vem som äger den. Återbetalning, avgift, skatt, frakt och övrigt flyttar bara pengar. Nästa fält tar ett namn som passar, till exempel **Säljare** för ett köp.
:::

:::step title="Fyll i beloppen"
Fyll i det **Belopp**, den **Skatt**, de **Avgifter** och den **Frakt** du känner till, och välj den **Valuta** de är i. Raden nedanför summerar dem medan du skriver. Fyll i **Summa** bara när den verkliga summan skiljer sig från den summeringen.
:::

:::step title="Spara den"
Lägg till ett datum, ett referensnummer, en länk där den kan kontrolleras eller en anteckning om du vill, och välj sedan **Lägg till transaktion**.
:::
::::

Bara sorten är obligatorisk, och en valuta när du anger ett belopp. Ett arv som du minns utan datum eller pris är ändå värt att registrera: det visas som **Okänt datum** och räknas som det äldsta.

## Läs listan

Listan visar den nyaste transaktionen först. **Ägarbyten** visar köp, försäljningar, gåvor, byten och arv, och **Alla transaktioner** lägger till avgifter, skatter, frakt och återbetalningar. Varje transaktion anger sin summa och hur den kom fram, sina fyra belopp, sin anteckning, sin referens och länk, samt när den lades till och senast ändrades. Förvärvet har märket **Förvärv**.

## Spara fakturan eller kvittot

Välj en fil under **Faktura eller kvitto** medan du lägger till en transaktion, eller under **Fäst en faktura eller ett kvitto** på en transaktion som redan är registrerad, och välj sedan **Fästa**. Varje dokument visar sitt namn, sin sort och sin storlek, och öppnas när du väljer det. Ett dokument räknas mot lagringsutrymmet i ditt konto.

För att ta bort ett väljer du **Ta bort** bredvid det och bekräftar. Att radera en transaktion tar bort dess dokument.

## Rätta eller radera en

Välj **Redigera** på en transaktion för att öppna den i formuläret, ändra det du behöver och välj **Spara ändringar**.

:::warning
Att radera en transaktion går inte att ångra. När det var förvärvet tar det näst tidigaste köpet, bytet, den mottagna gåvan eller arvet dess plats, och varningen nämner det innan du bekräftar.
:::

Välj **Radera**, läs varningen och välj sedan **Radera** igen, eller **Behåll den** för att lämna den som den var. Att radera en ägodel raderar dess transaktioner. En @doc(customise.possession-provenance, "provenienshändelse") som är länkad till en raderad transaktion finns kvar, utan länken.

## Ägodelar som registrerades före transaktioner

En ägodel som tidigare registrerats som köpt, en gåva, ärvd eller tillverkad innehåller nu en transaktion som säger det, på det datum den hade, med namnet på den den kom från. Den har inga belopp, eftersom inga registrerades: redigera den för att lägga till priset.

## Från API:et eller en assistent

Transaktioner kan också listas, registreras, ändras och raderas, och deras dokument kan fästas och tas bort, via [API-referensen](/docs/api) och av en assistent som är ansluten enligt [MCP-guiden](/docs/mcp).
