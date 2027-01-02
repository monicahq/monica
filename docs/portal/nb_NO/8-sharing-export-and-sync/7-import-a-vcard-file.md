---
id: import.vcard
title: Importer en vCard-fil
description: Hent kontaktene i en .vcf-fil inn i et hvelv, se først hva filen inneholder, og velg hva som skjer med personene hvelvet allerede har.
slug: importer-en-vcard-fil
section: deling-eksport-og-synkronisering
last_updated: 2026-12-20
---

# Importer en vCard-fil

En vCard-fil, som ender på `.vcf`, er det en telefon, en e-postleverandør eller et annet kontaktprogram eksporterer. Den inneholder én kontakt eller mange. Monica leser den, viser hva den inneholder, og legger kontaktene til i et hvelv når du bekrefter.

Du kan starte importen to steder:

- **Fra Personer-siden i et hvelv.** Kontaktene havner i det hvelvet, og ingenting spør deg hvor.
- **Fra Importer-skjermen i innstillingene dine.** Du velger hvelvet, eller gir et nytt hvelv navn, når filen er lest.

## Før du starter

- **En måte å bekrefte at det er deg.** Når du velger **Les denne filen**, ber Monica deg bekrefte at det er deg, med passordet ditt, en passnøkkel eller en lenke sendt til e-postadressen din.
- **Et hvelv til kontaktene, eller plass til et nytt.** Gratisplanen begrenser hvor mange kontakter og hvelv en konto har, slik @doc(reference.limits) lister opp. Hvis filen ville overskredet en grense, nekter Monica å starte og sier hvilken.

## Importer filen til et hvelv

::::steps
:::step title="Åpne importen fra hvelvet"
Åpne hvelvet, deretter **Personer**. I menyen ved siden av **Legg til noen** velger du **Importer en vCard-fil**. Skjermen navngir hvelvet kontaktene havner i.
:::

:::step title="Velg filen"
Velg `.vcf`-filen din og velg **Les denne filen**. Ingenting er skrevet ennå. Monica lister hvor mange kontakter filen inneholder, og hvor mange e-poster, telefonnumre, adresser og bilder de har.
:::

:::step title="Start importen"
Hvelvet vises og kan ikke endres. Velg **Start importen**. Når den er ferdig, får du en e-post, og skjermen viser hvor mange kontakter som kom over og hvilke kort som ble utelatt.
:::
::::

Denne veien godtar bare en vCard-fil. En eksport av Monica sendt fra et hvelv avvises når den er lest, og årsaken som oppgis, sender deg til Importer-skjermen i innstillingene dine.

## Importer filen fra innstillingene

::::steps
:::step title="Åpne importskjermen"
Åpne **Innstillinger**, deretter **Importer**. Skjermen lister hver type fil den godtar: en eksport av Monica 4 og en eksport av Monica, begge som ender på `.json`, og en vCard-fil, som ender på `.vcf`.
:::

:::step title="Velg filen"
Velg `.vcf`-filen din og velg **Les denne filen**. Ingenting er skrevet ennå, og Monica lister hva filen inneholder.
:::

:::step title="Velg hvelvet"
Velg et eksisterende hvelv, eller gi et nytt hvelv navn. En vCard-fil spør aldri hvilken kontakt som er deg, siden den ikke navngir noen.
:::

:::step title="Start importen"
Velg **Start importen**. Når den er ferdig, får du en e-post, og skjermen viser hvor mange kontakter som kom over og hvilke kort som ble utelatt.
:::
::::

## Når personer allerede er i hvelvet

Hver importerte kontakt husker identifikatoren til kortet den kom fra. Når hvelvet allerede har kontakter laget fra kort i denne filen, sier Monica hvor mange og spør én gang for alle:

- **La dem være.** Dette er valget som allerede er valgt.
- **Legg dem til på nytt som nye kontakter.** Hvert par vises da på Duplikater-skjermen, der du kan slå dem sammen.

En import legger bare til kontakter. Den endrer, slår sammen med eller erstatter aldri en kontakt hvelvet allerede har.

## Hva som kommer over

Hvert navn, hver e-postadresse, hvert telefonnummer, hver postadresse, hver fødselsdag og hvert innebygd bilde kommer over. Det kontaktmalen ikke har noe felt til, blir stående på kortet til kontakten, og rapporten teller det. Et bilde gitt som en nettadresse lastes ikke ned, og rapporten teller det som ikke tatt med over.

Noen kort utelates, og rapporten lister hvert av dem med posisjonen i filen og navnet det hadde:

- et kort som er skadet eller avkortet;
- et kort uten navn, organisasjon, kallenavn, e-postadresse eller telefonnummer;
- et gruppekort, som lister andre kort som medlemmer.

Hvert kort i filen er enten importert eller oppført, så ingen forsvinner i det stille.

## Angre en import

Mens importen skriver, velger du **Stopp importen**, og deretter **Stopp og angre den**, for å fjerne alt den skrev. Kontoen din blir som den var før den startet.

## Neste steg

- @doc(export.vcard) for å ta en kontakt ut som en fil.
- @doc(import.monica-classic) for å flytte fra Monica Classic.
