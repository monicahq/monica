---
id: security.password
title: Ändra, sätt eller ta bort ditt lösenord
description: Ändra ditt lösenord när du känner till det, sätt ett om ditt konto saknar lösenord, eller ta bort det och lita på andra sätt att logga in.
slug: ditt-losenord
section: ditt-konto-och-din-sakerhet
last_updated: 2026-12-20
---

# Ändra, sätt eller ta bort ditt lösenord

Öppna dina inställningar och välj **Säkerhet och åtkomst**. Under **Inloggning**, öppna **Lösenord**. Där syns vad som gäller för ditt konto: ett formulär för att ändra det, ett formulär för att sätta ett, eller ett sätt att ta bort det. Varje ändring ber dig först bekräfta att det är du, med ditt lösenord, en passnyckel eller en länk som Monica skickar e-post till dig, och därefter låter Monica dig vara i tre timmar som standard.

Välj ett som du inte använder någon annanstans. Ett långt lösenord är bättre än ett krångligt.

## Ändra ditt lösenord

::::steps
:::step title="Ange det nuvarande"
Skriv det i **Nuvarande lösenord**.

::screenshot{label="Avsnittet Lösenord i säkerhetsinställningarna, med fält för nuvarande, nytt och bekräftat lösenord och en knapp Spara" src="1-settings.security.index.webp"}
:::

:::step title="Ange det nya"
Skriv det i **Nytt lösenord** och igen i **Bekräfta nytt lösenord**. Det måste vara minst 12 tecken, med stora och små bokstäver, en siffra och en symbol, och det får inte vara ett som är känt från ett dataläckage.
:::

:::step title="Spara"
Välj **Spara**.
:::
::::

Monica säger **Ditt lösenord är ändrat.** Du förblir inloggad, och det nya lösenordet är det du skriver nästa gång. Monica skickar e-post till dig med ämnet **Ditt Monica-lösenord ändrades**. **Senast ändrad** under formuläret säger när du senast ändrade det.

Att ändra lösenordet loggar ut dig i alla andra webbläsare där du var inloggad. Anslutna appar och API-nycklar fortsätter att fungera.

Om du har glömt det nuvarande lösenordet, följ i stället @doc(signin.forgot-password).

## Sätt ett lösenord

Ett konto som skapades med en extern tjänst eller en passnyckel har inget lösenord. Raden **Lösenord** säger då **Inte angett**, och när den öppnas **Det här kontot har inget lösenord.** För att lägga till ett, skriv det i **Nytt lösenord** och **Bekräfta nytt lösenord**, enligt samma regler, och välj **Sätt ett lösenord**.

Monica säger **Ditt lösenord är satt.** och skickar e-post till dig med ämnet **Ett lösenord sattes på ditt Monica-konto**.

## Ta bort ditt lösenord

Ett lösenord är det enda någon kan nätfiska från dig. Om du loggar in med en passnyckel, eller med en extern tjänst, kan du klara dig utan.

::::steps
:::step title="Börja"
Välj **Ta bort lösenordet**.
:::

:::step title="Bekräfta"
Läs varningen och välj **Ta bort lösenordet** igen. För att avbryta, välj **Behåll mitt lösenord**.
:::
::::

Monica säger **Ditt lösenord är borttaget.** och skickar e-post till dig med ämnet **Ditt Monica-lösenord togs bort**. Dina passnycklar, en ansluten tjänst och en länk som skickas till din e-postadress loggar fortfarande in dig. Du kan sätta ett lösenord igen när som helst.

Alternativet visas bara när ditt konto har ett annat sätt in. Annars nekar Monica, till exempel: **Lägg till en passnyckel först. Att ta bort lösenordet utan en sådan skulle bara lämna kvar en länk skickad via e-post.**
