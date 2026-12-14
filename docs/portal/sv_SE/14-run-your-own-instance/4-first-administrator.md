---
id: admin.first-administrator
title: Gör dig själv till administratör
description: Utse den första administratören av din instans från kommandoraden och ge sedan administratörsåtkomst till andra eller återkalla den från administratörsytan.
slug: gor-dig-sjalv-till-administrator
section: kora-din-egen-instans
last_updated: 2026-12-05
---

# Gör dig själv till administratör

En ny instans har ingen administratör. Den här sidan visar hur du utser den första från kommandoraden, och hur du därefter ger samma åtkomst till någon annan eller tar tillbaka den.

*För operatörer av en egen driftad instans.*

## Varför du behöver ett kommando

Ingen blir administratör genom att registrera sig, inte ens den första som skapar ett konto. Tills du kör kommandot nedan svarar @doc(admin.overview, "administratörsytan") ”Hittades ej” till alla.

Kommandot fungerar bara på ett konto som redan finns, så du skapar ditt först, på samma sätt som alla andra.

:::note
Det enda undantaget är exempelkontot. När databasen fylls med exempeldata på en instans som inte är i produktion skapas Monica Geller, och hon görs till administratör.
:::

## Utse den första administratören

::::steps
:::step title="Skapa ditt konto"
Öppna din instans i en webbläsare och registrera dig. @doc(start.create-account) leder dig igenom det.
:::

:::step title="Kör kommandot"
Kör kommandot på servern, från mappen där Monica är installerad, med den adress som du registrerade dig med:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` är det enda alternativet. Versaler i adressen spelar ingen roll.
:::

:::step title="Öppna administratörsytan"
Ladda om Monica i webbläsaren. En knapp **Administratörsytan** finns nu i den övre listen, bredvid **Kontoinställningar**. Välj den.
:::
::::

När det fungerade svarar kommandot med ditt namn:

```
Monica Geller now administers this instance.
```

Det vägrar i två fall och ändrar ingenting i något av dem:

| Kommandot svarar | Vad det betyder |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Inget konto har den adressen. Kontrollera stavningen, eller registrera dig först. |
| `Monica Geller already administers this instance.` | Den personen är redan administratör. |

## Ge administratörsåtkomst till någon annan

När du väl är inne behöver du inte längre kommandoraden. Personen måste redan ha ett konto på din instans, eftersom ingen bjuds in utifrån till administratörsytan.

::::steps
:::step title="Öppna listan över administratörer"
Välj **Administratörer** i administratörsytan.
:::

:::step title="Starta beviljandet"
Under **Lägg till en administratör** väljer du **Ge administratörsåtkomst**.
:::

:::step title="Ange personen"
Skriv adressen till deras konto i **Deras adress** och välj sedan **Ge den**.
:::
::::

De ser knappen **Administratörsytan** från sin nästa sida. Listan visar vem som gav åtkomsten och när. För den första administratören står det ”utsedd från konsolen”.

Innan du ger åtkomsten bör du veta vad du ger. En administratör kan slå upp vilket konto som helst, inaktivera eller radera det och ändra hur hela instansen beter sig. De kan inte se vad som finns inne i ett valv. @doc(admin.overview) beskriver gränserna.

Om adressen inte tillhör någon svarar formuläret ”Ingen på den här instansen använder den adressen.”

## Ta bort administratörsåtkomst

:::warning
Att återkalla åtkomst gäller direkt. Personen förlorar varje skärm i administratörsytan, även en som redan är öppen.
:::

Välj **Återkalla** bredvid personen på skärmen **Administratörer** och sedan **Återkalla den**. Personens eget konto och allt i det förblir som det var. Du kan ge åtkomsten igen senare.

Två regler hindrar en instans från att förlora sin sista administratör:

- Du kan inte återkalla din egen åtkomst. Din rad säger **Det här är du** och har ingen knapp. En annan administratör måste göra det.
- Så länge bara en administratör finns i listan visar ingen någon knapp **Återkalla**, och skärmen säger: ”Det finns en administratör på den här instansen, så åtkomsten kan inte återkallas från någon. Ge den till en andra person först.”

Om du någon gång förlorar åtkomsten till det enda administratörskontot kör du kommandot igen för ett annat konto.

## När en administratör är inaktiverad

En administratör vars konto har inaktiverats (se @doc(admin.accounts)) kan inte logga in och kan därför inte nå administratörsytan. De finns kvar i listan **Administratörer**, markerade **Kan inte logga in**. Deras åtkomst är sparad, inte återkallad: den fungerar igen så fort deras konto återaktiveras.

Du kan inte heller inaktivera ditt eget konto, av samma skäl.

Läs sedan @doc(admin.overview) för att se vad varje område gör och gå därefter igenom @doc(admin.configuration, "instansinställningarna").
