---
id: admin.other-areas
title: Andre områder i administratorområdet
description: Slå opp hva områdene for support, agentrapporter, tilbakemeldinger på endringslogg og betaling er til for, hva som slår hvert av dem på, og hva du kan gjøre der.
slug: andre-omrader-i-administratoromradet
section: kjor-din-egen-instans
last_updated: 2026-12-06
---

# Andre områder i administratorområdet

Fire områder i administratorområdet er bare viktige på noen instanser. For hvert av dem sier denne siden hva det er til for, hva som slår det på, og hva du kan gjøre der.

*For administratorer av en instans.*

@doc(admin.overview) presenterer administratorområdet som helhet. Hver endring du gjør i områdene under, skrives i **Administratorlogg**.

## Supporthenvendelser

**For:** å lese og besvare det folk sender fra **Hjelp og support**, i menyen under bildet deres. Nyttig på enhver instans der administratoren ikke er den eneste som bruker den.

**Slås på av:** `MONICA_SUPPORT_ENABLED=true` i miljøet. Den er av som standard og kan ikke endres fra **Instansinnstillinger**. Mens den er av, er dette området og hvert supportskjermbilde borte, og henvendelser som allerede er skrevet, beholdes. Folk ser oppføringen bare når instansen har minst én aktiv administrator, slik at en henvendelse aldri venter på ingen.

**Hva du kan gjøre:**

- **Lese køen.** Visningene er **Å behandle**, **Venter på brukeren**, **Løst** og **Alle**. Nye henvendelser, og svar fra folk du ventet på, havner i **Å behandle**. Du kan søke, og filtrere etter **Kategori**, **GitHub** og **Alder**.
- **Svare.** Åpne en henvendelse og skriv under **Svar**. Svaret sendes på e-post til personen og vises i henvendelsene deres, signert med navnet ditt. **Flytt den deretter til** velger statusen henvendelsen får når du velger **Send svar**.
- **Legge igjen et internt notat.** Velg **Internt notat**, skriv, og velg deretter **Legg til notat**. Bare administratorer ser det, og personen får aldri vite at det finnes.
- **Endre statusen.** Velg en under **Status** og velg **Flytting**. **Statushistorikk** beholder hvem som flyttet den og når.
- **Knytte til en GitHub-issue.** Under **Tilknyttede GitHub-issues** skriver du issuen som `owner/repository#number` eller limer inn adressen, og velger deretter **Lenke**. Det trenger ingen GitHub-konto eller token: Monica lagrer referansen og kontakter aldri GitHub. Personen ser de tilknyttede issuene på henvendelsen sin. **Fjern tilknytning** tar en bort.
- **Lese vedlegg.** Filer personen sendte, vises under meldingen deres, og du kan laste dem ned. Et svar kan ikke ha med en fil.

**Om denne henvendelsen** viser kontoen, tilgangen den har, språket, versjonen av Monica, hvor mye kontoen har og når den ble registrert, med **Åpne denne kontoen**.

## Agentrapporter

**For:** å lese problemene en KI-assistent møtte mens den arbeidet i noens konto. Når et verktøy i Monica feiler, mangler eller er dårlig beskrevet, kan assistenten sende en rapport med verktøyet `submit-feedback`.

**Slås på av:** ingenting. Området er alltid der, og det forblir tomt helt til en assistent sender en rapport. Rapporter blir på instansen din og sendes ingen andre steder, så området er nyttig overalt der folk kobler til en assistent.

**Hva en rapport inneholder:** en type (**Feil**, **Manglende verktøy**, **Uklar beskrivelse** eller **Forbedring**), en alvorlighetsgrad (**Blokkerer oppgaven**, **Trenger en omvei** eller **Liten**), **Hva personen ba om** (omskrevet av assistenten, uten navn eller detaljer fra hvelvet), **Hva agenten prøvde**, **Hva som gikk galt** og en **Foreslått retting** som ingen har sjekket. Personen assistenten arbeidet for, ser én linje om den i sin egen logg.

**Hva du kan gjøre:** filtrere etter status, **Type** og **Alvorlighetsgrad**. En **Ny** rapport kan flyttes med **Aksepterer** eller **Avvis**, en akseptert med **Merk som rettet** eller **Avvis**, og en rettet eller avvist med **Åpne på nytt**. **Legg til notat** legger igjen et notat til de andre administratorene. **Kopier som Markdown** kopierer hele rapporten, for eksempel for å lime den inn i en issue.

## Tilbakemeldinger på endringslogg

**For:** å lese kommentarene og stemmene folk legger igjen på Nyheter, listen over endringer gjort i Monica.

**Slås på av:** `MONICA_CHANGELOG_ENABLED=true`, av som standard, eller den samme innstillingen under **Nyheter** i **Instansinnstillinger** (se @doc(admin.configuration)). Mens den er av, er Nyheter, lenken til den og dette området borte. Kommentarer og stemmer beholdes. De blir på instansen din, så det gir bare mening å slå den på hvis du vil høre fra folk som bruker den.

**Hva du kan gjøre:**

- **Gjennomgå.** Nye kommentarer venter under **Til gjennomgang** helt til du velger **Marker som gjennomgått**. De andre visningene er **Privat**, **Skjult** og **Alle kommentarer**.
- **Svare.** Et svar på en offentlig kommentar vises under den for alle, signert med navnet ditt og et **Administrator**-merke. Et svar på en privat kommentar sendes på e-post til forfatteren, og ingen andre ser det. Å svare markerer også kommentaren som gjennomgått.
- **Skjule.** **Skjul fra Nyheter** tar en offentlig kommentar av siden for alle unntatt forfatteren. **Vis den igjen** setter den tilbake. Å skjule en kommentar markerer den også som gjennomgått. En privat kommentar kan ikke skjules, siden ingen andre ser den.
- **Lese stemmene.** **Stemmer** lister endringene publisert de siste 30 dagene, med hvor mange som liker eller misliker hver av dem.

## Betaling

**For:** å sjekke at en instans som selger tilgang, kan ta imot en betaling via Stripe. Det gir mening på monicahq.com og ikke på noen vanlig selvhostet instans.

**Slås på av:** området vises alltid. Når `MONICA_SELF_HOSTED` er true, som er det eksempelfilen for miljøet setter, sier skjermbildet bare **Denne instansen tar ikke imot betaling, så det er ingenting å vise om Stripe.** Den verdien settes i miljøet og er skrivebeskyttet i **Instansinnstillinger**. Uten variabelen oppfører Monica seg som en instans som selger tilgang.

**Hva det ellers viser:**

- **Hva som er til salgs.** Hvert tilbud og beløpet i hver valuta, lest fra Stripe. Instansen leser denne katalogen på nytt én gang i timen. **Les katalogen på nytt** leser den med en gang, slik at en pris som er endret i Stripe, når hvert prisskjermbilde uten å vente.
- **Bekreftelser fra Stripe.** Om Stripe har et aktivert endepunkt for denne instansen, hvilke bekreftelser det ikke sender, og hvor mange som kom de siste 7 og 30 dagene.
- **Hva fakturering gir inn.** Hvor mange kontoer som har full tilgang og gjennom hva, tilstanden til abonnementer, refusjoner og tvister de siste 30 dagene, og betalinger per måned.

**Sjekk på nytt** kjører hele sjekken én gang til.

## Neste steg

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)
