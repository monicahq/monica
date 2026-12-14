---
id: troubleshoot.limit-reached
title: Jeg ramte en grænse
description: Find den grænse, Monica nævner, når den afviser at tilføje en boks, en kontakt eller en fil, og se, hvad du kan gøre ved den.
slug: jeg-ramte-en-graense
section: fejlfinding
last_updated: 2026-09-29
---

# Jeg ramte en grænse

Monica afviser at tilføje noget og nævner en grænse. De fleste grænser hører til den gratis plan på monicahq.com. En instans, som nogen driver på sin egen server, har ingen af dem, bortset fra størrelsen på én fil og tempoet for forespørgsler. @doc(reference.limits) opregner hvert tal.

Intet, der allerede er i din konto, fjernes, når du når en grænse. Monica afviser kun den næste tilføjelse.

## Den gratis plan rummer 1 boks

Du forsøgte at oprette en anden boks. Den gratis plan på monicahq.com rummer én. Få fuld adgang fra **Betaling** i dine indstillinger, eller hold alle i den boks, du har. @doc(vaults.introduction) forklarer, hvornår en anden boks hjælper.

## Den gratis plan rummer 30 kontakter på tværs af alle bokse

Du forsøgte at tilføje en kontakt ud over den gratis plan. Ufuldstændige kontakter og den kontakt, der står for dig selv, tæller ikke med. Du kan:

- få fuld adgang fra **Betaling** i dine indstillinger
- i stedet tilføje nogen som en @doc(contacts.add, "ufuldstændig kontakt"), når et navn er alt, du har brug for
- slå personer, der er registreret to gange, sammen, som @doc(duplicates.merge) viser

## Denne fil ville bringe kontoen ud over den lagerplads, den må have.

Fotos og filer tæller med i din kontos lagerplads: 100 MB på den gratis plan og mere med fuld adgang. Fjern fotos eller filer, du ikke længere har brug for, eller få fuld adgang.

## En fil er for stor

En enkelt fil kan som standard være op til 10 MB og et foto af en person op til 5 MB. Gør filen mindre, før du uploader den.

## For mange forespørgsler

Et script, en telefon eller en assistent sendte mere end 60 forespørgsler i minuttet på dine vegne. API’et og telefonsynkronisering deler denne kvote. Vent et minut, og sæt derefter scriptets tempo ned. [API-referencen](/docs/api) forklarer, hvordan du holder tempoet nede.

## Når tallene er anderledes

Den, der driver din Monica, kan sætte andre grænser. Når vedkommende gør det, nævner den besked, du ser, det tal, der gælder for dig.
