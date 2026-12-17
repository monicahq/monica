---
id: templates.build-your-own
title: Bygg din egen kontaktmal
description: Kopier Enkel kontakt, legg til en seksjon om hvordan dere møttes, publiser malen og legg til en venn med den, steg for steg.
slug: bygg-din-egen-kontaktmal
section: maler-og-tilpasning
last_updated: 2026-11-20
---

# Bygg din egen kontaktmal

Lag en egen mal for vennene dine, med en seksjon **Hvordan vi møttes**, publiser den, og legg til noen med den.

**Enkel kontakt**, malen Monica starter deg med, dekker det de fleste vil ta vare på. I denne veiledningen kopierer du den, legger til en seksjon om hvordan du møtte hver venn, med en tekstlinje og en dato, og bruker den for Mike Hannigan.

## Hva du lærer

Hvordan en mal kopieres, endres som utkast, publiseres og så brukes for en ny kontakt. @doc(templates.versions) forklarer hvorfor maler fungerer i versjoner, og er verdt å lese først.

## Før du begynner

Du trenger ikke noe annet enn kontoen din. Ingenting i denne veiledningen endrer en kontakt du allerede har.

## Steg 1: Kopier Enkel kontakt og gi kopien et navn

Du arbeider på en kopi, slik at **Enkel kontakt** og alle kontakter som bruker den, blir som de er. Du gir kopien navn før den lages, fordi sluggen, det korte navnet i adressen, ikke kan endres etterpå.

::::steps
:::step title="Åpne malene dine"
Åpne innstillingene dine, og velg **Maler** under **Kontakter og typer**. **Enkel kontakt** står under **Følger med Monica**.
:::

:::step title="Kopier den"
På **Enkel kontakt** velger du **Kopier**.

::screenshot{label="Malskjermen, med Enkel kontakt og Enkelt dyr under Følger med Monica, hver med Kopier og Åpen" src="1-settings.templates.index.webp"}
:::

:::step title="Gi kopien et navn"
Bytt ut **Kopi av Enkel kontakt** i **Navn** med `Venner`. **Slug** følger med mens du skriver, og blir `venner`. Velg **Lag kopien**.

::screenshot{label="Skjemaet for å kopiere Enkel kontakt, med Kopi av Enkel kontakt som navn og copy-of-basic-contact som slug" src="2-settings.templateCopy.new.webp"}
:::
::::

**Sjekk arbeidet ditt.** Monica sier **Malen er kopiert** og åpner byggeren for **Venner**, merket **Utkast**, med `venner` i adressen. Kopien står under **Malene dine**.

## Steg 2: Legg til seksjonen Hvordan vi møttes

::::steps
:::step title="Åpne fanen Generelt"
Velg fanen **Generelt** i byggeren.
:::

:::step title="Legg til en seksjon"
Velg **Legg til en seksjon i Generelt**. Velg et merke for den, skriv `Hvordan vi møttes` i **Navnet på seksjonen**, og velg **Legg den til**.
:::

:::step title="Legg til en tekstlinje"
Velg **Legg til et felt** i **Hvordan vi møttes**. Skriv `Hvor` i **Etikett**, velg **Kort tekst**, og velg **Legg til feltet**.
:::

:::step title="Legg til en dato"
Velg **Legg til et felt** igjen. Skriv `Når` i **Etikett**, velg **Dato**, og velg **Legg til feltet**.

::screenshot{label="Seksjonen Hvordan vi møttes i byggeren for utkastet Venner, med et felt Hvor av typen kort tekst og et felt Når av typen dato" src="3-settings.templateBuilder.index--draft.webp"}
:::
::::

**Sjekk arbeidet ditt.** **Hvordan vi møttes** står på fanen **Generelt** i utkastet, med sine to felt. Velg et felt for å se innstillingene i panelet ved siden av, for eksempel **Påkrevd** eller **Følsomt**.

## Steg 3: Publiser den

Et utkast er usynlig for kontaktene dine. Publiseringen gjør det til en versjon de kan bruke.

::::steps
:::step title="Publiser"
Velg **Publiser denne versjonen**.
:::
::::

**Sjekk arbeidet ditt.** Monica sier **Versjon 1 er publisert**. Byggeren sier nå **Denne versjonen er publisert, så den kan ikke endres**: en senere endring starter en ny versjon ved siden av.

::screenshot{label="Toppen av malen Venner etter publisering, med versjon 1 merket Publisert og en knapp for å lage en ny versjon" src="4-settings.templateBuilder.index--published.webp"}

## Steg 4: Legg til Mike med den

::::steps
:::step title="Åpne skjemaet for en ny person"
Velg **Personer** i hvelvet ditt **Privat**, og deretter **Legg til noen**.
:::

:::step title="Velg malen"
Under **Hva denne kontakten tar utgangspunkt i** velger du **Venner** i **Mal**. Listen vises fordi kontoen din nå har mer enn én kontaktmal.
:::

:::step title="Skriv inn navnet"
Skriv `Mike` i **Fornavn** og `Hannigan` i **Etternavn**, og velg **Opprett kontakten**.
:::
::::

**Sjekk arbeidet ditt.** Mikes side åpnes. På fanen **Generelt** venter **Hvordan vi møttes** på å bli fylt ut. Velg **Endre** i den, skriv `Central Perk` og datoen, og velg **Lagre denne seksjonen**.

::screenshot{label="Seksjonen Hvordan vi møttes på fanen Generelt for Mike Hannigan, med Central Perk som hvor og 6. mars 2003 som når" src="5-contacts.show.webp"}

## Hva du gjorde

Du kopierte en mal, endret den som utkast, publiserte den og ga en ny kontakt formen. **Enkel kontakt**, og alle kontakter på den, ble ikke endret.

Hvis et steg ikke stemte med det du ser:

- **Ingen malliste i skjemaet for ny kontakt.** Den vises bare når du har mer enn én publisert kontaktmal. Sjekk at du publiserte **Venner** i steg 3.
- **Legg til et felt blir avvist.** Byggeren viser en publisert versjon. Velg **Opprett en ny versjon** for å starte et utkast først.

## Neste steg

- @doc(templates.change, "Endre malen") igjen: neste endring blir versjon 2.
- @doc(templates.apply-new-version, "Flytt en kontakt til versjon 2") når du har publisert den.
- For å bruke **Venner** for hver ny kontakt i et hvelv velger du den som standardmal i @doc(vaults.settings, "hvelvinnstillingene").
