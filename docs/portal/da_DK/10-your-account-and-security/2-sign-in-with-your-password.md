---
id: signin.password
title: Log ind med din adgangskode
description: Log ind med din e-mailadresse og adgangskode, vælg om du vil forblive logget ind, og forstå, hvad Monica siger, når den afviser dig.
slug: log-ind-med-din-adgangskode
section: din-konto-og-sikkerhed
last_updated: 2026-12-20
---

# Log ind med din adgangskode

Log ind med den e-mailadresse og adgangskode, du valgte, da du oprettede din konto.

::::steps
:::step title="Åbn loginskærmen"
Gå til din Monica, for eksempel monicahq.com. Skærmen **Velkommen tilbage** åbner.

::screenshot{label="Loginformularen med E-mailadresse, Adgangskode, Husk mig i 30 dage, Glemt adgangskoden? og Blive ved" src="1-auth.login.new.webp"}
:::

:::step title="Skriv dine oplysninger"
Skriv din **E-mailadresse** og din **Adgangskode**.
:::

:::step title="Vælg, om du vil forblive logget ind"
**Husk mig i … dage** er afkrydset fra start. Det viser, hvor mange dage din Monica holder dig logget ind, 400, medmindre den, der driver den, har valgt et andet tal. Lad det stå afkrydset på en computer, som kun du bruger, og fjern fluebenet på en delt eller offentlig computer.
:::

:::step title="Fortsæt"
Vælg **Blive ved**. Hvis du har slået tofaktorgodkendelse til, beder Monica derefter om en kode, som @doc(security.two-factor) forklarer.
:::
::::

## Når Monica afviser dig

Monica siger **Disse oplysninger passer ikke med vores registreringer.** Den siger det samme, uanset om adressen er ukendt, adgangskoden er forkert, eller kontoen ikke kan bruges. Det er bevidst: en anden besked ville fortælle en fremmed, hvilke adresser der har en konto.

Hver gang nogen skriver en forkert adgangskode til en eksisterende konto, sender Monica en e-mail til kontoens ejer med emnet **Mislykket loginforsøg på din Monica-konto**. Var det dig, kan du ignorere den. Hvis ikke, se @doc(security.suspicious-activity).

Efter fem mislykkede forsøg fra samme sted med samme adresse holder Monica op med at acceptere forsøg et øjeblik og siger **For mange loginforsøg. Prøv igen om … sekunder.** Vent, og prøv så igen.

## Andre veje ind

- @doc(signin.magic-link), hvis du helst vil slippe for at skrive en adgangskode.
- @doc(signin.passkey), hvis du har tilføjet en.
- @doc(signin.forgot-password), hvis du ikke længere kan huske den.
