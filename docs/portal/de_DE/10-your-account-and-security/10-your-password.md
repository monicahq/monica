---
id: security.password
title: Ihr Passwort ändern, festlegen oder entfernen
description: Ändern Sie Ihr Passwort, wenn Sie es kennen, legen Sie eines fest, wenn Ihr Konto keines hat, oder entfernen Sie es und verlassen Sie sich auf andere Wege der Anmeldung.
slug: ihr-passwort
section: ihr-konto-und-die-sicherheit
last_updated: 2026-12-20
---

# Ihr Passwort ändern, festlegen oder entfernen

Öffnen Sie Ihre Einstellungen und wählen Sie **Sicherheit und Zugriff**. Öffnen Sie unter **Anmeldung** das **Passwort**. Es zeigt, was für Ihr Konto gilt: ein Formular zum Ändern, ein Formular zum Festlegen oder eine Möglichkeit zum Entfernen. Jede Änderung verlangt zuerst die Bestätigung, dass Sie es sind, mit Ihrem Passwort, einem Passkey oder einem Link, den Monica Ihnen per E-Mail schickt. Danach lässt Monica Sie standardmäßig drei Stunden in Ruhe.

Wählen Sie eines, das Sie nirgendwo sonst verwenden. Ein langes Passwort ist besser als ein kompliziertes.

## Ihr Passwort ändern

::::steps
:::step title="Das aktuelle eingeben"
Geben Sie es in **Aktuelles Passwort** ein.

::screenshot{label="Der Abschnitt Passwort der Sicherheitseinstellungen mit Feldern für das aktuelle, das neue und das bestätigte Passwort und einer Schaltfläche Speichern" src="1-settings.security.index.webp"}
:::

:::step title="Das neue eingeben"
Geben Sie es in **Neues Passwort** und noch einmal in **Neues Passwort bestätigen** ein. Es braucht mindestens 12 Zeichen, mit Groß- und Kleinbuchstaben, einer Zahl und einem Sonderzeichen, und es darf kein Passwort sein, das aus einem Datenleck bekannt ist.
:::

:::step title="Speichern"
Wählen Sie **Speichern**.
:::
::::

Monica sagt **Ihr Passwort ist geändert.** Sie bleiben angemeldet, und beim nächsten Mal geben Sie das neue Passwort ein. Monica schickt Ihnen eine E-Mail mit dem Betreff **Ihr Monica-Passwort wurde geändert**. **Zuletzt geändert** unter dem Formular sagt, wann Sie es zuletzt geändert haben.

Das Ändern Ihres Passworts meldet Sie in jedem anderen Browser ab, in dem Sie angemeldet waren. Verbundene Apps und API-Schlüssel funktionieren weiter.

Wenn Sie das aktuelle Passwort vergessen haben, folgen Sie stattdessen @doc(signin.forgot-password).

## Ein Passwort festlegen

Ein Konto, das mit einem externen Dienst oder einem Passkey erstellt wurde, hat kein Passwort. Die Zeile **Passwort** sagt dann **Nicht festgelegt**, und geöffnet **Dieses Konto hat kein Passwort.** Um eines hinzuzufügen, geben Sie es in **Neues Passwort** und **Neues Passwort bestätigen** ein, nach denselben Regeln, und wählen Sie **Passwort festlegen**.

Monica sagt **Ihr Passwort ist festgelegt.** und schickt Ihnen eine E-Mail mit dem Betreff **Für Ihr Monica-Konto wurde ein Passwort festgelegt**.

## Ihr Passwort entfernen

Ein Passwort ist das Einzige, das man Ihnen abfischen kann. Wenn Sie sich mit einem Passkey oder einem externen Dienst anmelden, können Sie darauf verzichten.

::::steps
:::step title="Beginnen"
Wählen Sie **Passwort entfernen**.
:::

:::step title="Bestätigen"
Lesen Sie die Warnung und wählen Sie dann noch einmal **Passwort entfernen**. Um abzubrechen, wählen Sie **Mein Passwort behalten**.
:::
::::

Monica sagt **Ihr Passwort ist entfernt.** und schickt Ihnen eine E-Mail mit dem Betreff **Ihr Monica-Passwort wurde entfernt**. Ihre Passkeys, ein verbundener Dienst und ein an Ihre E-Mail-Adresse gesendeter Link melden Sie weiterhin an. Sie können jederzeit wieder ein Passwort festlegen.

Die Option erscheint nur, wenn Ihr Konto eine andere Möglichkeit zur Anmeldung hat. Sonst lehnt Monica ab, zum Beispiel mit: **Fügen Sie zuerst einen Passkey hinzu. Ihr Passwort ohne einen zu entfernen ließe nur einen per E-Mail gesendeten Link übrig.**
