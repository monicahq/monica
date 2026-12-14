---
id: troubleshoot.cannot-sign-in
title: Jag kan inte logga in
description: Para ihop meddelandet Monica visar när inloggningen misslyckas med dess orsak och följ stegen för att komma in i ditt konto igen.
slug: jag-kan-inte-logga-in
section: felsokning
last_updated: 2026-09-29
---

# Jag kan inte logga in

Hitta meddelandet Monica visar, eller det du ser, nedan.

## De här uppgifterna stämmer inte med våra register.

Monica visar det här för ett felaktigt lösenord, en adress den inte känner till och ett konto som inte kan användas. Den säger samma sak i varje fall, så att ingen kan ta reda på vilka adresser som har ett konto.

1. Kontrollera adressen efter stavfel, och att det är den du registrerade dig med.
2. Skriv lösenordet igen och se upp för caps lock.
3. Om du fortfarande inte kommer in kan du @doc(signin.magic-link, "be om en inloggningslänk") eller @doc(signin.forgot-password, "välja ett nytt lösenord").
4. Om inget av e-postmeddelandena kommer fram kan ditt konto ha blivit avstängt av den som driver din Monica. Fråga dem. På monicahq.com kontaktar du oss.

## För många inloggningsförsök. Försök igen om … sekunder.

Efter fem felaktiga försök för samma adress från samma plats gör Monica en paus. Vänta den tid som visas och försök sedan igen, eller be om en inloggningslänk i stället.

## Den länken fungerar inte längre. Be om en ny.

En inloggningslänk fungerar en gång, under några minuter, och en lösenordslänk i en timme. Be om en ny och öppna det senaste e-postmeddelandet. Att öppna ett äldre efter att du bett om en ny fungerar inte.

## Koden stämmer inte.

På skärmen **Ett steg till**:

- Kontrollera att du läser koden för Monica i din autentiseringsapp, och att den inte just har bytts.
- Kontrollera att telefonens klocka ställs in automatiskt. En klocka som går en minut fel ger felaktiga koder.
- Om du förlorade telefonen skriver du in en av dina återställningskoder i stället. Se @doc(security.recovery-codes).

Om du varken har telefonen eller en återställningskod ber du den som driver din Monica om hjälp. På monicahq.com kontaktar du oss.

## Det tog för lång tid. Logga in igen.

Kodsteget väntade för länge. Börja om från inloggningsskärmen.

## Det finns ingen knapp för passnyckel, eller den säger att passnycklar kräver en säker anslutning

Passnycklar fungerar bara över en säker anslutning, en adress som börjar med `https`, och i en webbläsare som stöder dem. Logga in på ett annat sätt och fråga den som driver din Monica om den säkra anslutningen.

## Knappen Fortsätt med Google saknas

Bara de tjänster din Monica erbjuder visas. Om du registrerade dig med en och den har försvunnit har den som driver din Monica slutat erbjuda den. @doc(signin.forgot-password, "Välj ett lösenord") med e-postadressen till ditt konto, eller be om en inloggningslänk.

## Ett konto använder redan den e-postadressen.

Du försökte logga in med en tjänst vars adress redan har ett konto. Logga in som du brukar och anslut sedan tjänsten från dina säkerhetsinställningar, som @doc(signin.provider) visar.

## Jag loggas ut direkt

Om du loggar in och hamnar tillbaka på inloggningsskärmen kan ditt konto ha blivit avstängt. Fråga den som driver din Monica. På monicahq.com kontaktar du oss.
