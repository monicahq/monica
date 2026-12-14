---
id: admin.first-administrator
title: Gjør deg selv til administrator
description: Utpek den første administratoren på instansen din fra kommandolinjen, og gi og trekk tilbake administratortilgang fra administratorområdet.
slug: gjor-deg-selv-til-administrator
section: kjor-din-egen-instans
last_updated: 2026-12-05
---

# Gjør deg selv til administrator

En ny instans har ingen administrator. Denne siden viser hvordan du utpeker den første fra kommandolinjen, og hvordan du gir den samme tilgangen til noen andre, eller tar den tilbake, etterpå.

*For deg som driver en selvhostet instans.*

## Hvorfor du trenger en kommando

Ingen blir administrator ved å registrere seg, heller ikke den første som oppretter en konto. Helt til du kjører kommandoen under, svarer @doc(admin.overview, "administratorområdet") «Ikke funnet» til alle.

Kommandoen virker bare på en konto som allerede finnes, så du oppretter din egen først, på samme måte som alle andre.

:::note
Det eneste unntaket er eksempelkontoen. Når databasen fylles med eksempeldata på en instans som ikke er i produksjon, opprettes Monica Geller, og hun gjøres til administrator.
:::

## Utpek den første administratoren

::::steps
:::step title="Opprett kontoen din"
Åpne instansen din i en nettleser og registrer deg. @doc(start.create-account) tar deg gjennom det.
:::

:::step title="Kjør kommandoen"
På serveren, fra mappen Monica er installert i, kjører du kommandoen med adressen du registrerte deg med:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` er det eneste valget. Store bokstaver i adressen spiller ingen rolle.
:::

:::step title="Åpne administratorområdet"
Last Monica på nytt i nettleseren. Knappen **Administratorområdet** står nå i toppfeltet, ved siden av **Kontoinnstillinger**. Velg den.
:::
::::

Når det virket, svarer kommandoen med navnet ditt:

```
Monica Geller now administers this instance.
```

Den avviser i to tilfeller, og endrer ingenting i noen av dem:

| Kommandoen svarer | Hva det betyr |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Ingen konto har den adressen. Sjekk stavemåten, eller registrer deg først. |
| `Monica Geller already administers this instance.` | Den personen er allerede administrator. |

## Gi administratortilgang til noen andre

Når du er inne, trenger du ikke kommandolinjen lenger. Personen må allerede ha en konto på instansen din, siden ingen inviteres inn i administratorområdet utenfra.

::::steps
:::step title="Åpne listen over administratorer"
Velg **Administratorer** i administratorområdet.
:::

:::step title="Start tildelingen"
Velg **Gi administratortilgang** under **Legg til en administrator**.
:::

:::step title="Oppgi personen"
Skriv adressen til kontoen deres i **Adressen deres**, og velg deretter **Gi den**.
:::
::::

De ser knappen **Administratorområdet** fra neste side. Listen viser hvem som ga tilgangen, og når. For den første administratoren står det «utpekt fra konsollen».

Før du gir den, bør du vite hva du gir bort. En administrator kan slå opp en hvilken som helst konto, deaktivere eller slette den, og endre hvordan hele instansen oppfører seg. De kan ikke se hva som ligger inne i et hvelv. @doc(admin.overview) beskriver grensene.

Hvis adressen ikke tilhører noen, svarer skjemaet «Ingen på denne instansen bruker den adressen.»

## Ta administratortilgangen bort

:::warning
Å trekke tilbake tilgangen trer i kraft med en gang. Personen mister alle skjermbilder i administratorområdet, også et de allerede har åpent.
:::

På skjermbildet **Administratorer** velger du **Trekk tilbake** ved siden av personen, og deretter **Trekk den tilbake**. Selve kontoen deres og alt i den forblir som det var. Du kan gi tilgangen igjen senere.

To regler hindrer en instans i å miste sin siste administrator:

- Du kan ikke trekke tilbake din egen tilgang. Raden din sier **Dette er deg** og har ingen knapp. En annen administrator må gjøre det.
- Så lenge bare én administrator står i listen, viser ingen en knapp **Trekk tilbake**, og skjermbildet sier: «Det er én administrator på denne instansen, så tilgangen kan ikke trekkes tilbake fra noen. Gi den til én person til først.»

Hvis du noen gang mister tilgangen til den eneste administratorkontoen, kjører du kommandoen på nytt for en annen konto.

## Når en administrator er deaktivert

En administrator hvis konto er deaktivert (se @doc(admin.accounts)), kan ikke logge inn, så de kommer ikke inn i administratorområdet. De blir stående i listen **Administratorer**, merket **Kan ikke logge inn**. Tilgangen deres beholdes, den trekkes ikke tilbake: den virker igjen så snart kontoen deres er aktivert på nytt.

Du kan heller ikke deaktivere din egen konto, av samme grunn.

Les deretter @doc(admin.overview) for å se hva hvert område gjør, og gå så gjennom @doc(admin.configuration, "instansinnstillingene").
