---
id: vaults.delete
title: Slet en boks
description: Lær, hvad sletning af en boks fjerner sammen med den, hvad du bør tjekke først, og trinnene til at slette den for altid.
slug: slet-en-boks
section: bokse
last_updated: 2027-01-01
---

# Slet en boks

Fjern en boks, du ikke længere har brug for, med alt i den.

:::warning
Sletning af en boks sletter hver kontakt og hver profil i den, med alt, der er skrevet om dem. Intet i Monica gendanner en boks, så det kan ikke fortrydes.
:::

## Hvad der forsvinder med boksen

- **Hver kontakt i den**, med deres afsnit, relationer, aktiviteter og påmindelser. Deres påmindelser stopper.
- **Hver profil i den**, for eksempel dine kæledyr.
- **Hvert delingslink til dens kontakter.** Enhver, der har et af de links, kan ikke længere åbne det.

Dine andre bokse påvirkes ikke, og det samme gælder dine skabeloner, dine relations- og aktivitetstyper og dine kontoindstillinger.

## Før du sletter den

Hvis du vil beholde nogen, kan du gemme dem først. På deres side åbner du menuen ved siden af **Rediger kontakt** og vælger **Eksportér som vCard**. Det gemmer én kontakt ad gangen som en fil, din telefon eller adressebog kan læse.

## Slet boksen

::::steps
:::step title="Åbn boksens indstillinger"
Vælg **Boksindstillinger** i boksens sidepanel.
:::

:::step title="Start sletningen"
Vælg **Slet denne boks** i **Slet denne boks**.

::screenshot{label="Panelet Slet denne boks, der siger, at alt, der er gemt i boksen, slettes med den, og at intet gendanner en boks" src="1-vaults.settings.index.webp"}
:::

:::step title="Læs bekræftelsen"
Monica spørger **Slet »Arbejde«?**, med navnet på din boks, og siger, hvor mange kontakter der slettes med den.
:::

:::step title="Bekræft"
Vælg **Slet boksen**. For at stoppe vælger du **Behold den**.
:::
::::

Monica siger **Boksen er slettet.** og fører dig til din standardboks, eller tilbage til **Dine bokse**, hvis du har slået listen over bokse til.

## Hvis det var din standardboks

Når den boks, du sletter, er standard, bliver en anden af dine bokse standard, og nye poster går dertil. Bekræftelsen siger det, før du vælger.

## Hvis knappen er grå

Mens listen over bokse er slået fra, som den er for en ny konto, kan din standardboks ikke slettes, fordi det er dit udgangspunkt, når du logger ind. **Slet denne boks** er grå og siger det. Slå **Vis listen over bokse** til i **Indstillinger**, og slet så boksen. @doc(account.preferences) forklarer indstillingen.

## Hvis det var din eneste boks

Når listen over bokse er slået til, kan du slette din sidste boks. Bekræftelsen advarer dig om, at din konto så vil være tom. **Dine bokse** siger **Ingen boks endnu**, og **Lav den første** starter en ny boks, som bliver standard.

## Næste skridt

- @doc(vaults.create, "Opret en boks") for at begynde forfra.
- Læs @doc(concepts.model) for at se, hvordan bokse passer sammen med resten af Monica.
