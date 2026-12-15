---
id: security.passkeys
title: Passkeys hinzufügen und entfernen
description: Fügen Sie Ihrem Konto einen Passkey hinzu, geben Sie ihm einen Namen, den Sie wiedererkennen, und entfernen Sie ihn, wenn Sie dieses Gerät nicht mehr verwenden.
slug: passkeys-hinzufuegen-und-entfernen
section: ihr-konto-und-die-sicherheit
last_updated: 2026-11-01
---

# Passkeys hinzufügen und entfernen

Ein Passkey wird auf Ihrem Telefon, Ihrem Computer oder einem Sicherheitsschlüssel aufbewahrt und mit Ihrem Fingerabdruck, Ihrem Gesicht oder der PIN des Geräts entsperrt. Es gibt nichts einzutippen, also kann auch nichts abgefischt werden (Phishing). Sobald Sie einen hinzugefügt haben, können Sie sich @doc(signin.passkey, "damit anmelden").

Passkeys brauchen eine sichere Verbindung, eine Adresse, die mit `https` beginnt. Ohne sie sagt die Zeile **Passkeys** Ihrer Sicherheitseinstellungen **Nicht verfügbar**, und geöffnet nennt sie den Grund und bietet nichts weiter an.

## Einen Passkey hinzufügen

::::steps
:::step title="Ihre Sicherheitseinstellungen öffnen"
Öffnen Sie Ihre Einstellungen und wählen Sie **Sicherheit und Zugriff**.
:::

:::step title="Hinzufügen"
Öffnen Sie **Passkeys** unter **Anmeldung** und wählen Sie **Passkey hinzufügen**. Monica bittet Sie zuerst zu bestätigen, dass Sie es sind.
:::

:::step title="Auf Ihrem Gerät bestätigen"
Ihr Browser oder Gerät bittet Sie, den Passkey zu erstellen, mit Ihrem Fingerabdruck, Ihrem Gesicht oder der Sperre des Geräts.
:::
::::

Der Passkey wird mit dem Namen des Geräts aufgeführt, auf dem er liegt, dazu, wann er hinzugefügt und zuletzt verwendet wurde. Monica schickt Ihnen eine E-Mail mit dem Betreff **Ihrem Monica-Konto wurde ein Passkey hinzugefügt**.

Wenn Sie die Abfrage des Geräts schließen, sagt Monica **Es wurde kein Passkey hinzugefügt. Die Anfrage wurde abgebrochen.** Wenn dieses Gerät schon einen hat, sagt es **Dieses Gerät hat hier bereits einen Passkey.**

## Einen Passkey umbenennen

Wählen Sie beim Passkey **Umbenennen**, geben Sie einen Namen ein, den Sie wiedererkennen, etwa `Work laptop`, und wählen Sie **Speichern**.

## Einen Passkey entfernen

Wählen Sie beim Passkey **Entfernen** und zur Bestätigung noch einmal **Entfernen**. Dieses Gerät meldet Sie dann nicht mehr an. Monica schickt Ihnen eine E-Mail mit dem Betreff **Aus Ihrem Monica-Konto wurde ein Passkey entfernt**.

:::warning
Wenn es Ihr letzter Passkey ist und Ihr Konto kein Passwort hat, wird ein an Ihre E-Mail-Adresse gesendeter Link der einzige Weg zur Anmeldung. Monica warnt Sie, bevor Sie ihn entfernen. Legen Sie zuerst ein Passwort fest, wie @doc(security.password) zeigt, wenn Sie eine weitere Möglichkeit zur Anmeldung möchten.
:::

## Nur mit Passkeys anmelden

Mit einem Passkey auf einem Gerät, das Sie besitzen, können Sie Ihr Passwort ganz entfernen, sodass nichts mehr abgefischt werden kann. Lesen Sie @doc(security.password).
