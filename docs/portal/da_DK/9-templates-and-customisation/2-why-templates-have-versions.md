---
id: templates.versions
title: Hvorfor skabeloner har versioner
description: Lær hvorfor en ny skabelonversion lader dine kontakter være, som de er, og hvordan de følger med, når du vælger det.
slug: hvorfor-skabeloner-har-versioner
section: skabeloner-og-tilpasning
last_updated: 2026-09-29
---

# Hvorfor skabeloner har versioner

Hvorfor en ændring af en skabelon ikke ændrer dine kontakter, og hvordan de følger med, når du vil have det.

## En skabelon udgives i versioner

En skabelon er formen på en kontakts side: dens faner, afsnittene på hver fane og felterne i hvert afsnit. @doc(concepts.model) forklarer tanken.

Du ændrer aldrig en skabelon på stedet. Du arbejder på en **kladde**, som ingen kontakt bruger, og når den er klar, **udgiver** du den. Udgivelsen fryser den version præcis, som den er. Den næste ændring starter en ny kladde ved siden af, som bliver den næste version, når du udgiver den.

En skabelon har højst én kladde ad gangen. Dens **Versionshistorik** viser hver version, hvornår den blev udgivet, hvad den indeholder, og hvad der er ændret siden den forrige.

## Kontakter bliver på deres version

Hver kontakt peger på én version af én skabelon. Når du udgiver version 2, bliver kontakterne på version 1 på version 1. Deres sider ser præcis ud, som de gjorde, og intet af det, du har skrevet, flytter sig.

En ny kontakt tager udgangspunkt i den version, som dens boks angiver som standard, og den ændrer sig ikke, når du udgiver en nyere. For at lade nye kontakter starte fra version 2 vælger du den i boksens indstillinger, som @doc(vaults.settings) viser. Kontakter, der allerede er skrevet, følger kun med, når du flytter dem, én ad gangen, med **Anvend version 2** på deres side. @doc(templates.apply-new-version) viser hvordan.

Sig, at du udgiver en version 2 af din skabelon for venner, med et nyt afsnit, **Hvordan vi mødte hinanden**. Rachel, som blev skrevet sidste år, viser stadig version 1, indtil du anvender version 2 på hende. Når du har valgt version 2 i boksens indstillinger, starter de personer, du tilføjer fra da af, på den.

## Hvorfor det fungerer sådan

Vi mener, at intet bør ændre sig bag din ryg. En skabelon deles af mange kontakter, og en ændring af den ville ellers omarrangere alle deres sider på én gang og måske skjule noget, du stolede på. Versioner gør hver ændring bevidst og lader dig se dens virkning på én person, før du flytter de andre.

## Intet af det, du har skrevet, går tabt

Når en kontakt flyttes til en anden version, slettes ingen svar:

- **Før flytningen** tager Monica et øjebliksbillede af kontakten, så kontaktens **Versionshistorik** kan vise, hvilke versioner den har brugt, og føre den tilbage til en tidligere.
- **Et svar i et felt, som den nye version ikke længere har,** lægges til side og slettes ikke. Det venter under **Svar på spørgsmål, der ikke længere stilles**, og kommer af sig selv tilbage, hvis feltet vender tilbage. @doc(contacts.edit) viser, hvor du finder disse svar.

## Næste skridt

- @doc(templates.build-your-own, "Byg din egen kontaktskabelon").
- @doc(templates.apply-new-version, "Flyt en kontakt til en ny version").
