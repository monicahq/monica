---
id: signin.password
title: Aanmelden met je wachtwoord
description: Meld je aan met je e-mailadres en wachtwoord, kies of je aangemeld blijft en begrijp wat Monica zegt als ze je weigert.
slug: aanmelden-met-je-wachtwoord
section: je-account-en-beveiliging
last_updated: 2026-12-20
---

# Aanmelden met je wachtwoord

Meld je aan met het e-mailadres en het wachtwoord die je koos toen je je account aanmaakte.

::::steps
:::step title="Open het aanmeldscherm"
Ga naar jouw Monica, bijvoorbeeld monicahq.com. Het scherm **Welkom terug** opent.

::screenshot{label="Het aanmeldformulier, met E-mailadres, Wachtwoord, Onthoud mij 30 dagen, Wachtwoord vergeten? en Doorgaan" src="1-auth.login.new.webp"}
:::

:::step title="Vul je gegevens in"
Typ je **E-mailadres** en je **Wachtwoord**.
:::

:::step title="Kies of je aangemeld blijft"
**Onthoud mij … dagen** staat al aangevinkt. Het toont het aantal dagen dat jouw Monica je aangemeld houdt, 400 tenzij wie haar draait een ander aantal heeft gekozen. Laat het aangevinkt op een computer die alleen jij gebruikt, en vink het uit op een gedeelde of openbare computer.
:::

:::step title="Doorgaan"
Kies **Doorgaan**. Als je tweestapsverificatie hebt aangezet, vraagt Monica daarna om een code, zoals @doc(security.two-factor) uitlegt.
:::
::::

## Wanneer Monica je weigert

Monica zegt **Deze gegevens komen niet overeen met onze administratie.** Ze zegt dat ook als het adres onbekend is, het wachtwoord fout is of het account niet gebruikt kan worden. Dat is bewust: een ander bericht zou een vreemde vertellen welke adressen een account hebben.

Elke keer dat iemand het wachtwoord van een bestaand account verkeerd invoert, stuurt Monica de eigenaar een e-mail met het onderwerp **Mislukte aanmeldpoging op je Monica-account**. Als jij dat was, kun je de e-mail negeren. Zo niet, zie dan @doc(security.suspicious-activity).

Na vijf mislukte pogingen vanaf dezelfde plek voor hetzelfde adres neemt Monica een tijdje geen pogingen meer aan en zegt ze **Te veel aanmeldpogingen. Probeer het over … seconden opnieuw.** Wacht even en probeer het dan opnieuw.

## Andere manieren om binnen te komen

- @doc(signin.magic-link) als je liever geen wachtwoord typt.
- @doc(signin.passkey) als je er een hebt toegevoegd.
- @doc(signin.forgot-password) als je het niet meer weet.
