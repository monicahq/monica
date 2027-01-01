---
id: account.preferences
title: Välj ditt språk, dina format och din tidszon
description: Ställ in språket, tids- och datumformaten, talavgränsarna, tidszonen, listan över valv och Kom igång-guiden som Monica använder för dig på alla enheter.
slug: installningar
section: ditt-konto-och-din-sakerhet
last_updated: 2027-01-01
---

# Välj ditt språk, dina format och din tidszon

Öppna dina inställningar och välj **Inställningar**. Varje alternativ sparas så fort du väljer det och följer med till alla enheter du loggar in från.

::screenshot{label="Skärmen Inställningar, med Språk, Tidsformat, Datumformat, Talformat, Länkar och tidszonsväljaren" src="1-settings.preferences.index.webp"}

## Språk och format

- **Språk** är språket Monica visas på. Monica talar 33 språk. Namnen på dina kontakter sorteras också som det språket sorterar dem.
- **Tidsformat** är **24-timmars**, som i 14:00, eller **12-timmars**, som i 2:00 PM.
- **Datumformat** avgör ordningen på dag, månad och år. Listan visar varje val som ett exempeldatum, till exempel 21/09/2026. Det första följer ditt språks vanliga ordning.
- **Talformat** avgör avgränsarna i ett tal. Listan visar varje val som ett exempel, till exempel 1,234.56. Det första följer ditt språk.
- **Länkar** avgör vad adressen till ett valv eller en person skrivs med: **Läsbara namn**, till exempel `/vaults/personal/contacts/rachel-green`, eller **Identifierare**, en sträng av bokstäver och siffror som aldrig ändras med ett namn. Adresser du redan har sparat fortsätter fungera i båda fallen.

Raden längst ned i avsnittet visar tiden och datumet så som Monica kommer att skriva dem.

## Gravatar

Gravatar, på gravatar.com, är en gratistjänst där människor kopplar en bild till sin e-postadress. Många webbplatser använder den för att visa ett ansikte bredvid ett namn. Om Rachel Green har en Gravatar för `rachel@friends.example` kan alla webbplatser som känner till den adressen visa hennes bild.

Slå på **Använd Gravatar för kontakter utan foto** för att låta Monica göra detsamma. En person du inte har gett något foto visas då med bilden personen har valt på Gravatar, i stället för sina initialer, överallt där Monica visar personen: i listor, på personens sida, i sökningen och på översikten. Monica provar personens e-postadresser i den ordning sidan visar dem och använder den första som har en bild. En person utan Gravatar behåller sina initialer.

Inställningen är avstängd tills du slår på den. Ett foto du laddar upp kommer alltid först, så att slå på den ersätter aldrig en bild du har valt.

### Vad Gravatar får veta

Monica frågar Gravatar åt dig, från sin egen server, aldrig från din webbläsare. Gravatar får en förvrängd form av e-postadressen, som den inte kan göra om till adressen igen. Den får aldrig själva adressen, personens namn, ditt namn eller din IP-adress, och den får aldrig veta att förfrågan kom från dig.

Monica sparar bilden den får i upp till en vecka, så Gravatar tillfrågas sällan. Bilden visas bara: den sparas inte som personens foto, och den ingår inte i en export eller i det som din telefon synkroniserar.

:::note
En e-postadress som är markerad som känslig skickas aldrig till Gravatar.
:::

## Tidszon

Sök efter staden du befinner dig i, eller dess land, och välj den i listan. Du kan också klicka på kartan eller välja **Använd min enhet** för att ta tidszonen som din webbläsare rapporterar.

Din tidszon avgör hur datum och tider skrivs för dig. Den flyttar inte de påminnelser du redan har ställt in: var och en behåller tidszonen den skapades med, som @doc(reminders.how-they-work) förklarar.

## Listan över valv

Att logga in, klicka på logotypen och lämna inställningarna tar dig direkt till ditt standardvalv. För att öppna ett annat valv, använd valvväxlaren högst upp på skärmen, som också erbjuder **Nytt valv**.

Om du har flera valv och hellre vill välja ett varje gång går du till **Valv** och slår på **Visa listan över valv**. Då visar Monica i stället **Dina valv** på de ställena, med ett kort för varje valv.

Listan är avstängd för ett nytt konto. Om du skapade ditt konto före januari 2027 förblir den på tills du stänger av den.

Så länge listan är avstängd kan ditt standardvalv inte raderas, eftersom det är dit Monica tar dig. Dess knapp **Radera det här valvet** är nedtonad och säger varför. För att radera det, slå först på **Visa listan över valv** igen. Dina andra valv kan fortfarande raderas. @doc(vaults.delete) förklarar vad som tas bort när ett valv raderas.

Om du inte har något valv alls visar Monica ändå **Dina valv**, så att du kan skapa ditt första.

## Kom igång-guiden

Guiden är en liten panel i hörnet på varje skärm. Den listar åtta steg, från att lägga till din första kontakt till att anpassa en kontaktmall. Varje steg leder till skärmen där du gör det, och bockas av så snart du har gjort det, i valfri ordning och från vilken skärm som helst.

Välj **Minimera guiden** för att minska den till rubriken och dina framsteg, eller **Dölj guiden** för att ta bort den. För att få tillbaka den slår du på **Visa Kom igång-guiden** under **Kom igång-guide**.

Dina framsteg sparas medan guiden är dold, och det du gör under tiden räknas ändå. Att radera en post senare ångrar inte dess steg.

Guiden är på för ett nytt konto. Om du skapade ditt konto före januari 2027 är den avstängd tills du slår på den. Monica bockar då av de steg som hon kan se att du redan har gjort.

## Språket på inloggningsskärmen

Språket du väljer på inloggningsskärmen gäller den skärmen och resten av det besöket, och går före det som är sparat här. För att ändra det för gott, ändra det här.
