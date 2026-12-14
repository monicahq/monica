---
id: security.passkeys
title: Tilføj og fjern adgangsnøgler
description: Føj en adgangsnøgle til din konto, giv den et navn, du genkender, og fjern den, når du ikke længere bruger den enhed.
slug: adgangsnogler
section: din-konto-og-sikkerhed
last_updated: 2026-11-01
---

# Tilføj og fjern adgangsnøgler

En adgangsnøgle ligger på din telefon, din computer eller en sikkerhedsnøgle og låses op med dit fingeraftryk, dit ansigt eller enhedens PIN-kode. Der er intet at skrive, så intet kan opfanges af svindlere. Når du har tilføjet en, kan du @doc(signin.passkey, "logge ind med den").

Adgangsnøgler kræver en sikker forbindelse, en adresse der begynder med `https`. Uden en siger linjen **Adgangsnøgler** i dine sikkerhedsindstillinger **Ikke tilgængelig**, og når den åbnes, siger den hvorfor og tilbyder ikke andet.

## Tilføj en adgangsnøgle

::::steps
:::step title="Åbn dine sikkerhedsindstillinger"
Åbn dine indstillinger, og vælg **Sikkerhed og adgang**.
:::

:::step title="Tilføj den"
Åbn **Adgangsnøgler** under **Login**, og vælg **Tilføj en adgangsnøgle**. Monica beder dig først bekræfte, at det er dig.
:::

:::step title="Bekræft på din enhed"
Din browser eller enhed beder dig oprette adgangsnøglen med dit fingeraftryk, dit ansigt eller enhedens lås.
:::
::::

Adgangsnøglen vises med navnet på den enhed, den ligger på, og hvornår den blev tilføjet og sidst brugt. Monica sender dig en e-mail med emnet **En adgangsnøgle blev tilføjet til din Monica-konto**.

Hvis du lukker enhedens vindue, siger Monica **Der blev ikke tilføjet nogen adgangsnøgle. Vinduet blev lukket.** Hvis denne enhed allerede har en, siger den **Denne enhed har allerede en adgangsnøgle her.**

## Omdøb en adgangsnøgle

Vælg **Omdøb** ved adgangsnøglen, skriv et navn, du kan genkende, for eksempel `Arbejdscomputer`, og vælg **Gem**.

## Fjern en adgangsnøgle

Vælg **Fjern** ved adgangsnøglen, og derefter **Fjern** igen for at bekræfte. Den enhed logger dig ikke længere ind. Monica sender dig en e-mail med emnet **En adgangsnøgle blev fjernet fra din Monica-konto**.

:::warning
Hvis det er din sidste adgangsnøgle, og din konto ikke har nogen adgangskode, bliver et link sendt til din e-mailadresse den eneste måde at logge ind på. Monica advarer dig, før du fjerner den. Opret først en adgangskode, som @doc(security.password) viser, hvis du vil have en anden vej ind.
:::

## Log kun ind med adgangsnøgler

Med en adgangsnøgle på en enhed, du har, kan du fjerne din adgangskode helt, så der ikke er noget tilbage, svindlere kan gå efter. Se @doc(security.password).
