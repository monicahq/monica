---
id: admin.first-administrator
title: Gør dig selv til administrator
description: Udpeg din instans’ første administrator fra kommandolinjen, og giv og træk derefter administratoradgang tilbage fra administratorområdet.
slug: gor-dig-selv-til-administrator
section: kor-din-egen-instans
last_updated: 2026-12-05
---

# Gør dig selv til administrator

En ny instans har ingen administrator. Denne side viser, hvordan du udpeger den første fra kommandolinjen, og hvordan du bagefter giver den samme adgang til en anden eller tager den tilbage.

*Til driftsansvarlige for en selvhostet instans.*

## Hvorfor du har brug for en kommando

Ingen bliver administrator ved at tilmelde sig, heller ikke den første person, der opretter en konto. Indtil du kører kommandoen nedenfor, svarer @doc(admin.overview, "administratorområdet") »ikke fundet« til alle.

Kommandoen virker kun på en konto, der allerede findes, så du opretter din først, på samme måde som alle andre.

:::note
Den ene undtagelse er eksempelkontoen. Når databasen seedes på en instans, der ikke er i produktion, oprettes Monica Geller, og hun bliver administrator.
:::

## Udpeg den første administrator

::::steps
:::step title="Opret din konto"
Åbn din instans i en browser, og tilmeld dig. @doc(start.create-account) fører dig igennem det.
:::

:::step title="Kør kommandoen"
Kør kommandoen på serveren, fra den mappe Monica er installeret i, med den adresse, du tilmeldte dig med:

```
php artisan monica:make-administrator --email=monica.geller@centralperk.example
```

`--email` er den eneste indstilling. Store bogstaver i adressen har ingen betydning.
:::

:::step title="Åbn administratorområdet"
Genindlæs Monica i din browser. En knap **Administratorområdet** står nu i den øverste bjælke ved siden af **Kontoindstillinger**. Vælg den.
:::
::::

Når det lykkedes, svarer kommandoen med dit navn:

```
Monica Geller now administers this instance.
```

Den afviser i to tilfælde og ændrer intet i nogen af dem:

| Kommandoen svarer | Hvad det betyder |
| --- | --- |
| `Nobody on this instance uses the address rachel.green@fortunata.example.` | Ingen konto har den adresse. Kontrollér stavningen, eller tilmeld dig først. |
| `Monica Geller already administers this instance.` | Den person er allerede administrator. |

## Giv administratoradgang til en anden

Når du er inde, har du ikke længere brug for kommandolinjen. Personen skal allerede have en konto på din instans, da ingen inviteres ind i administratorområdet udefra.

::::steps
:::step title="Åbn listen over administratorer"
Vælg **Administratorer** i administratorområdet.
:::

:::step title="Begynd tildelingen"
Vælg **Giv administratoradgang** under **Tilføj en administrator**.
:::

:::step title="Angiv personen"
Skriv adressen på deres konto i **Deres adresse**, og vælg derefter **Giv den**.
:::
::::

De ser knappen **Administratorområdet** fra deres næste side. Listen viser, hvem der gav adgangen, og hvornår. For den første administrator står der »udpeget fra konsollen«.

Før du giver den, skal du vide, hvad du giver. En administrator kan slå enhver konto op, deaktivere eller slette den og ændre, hvordan hele instansen opfører sig. De kan ikke se, hvad der er indeni en boks. @doc(admin.overview) beskriver grænserne.

Hvis adressen tilhører ingen, svarer formularen »Ingen på denne instans bruger den adresse.«

## Tag administratoradgang væk

:::warning
Når adgangen trækkes tilbage, gælder det med det samme. Personen mister hver skærm i administratorområdet, også en, de allerede har åben.
:::

Vælg **Træk tilbage** ud for personen på skærmen **Administratorer**, og vælg derefter **Træk den tilbage**. Deres egen konto og alt i den forbliver, som det var. Du kan give adgangen igen senere.

To regler forhindrer, at en instans mister sin sidste administrator:

- Du kan ikke trække din egen adgang tilbage. Din række viser **Det her er dig** og har ingen knap. En anden administrator skal gøre det.
- Så længe kun én administrator står på listen, viser ingen en knap **Træk tilbage**, og skærmen siger: »Der er én administrator på denne instans, så adgangen kan ikke trækkes tilbage fra nogen. Giv den til en person mere først.«

Hvis du nogensinde mister adgangen til den eneste administratorkonto, skal du køre kommandoen igen for en anden konto.

## Når en administrator er deaktiveret

En administrator, hvis konto blev deaktiveret (se @doc(admin.accounts)), kan ikke logge ind og kan derfor ikke nå administratorområdet. De bliver stående på listen **Administratorer**, markeret **Kan ikke logge ind**. Deres adgang er bevaret, ikke trukket tilbage: den virker igen, så snart deres konto genaktiveres.

Du kan heller ikke deaktivere din egen konto, af samme grund.

Læs derefter @doc(admin.overview) for at se, hvad hvert område gør, og gennemgå så @doc(admin.configuration, "instansindstillingerne").
