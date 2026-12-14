---
id: admin.other-areas
title: Andre områder i administratorområdet
description: Slå op, hvad områderne support, agentrapporter, feedback på ændringslog og betaling er til, hvad der slår hvert af dem til, og hvad du kan gøre dér.
slug: andre-omrader-i-administratoromradet
section: kor-din-egen-instans
last_updated: 2026-12-06
---

# Andre områder i administratorområdet

Fire områder i administratorområdet har kun betydning på nogle instanser. For hvert af dem siger denne side, hvad det er til, hvad der slår det til, og hvad du kan gøre dér.

*Til administratorer af en instans.*

@doc(admin.overview) præsenterer administratorområdet som helhed. Hver ændring, du foretager i områderne nedenfor, skrives i **Administratorlog**.

## Supportanmodninger

**Til:** at læse og besvare det, folk sender fra **Hjælp og support** i menuen under deres billede. Nyttigt på enhver instans, hvor administratoren ikke er den eneste, der bruger den.

**Slået til af:** `MONICA_SUPPORT_ENABLED=true` i miljøet. Den er slået fra som standard og kan ikke ændres fra **Instansindstillinger**. Mens den er slået fra, er dette område og hver supportskærm fraværende, og anmodninger, der allerede er skrevet, bevares. Folk ser punktet kun, når instansen har mindst én aktiv administrator, så en anmodning aldrig venter på ingen.

**Hvad du kan gøre:**

- **Læs køen.** Visningerne er **At håndtere**, **Venter på brugeren**, **Løst** og **Alle**. Nye anmodninger og svar fra folk, du ventede på, havner i **At håndtere**. Du kan søge og filtrere efter **Kategori**, **GitHub** og **Alder**.
- **Svar.** Åbn en anmodning, og skriv under **Svar**. Svaret sendes på e-mail til personen og vises i deres anmodninger, signeret med dit navn. **Flyt den derefter til** vælger den status, anmodningen får, når du vælger **Send svar**.
- **Skriv en intern note.** Vælg **Intern note**, skriv, og vælg derefter **Tilføj note**. Kun administratorer ser den, og personen får aldrig at vide, at den findes.
- **Skift status.** Vælg en under **Status**, og vælg **Flytning**. **Statushistorik** gemmer, hvem der flyttede den, og hvornår.
- **Knyt et GitHub-issue til.** Skriv issuet som `owner/repository#number` under **Tilknyttede GitHub-issues**, eller indsæt dets adresse, og vælg derefter **Link**. Det kræver ingen GitHub-konto eller token: Monica gemmer henvisningen og kontakter aldrig GitHub. Personen ser de tilknyttede issues på sin anmodning. **Fjern tilknytning** tager et af.
- **Læs vedhæftninger.** Filer, personen sendte, vises under deres besked, og du kan downloade dem. Et svar kan ikke bære en fil.

**Om denne henvendelse** viser kontoen, dens adgang, dens sprog, Monicas version, hvor meget kontoen rummer, og hvornår den tilmeldte sig, med **Åbn denne konto**.

## Agentrapporter

**Til:** at læse de problemer, en AI-assistent mødte, mens den arbejdede i nogens konto. Når et værktøj i Monica fejler, mangler eller er dårligt beskrevet, kan assistenten sende en rapport med værktøjet `submit-feedback`.

**Slået til af:** intet. Området er der altid, og det forbliver tomt, indtil en assistent sender en rapport. Rapporter bliver på din instans og sendes ingen andre steder, så området er nyttigt overalt, hvor folk forbinder en assistent.

**Hvad en rapport rummer:** en slags (**Fejl**, **Manglende værktøj**, **Uklar beskrivelse** eller **Forbedring**), en alvorlighed (**Blokerer opgaven**, **Kræver en omvej** eller **Mindre**), **Hvad personen bad om** (omskrevet af assistenten uden navne eller detaljer fra boksen), **Hvad agenten prøvede**, **Hvad der gik galt** og en **Foreslået rettelse**, som ingen har kontrolleret. Den person, assistenten arbejdede for, ser én linje om det i sin egen log.

**Hvad du kan gøre:** filtrér efter status, **Slags** og **Alvorlighed**. En **Ny** rapport kan flyttes med **Acceptere** eller **Afvis**, en accepteret med **Markér som rettet** eller **Afvis**, og en rettet eller afvist med **Genåbn**. **Tilføj note** efterlader en note til de andre administratorer. **Kopiér som Markdown** kopierer hele rapporten, for eksempel for at indsætte den i et issue.

## Feedback på ændringslog

**Til:** at læse de kommentarer og stemmer, folk efterlader i Nyheder, listen over ændringer, der er foretaget i Monica.

**Slået til af:** `MONICA_CHANGELOG_ENABLED=true`, slået fra som standard, eller den samme indstilling under **Nyheder** i **Instansindstillinger** (se @doc(admin.configuration)). Mens den er slået fra, er Nyheder, dets link og dette område fraværende. Kommentarer og stemmer bevares. De bliver på din instans, så det giver kun mening at slå den til, hvis du vil høre fra de personer, der bruger den.

**Hvad du kan gøre:**

- **Gennemgå.** Nye kommentarer venter under **Til gennemgang**, indtil du vælger **Markér som gennemgået**. De andre visninger er **Privat**, **Skjult** og **Alle kommentarer**.
- **Svar.** Et svar på en offentlig kommentar vises under den for alle, signeret med dit navn og et mærke **Administrator**. Et svar på en privat kommentar sendes på e-mail til dens ophavsperson, og ingen andre ser det. At svare markerer også kommentaren som gennemgået.
- **Skjul.** **Skjul fra Nyheder** tager en offentlig kommentar af siden for alle undtagen dens ophavsperson. **Vis den igen** sætter den tilbage. At skjule en kommentar markerer den også som gennemgået. En privat kommentar kan ikke skjules, da ingen andre ser den.
- **Læs stemmerne.** **Stemmer** opregner de ændringer, der er udgivet inden for de seneste 30 dage, med hvor mange der kan lide eller ikke kan lide hver af dem.

## Betaling

**Til:** at kontrollere, at en instans, der sælger adgang, kan tage imod en betaling gennem Stripe. Det giver mening på monicahq.com og på ingen almindelig selvhostet instans.

**Slået til af:** området vises altid. Når `MONICA_SELF_HOSTED` er sand, hvilket er det, eksempelfilen for miljøet sætter, siger skærmen kun **Denne instans tager ikke imod betalinger, så der er intet at vise om Stripe.** Den værdi sættes i miljøet og er skrivebeskyttet i **Instansindstillinger**. Uden variablen opfører Monica sig som en instans, der sælger adgang.

**Hvad den ellers viser:**

- **Hvad der er til salg.** Hvert tilbud og dets beløb i hver valuta, læst fra Stripe. Instansen læser dette katalog igen en gang i timen. **Læs kataloget igen** læser det med det samme, så en pris, der er ændret i Stripe, når hver prisskærm uden at vente.
- **Bekræftelser fra Stripe.** Om Stripe har et aktiveret endpoint til denne instans, hvilke bekræftelser det ikke sender, og hvor mange der ankom inden for de seneste 7 og 30 dage.
- **Hvad betalingerne indbringer.** Hvor mange konti der har fuld adgang og gennem hvad, tilstanden for abonnementer, refunderinger og tvister de seneste 30 dage og betalinger pr. måned.

**Tjek igen** kører hele kontrollen en gang til.

## Næste skridt

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
