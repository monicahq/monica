---
id: security.api-keys
title: Einen API-Schlüssel erstellen
description: Erstellen Sie einen Schlüssel, mit dem ein Skript, ein KI-Assistent oder das Adressbuch Ihres Telefons in Ihrem Namen handeln kann, und erfahren Sie, warum Monica ihn nur einmal anzeigt.
slug: api-schluessel
section: ihr-konto-und-die-sicherheit
last_updated: 2026-11-20
---

# Einen API-Schlüssel erstellen

Ein API-Schlüssel lässt ein Skript, einen KI-Assistenten oder die Kontakte-App auf Ihrem Telefon in Ihrem Namen handeln, mit genau dem Zugriff, den Sie haben. @doc(integrations.overview) erklärt, welchen davon Sie brauchen.

## Einen Schlüssel erstellen

::::steps
:::step title="Ihre Sicherheitseinstellungen öffnen"
Öffnen Sie Ihre Einstellungen, wählen Sie **Sicherheit und Zugriff**, öffnen Sie **API-Schlüssel** unter **Was in Ihrem Namen handelt** und wählen Sie **Schlüssel erstellen**.

::screenshot{label="Der Abschnitt API-Schlüssel der Sicherheitseinstellungen mit einer Schaltfläche Schlüssel erstellen und noch keinen Schlüsseln" src="1-settings.security.index.webp"}
:::

:::step title="Einen Namen geben"
Geben Sie in **Name** etwas ein, das Sie in einem Jahr noch wiedererkennen, etwa `Phone address book` oder den Namen des Skripts.
:::

:::step title="Angeben, was den Schlüssel verwenden wird"
Wählen Sie in **Was diesen Schlüssel verwenden wird** die Option **Persönliches Skript** oder **KI-Assistent**. Das dient nur dazu, Ihre Schlüssel in der Liste und in Ihren Protokollen auseinanderzuhalten. Es ändert nichts daran, worauf der Schlüssel zugreifen kann.
:::

:::step title="Über sensible Felder entscheiden"
Lassen Sie **Diesem Schlüssel erlauben, die Werte als sensibel markierter Felder zu lesen** ausgeschaltet, es sei denn, ein Gerät braucht sie. Ein Adressbuch auf einem Telefon können die anderen Anwendungen darauf lesen.
:::

:::step title="Erstellen"
Wählen Sie **Schlüssel erstellen**. Monica bittet Sie zuerst zu bestätigen, dass Sie es sind.
:::
::::

:::warning
Kopieren Sie den Schlüssel jetzt, mit **In die Zwischenablage kopieren**. Das ist das einzige Mal, dass Monica ihn anzeigen kann: Es speichert nur eine unkenntlich gemachte Fassung. Wenn Sie ihn verlieren, widerrufen Sie ihn und erstellen Sie einen anderen.
:::

Ein Schlüssel läuft nie von selbst ab. Die Liste zeigt, wann jeder Schlüssel erstellt und zuletzt verwendet wurde.

## Auf Ihrem Telefon verwenden

Öffnen Sie **Kontakt- und Kalender-Apps**, nach **API-Schlüssel**, um die Adresse zu sehen. Verwenden Sie in der Kontakte-App Ihres Telefons oder Computers diese Adresse, Ihre E-Mail-Adresse und einen API-Schlüssel als Passwort. Ihr Kontopasswort funktioniert dort nicht. [CardDAV und CalDAV](/docs/carddav) führt Sie durch jedes Gerät.

Für Skripte erklärt die [API-Referenz](/docs/api), wie Sie den Schlüssel senden.

## Einen Schlüssel widerrufen

Wählen Sie beim Schlüssel **Widerrufen** und bestätigen Sie dann. Alles, was ihn noch verwendet, funktioniert sofort nicht mehr, und der Schlüssel lässt sich nicht wiederherstellen.
