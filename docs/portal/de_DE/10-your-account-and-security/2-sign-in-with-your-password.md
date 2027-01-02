---
id: signin.password
title: Mit Ihrem Passwort anmelden
description: Melden Sie sich mit Ihrer E-Mail-Adresse und Ihrem Passwort an, entscheiden Sie, ob Sie angemeldet bleiben, und verstehen Sie, was Monica sagt, wenn es die Anmeldung ablehnt.
slug: mit-ihrem-passwort-anmelden
section: ihr-konto-und-die-sicherheit
last_updated: 2026-12-20
---

# Mit Ihrem Passwort anmelden

Melden Sie sich mit der E-Mail-Adresse und dem Passwort an, die Sie bei der Erstellung Ihres Kontos gewählt haben.

::::steps
:::step title="Den Anmeldebildschirm öffnen"
Rufen Sie Ihr Monica auf, zum Beispiel monicahq.com. Der Bildschirm **Willkommen zurück** öffnet sich.

::screenshot{label="Das Anmeldeformular mit E-Mail-Adresse, Passwort, Mich 30 Tage lang merken, Passwort vergessen? und Weiter" src="1-auth.login.new.webp"}
:::

:::step title="Ihre Angaben eingeben"
Geben Sie Ihre **E-Mail-Adresse** und Ihr **Passwort** ein.
:::

:::step title="Entscheiden, ob Sie angemeldet bleiben"
**Mich … Tage lang merken** ist zunächst angehakt. Es zeigt die Zahl der Tage, die Ihr Monica Sie angemeldet lässt, 400, sofern die Person, die es betreibt, keine andere Zahl gewählt hat. Lassen Sie den Haken auf einem Computer, den nur Sie benutzen, und entfernen Sie ihn auf einem gemeinsam genutzten oder öffentlichen Computer.
:::

:::step title="Fortfahren"
Wählen Sie **Weiter**. Wenn Sie die Zwei-Faktor-Authentifizierung eingeschaltet haben, fragt Monica als Nächstes nach einem Code, wie @doc(security.two-factor) erklärt.
:::
::::

## Wenn Monica die Anmeldung ablehnt

Monica sagt **Diese Zugangsdaten passen zu keinem Konto.** Das sagt es immer gleich, ob die Adresse unbekannt ist, das Passwort falsch ist oder das Konto nicht verwendet werden kann. Das ist Absicht: Eine andere Meldung würde einer fremden Person verraten, welche Adressen ein Konto haben.

Jedes Mal, wenn jemand bei einem bestehenden Konto das Passwort falsch eingibt, schickt Monica der Inhaberin oder dem Inhaber eine E-Mail mit dem Betreff **Fehlgeschlagener Anmeldeversuch bei Ihrem Monica-Konto**. Wenn Sie das waren, können Sie sie ignorieren. Wenn nicht, lesen Sie @doc(security.suspicious-activity).

Nach fünf fehlgeschlagenen Versuchen vom selben Ort für dieselbe Adresse nimmt Monica für einen Moment keine Versuche mehr an und sagt **Zu viele Anmeldeversuche. Bitte versuchen Sie es in … Sekunden erneut.** Warten Sie, und versuchen Sie es dann noch einmal.

## Weitere Möglichkeiten zur Anmeldung

- @doc(signin.magic-link), wenn Sie lieber kein Passwort eingeben möchten.
- @doc(signin.passkey), wenn Sie einen hinzugefügt haben.
- @doc(signin.forgot-password), wenn Sie es nicht mehr wissen.
