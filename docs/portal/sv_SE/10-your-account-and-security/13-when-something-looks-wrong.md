---
id: security.suspicious-activity
title: Ett e-postmeddelande säger att någon har loggat in
description: Hitta ämnet på ett säkerhetsmeddelande via e-post från Monica, lär dig vad det betyder och se vad du ska göra om inloggningen inte var du.
slug: nar-nagot-ser-fel-ut
section: ditt-konto-och-din-sakerhet
last_updated: 2026-10-29
---

# Ett e-postmeddelande säger att någon har loggat in

Monica skickar e-post till dig när något händer med vägen in till ditt konto. Oftast var det du. Den här sidan hjälper dig se skillnad och säger vad du ska göra när det inte var du. Hitta ämnet för e-postmeddelandet du fick nedan.

## Misslyckat inloggningsförsök på ditt Monica-konto

Någon skrev din adress och fel lösenord. Om det var du kan du bortse från det. Om inte, vet någon din adress och gissar: @doc(security.password, "ändra ditt lösenord") till ett som du inte använder någon annanstans, och @doc(security.two-factor, "slå på tvåfaktorsautentisering").

## Du loggade in på Monica utan lösenord

Någon använde en inloggningslänk som skickades till din adress. Om det inte var du kan den som gjorde det ha åtkomst till din brevlåda. Säkra först ditt e-postkonto och ändra sedan ditt Monica-lösenord.

## Du loggade in på Monica med en passnyckel

En passnyckel loggade in. Om det inte var du, ta bort passnycklarna du inte känner igen, som @doc(security.passkeys) visar, och ändra ditt lösenord.

## Du loggade in på Monica med Google

Tjänstens namn varierar: GitHub, Google, Apple, Microsoft, Facebook eller en annan tjänst som din Monica erbjuder. Om det inte var du, säkra ditt konto hos den tjänsten och koppla sedan bort den från Monica, som @doc(signin.provider) visar.

## En inloggning från en ny plats på ditt Monica-konto

Någon loggade in på ditt konto från en internetadress som Monica inte hade sett vid din senaste inloggning. Monica jämför bara den adressen med den förra: den vet ingenting om enheten eller landet. Resor, ett VPN, en ny mobil eller att din internetleverantör byter din adress kan alla orsaka det, så det är ofta ingenting. Om du inte känner igen tidpunkten, ändra ditt lösenord.

## En passnyckel lades till på eller togs bort från ditt Monica-konto

Om du inte gjorde det kan någon annan ha nått ditt konto. Ändra ditt lösenord nu och ta bort alla passnycklar du inte känner igen.

## Ett lösenord sattes, ändrades eller togs bort

Ämnena är **Ett lösenord sattes på ditt Monica-konto**, **Ditt Monica-lösenord ändrades** och **Ditt Monica-lösenord togs bort**. Om du inte gjorde det, @doc(signin.forgot-password, "be direkt om en länk för att välja ett nytt lösenord") och kontrollera dina passnycklar och anslutna tjänster.

## Google kopplades bort från ditt Monica-konto

En tjänst loggar inte längre in dig. Ingenting annat ändrades. Om du inte gjorde det, anslut den igen från dina säkerhetsinställningar.

## Säkra ditt konto

Om du tror att någon annan har nått ditt konto:

1. @doc(security.password, "Ändra ditt lösenord") till ett som du inte använder någon annanstans.
2. I **Säkerhet och åtkomst**, öppna **Enheter** under **Var du är inloggad** och ta bort alla enheter du inte känner igen. Enheten ombeds logga in igen vid sin nästa förfrågan. För att avsluta alla sessioner utom den du använder, välj **Logga ut överallt annars** och skriv ditt lösenord.
3. Ta bort alla passnycklar, API-nycklar eller anslutna assistenter du inte känner igen, på samma ställe.
4. @doc(security.two-factor, "Slå på tvåfaktorsautentisering").
5. Läs @doc(account.logs, "din aktivitetslogg") för att se vad som gjordes.
