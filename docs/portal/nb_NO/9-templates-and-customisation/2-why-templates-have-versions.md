---
id: templates.versions
title: Hvorfor maler har versjoner
description: Se hvorfor en ny malversjon lar kontaktene dine være som de er, og hvordan de tar den igjen når du vil.
slug: hvorfor-maler-har-versjoner
section: maler-og-tilpasning
last_updated: 2026-09-29
---

# Hvorfor maler har versjoner

Hvorfor en endring i en mal ikke endrer kontaktene dine, og hvordan de tar den igjen når du vil.

## En mal publiseres i versjoner

En mal er formen på en kontakts side: fanene, seksjonene på hver fane og feltene i hver seksjon. @doc(concepts.model) forklarer tanken.

Du endrer aldri en mal på stedet. Du arbeider på et **utkast** som ingen kontakt bruker, og når det er klart, **publiserer** du det. Publiseringen fryser den versjonen nøyaktig slik den er. Neste endring starter et nytt utkast ved siden av, som blir neste versjon når du publiserer det.

En mal har høyst ett utkast om gangen. **Versjonshistorikk** viser hver versjon, når den ble publisert, hva den inneholder og hva som er endret fra den forrige.

## Kontakter blir på sin versjon

Hver kontakt peker på én versjon av én mal. Når du publiserer versjon 2, blir kontaktene på versjon 1 værende på versjon 1. Sidene deres ser ut akkurat som før, og ingenting du har skrevet, flyttes.

En ny kontakt starter fra versjonen hvelvet har som standard, og den endres ikke når du publiserer en nyere. For at nye kontakter skal starte fra versjon 2, velger du den i hvelvinnstillingene, slik @doc(vaults.settings) viser. Kontakter som allerede er skrevet, tar den igjen først når du flytter dem, én etter én, med **Bruk versjon 2** på siden deres. @doc(templates.apply-new-version) viser hvordan.

La oss si at du publiserer versjon 2 av vennemalen din, med en ny seksjon **Hvordan vi møttes**. Rachel, som ble skrevet inn i fjor, viser fortsatt versjon 1 til du bruker versjon 2 på henne. Når du har valgt versjon 2 i hvelvinnstillingene, starter alle du legger til fra da av, på den.

## Hvorfor det fungerer slik

Vi mener at ingenting skal endre seg under føttene dine. En mal deles av mange kontakter, og en endring i den ville ellers lagt om alle sidene deres på en gang, og kanskje skjult noe du var avhengig av. Versjoner gjør hver endring bevisst, og lar deg se virkningen på én person før du flytter de andre.

## Ingenting du har skrevet, går tapt

Å flytte en kontakt til en annen versjon sletter aldri et svar:

- **Før flyttingen** tar Monica et øyeblikksbilde av kontakten, slik at **Versjonshistorikk** for kontakten kan vise hvilke versjoner den har brukt og ta den tilbake til en tidligere.
- **Et svar på et felt som den nye versjonen ikke lenger har**, settes til side og slettes ikke. Det venter under **Svar på spørsmål som ikke lenger stilles**, og kommer tilbake av seg selv hvis feltet vender tilbake. @doc(contacts.edit) viser hvor du finner disse svarene.

## Neste steg

- @doc(templates.build-your-own, "Bygg din egen kontaktmal").
- @doc(templates.apply-new-version, "Flytt en kontakt til en ny versjon").
