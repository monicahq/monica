---
id: admin.moderation
title: Gjennomgå innsendinger til markedsplassen
description: Les det noen sendte til markedsplassen, slipp det inn i katalogen eller avvis det med en begrunnelse, og vit hva opphavspersonen får beskjed om.
slug: gjennomga-innsendinger-til-markedsplassen
section: kjor-din-egen-instans
last_updated: 2026-12-05
---

# Gjennomgå innsendinger til markedsplassen

Ingenting når markedsplassen på instansen din før en administrator har lest det. Denne siden viser hvor innsendinger venter, hvordan du godtar eller avviser en, og hva opphavspersonen får.

*For administratorer av en instans.*

@doc(marketplace.overview, "Markedsplassen") er den offentlige katalogen over maler og seksjoner som folk har bygget og tilbyr alle andre på instansen.

## Køen er tom foreløpig

Folk kan ikke sende inn noe ennå. Skjermbildet der noen deler en mal, sier **Det er ikke mulig å skrive en annonse ennå**, og ingen innstilling på instansen åpner det tidligere. Helt til publisering er bygget, viser **Gjennomgang av markedsplass** **Ingenting venter**, og alt under beskriver hva du kommer til å gjøre når innsendinger begynner å komme.

Selve katalogen holdes tilbake av flagget `marketplace`. @doc(admin.flags) forklarer hvordan et flagg slås på.

## Hvor innsendinger venter

Velg **Gjennomgang av markedsplass** i administratorområdet, under **Å behandle**. **Oversikt** sier også hvor mange innsendinger som venter, med en lenke som heter **Åpne gjennomgang**.

Listen inneholder hver versjon som venter på en avgjørelse, den eldste først. Hver opphavsperson sender en versjon av en annonse, så en annonse som allerede er i katalogen, kommer tilbake hit hver gang opphavspersonen sender en ny versjon. En linje gir navnet på annonsen, opphavspersonen, kategorien, versjonsnummeret, dagen den ble sendt og hvor lenge den har ventet.

## Les en innsending

::::steps
:::step title="Åpne innsendingen"
Velg **Les den** på linjen. Øverst på skjermbildet gjentas opphavspersonen, kategorien, versjonen og dagen den ble sendt inn.
:::

:::step title="Les hva opphavspersonen sier"
**Hva opphavspersonen sier** inneholder **Sammendrag** og **Beskrivelse** folk kommer til å lese i katalogen. Når opphavspersonen forklarte en oppdatering, viser **Hva som er endret i denne versjonen** det.
:::

:::step title="Les hva folk kommer til å installere"
**Hva folk kommer til å installere** viser strukturen denne versjonen kopierer inn i en konto, nøyaktig slik den ble sendt inn. Den vises som strukturert tekst (JSON), ikke som en forhåndsvisning av malen. Sjekk at den stemmer med beskrivelsen, og at ingen felt inneholder noe som ikke bør være offentlig.
:::

:::step title="Avgjør"
**Avgjørelsen din** inneholder de to valgene som er beskrevet under.
:::
::::

:::warning
En avgjørelse er endelig. Når en versjon er godtatt eller avvist, sier skjermbildet bare hvem som avgjorde, og administratorområdet har ingen måte å omgjøre det på.
:::

## Slipp den inn i katalogen

Velg **Slipp den inn i katalogen**. Monica bekrefter med **Den er i katalogen.**

- Versjonen blir den folk installerer fra katalogen, fra det øyeblikket.
- Ingen som har en tidligere versjon, flyttes. En kopi noen allerede har installert, blir akkurat som den er.
- Opphavspersonen får en e-post med navnet på annonsen etterfulgt av **er på markedsplassen** som tittel. Den navngir versjonen som ble godkjent og har en knapp, **Se den på markedsplassen**.

## Avvis den

Skriv begrunnelsen i **Hvorfor den avvises**, og velg deretter **Avvis denne versjonen**. Begrunnelsen er påkrevd, og opphavspersonen leser den ord for ord, så skriv det de trenger for å rette det.

For eksempel sender Ross Geller inn versjon 2 av en mal som heter Museumskolleger, og ett felt ber om en hjemmeadresse som beskrivelsen aldri nevner. Du kan skrive: «Feltet Hjemmeadresse er ikke nevnt i beskrivelsen. Fjern det eller forklar hva det er til for, og send deretter en ny versjon.»

- Versjonen blir stående utenfor katalogen.
- Når en tidligere versjon av den samme annonsen allerede er i katalogen, blir den tidligere versjonen der, og folk fortsetter å installere den.
- Opphavspersonen får en e-post som sier at versjonen ikke ble godtatt, og som viser begrunnelsen din. Den sier også at ingenting de har bygget, ble rørt, og at ingenting ble fjernet fra kontoen deres.

Opphavspersonen svarer på en avvisning ved å sende inn en ny versjon, som kommer tilbake til denne køen.

## Hva som beholdes

Begge avgjørelsene skrives i **Administratorlogg**, med navnet ditt, versjonsnummeret og navnet på annonsen. Annonsen beholder også navnet på administratoren som avgjorde, og det er det en annen administrator ser når de åpner en versjon som allerede er avgjort.

## Neste steg

- @doc(admin.overview)
- @doc(admin.flags)
- @doc(admin.other-areas)
