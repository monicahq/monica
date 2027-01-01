---
id: vaults.delete
title: Slett et hvelv
description: Lær hva sletting av et hvelv fjerner sammen med det, hva du bør sjekke først, og trinnene for å slette det for godt.
slug: slett-et-hvelv
section: hvelv
last_updated: 2027-01-01
---

# Slett et hvelv

Fjern et hvelv du ikke trenger lenger, med alt i det.

:::warning
Å slette et hvelv sletter hver kontakt og hver profil i det, med alt som er skrevet om dem. Ingenting i Monica gjenoppretter et hvelv, så dette kan ikke angres.
:::

## Hva som følger med hvelvet

- **Hver kontakt i det**, med seksjonene, relasjonene, aktivitetene og påminnelsene deres. Påminnelsene deres stopper.
- **Hver profil i det**, for eksempel kjæledyrene dine.
- **Hver delingslenke til kontaktene i det.** Alle som har en av disse lenkene, kan ikke lenger åpne den.

De andre hvelvene dine påvirkes ikke, og det gjør heller ikke malene dine, relasjons- og aktivitetstypene dine eller kontoinnstillingene dine.

## Før du sletter det

Hvis du vil beholde noen, kan du lagre dem først. På siden deres åpner du menyen ved siden av **Rediger kontakt** og velger **Eksporter som vCard**. Dette lagrer én kontakt om gangen som en fil telefonen eller adresseboken din kan lese.

## Slett hvelvet

::::steps
:::step title="Åpne hvelvets innstillinger"
I hvelvets sidefelt velger du **Hvelvinnstillinger**.
:::

:::step title="Start slettingen"
Under **Slett dette hvelvet** velger du **Slett dette hvelvet**.

::screenshot{label="Panelet Slett dette hvelvet, som sier at alt som er lagret i hvelvet slettes sammen med det, og at ingenting gjenoppretter et hvelv" src="1-vaults.settings.index.webp"}
:::

:::step title="Les bekreftelsen"
Monica spør **Slette «Jobb»?**, med navnet på hvelvet ditt, og sier hvor mange kontakter som slettes sammen med det.
:::

:::step title="Bekreft"
Velg **Slett hvelvet**. For å stoppe velger du **Behold den**.
:::
::::

Monica sier **Hvelvet er slettet.** og tar deg til standardhvelvet ditt, eller tilbake til **Hvelvene dine** hvis du har slått på listen over hvelv.

## Hvis det var standardhvelvet ditt

Når hvelvet du sletter, er standard, blir et annet av hvelvene dine standard, og nye poster havner der. Bekreftelsen sier det før du velger.

## Hvis knappen er nedtonet

Så lenge listen over hvelv er av, slik den er for en ny konto, kan ikke standardhvelvet ditt slettes, fordi det er dit Monica tar deg når du logger inn. **Slett dette hvelvet** er nedtonet og sier det. Slå på **Vis listen over hvelv** under **Innstillinger**, og slett deretter hvelvet. @doc(account.preferences) forklarer innstillingen.

## Hvis det var det eneste hvelvet ditt

Når listen over hvelv er på, kan du slette det siste hvelvet ditt. Bekreftelsen advarer om at kontoen din da ikke vil inneholde noe. **Hvelvene dine** sier **Ingen hvelv ennå**, og **Lag den første** starter et nytt hvelv, som blir standard.

## Neste steg

- @doc(vaults.create, "Opprett et hvelv") for å begynne på nytt.
- Les @doc(concepts.model) for hvordan hvelv henger sammen med resten av Monica.
