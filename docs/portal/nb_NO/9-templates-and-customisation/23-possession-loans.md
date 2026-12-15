---
id: customise.possession-loans
title: Registrer hvem som har en eiendel
description: Registrer en eiendel som er lånt ut til noen eller lånt fra dem, se hvem som har den nå, og marker den som returnert.
slug: registrer-hvem-som-har-en-eiendel
section: maler-og-tilpasning
last_updated: 2026-11-20
---

# Registrer hvem som har en eiendel

Ting forlater hendene dine uten å skifte eier. Et kamera går til en venn på ferie, et maleri går til et museum for en utstilling, en drill kommer over fra naboen en helg. Delen **Lån** for en av @doc(customise.possessions, "eiendelene") dine svarer på to spørsmål: hvem har den nå, og når skal den tilbake?

Ross lånte ut keyboardet sitt til Phoebe 2. mai, til en konsert, og hun lovet å levere det tilbake innen den 10. Det er ett lån: utlånt til Phoebe, aktivt, skal tilbake 10. mai.

Åpne en eiendel og velg **Lån** i listen over delene. Tallet ved siden av sier hvor mange lån den har.

## Lån og eierskap

Et lån endrer aldri hvem som eier eiendelen, så det legger ingenting til i @doc(customise.possession-transactions, "transaksjonene") dens. Det registrerer en person, en retning og noen dager.

- **Utlånt** betyr at eiendelen forlot hendene dine. **Lånt inn** betyr at den kom i dem fra noen andre.
- Et lån er **Planlagt**, **Aktiv** eller **Returnert**. En eiendel har høyst ett aktivt lån, siden den ikke kan være to steder samtidig.
- Personen er en av kontaktene dine i samme hvelv, så lånet vises også på siden deres.

## Se hvem som har den

Når et lån er aktivt, sier et panel øverst i delen hvem som har hatt eiendelen siden når, og når den skal tilbake. Når forfallsdagen er passert, sier det hvor mange dager siden det var. Uten et aktivt lån sier delen at den ikke er utlånt til noen akkurat nå.

**Alle lån** følger, de nyeste først, med hvor mange lån det er og hvor mange av dem som var utlån. Hvert lån gir personen, en status, perioden, formålet, og tilstanden den forlot i, tilstanden den kom tilbake i eller forfallsdagen, og eventuelt et depositum. Statusen står som **Hos dem nå** for et aktivt lån, **Forfalt** når forfallsdagen er passert, **Planlagt** eller **Returnert**.

## Lån den ut til noen

::::steps
:::step title="Åpne skjemaet"
I **Lån** velger du **Legg til et lån**.

::screenshot{label="Siden Lån for forlovelsesringen, med knappen Legg til et lån og lånet til Rachel Green i listen som returnert" src="1-possessions.loans.index.webp"}
:::

:::step title="Si hvilken vei den går"
Velg **Utlånt** eller **Lånt inn** under **Retning**, og **Status**. Et nytt lån starter som aktivt.
:::

:::step title="Velg personen"
Skriv et navn under **Kontakt** og velg personen blant kontaktene dine i dette hvelvet. Når ingen passer, velger du **Opprett** for å skrive ned en ny kontakt sammen med lånet. Bare et fornavn trengs. Resten av siden deres kan fylles ut senere.
:::

:::step title="Legg til detaljene"
**Startet** begynner på i dag. Legg til dagen den **Skal tilbake**, tilstanden den forlot i, et depositum og valutaen, og et **Formål** hvis de er verdt å huske. En linje under skjemaet oppsummerer hva lånet registrerer.

::screenshot{label="Skjemaet for lån, utfylt med lånet av forlovelsesringen til Rachel Green, med datoer, tilstander og formål" src="2-possessions.loans.edit.webp"}
:::

:::step title="Lagre lånet"
Velg **Legg til lån**.
:::
::::

Et lån avvises når et annet lån av den samme eiendelen allerede er aktivt. Marker det som returnert først.

## Marker det som returnert

Når eiendelen kommer tilbake, velger du **Marker som returnert** på panelet eller på lånet. Skjemaet åpnes med status satt til **Returnert** og **Returnert den** satt til i dag. Legg til tilstanden den kom tilbake i, og velg deretter **Lagre endringer**.

## Ta det med i proveniensen

Noen lån hører til historien til en eiendel: et maleri vist på en utstilling, en klokke fotografert til en bok. Kryss av for **Legg til i proveniensen**, så registrerer lånet et skifte av besittelse i @doc(customise.possession-provenance, "proveniensen") når det starter og et til når det slutter. Når du endrer lånet, holdes begge i takt, og å fjerne avkrysningen fjerner dem. Personlige lån kan utelates.

## Endre eller slett et lån

Velg **Endre** på et lån for å endre hva som helst ved det. Velg **Slett** på et lån som er registrert ved en feil.

:::warning
Å slette et lån kan ikke angres. Provenienshendelsene dets slettes sammen med det.
:::

Velg **Slett** igjen for å bekrefte, eller **Behold den** for å la den stå som den var. Personen blir stående i kontaktene dine. Når du sletter en eiendel, slettes lånene sammen med den.

## På siden til personen

Den som har hatt eller lånt ut en av eiendelene dine, har et panel **Lån** på siden sin, der hvert lån leder til eiendelen. Når du sletter den kontakten, blir lånet stående, og det nevner da en slettet kontakt. Når to kontakter slås sammen, samles lånene deres, og å angre sammenslåingen gir dem tilbake.

## Fra API-et eller en assistent

Lån kan også listes, registreres, endres og slettes gjennom [API-referansen](/docs/api) og av en assistent som er koblet til slik [MCP-veiledningen](/docs/mcp) forklarer.
