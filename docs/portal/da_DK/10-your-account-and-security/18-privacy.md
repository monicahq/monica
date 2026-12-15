---
id: concepts.privacy
title: Hvad Monica gemmer, og hvem der kan se det
description: Se, hvad Monica gemmer om dig og dine kontakter, hvad administratorer kan og ikke kan se, og hvad der forlader din konto.
slug: privatliv
section: din-konto-og-sikkerhed
last_updated: 2026-11-27
---

# Hvad Monica gemmer, og hvem der kan se det

Hvad der er gemt om dig og de mennesker, du registrerer, og hvem der kan nå det.

## Din konto er kun din

En konto rummer én person. Ingen andre logger ind på den, og ingen kommer ind i dine bokse. De mennesker, du skriver om, får aldrig besked og har ingen adgang til det, du skrev. @doc(concepts.model) forklarer tanken.

## Hvad administratoren af din Monica ser

Hver instans af Monica, også monicahq.com, har administratorer, der passer den: dens konti, dens lager og dens indstillinger. Deres skærme viser, hvad en konto er, aldrig hvad der er inde i dens bokse:

- **De ser:** dit navn og din e-mailadresse, hvornår kontoen blev oprettet og sidst logget ind på, hvordan du logger ind, og om tofaktorgodkendelse er slået til, hvor mange bokse og kontakter du har, og hvor meget lager du bruger.
- **De ser aldrig gennem deres skærme:** dine kontakter, hvad du skrev om dem, dine påmindelser eller dine filer.

En assistent, der er forbundet til din konto, kan også sende administratorerne en rapport om et værktøj, der ikke virkede. Den bliver bedt om at udelade detaljerne fra dine bokse, men hvad den skriver, er op til assistenten. Se @doc(security.assistants).

Hvad en administrator gør ved en konto, for eksempel at slå den fra, registreres under vedkommendes navn. En administrator kan også slette en konto og alt i den, som regel fordi dens ejer bad supporten om det. Optegnelsen om det beholder kontonummeret og intet andet om dig.

## Hvad der forlader din konto, og kun når du vælger det

- **Et delingslink** viser én kontakt, med det, du valgte, for den, der har det. @doc(sharing.what-a-link-shows) viser præcis hvad.
- **En vCard-fil** rummer én kontakt, også felter markeret som følsomme. Se @doc(export.vcard).
- **En API-nøgle eller en forbundet assistent** handler som dig, med din adgang. Se @doc(integrations.overview).

## Felter markeret som følsomme

Et felt markeret som følsomt i en skabelon er skjult på skærmen, indtil du viser det. Det udelades fra delingslinks, medmindre du tager det med, udelades fra din telefons adressebog, medmindre nøglen tillader det, og udelades fra kolonnerne i listen over personer. Det er ikke en lås: alle, der er logget ind på din konto, kan vise det.

## Hvordan hemmeligheder opbevares

- **Din adgangskode** gemmes sløret, så den ikke kan læses tilbage, heller ikke af en administrator.
- **Din tofaktorparring og dine gendannelseskoder** gemmes krypteret.
- **Login-links, delingslinks og API-nøgler** gemmes sløret. Derfor viser Monica hver nøgle og hvert delingslink kun én gang.

## Hvad Monica registrerer om dig

Dine @doc(account.logs, "logge") rummer hver handling på din konto, med tidspunkt og internetadresse, og en kopi af hver e-mail, der er sendt til dig, uden dens links. Du kan læse dem når som helst. De slettes sammen med din konto.

## Hvem der har ansvaret

På monicahq.com driver vi tjenesten, og vores [vilkår](https://monicahq.com/terms) og [privatlivspolitik](https://monicahq.com/privacy) gælder. På en instans, nogen driver på sin egen server, har de dine data og bestemmer, hvordan de opbevares og sikkerhedskopieres.
