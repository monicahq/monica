---
id: customise.possession-maintenance
title: Registrer arbeidet som er gjort på en eiendel
description: Registrer arbeidet som er gjort på en eiendel, én oppføring per jobb, og se når den neste skal gjøres.
slug: registrer-arbeidet-som-er-gjort-pa-en-eiendel
section: maler-og-tilpasning
last_updated: 2026-11-20
---

# Registrer arbeidet som er gjort på en eiendel

En vedlikeholdsoppføring sier hvilket arbeid som er gjort på en av @doc(customise.possessions, "eiendelene") dine, av hvem, og når det bør gjøres igjen. Hver oppføring er én jobb på ett eksemplar: en inspeksjon, en rengjøring, en reparasjon, en restaurering. Listen over oppføringer er historien om hvordan eiendelen er blitt tatt vare på.

Rachel Green leverer bestemorens klokke til service hos en urmaker 12. mars 2026 for 40 dollar. Den gikk inn som **Slitt** og kom ut som **Som ny**, og urmakeren ber om å få se den igjen om et år. Rachel legger til én vedlikeholdsoppføring for den jobben. Når klokken leveres tilbake neste år, legger hun til en ny.

Åpne en eiendel og velg **Vedlikehold** i listen over delene, mellom **Proveniens** og **Lån**. Tallet ved siden av sier hvor mange oppføringer den har.

## Hva en oppføring rommer

- **Type**: hva slags jobb det var. Velg én av **Inspeksjon**, **Rengjøring**, **Service**, **Reparasjon**, **Restaurering**, **Bytte av del**, **Konservering** eller **Annet**. Hver type har sin egen farge i listen.
- **Tittel**: hva som ble gjort, med noen få ord, for eksempel `Årlig service` eller `Ny reim`.
- **Utført av**: personen eller verkstedet som gjorde jobben, skrevet som tekst.
- **Utført**: dagen jobben ble gjort. Den kan ikke ligge i fremtiden.
- **Kostnad** og **Valuta**: hva jobben kostet. En kostnad trenger sin valuta, og den kan ikke være under null.
- **Tilstand før** og **Tilstand etter**: tilstanden eiendelen var i før og etter jobben. Sammen viser de hva jobben endret.
- **Neste forfall**: dagen jobben bør gjøres igjen. Den kan ikke ligge før dagen jobben ble gjort.
- **Beskrivelse**: hva som ble funnet og hva som ble gjort, så detaljert du vil.

Tilstandene er de på kontoen din, listet i rekkefølgen du ga dem i @doc(customise.possession-conditions, "Eiendelstilstander"). Gir du en tilstand nytt navn der, viser alle oppføringer det nye navnet. Sletter du en, står oppføringene som nevnte den, med **Ikke registrert** på den siden.

Kostnaden beholdes bare på oppføringen. Den telles ikke med i @doc(customise.possession-transactions, "transaksjonene") til eiendelen, heller ikke i den oppgitte verdien, og den regnes aldri om til en annen valuta. Hvis du vil at pengene skal vises sammen med transaksjonene, registrerer du også en transaksjon.

## Legg til en oppføring

::::steps
:::step title="Åpne skjemaet"
I **Vedlikehold** velger du **Vedlikeholdsoppføring**. Skjemaet **Ny vedlikeholdsoppføring** åpnes over listen.

::screenshot{label="Siden Vedlikehold for forlovelsesringen, med knappen Vedlikeholdsoppføring og rengjøringen og kontrollen av festene i listen" src="1-possessions.maintenanceRecords.index.webp"}
:::

:::step title="Si hva som ble gjort"
Velg en **Type**, skriv en **Tittel**, og oppgi dagen den ble **Utført**.
:::

:::step title="Legg til detaljene du har"
Fyll ut **Utført av**, **Kostnad** og **Valuta**, **Tilstand før** og **Tilstand etter**, dagen jobben har **Neste forfall**, og en **Beskrivelse**, hvis du kjenner dem.

::screenshot{label="Skjemaet for vedlikeholdsoppføring, utfylt med rengjøringen og kontrollen av festene på forlovelsesringen, med kostnad, tilstander og neste forfallsdato" src="2-possessions.maintenanceRecords.edit.webp"}
:::

:::step title="Lagre den"
Velg **Legg til oppføring**. Oppføringen kommer med i listen, og tallet ved siden av **Vedlikehold** følger med.
:::
::::

Typen, tittelen og dagen den ble utført er påkrevd. Alt annet kan stå tomt og legges til senere.

## Les listen

Den siste jobben kommer først. Når to jobber ble gjort samme dag, kommer den du la til sist, først.

Hver oppføring gir typen, tittelen, kostnaden (eller **Ingen kostnad**), hvem som utførte den, dagen den ble utført, tilstanden før og etter (for eksempel **Slitt → Som ny**), dagen den har neste forfall (eller **Ikke planlagt**), og beskrivelsen.

## Når en jobb er forfalt

Den siste oppføringen får et merke **Forfalt** når datoen for neste forfall er passert. En dato for neste forfall som er i dag, er ikke forfalt før i morgen.

Bare den siste oppføringen kan være forfalt. En senere jobb erstatter planen til en tidligere: hvis klokken skulle hatt service i februar og Rachel leverte den i mars, spiller februardatoen ingen rolle lenger, og bare datoen satt i mars teller.

## Rett eller slett en

Hver jobb er sin egen oppføring. Når arbeidet gjøres på nytt, legger du til en ny oppføring i stedet for å endre den gamle, så historien blir hel.

For å rette en feil velger du **Endre** på oppføringen. Skjemaet **Endre vedlikeholdsoppføring** åpnes utfylt. Endre det du trenger og velg **Lagre endringer**. Rekkefølgen i listen og merket **Forfalt** følger endringen.

:::warning
Å slette en oppføring kan ikke angres, og vedlikeholdshistorikken mister den jobben.
:::

Velg **Slett**, les advarselen, og velg deretter **Slett** igjen, eller **Behold den** for å la den stå som den var. Når du sletter en eiendel, slettes vedlikeholdsoppføringene sammen med den.

## Hva som ikke finnes ennå

Dokumenter, for eksempel en faktura eller et sertifikat fra verkstedet, kan ikke legges ved en vedlikeholdsoppføring ennå. Skriv det viktigste fra dem i beskrivelsen foreløpig.

## Fra API-et eller en assistent

Vedlikeholdsoppføringer kan også listes, legges til, endres og slettes gjennom [API-referansen](/docs/api) og av en assistent som er koblet til slik [MCP-veiledningen](/docs/mcp) forklarer.
