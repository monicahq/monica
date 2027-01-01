---
id: start.create-account
title: Skapa ditt konto
description: Registrera dig med en passnyckel eller ett lösenord, bekräfta din e-postadress och öppna det första valvet som Monica förbereder åt dig.
slug: skapa-ditt-konto
section: borja-har
last_updated: 2027-01-01
---

# Skapa ditt konto

Registrera dig, bekräfta din e-postadress och öppna valvet som Monica förbereder åt dig.

Ett konto rymmer en enda person: dig. Ingen annan ansluter till det, och allt du registrerar i det är ditt alldeles själv. Om någon annan vill använda Monica skapar den personen ett eget konto.

## Innan du börjar

Du behöver en e-postadress som du kan öppna nu. Monica skickar en länk dit, och du kan använda ditt konto först när du har följt den länken.

Gå till monicahq.com, eller till adressen för den instans du använder om någon driver Monica åt dig.

## Välj hur du ska logga in

Monica erbjuder två sätt att logga in, och formuläret börjar med ett lösenord.

- **En passnyckel.** Din enhet låser upp den med ditt fingeravtryck, ditt ansikte eller enhetens pinkod. Det finns inget att komma ihåg och inget att skriva. En passnyckel kräver en säker anslutning: om adressen inte börjar med `https` erbjuder formuläret bara ett lösenord.
- **Ett lösenord.** Formuläret säger under lösenordsfälten vad som krävs. På monicahq.com är det minst 12 tecken med stora och små bokstäver, en siffra och en symbol, och Monica vägrar ett lösenord som är känt från ett dataintrång.

Du kan lägga till det andra sättet senare, från **inställningar**, under **Säkerhet och åtkomst**.

## Fyll i formuläret

::::steps
:::step title="Öppna formuläret"
På inloggningsskärmen, under **Ny på Monica?**, välj **Skapa ett konto**.
:::

:::step title="Ange ditt namn och din e-postadress"
Fyll i **Förnamn**, **Efternamn** och **E-postadress**. Monica avvisar adresser från tjänster för tillfälliga e-postadresser, eftersom Monica behöver kunna nå dig senare.

::screenshot{label="Formuläret Skapa ditt konto, redo för en passnyckel" src="1-auth.register.new.webp"}
:::

:::step title="Välj ett lösenord eller en passnyckel"
Fyll i **Lösenord** och **Bekräfta lösenord**. Om du vill använda en passnyckel i stället för ett lösenord väljer du **Använd en passnyckel i stället**. Om du vill gå tillbaka till ett lösenord väljer du **Sätt ett lösenord i stället**.
:::

:::step title="Godkänn villkoren"
Kryssa i rutan som säger att du godkänner användarvillkoren och integritetspolicyn. Knappen nedanför förblir otillgänglig tills du har gjort det.
:::

:::step title="Skapa kontot"
Välj **Nästa steg: bekräfta din e-postadress**, eller **Skapa en passnyckel** om du valde en passnyckel.
:::
::::

Vissa instanser ber dig också göra en kort kontroll av att du är en människa innan knappen fungerar.

## Skapa din passnyckel

Om du valde en passnyckel säger nästa skärm **En sista sak** och ditt namn. Välj **Skapa en passnyckel** och låt din enhet be om ditt fingeravtryck, ditt ansikte eller din pinkod. När den säger att passnyckeln är skapad väljer du **Fortsätta**.

:::note
Om du avfärdar enhetens fråga finns ditt konto ändå, men bara en inloggningslänk som skickas med e-post når det. Välj **Skapa en passnyckel** igen, eller **Sätt ett lösenord i stället**.
:::

## Bekräfta din e-postadress

Monica visar nu **Bekräfta din e-postadress** och skickar ett e-postmeddelande med samma ämne.

::::steps
:::step title="Öppna e-postmeddelandet"
Öppna meddelandet från Monica. Om inget har kommit efter en minut, titta i skräppostmappen, och välj sedan **Skicka meddelandet igen** om det inte ligger där heller.
:::

:::step title="Följ länken"
Välj **Bekräfta min e-postadress** i meddelandet. Länken fungerar i en timme, från vilken webbläsare och enhet som helst.
:::

:::step title="Kontrollera bekräftelsen"
Monica öppnas och säger **Din e-postadress är bekräftad**.
:::
::::

Tills du bekräftar adressen visar Monica bekräftelseskärmen i stället för ditt konto. Om länken har slutat fungera loggar du in och väljer **Skicka meddelandet igen** för att få en ny.

## Läs välkomstbrevet

Första gången du kommer in visar Monica ett kort brev från oss. Läs det och välj sedan **Släpp in mig**. Det visas bara en gång.

## Upptäck ditt valv Privat

Du hamnar i ditt första valv, som Monica redan har skapat åt dig och gett namnet **Privat**. Ett valv är ett fack för en del av ditt liv, och varje person du registrerar finns i ett. @doc(concepts.model) förklarar valv närmare.

Dess översikt är tom tills vidare, och det är väntat: ingen finns i det ännu.

Guiden **Kom igång**, i hörnet på skärmen, listar åtta steg för att upptäcka Monica. Välj ett steg för att gå till skärmen där du gör det. Du kan när som helst minimera eller dölja guiden, och @doc(account.preferences, "visa den igen från dina inställningar").

:::note
Direkt efter att du har registrerat dig förbereder Monica dina andra mallar, dina relationstyper och dina aktivitetstyper i bakgrunden. Om ett formulär under den första minuten säger att det ännu inte finns något att välja, vänta en stund och öppna det igen.
:::

## Registrera dig med en annan tjänst

Om inloggningsskärmen erbjuder **Fortsätt med** GitHub, Google, Apple, Microsoft, Facebook eller en annan tjänst kan du använda det kontot i stället för formuläret. Första gången skapar Monica ditt konto utifrån det namn och den e-postadress som tjänsten delar, och ber dig sedan bekräfta adressen enligt beskrivningen ovan. Knapparna visas bara när instansen erbjuder dem.

## Nästa steg

Ditt konto är klart. Nu kan du @doc(start.first-contact, "registrera din första person").
