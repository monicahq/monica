---
id: customise.possession-provenance
title: Registrer hvor en eiendel kommer fra
description: Registrer hvor en eiendel ble laget, hvem som har eid eller hatt den, og hva som beviser det, i den rekkefølgen det skjedde.
slug: registrer-hvor-en-eiendel-kommer-fra
section: maler-og-tilpasning
last_updated: 2026-11-20
---

# Registrer hvor en eiendel kommer fra

Proveniensen til en av @doc(customise.possessions, "eiendelene") dine er historien dens: hvor den ble laget, hvem som har eid den, hvem som hadde den en stund, og hva som beviser det. Hvert øyeblikk i historien er en hendelse, og hendelsene leses i den rekkefølgen de skjedde.

Monica Geller har bestemorens ring. Den ble laget i New York rundt 1940, bestemoren overlot den til moren hennes i 1985, og moren ga den til henne til bryllupet i 2001. En gullsmed sertifiserte den i 2026. Det er fire hendelser: en opprinnelse, en arv, en gave og en autentisering.

Åpne en eiendel og velg **Proveniens** i listen over delene. Tallet ved siden av sier hvor mange hendelser den har.

## Hva som hører hjemme her, og hva som ikke gjør det

Proveniens registrerer hvem som hadde eiendelen og hvordan det er kjent. Den rommer ingen penger. Når et øyeblikk kostet noe, for eksempel et kjøp, registrerer du prisen som en @doc(customise.possession-transactions, "transaksjon") og knytter hendelsen til den. Hendelsen viser da totalen for transaksjonen, og en pris skrives aldri inn to ganger.

Bruk en hendelse for alt som forteller historien: opprinnelsen, et kjøp, en gave, en arv, et salg, et opphold hos noen andre, et tap og en gjenfinning, et sertifikat, en utstilling, en omtale i en katalog.

## Les historien

Øverst i delen oppsummeres hendelsene:

- **Opprinnelse**: hvor eiendelen ble laget, lest fra opprinnelseshendelsen, med dato og om den er verifisert.
- **Eierkjede**: hvor mange eiere som er kjent, nevnt i rekkefølge. De hentes fra **Til** i eierskapshendelsene.
- **Verifisert**: hvor mange hendelser som er støttet av en registrering, og hvor mange som bare hviler på hukommelsen.

Hendelsene følger, de eldste først. En hendelse med ukjent dato kommer sist. Hver gir datoen, typen, om den er verifisert, tittelen, hvem den gikk fra og til og hvor, og beskrivelsen, referansen og kildelenken når det finnes noen. En knyttet hendelse viser også transaksjonen sin og hva den kostet. Velg den for å åpne **Transaksjoner**.

Velg **Alle hendelser**, **Eierskap**, **Besittelse** eller **Ekthet** over listen for å se én type om gangen.

## Legg til en hendelse

::::steps
:::step title="Åpne skjemaet"
I **Proveniens** velger du **Legg til en hendelse**.

::screenshot{label="Siden Proveniens for forlovelsesringen, med knappen Legg til en hendelse og tre hendelser i listen" src="1-possessions.provenance.index.webp"}
:::

:::step title="Si hva som skjedde"
Velg en **Type**, og gi den en **Tittel** hvis du vil. Står den tom, får hendelsen navnet på typen sin.
:::

:::step title="Si når, så presist du vet"
Velg en **Datopresisjon**: en nøyaktig dato, en måned og et år, et år, rundt et år, eller ukjent. Datofeltet endrer seg etter valget, og en hendelse rundt et år står som «Rundt 1940».

::screenshot{label="Skjemaet for provenienshendelse, utfylt med opprinnelsen til forlovelsesringen, satt for hånd i New York rundt år 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Si hvem og hvor"
Fyll ut **Fra**, **Til** og **Sted**, en beskrivelse av hva som skjedde og hvordan det er kjent, et referansenummer og en kildelenke.
:::

:::step title="Knytt den og lagre den"
Velg en **Tilknyttet transaksjon** når øyeblikket kostet noe, kryss av for **Denne hendelsen er verifisert** når et dokument, en registrering eller en ekspert bekrefter den, og velg deretter **Legg til hendelse**.
:::
::::

Bare typen og datopresisjonen er påkrevd. Familiehukommelse alene forblir uverifisert: kryss av i ruten når en registrering støtter den.

## Endre eller slett en hendelse

Velg **Endre** på en hendelse for å rette den. Den flytter seg til sin nye plass i listen når datoen endres.

Velg **Slett** for å fjerne en hendelse som er registrert ved en feil. Transaksjonen den er knyttet til, blir stående i **Transaksjoner**.

:::warning
Å slette en hendelse kan ikke angres.
:::

Velg **Slett** igjen for å bekrefte, eller **Behold den** for å la den stå som den var. Når du sletter en transaksjon, blir hendelsene som er knyttet til den, stående, uten lenken. Når du sletter en eiendel, slettes hendelsene sammen med den.

## Fra API-et eller en assistent

Hendelser kan også listes, registreres, endres og slettes gjennom [API-referansen](/docs/api) og av en assistent som er koblet til slik [MCP-veiledningen](/docs/mcp) forklarer.
