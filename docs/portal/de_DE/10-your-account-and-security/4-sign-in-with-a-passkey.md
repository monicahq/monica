---
id: signin.passkey
title: Mit einem Passkey anmelden
description: Melden Sie sich mit Fingerabdruck, Gesicht oder Gerätesperre statt mit einem Passwort an und erfahren Sie, was Sie versuchen können, wenn die Passkey-Abfrage fehlschlägt.
slug: mit-einem-passkey-anmelden
section: ihr-konto-und-die-sicherheit
last_updated: 2026-09-29
---

# Mit einem Passkey anmelden

Ein Passkey meldet Sie mit Ihrem Telefon, Ihrem Computer oder einem Sicherheitsschlüssel an, per Fingerabdruck, Gesicht oder die eigene Sperre des Geräts. Es gibt kein Passwort, das Sie eintippen oder das gestohlen werden könnte. Sie müssen zuvor einen hinzugefügt haben, wie @doc(security.passkeys) zeigt.

::::steps
:::step title="Beginnen"
Wählen Sie auf dem Anmeldebildschirm **Mit einem Passkey anmelden**.
:::

:::step title="Auf Ihrem Gerät bestätigen"
Ihr Browser oder Gerät bittet Sie um eine Bestätigung, per Fingerabdruck, Gesicht oder Sperre. Wählen Sie den Passkey für Monica, falls danach gefragt wird.
:::
::::

Sie sind angemeldet, und Monica schickt Ihnen eine E-Mail mit dem Betreff **Sie haben sich mit einem Passkey bei Monica angemeldet**.

Nach einem Passkey fragt Monica nicht nach einem Zwei-Faktor-Code. Ein Passkey belegt bereits zwei Dinge auf einmal: dass Sie das Gerät besitzen und dass Sie es entsperren können.

## Wenn es nicht funktioniert

- **Keine Passkey-Schaltfläche oder „Passkeys brauchen eine sichere Verbindung“.** Passkeys funktionieren nur über eine sichere Verbindung, also eine Adresse, die mit `https` beginnt. Fragen Sie die Person, die Ihr Monica betreibt.
- **Es wurde niemand angemeldet. Die Anfrage wurde abgebrochen.** Sie haben die Abfrage des Geräts geschlossen. Wählen Sie noch einmal **Mit einem Passkey anmelden**.
- **Dieser Passkey kann hier nicht verwendet werden.** Der Passkey gehört zu einer anderen Website oder einem anderen Konto.
- **Das hat nicht funktioniert.** Versuchen Sie es erneut, oder melden Sie sich mit Ihrem Passwort oder einem Link an.

Ein Browser oder Gerät, das keine Passkeys unterstützt, zeigt die Schaltfläche nicht an. Nutzen Sie eine andere Möglichkeit zur Anmeldung.
