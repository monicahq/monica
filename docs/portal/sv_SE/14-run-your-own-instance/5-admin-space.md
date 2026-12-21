---
id: admin.overview
title: Vad administratörsytan är till för
description: Förstå vad en administratör kan göra i administratörsytan, vad varje område innehåller, vad som ligger utom räckhåll och hur varje åtgärd registreras.
slug: administratorsytan
section: kora-din-egen-instans
last_updated: 2026-12-20
---

# Vad administratörsytan är till för

Administratörsytan är platsen där du sköter instansen som helhet: kontona på den, det som människor skickar in, dess inställningar och dess logg över beslut. Den här sidan förklarar vad varje område gör och vad en administratör aldrig kan göra.

*För administratörer av en instans.*

## Instansen, inte valven

Alla på Monica har ett eget konto, och det de förvarar i det är bara deras. En administratör har en extra befogenhet utöver sitt eget konto: att styra instansen. Det är den enda förhöjda befogenhet som Monica har.

Du går in med knappen **Administratörsytan** i den övre listen och går tillbaka till ditt eget konto med **Lämna administratörsytan**. Medan du är inne påminner en banderoll dig: ”Du tittar på instansen, inte på ditt eget konto. Allt du ändrar här gäller för varje konto på instansen.”

För att komma in för första gången, se @doc(admin.first-administrator).

## Områdena

Administratörsytan öppnas på **Översikt**. Den räknar vad instansen innehåller sedan den installerades (konton, personer, valv, kontakter, lagring och skickade e-postmeddelanden), hur många inskickade bidrag till marknadsplatsen som väntar på beslut, hur många som nyligen loggade in eller registrerade sig och vad som hände med de e-postmeddelanden som instansen skickade: levererade, studsade, markerade som skräppost eller fortfarande på väg. **Räkna igen** uppdaterar siffrorna.

De andra områdena är grupperade efter vad du gör där.

**Att hantera** innehåller det som väntar på ett beslut:

- **Granskning av marknadsplats**: de mallar som människor skickade in till @doc(marketplace.overview, "marknadsplatsen"), som du godkänner eller avvisar. Se @doc(admin.moderation).
- **Agentrapporter**: problem som AI-agenter stötte på när de arbetade i någons konto, var och en med vad som begärdes och den åtgärd som agenten föreslår.
- **Väntelista**: de adresser besökare har lämnat för att vänta på ett konto medan registreringen är stängd. När du släpper in en får personen ett e-postmeddelande med en länk för att skapa sitt konto.

**Personer** innehåller vilka som finns på instansen:

- **Konton**: slå upp ett konto, ändra dess gränser, inaktivera det eller radera det. Se @doc(admin.accounts).
- **Administratörer**: alla som kan nå administratörsytan, och platsen för att ge eller återkalla den åtkomsten.

**Instans** innehåller hur instansen körs:

- **Instansinställningar**: det som styr instansen, ändrat utan att röra servern. Se @doc(admin.configuration).
- **Sökmotor**: vilken sökmotor instansen använder, om den svarar och vad varje index innehåller.
- **Betalning**: om instansen kan ta emot en betalning via Stripe och vad betalningen har gett. En egen driftad instans tar inte emot någon betalning, så skärmen har ingenting att visa där.
- **Funktionsflaggor**: funktioner som fortfarande byggs, påslagna för alla konton eller för ett. Se @doc(admin.flags).
- **Administratörslogg**: registret över allt som görs i administratörsytan.

@doc(admin.other-areas) täcker de områden som inte har en egen sida.

## Områden som visas först när de slås på

Två områden saknas tills funktionen bakom dem är på. Båda är av som standard.

- **Supportärenden** visas under **Att hantera** när människor får skriva till administratörerna inifrån Monica. Du läser varje ärende där och svarar på det. Det slås på med `MONICA_SUPPORT_ENABLED`.
- **Återkoppling på ändringsloggen** visas när instansen visar Nyheter. Det innehåller de kommentarer och röster som människor lämnade där. Det slås på med `MONICA_CHANGELOG_ENABLED`, eller från **Instansinställningar**.

Medan en av dem är av svarar dess skärmar ”Hittades ej”, även till en administratör. @doc(hosting.configuration) listar båda inställningarna.

## Vad en administratör aldrig kan göra

Monica lovar människor att det de registrerar om sina liv förblir deras. Administratörsytan är byggd kring det löftet.

- Läsa vad som finns i ett valv. Du ser vad ett konto är: vem som finns på det, hur de loggar in, hur många valv och kontakter det innehåller, hur mycket lagring det använder. Du ser aldrig en kontakt, en anteckning, ett fält eller en fil som förvaras i ett valv, och ingen skärm länkar till någon. Det som når dig är det en person själv valde att skicka: texten och filerna i ett supportärende och en agentrapport, som agenten formulerar utan namn eller detaljer från valvet.
- Logga in som någon annan. Administratörsytan har inget sätt att agera som en annan person eller att öppna deras konto.
- Ge dig själv åtkomst, eller ta den från dig själv. Åtkomst kommer från en annan administratör eller från kommandoraden, och bara en annan administratör kan återkalla den.
- Inaktivera eller radera ditt eget konto härifrån. Det hindrar en administratör från att av misstag låsa ute sig själv.
- Ändra registret. Ingenting i administratörsloggen kan redigeras eller tas bort.

@doc(concepts.privacy) förklarar samma gräns från de människors sida som använder din instans.

## Vem som kan nå den

Bara en administratör som kan logga in. För alla andra svarar varje adress i administratörsytan ”Hittades ej”, som om den inte fanns: en besökare, en person med ett vanligt konto och en administratör vars konto har inaktiverats.

Vissa ändringar ber dig först bekräfta att det är du, med ditt lösenord, en passnyckel eller en länk som skickas via e-post, eftersom de når varje konto: att ändra en instansinställning, att slå om en flagga för alla konton och att bygga om ett sökindex.

## Administratörsloggen

Varje åtgärd som vidtas i administratörsytan skrivs i **Administratörslogg**, de nyaste först, med vem som gjorde den och när. Posterna är grupperade per dag. Du kan avgränsa registret till en administratör, och ett kontos sida har en knapp, **Se loggen för det här kontot**, som avgränsar det till det kontot.

Loggen registrerar:

- att godkänna eller avvisa ett bidrag till marknadsplatsen;
- att inaktivera, återaktivera eller radera ett konto och att ändra dess lagringsgräns eller livstidsåtkomst;
- att ge eller återkalla administratörsåtkomst, även från kommandoraden;
- att ändra en instansinställning eller återställa den, och att registrera Telegram-boten;
- att slå om en flagga, för ett konto eller för alla konton;
- att starta ombyggnaden av ett sökindex och att läsa Stripe-katalogen igen;
- att svara på ett supportärende, ändra dess status eller lämna en anteckning på det;
- att granska, dölja eller besvara en kommentar på Nyheter;
- att ändra status på en agentrapport eller lämna en anteckning på den.

När ett konto raderas behåller loggen dess kontonummer och ingenting annat om vems det var.

:::note
Posterna skrivs i bakgrunden, av kömottagaren. Om en ny åtgärd inte syns i loggen, kontrollera att kömottagaren körs.
:::
