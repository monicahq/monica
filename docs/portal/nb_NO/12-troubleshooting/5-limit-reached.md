---
id: troubleshoot.limit-reached
title: Jeg nådde en grense
description: Finn grensen Monica navngir når den nekter å legge til et hvelv, en kontakt eller en fil, og se hva du kan gjøre med den.
slug: jeg-nadde-en-grense
section: feilsoking
last_updated: 2026-09-29
---

# Jeg nådde en grense

Monica nekter å legge til noe, og navngir en grense. De fleste grensene hører til gratisplanen på monicahq.com. En instans noen kjører på sin egen server, har ingen av dem, bortsett fra størrelsen på én fil og tempoet på forespørsler. @doc(reference.limits) lister alle tallene.

Ingenting som allerede er i kontoen din, fjernes når du når en grense. Monica nekter bare det neste tillegget.

## Gratisplanen har plass til 1 hvelv

Du prøvde å opprette et andre hvelv. Gratisplanen på monicahq.com har ett. Få full tilgang fra **Betaling** i innstillingene dine, eller hold alle samlet i hvelvet du har. @doc(vaults.introduction) forklarer når et andre hvelv hjelper.

## Gratisplanen har plass til 30 kontakter på tvers av alle hvelv

Du prøvde å legge til en kontakt utover gratisplanen. Ufullstendige kontakter og kontakten som står for deg, teller ikke. Du kan:

- få full tilgang fra **Betaling** i innstillingene dine;
- legge til noen som en @doc(contacts.add, "ufullstendig kontakt") i stedet, når et navn er alt du trenger;
- slå sammen personer som er registrert to ganger, slik @doc(duplicates.merge) viser.

## This file would take the account past the storage it is allowed.

Bilder og filer teller mot lagringsplassen til kontoen din: 100 MB på gratisplanen, og mer med full tilgang. Fjern bilder eller filer du ikke lenger trenger, eller få full tilgang.

## En fil er for stor

En enkelt fil kan være opptil 10 MB som standard, og et bilde av en person opptil 5 MB. Gjør filen mindre før du laster den opp.

## For mange forespørsler

Et skript, en telefon eller en assistent sendte mer enn 60 forespørsler i minuttet på dine vegne. API-et og telefonsynkroniseringen deler denne kvoten. Vent et minutt, og senk deretter tempoet i skriptet. [API-referansen](/docs/api) forklarer hvordan du styrer tempoet på forespørsler.

## Når tallene er andre

Den som driver Monica for deg, kan sette andre grenser. Når de gjør det, oppgir meldingen du ser, tallet som gjelder for deg.
